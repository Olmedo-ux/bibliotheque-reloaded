<?php
// config.php

// Récupération des variables d'environnement (Render) ou valeurs par défaut (Local)
$servername = getenv('DB_HOST') ?: "localhost";
$username   = getenv('DB_USER') ?: "root";
$password   = getenv('DB_PASSWORD') ?: "";
$dbname     = getenv('DB_NAME') ?: "bibliotheque";
$port       = getenv('DB_PORT') ?: "3306"; // 3306 pour MySQL, 5432 pour PostgreSQL

try {
    // Note : Si vous utilisez PostgreSQL sur Render, remplacez "mysql:" par "pgsql:" ci-dessous
    // Exemple pour Postgres : "pgsql:host=$servername;port=$port;dbname=$dbname;"
    $dsn = "mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8";
    
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // En production, évitez d'afficher les détails précis de l'erreur pour des raisons de sécurité
    echo "Erreur de connexion à la base de données. Veuillez vérifier la configuration.";
    // Pour le débogage (à retirer plus tard) :
    // echo "Erreur : " . $e->getMessage();
    die();
}
?>