<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PureWave</title>

  <!-- Favicon -->
  <link rel="icon" href="images/logo2.png" type="images/png">

  <!-- Font Awesome (icônes) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <!-- Feuille de style principale -->
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <!-- Header de navigation -->
  <header class="header">

    <!-- Logo -->
    <div class="logo">
      <a href="index.php">
        <img src="images/logo2.png" width="80" height="80" alt="Logo PureWave">
      </a>
    </div>

    <!-- Menu de navigation -->
    <nav class="navbar">
      <a href="index.php">Accueil</a>
      <a href="mission.php">Notre Mission</a>
      <a href="avancement.php">Nos Avancements</a>
      <a href="solutions.php">Nos Solutions</a>
      <a href="contact.php">Contact</a>
    </nav>

    <!-- Icônes interactives (menu mobile, recherche, etc.) -->
   <div class="icons">
  <div id="menu-btn" class="fas fa-bars" title="Menu"></div>
  <div id="search-btn" class="fas fa-search" title="Recherche"></div>
  <a href="admin/admin-login.php" id="login-btn" class="fas fa-user" title="Espace Admin" 
   style="text-decoration: none; font-size: 2rem; margin: 0 0.5rem; color: inherit;"></a>

  </div>


  </header>
  
        <!-- header section ends  -->
        <!-- search-form  -->
        <section class="search-form-container">
            <form action="">
                <input type="search" name="" placeholder="RECHERCHE" id="search-box">
                <label for="search-box" class="fas fa-search"></label>
            </form>
        </section>
</body>
<script src="js/script.js"></script>
<script src="js/newsletter.js"></script>
<script src="js/contact.js"></script>
</html>
