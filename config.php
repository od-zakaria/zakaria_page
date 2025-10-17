<?php
$serveur = "localhost";  // Ou l'adresse de votre serveur MySQL
$utilisateur = "root";   // Par défaut pour XAMPP
$motdepasse = "";        // Par défaut vide pour XAMPP
$base = "site_utilisateurs";

try {
    $pdo = new PDO("mysql:host=$serveur;dbname=$base;charset=utf8", $utilisateur, $motdepasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
