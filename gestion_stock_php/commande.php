<?php
session_start();
require_once 'includes/db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté pour passer une commande.']);
    exit;
}

// Récupérer les données du formulaire
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : null;
$username = htmlspecialchars($_POST['username']);
$password = htmlspecialchars($_POST['password']);
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
$address = htmlspecialchars($_POST['address']);
$payment_method = htmlspecialchars($_POST['payment_method']);
$card_number = isset($_POST['card_number']) ? htmlspecialchars($_POST['card_number']) : '';
$card_password = isset($_POST['card_password']) ? htmlspecialchars($_POST['card_password']) : '';

// Vérifier si le produit existe
try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Produit non trouvé.']);
        exit;
    }

    // Vérifier la quantité en stock
    if ($quantity <= 0 || $quantity > $product['quantity']) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Quantité invalide ou insuffisante en stock.']);
        exit;
    }

    // Calculer le prix total
    $total_price = $product['price'] * $quantity;

    // Enregistrer la commande dans la base de données
    $stmt = $pdo->prepare("
        INSERT INTO commandes (user_id, product_id, quantity, total_price, address, payment_method, card_number, card_password)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_SESSION['user_id'],
        $product_id,
        $quantity,
        $total_price,
        $address,
        $payment_method,
        $card_number,
        $card_password
    ]);

    // Mettre à jour le stock du produit
    $new_quantity = $product['quantity'] - $quantity;
    $stmt = $pdo->prepare("UPDATE products SET quantity = ? WHERE id = ?");
    $stmt->execute([$new_quantity, $product_id]);

    echo json_encode(['success' => true, 'message' => 'Commande passée avec succès !']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement de la commande : ' . $e->getMessage()]);
}
?>