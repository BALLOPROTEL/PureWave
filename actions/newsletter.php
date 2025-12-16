<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Adresse email invalide.";
        exit;
    }

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=ptwtajsp_purewave;charset=utf8", "ptwtajsp_ballo1", "!4tczaTAs5V@gAX");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Vérifie si déjà inscrit
        $stmt = $pdo->prepare("SELECT id FROM newsletter WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            echo "Cet email est déjà inscrit.";
        } else {
            $insert = $pdo->prepare("INSERT INTO newsletter (email) VALUES (?)");
            $insert->execute([$email]);
            echo "success";
        }

    } catch (PDOException $e) {
        echo "Erreur base de données : " . $e->getMessage();
    }

} else {
    echo "Requête invalide.";
}
?>
