<?php
session_start();
require_once '../includes/header.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Vérifier si l'utilisateur est connecté et est un admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$id = $_GET['id'] ?? null;

// Récupérer le produit à modifier
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<p>Produit non trouvé.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category_id = $_POST['category_id'];
    $oldImagePath = $product['image'];

    // Gestion de l'upload de l'image
    $targetDir = "../images/products/";
    $newImagePath = uploadImage('image', $targetDir);

    // Mettre à jour le produit dans la base de données
    $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, quantity = ?, category_id = ?, image = ? WHERE id = ?");
    $stmt->execute([$name, $description, $price, $quantity, $category_id, $newImagePath, $id]);

    // Supprimer l'ancienne image si une nouvelle a été uploadée
    if ($newImagePath && $oldImagePath) {
        deleteImage($oldImagePath);
    }

    echo "<p>Produit mis à jour avec succès !</p>";
    header('Location: gestion-produits.php');
    exit;
}
?>

<div class="container mt-5">
    <!-- Bouton Retour -->
    <a href="gestion-produits.php" class="btn btn-secondary mb-3">Retour</a>
    <h2>Modifier le produit</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Nom du produit</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Prix</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">Quantité</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="<?= htmlspecialchars($product['quantity']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Catégorie</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Sélectionnez une catégorie</option>
                <?php
                $stmt = $pdo->query("SELECT * FROM categories");
                while ($category = $stmt->fetch()) {
                    echo '<option value="' . htmlspecialchars($category['id']) . '"' .
                         ($category['id'] == $product['category_id'] ? ' selected' : '') .
                         '>' . htmlspecialchars($category['name']) . '</option>';
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image du produit</label>
            <?php if ($product['image']): ?>
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="Image actuelle" style="max-width: 200px;">
            <?php endif; ?>
            <input type="file" class="form-control" id="image" name="image">
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>