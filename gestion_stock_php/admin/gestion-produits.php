<?php
session_start();
require_once '../includes/header.php';
require_once '../includes/db.php';

// Vérifier si l'utilisateur est connecté et est un admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
?>

<div class="container mt-5">
    <!-- Bouton Retour -->
    <a href="dashboard.php" class="btn btn-secondary mb-3">Retour</a>
    <h1>Gestion des Produits</h1>

    <!-- Bouton pour ajouter un produit -->
    <a href="ajouter-produit.php" class="btn btn-primary mb-3">Ajouter un produit</a>

    <!-- Tableau des produits -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Catégorie</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id");
            while ($product = $stmt->fetch()) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($product['id']) . '</td>';
                echo '<td>';
                if (!empty($product['image'])) {
                    echo '<img src="' . htmlspecialchars($product['image']) . '" alt="Image du produit" style="max-width: 50px;">';
                } else {
                    echo 'Aucune image';
                }
                echo '</td>';
                echo '<td>' . htmlspecialchars($product['name']) . '</td>';
                echo '<td>' . htmlspecialchars($product['description']) . '</td>';
                echo '<td>' . htmlspecialchars($product['price']) . '</td>';
                echo '<td>' . htmlspecialchars($product['quantity']) . '</td>';
                echo '<td>' . htmlspecialchars($product['category_name'] ?? 'Non définie') . '</td>';
                echo '<td>';
                echo '<a href="modifier-produit.php?id=' . htmlspecialchars($product['id']) . '" class="btn btn-sm btn-warning">Modifier</a>';
                echo ' ';
                echo '<a href="supprimer-produit.php?id=' . htmlspecialchars($product['id']) . '" class="btn btn-sm btn-danger">Supprimer</a>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>