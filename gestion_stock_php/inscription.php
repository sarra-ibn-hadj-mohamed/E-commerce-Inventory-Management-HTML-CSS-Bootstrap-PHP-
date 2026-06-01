<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération des données du formulaire
    $username = $_POST['username'];
    $password = $_POST['password']; // Mot de passe non crypté
    $email = $_POST['email'];
    $date_naissance = $_POST['date_naissance'];
    $adresse = $_POST['adresse'];
    $num_tel = $_POST['num_tel'];

    try {
        // Préparation de la requête SQL pour insérer un nouvel utilisateur
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, date_naissance, adresse, num_tel, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
        $stmt->execute([$username, $password, $email, $date_naissance, $adresse, $num_tel]);

        // Réponse JSON en cas de succès
        echo json_encode(['success' => true, 'message' => 'Inscription réussie !']);
        exit;
    } catch (PDOException $e) {
        // Réponse JSON en cas d'erreur
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'inscription : ' . $e->getMessage()]);
        exit;
    }
}
?>