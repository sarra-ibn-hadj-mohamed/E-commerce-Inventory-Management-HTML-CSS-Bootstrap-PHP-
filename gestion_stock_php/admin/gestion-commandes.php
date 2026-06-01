<?php
session_start();
require_once '../includes/header.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../connexion.php');
    exit;
}

try {
    $stmt = $pdo->query("
        SELECT 
            c.id           AS order_id,
            u.username,
            u.email,
            u.num_tel,
            p.name         AS product_name,
            c.quantity,
            c.total_price,
            c.address,
            c.payment_method,
            c.created_at
        FROM commandes c
        JOIN users    u ON c.user_id    = u.id
        JOIN products p ON c.product_id = p.id
        ORDER BY c.created_at DESC
    ");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des commandes : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Affichage des Commandes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .table td, .table th { vertical-align: middle; }
  </style>
</head>
<body>
  <div class="container mt-5">
    <a href="dashboard.php" class="btn btn-secondary mb-3">Retour</a>
    <h1>Affichage des Commandes</h1>
    <table class="table table-striped mt-4">
      <thead>
        <tr>
          <th>#</th>
          <th>Utilisateur</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Produit</th>
          <th>Quantité</th>
          <th>Prix Total</th>
          <th>Adresse</th>
          <th>Paiement</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($orders): foreach ($orders as $o): ?>
        <tr>
          <td><?= htmlspecialchars($o['order_id']) ?></td>
          <td><?= htmlspecialchars($o['username'])  ?></td>
          <td><?= htmlspecialchars($o['email'])     ?></td>
          <td><?= htmlspecialchars($o['num_tel'])   ?></td>
          <td><?= htmlspecialchars($o['product_name']) ?></td>
          <td><?= htmlspecialchars($o['quantity'])    ?></td>
          <td><?= htmlspecialchars($o['total_price']) ?> €</td>
          <td><?= htmlspecialchars($o['address'])     ?></td>
          <td>
            <?= $o['payment_method'] === 'bancaire'
                ? 'Bancaire'
                : 'Après livraison' ?>
          </td>
          <td><?= htmlspecialchars($o['created_at'])  ?></td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="10" class="text-center">Aucune commande.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
