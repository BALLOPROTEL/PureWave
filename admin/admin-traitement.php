<?php
$host = 'localhost';
$db = 'ptwtajsp_purewave';
$user = 'ptwtajsp_ballo1';
$pass = '!4tczaTAs5V@gAX';
$charset = 'utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $mot_de_passe = password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO admins (email, mot_de_passe) VALUES (?, ?)");

    try {
        $stmt->execute([$email, $mot_de_passe]);
        echo "<p style='color:green'>Administrateur ajouté avec succès.</p>";
        echo '<a href="tableau-de-bord.php">Retour au tableau de bord</a>';
    } catch (PDOException $e) {
        echo "<p style='color:red'>Erreur : " . $e->getMessage() . "</p>";
    }
}
