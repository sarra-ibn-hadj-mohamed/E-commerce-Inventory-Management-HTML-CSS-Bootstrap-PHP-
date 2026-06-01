<?php
session_start();
require_once '../includes/header.php';
require_once '../includes/db.php';

// Vérifier si l'utilisateur est connecté et est un admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$id = $_GET['id'] ?? null;

// Vérifier si la catégorie existe
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    echo "<p>Catégorie non trouvée.</p>";
    exit;
}

// Vérifier si des produits sont associés à cette catégorie
$stmt = $pdo->prepare("SELECT COUNT(*) AS product_count FROM products WHERE category_id = ?");
$stmt->execute([$id]);
$productCount = $stmt->fetch()['product_count'];

if ($productCount > 0) {
    echo "<p>Impossible de supprimer cette catégorie car elle est associée à $productCount produit(s).</p>";
    echo '<a href="gestion-categories.php" class="btn btn-secondary">Retour</a>';
    exit;
}

// Supprimer la catégorie de la base de données
$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$id]);

echo "<p>Catégorie supprimée avec succès !</p>";
header('Location: gestion-categories.php');
exit;

require_once '../includes/footer.php';
?>