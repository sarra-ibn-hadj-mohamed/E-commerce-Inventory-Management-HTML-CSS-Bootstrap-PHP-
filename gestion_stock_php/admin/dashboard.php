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
    <h1>Tableau de bord Admin</h1>

    <!-- Menu -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="gestion-produits.php">Gestion des Produits</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gestion-categories.php">Gestion des Catégories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gestion-commandes.php">Gestion des Commandes</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Statistiques -->
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Nombre de produits</h5>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) AS total_products FROM products");
                    $totalProducts = $stmt->fetch()['total_products'];
                    echo "<p class='card-text'>$totalProducts</p>";
                    ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Nombre de catégories</h5>
                    <?php
                    $stmt = $pdo->query("SELECT COUNT(*) AS total_categories FROM categories");
                    $totalCategories = $stmt->fetch()['total_categories'];
                    echo "<p class='card-text'>$totalCategories</p>";
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>