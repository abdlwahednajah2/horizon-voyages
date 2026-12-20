<?php
// includes/db.php : connexion PDO
$host   = 'localhost';
$dbname = 'horizon_voyages';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}  catch (PDOException $e) {
    http_response_code(500);
    die("Le site est momentanément indisponible. Veuillez réessayer plus tard.");
}