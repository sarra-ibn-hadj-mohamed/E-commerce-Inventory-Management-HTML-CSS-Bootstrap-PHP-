<?php
session_start();

// Supprimer toutes les données de session
session_unset();
session_destroy();

// Rediriger vers la page d'accueil avec un chemin spécifique contenant des doubles barres
header('Location: http://localhost//gestion_stock_php//index.php');
exit;
?>