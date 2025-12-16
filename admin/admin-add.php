<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PureWave - Ajout Admin</title>
  <link rel="icon" href="../images/logo2.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">

  <style>
    .success-box {
      max-width: 500px;
      margin: 100px auto;
      text-align: center;
      background-color: #e0f8f3;
      padding: 30px;
      border: 2px solid #3db3cc;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      font-family: Arial, sans-serif;
    }
    .success-box h2 {
      color: #2f9a9a;
      margin-bottom: 10px;
    }
    .success-box p {
      font-size: 16px;
      color: #444;
    }
    .timer {
      margin-top: 15px;
      font-weight: bold;
      font-size: 18px;
      color: #3db3cc;
    }
  </style>
</head>

<body>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $mot_de_passe = password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT);

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=ptwtajsp_purewave;charset=utf8", 'ptwtajsp_ballo1', '!4tczaTAs5V@gAX');
        $stmt = $pdo->prepare("INSERT INTO admins (email, mot_de_passe) VALUES (?, ?)");
        session_start();
        $stmt->execute([$email, $mot_de_passe]);
        
        // On met à jour la session avec le nouvel admin ajouté
        $_SESSION['admin_email'] = $email;
        $success = true;

    } catch (PDOException $e) {
        echo "<p style='color: red; text-align: center;'>Erreur : " . $e->getMessage() . "</p>";
    }
}
?>

<?php if (isset($success) && $success): ?>
  <div class="success-box">
    <h2>Nouvel admin ajouté avec succès !</h2>
    <p>Vous allez être redirigé vers le tableau de bord dans <span class="timer" id="countdown">10</span> secondes...</p>
  </div>

  <script>
    let counter = 10;
    const countdownEl = document.getElementById('countdown');

    const interval = setInterval(() => {
      counter--;
      countdownEl.textContent = counter;

      if (counter === 0) {
        clearInterval(interval);
        window.location.href = "tableau-de-bord.php";
      }
    }, 1000);
  </script>

<?php else: ?>
  <!-- Formulaire classique -->
  <section class="admin-login" id="admin-login" style="padding: 60px 20px; max-width: 500px; margin: auto; font-family: Arial, sans-serif;">
      <div class="heading">
    <span>PureWave</span>
    <h3>Ajouter un administrateur</h3> 
  </div>

    <form action="admin-add.php" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
      <input type="email" name="email" placeholder="Email" required
             style="padding: 12px; border: 1.5px solid #3db3cc; border-radius: 5px; font-size: 16px; outline: none;">

      <input type="password" name="mot_de_passe" placeholder="Mot de passe" required
             style="padding: 12px; border: 1.5px solid #3db3cc; border-radius: 5px; font-size: 16px; outline: none;">

      <input type="submit" value="Ajouter"
             style="background-color: #3db3cc; color: white; padding: 12px; font-size: 16px; border: none; border-radius: 5px; cursor: pointer; transition: background-color 0.3s;">
    </form>

    <p style="text-align: center; font-size: 14px; margin-top: 15px;">Accès réservé aux membres de l’équipe PureWave</p>
  </section>
<?php endif; ?>

</body>
</html>
