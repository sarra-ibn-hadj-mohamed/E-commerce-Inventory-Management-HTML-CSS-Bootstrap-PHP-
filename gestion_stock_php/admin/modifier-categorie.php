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

// Récupérer la catégorie à modifier
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    echo "<p>Catégorie non trouvée.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];

    // Mettre à jour la catégorie dans la base de données
    $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
    $stmt->execute([$name, $id]);

    echo "<p>Catégorie mise à jour avec succès !</p>";
    header('Location: gestion-categories.php');
    exit;
}
?>

<div class="container mt-5">
        <!-- Bouton Retour -->
        <a href="gestion-categories.php" class="btn btn-secondary mb-3">Retour</a>
    <h2>Modifier la catégorie</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Nom de la catégorie</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($category['name']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>