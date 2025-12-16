<?php
session_start();

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

$error = "";

// Si 3 tentatives échouées, bloquer l’accès temporairement
if ($_SESSION['login_attempts'] >= 3) {
    $error = "Trop de tentatives échouées. Veuillez réessayer plus tard.";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["admin_username"]);
    $mot_de_passe = trim($_POST["admin_password"]);

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=ptwtajsp_purewave;charset=utf8", "ptwtajsp_ballo1", "!4tczaTAs5V@gAX");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['login_attempts'] = 0; // reset
            header("Location: tableau-de-bord.php");
            exit;
        } else {
            $_SESSION['login_attempts']++;
            $error = "Identifiant ou mot de passe incorrect.";
        }
    } catch (PDOException $e) {
        $error = "Erreur de connexion : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion Admin - PureWave</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body {
      font-family: Arial;
      background-color: #f2f2f2;
    }
    .admin-login {
      padding: 60px 20px;
      max-width: 500px;
      margin: auto;
    }
    .heading {
      text-align: center;
      margin-bottom: 30px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    input[type="text"], input[type="password"], input[type="email"] {
      padding: 12px;
      border: 1.5px solid #3db3cc;
      border-radius: 5px;
      font-size: 16px;
      outline: none;
    }
    input[type="submit"] {
      background-color: #3db3cc;
      color: white;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .error-message {
      color: red;
      text-align: center;
      font-size: 15px;
      margin-bottom: 10px;
    }
    .toggle-password {
      font-size: 14px;
      color: #3db3cc;
      cursor: pointer;
      margin-top: -10px;
    }
    .forgot {
      text-align: center;
      font-size: 14px;
    }
    .forgot a {
      color: #3db3cc;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <section class="admin-login">
  <a href="../index.php" class="btn">Accueil</a>
  <div class="heading">
    <span>PureWave</span>
    <h3>Connexion Administrateur</h3> 
  </div>

  <?php if (!empty($error)): ?>
    <div class="error-message"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="admin_username" placeholder="Identifiant" required>
    <input type="password" name="admin_password" placeholder="Mot de passe" id="password" required>
    <span class="toggle-password" onclick="togglePassword()">Afficher le mot de passe</span>
    <input type="submit" value="Se connecter">
  </form>

  <p class="forgot"><a href="password-reset.php">Mot de passe oublié ?</a></p>
</section>

<script>
function togglePassword() {
  const pwd = document.getElementById("password");
  pwd.type = pwd.type === "password" ? "text" : "password";
}
</script>
</body>
</html>
