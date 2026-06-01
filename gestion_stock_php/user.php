<?php
session_start();
require_once 'includes/db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

// Récupérer les catégories distinctes
try {
    $stmtCategories = $pdo->query("
        SELECT DISTINCT c.name 
        FROM categories c
        JOIN products p ON c.id = p.category_id
    ");
    $categories = $stmtCategories->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des catégories : " . $e->getMessage());
}

// Gérer les paramètres de recherche, catégorie et tri
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$categoryFilter = isset($_GET['category']) ? $_GET['category'] : '';
$sortOrder = isset($_GET['sort']) ? $_GET['sort'] : 'price_asc'; // Tri par défaut : prix croissant

// Construire la requête SQL avec filtres et tri
$sql = "SELECT * FROM products";
$params = [];
if (!empty($searchTerm)) {
    $sql .= " WHERE name LIKE ?";
    $params[] = "%$searchTerm%";
}
if (!empty($categoryFilter)) {
    if (!empty($params)) {
        $sql .= " AND category_id = (SELECT id FROM categories WHERE name = ?)";
    } else {
        $sql .= " WHERE category_id = (SELECT id FROM categories WHERE name = ?)";
    }
    $params[] = $categoryFilter;
}
switch ($sortOrder) {
    case 'price_desc':
        $sql .= " ORDER BY price DESC";
        break;
    default:
        $sql .= " ORDER BY price ASC"; // Tri par défaut : prix croissant
        break;
}

// Exécuter la requête
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des produits : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .product-card {
            margin-bottom: 20px;
        }

        .card-img-top {
            width: 100%;
            height: 400px;
            object-fit: cover;
            object-position: center;
        }
    </style>
</head>
<body>
    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg bg-primary text-white">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Gestion de Stock</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="liste-commandes.php">Mes commandes</a>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="btn btn-danger" onclick="window.location.href='logout.php'">Déconnexion</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Produits disponibles</h1>
        <!-- Barre de filtre -->
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Rechercher un produit..." value="<?= htmlspecialchars($searchTerm) ?>">
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="category">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= htmlspecialchars($category) ?>" <?= ($category === $categoryFilter) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="sort">
                        <option value="price_asc" <?= ($sortOrder === 'price_asc') ? 'selected' : '' ?>>Prix croissant</option>
                        <option value="price_desc" <?= ($sortOrder === 'price_desc') ? 'selected' : '' ?>>Prix décroissant</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Appliquer les filtres</button>
        </form>
        <!-- Liste des produits -->
        <div class="row">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 mb-4 product-card">
                        <div class="card h-100">
                            <!-- Afficher l'image du produit -->
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top product-image" alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php else: ?>
                                <img src="images/default.jpg" class="card-img-top product-image" alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
                                <p class="card-text">Prix : <?= htmlspecialchars($product['price']) ?> €</p>
                                <p class="card-text">
                                    Stock :
                                    <?php if ($product['quantity'] > 0): ?>
                                        <span class="text-success">Disponible (<?= htmlspecialchars($product['quantity']) ?>)</span>
                                    <?php else: ?>
                                        <span class="text-danger">En rupture de stock</span>
                                    <?php endif; ?>
                                </p>
                                <a href="produit.php?id=<?= htmlspecialchars($product['id']) ?>" class="btn btn-primary">Voir plus</a>
                                <!-- Bouton Commander -->
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#commandeModal" data-product-id="<?= htmlspecialchars($product['id']) ?>" data-product-name="<?= htmlspecialchars($product['name']) ?>" data-product-price="<?= htmlspecialchars($product['price']) ?>">
                                    Commander
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucun produit disponible.</p>
            <?php endif; ?>
        </div>
    </div>
    <!-- Modale de commande -->
    <div class="modal fade" id="commandeModal" tabindex="-1" aria-labelledby="commandeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commandeModalLabel">Passer une commande</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="commandeForm" method="POST">
                        <input type="hidden" id="product_id" name="product_id" value="">
                        <input type="hidden" id="product_name" name="product_name" value="">
                        <input type="hidden" id="product_price" name="product_price" value="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Nombre de pièces à commander</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="10" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Adresse actuelle</label>
                            <input type="text" class="form-control" id="address" name="address" required>
                        </div>
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Méthode de paiement</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="apres_livraison">Après livraison</option>
                                <option value="bancaire">Bancaire</option>
                            </select>
                        </div>
                        <div id="card_details" style="display: none;">
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Numéro de carte</label>
                                <input type="text" class="form-control" id="card_number" name="card_number">
                            </div>
                            <div class="mb-3">
                                <label for="card_password" class="form-label">Mot de passe de la carte</label>
                                <input type="password" class="form-control" id="card_password" name="card_password">
                            </div>
                        </div>
                        <p>Prix total : <strong><span id="total_price">0 €</span></strong></p>
                        <button type="submit" class="btn btn-primary">Valider la commande</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Script JavaScript pour gérer les commandes -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Gérer les clics sur les boutons "Commander"
            const commandeButtons = document.querySelectorAll('[data-bs-target="#commandeModal"]');
            commandeButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const productId = this.getAttribute('data-product-id');
                    const productName = this.getAttribute('data-product-name');
                    const productPrice = parseFloat(this.getAttribute('data-product-price'));
                    // Mettre à jour les champs cachés du formulaire
                    document.getElementById('product_id').value = productId;
                    document.getElementById('product_name').value = productName;
                    document.getElementById('product_price').value = productPrice;
                    // Mettre à jour le prix total initial
                    updateTotalPrice(productPrice);
                });
            });

            // Calculer le prix total dynamiquement
            const quantityInput = document.getElementById('quantity');
            const totalPriceDisplay = document.getElementById('total_price');
            quantityInput.addEventListener('input', function () {
                const pricePerUnit = parseFloat(document.getElementById('product_price').value);
                const quantity = parseInt(this.value);
                const totalPrice = pricePerUnit * quantity;
                totalPriceDisplay.textContent = totalPrice.toFixed(2) + ' €';
            });

            // Afficher/masquer les détails de la carte
            const paymentMethodSelect = document.getElementById('payment_method');
            const cardDetails = document.getElementById('card_details');
            paymentMethodSelect.addEventListener('change', function () {
                if (this.value === 'bancaire') {
                    cardDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'none';
                }
            });

            // Initialiser le prix total
            function updateTotalPrice(pricePerUnit) {
                const quantity = parseInt(document.getElementById('quantity').value);
                const totalPrice = pricePerUnit * quantity;
                document.getElementById('total_price').textContent = totalPrice.toFixed(2) + ' €';
            }

            // Soumission du formulaire de commande
            document.getElementById('commandeForm').addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                fetch('commande.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Commande passée avec succès !');
                        location.reload(); // Recharger la page après la commande
                    } else {
                        alert(data.message);
                    }
                });
            });
        });
    </script>
</body>
</html>