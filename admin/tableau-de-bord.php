<?php
session_start();
if (!isset($_SESSION['admin_email'])) {
    header('Location: admin-login.php');
    exit;
}

// Connexion à la base de données
$pdo = new PDO('mysql:host=localhost;dbname=ptwtajsp_purewave;charset=utf8', 'ptwtajsp_ballo1', '!4tczaTAs5V@gAX');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$messages = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC")->fetchAll(PDO::FETCH_ASSOC);
$abonnes = $pdo->query("SELECT * FROM newsletter ORDER BY date_inscription DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord - PureWave</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 30px;
        }

        h2, h3 {
            color: #3db3cc;
            margin-bottom: 10px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-group {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
            background-color: #3db3cc;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        .btn:hover {
            background-color: #319bb1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
        }

        th {
            background-color: #3db3cc;
            color: white;
        }

        .section {
            margin-top: 50px;
        }
        #topBtn {
            display: none;
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 99;
            font-size: 18px;
            border: none;
            outline: none;
            background-color: #3db3cc;
            color: white;
            cursor: pointer;
            padding: 12px 18px;
            border-radius: 40px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: background-color 0.3s ease;
        }
        #topBtn:hover {
            background-color: #2a91aa;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <h2>Bienvenue, <?= htmlspecialchars($_SESSION['admin_email']) ?></h2>
        <div class="btn-group">
            <a href="../index.php" class="btn">🏠 Accueil</a>
            <a href="#messages" class="btn">📨 Messages</a>
            <a href="#newsletters" class="btn">📧 Newsletters</a>
            <a href="admin-logout.php" class="btn" style="background-color: red;">🚪 Déconnexion</a>
        </div>
    </div>
    <div class="section" id="messages">
        <h3>📨 Messages reçus</h3>
        <table>
            <tr>
                <th>Nom</th><th>Prénom</th><th>Objet</th><th>Téléphone</th><th>Message</th><th>Date</th>
            </tr>
            <?php foreach ($messages as $msg): ?>
            <tr>
                <td><?= htmlspecialchars($msg['nom']) ?></td>
                <td><?= htmlspecialchars($msg['prenom']) ?></td>
                <td><?= htmlspecialchars($msg['objet']) ?></td>
                <td><?= htmlspecialchars($msg['telephone']) ?></td>
                <td><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                <td><?= $msg['date_envoi'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    
    <div class="section" id="newsletters">
        <h3>📧 Abonnés à la newsletter</h3>
        <table>
            <tr>
                <th>Email</th><th>Date d’inscription</th>
            </tr>
            <?php foreach ($abonnes as $abonne): ?>
            <tr>
                <td><?= htmlspecialchars($abonne['email']) ?></td>
                <td><?= $abonne['date_inscription'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
<!-- Bouton "Retour en haut" -->
<button onclick="scrollToTop()" id="topBtn" title="Remonter en haut">🔝</button>
</body>
<script>
  // Affiche le bouton quand on descend
  window.onscroll = function() {
    document.getElementById("topBtn").style.display =
      document.documentElement.scrollTop > 200 ? "block" : "none";
  };

  // Scroll fluide vers le haut
  function scrollToTop() {
    window.scrollTo({ top: 0, behavior: "smooth" });
  }
</script>

</html>
