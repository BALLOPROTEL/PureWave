<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $objet = trim($_POST["objet"]);
    $telephone = trim($_POST["telephone"]);
    $message = trim($_POST["message"]);

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=ptwtajsp_purewave;charset=utf8", "ptwtajsp_ballo1", "!4tczaTAs5V@gAX");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("INSERT INTO messages (nom, prenom, objet, telephone, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $objet, $telephone, $message]);

        echo "success";
    } catch (PDOException $e) {
        echo "Erreur BDD : " . $e->getMessage();
    }
} else {
    echo "Requête non autorisée.";
}
?>
