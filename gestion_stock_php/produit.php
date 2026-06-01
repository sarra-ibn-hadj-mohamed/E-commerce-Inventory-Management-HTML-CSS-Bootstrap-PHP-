<?php
session_start();
require_once '../includes/header.php';
require_once '../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Récupérer les détails du produit
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {
        ?>
        <div class="container mt-5">
            <h1>Détails du produit</h1>
            <div class="row">
                <div class="col-md-6">
                    <!-- Afficher l'image du produit -->
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= htmlspecialchars($product['image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php else: ?>
                        <img src="../images/default.jpg" class="img-fluid" alt="<?= htmlspecialchars($product['name']) ?>">
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h2><?= htmlspecialchars($product['name']) ?></h2>
                    <p><strong>Description :</strong> <?= htmlspecialchars($product['description']) ?></p>
                    <p><strong>Prix :</strong> <?= htmlspecialchars($product['price']) ?> €</p>
                    <p><strong>Quantité :</strong> <?= htmlspecialchars($product['quantity']) ?></p>
                    <p><strong>Catégorie :</strong>
                        <?php
                        $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
                        $stmt->execute([$product['category_id']]);
                        $category = $stmt->fetch();
                        echo htmlspecialchars($category['name'] ?? 'Non définie');
                        ?>
                    </p>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo "<p>Produit non trouvé.</p>";
    }
} else {
    echo "<p>ID de produit manquant.</p>";
}

require_once '../includes/footer.php';
?>