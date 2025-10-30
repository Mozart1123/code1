<?php
// config/db_config.php - Stockage des identifiants (SENSIBLES!)

// REMPLACEZ CES VALEURS par les vôtres
$host = 'localhost';      // Ou l'adresse de votre serveur MySQL (ex: '127.0.0.1' ou une URL distante)
$db   = 'travelMs';
$user = 'votre_utilisateur_mysql';
$pass = 'votre_mot_de_passe'; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // En cas d'erreur de connexion, affichez une erreur claire
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>