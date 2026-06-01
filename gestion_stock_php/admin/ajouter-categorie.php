<?php
session_start();
require_once '../includes/header.php';
require_once '../includes/db.php';

// Vérifier si l'utilisateur est connecté et est un admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];

    // Insérer la catégorie dans la base de données
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);

    echo "<p>Catégorie ajoutée avec succès !</p>";
    header('Location: gestion-categories.php');
    exit;
}
?>

<div class="container mt-5">
    <!-- Bouton Retour -->
    <a href="gestion-categories.php" class="btn btn-secondary mb-3">Retour</a>
    <h2>Ajouter une catégorie</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Nom de la catégorie</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>