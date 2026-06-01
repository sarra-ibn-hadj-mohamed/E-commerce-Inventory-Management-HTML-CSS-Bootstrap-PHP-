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

    <h1>Gestion des Catégories</h1>

    <!-- Bouton pour ajouter une catégorie -->
    <a href="ajouter-categorie.php" class="btn btn-primary mb-3">Ajouter une catégorie</a>

    <!-- Tableau des catégories -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM categories");
            while ($category = $stmt->fetch()) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($category['id']) . '</td>';
                echo '<td>' . htmlspecialchars($category['name']) . '</td>';
                echo '<td>';
                echo '<a href="modifier-categorie.php?id=' . htmlspecialchars($category['id']) . '" class="btn btn-sm btn-warning">Modifier</a>';
                echo ' ';
                echo '<a href="supprimer-categorie.php?id=' . htmlspecialchars($category['id']) . '" class="btn btn-sm btn-danger">Supprimer</a>';
                echo ' ';
                // Nouveau bouton : Afficher produits
                echo '<a href="afficher-produits-categorie.php?id=' . htmlspecialchars($category['id']) . '" class="btn btn-sm btn-info">Afficher produits</a>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>