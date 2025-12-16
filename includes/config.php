<?php
$host = 'localhost';
$db = 'ptwtajsp_purewave';
$user = 'ptwtajsp_ballo1'; // ou ton utilisateur MySQL
$pass = '!4tczaTAs5V@gAX';     // mot de passe MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
