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

<!-- home section starts  -->

<section class="home" id="home">
    <div class="content">
        <h3>Les microplastiques ? Dans 20, 30 ans, il n’y en aura plus ! 🌍💧</h3>
        <p>Nous sommes passionnés par l’innovation pour rendre l’eau potable plus propre pour tous.</p>
        <a href="contact.php" class="btn">Nous contacter</a>
    </div>
    <div class="images">
        <img src="images/logo1.png" alt="Logo PureWave" class="home-img">
    </div>
</section>

<!-- home section ends  -->

<!-- category section starts  -->

<section class="category">

    <a href="#" class="box">
        <img src="images/globe.png" alt="">
        <h3>Durabilité</h3>
    </a>

    <a href="#" class="box">
        <img src="images/hands-helping.png" alt="">
        <h3>Accessibilité</h3>
    </a>

    <a href="#" class="box">
        <img src="images/cogs.png" alt="">
        <h3>Technologie low-tech</h3>
    </a>

    <a href="#" class="box">
        <img src="images/water-drop.png" alt="">
        <h3>Eau propre</h3>
    </a>


</section>

<!-- category section ends -->


<!-- about section starts  -->

<section class="about" id="about">
    <div class="images">
        <img style="border-radius: 20px;" src="images/purewave.png" alt="Illustration PureWave">
    </div>
    <div class="content">
        <span>Notre Mission</span>
        <h3 class="title">Des solutions durables, accessibles et responsables.</h3>
        <p>
            Face à l’urgence environnementale, nous avons choisi d’agir. Les microplastiques sont une menace invisible pour la santé et les écosystèmes. PureWave s’engage à :
        </p>
        <ul style="list-style-type: none; font-size: 14px; color: black">
            <li>🌿 Développer une méthode de filtration efficace contre les micro/nano plastiques.</li>
            <li>💡 Proposer une solution low-tech, économique et facile à mettre en œuvre.</li>
            <li>🌍 Sensibiliser aux enjeux de la qualité de l’eau et du recyclage du plastique.</li>
            <li>👥 Toucher les populations les plus vulnérables, en France comme à l’international.</li>
        </ul>
        <a href="solutions.php" class="btn">Découvrir nos solutions</a>
    </div>
</section>

<!-- about section ends -->

<!-- popular section starts  -->
<!-- popular section starts  -->

<section class="popular" id="popular">
    <div class="heading">
        <span>PureWave</span>
        <h3>Nos sujets de recherche</h3>
    </div>

    <div class="box-container">

        <div class="box">
            <div class="images">
                <img src="images/technology.png" alt="Technologie">
            </div>
            <div class="content">
                <h3>Technologies de filtration</h3>
                <p>Étude comparative des solutions existantes : osmose inverse, électrocoagulation, filtres granulaires, etc.</p>
                <a href="solutions.php" class="btn">Lire plus</a>
            </div>
        </div>

        <div class="box">
            <div class="images">
                <img src="images/environnement.png" alt="Environnement">
            </div>
            <div class="content">
                <h3>Impact environnemental</h3>
                <p>Analyse des conséquences des microplastiques sur les écosystèmes aquatiques et la biodiversité.</p>
                <a href="mission.php" class="btn">Lire plus</a>
            </div>
        </div>

        <div class="box">
            <div class="images">
                <img src="images/innovation.png" alt="Innovation">
            </div>
            <div class="content">
                <h3>Innovation low-tech</h3>
                <p>Création de dispositifs accessibles à faible coût pour répondre aux besoins des zones vulnérables.</p>
                <a href="avancement.php" class="btn">Lire plus</a>
            </div>
        </div>

    </div>
</section>

<!-- popular section ends -->

<!-- popular section ends -->

<!-- banner section starts  -->
<section class="banner" id="solutions">
  <div class="heading">
    <span>PureWave</span>
    <h3>Nos Solutions de Filtration</h3>
  </div>
   <div class="row-banner">
    </div>

  <div class="grid-banner">

    <!-- Solution 1 -->
    <div class="grid flip-card">
      <div class="flip-card-inner">
        <div class="flip-card-front">
          <img src="images/osmose.png" alt="Filtration par osmose inverse">
          <h3>Filtration par osmose inverse</h3>
        </div>
        <div class="flip-card-back">
          <p>
            Une technologie de pointe permettant d’éliminer même les nanoparticules. Bien qu’efficace, elle reste coûteuse et nécessite une forte pression, ce qui la rend difficilement accessible dans les zones reculées.
          </p>
        </div>
      </div>
    </div>

    <!-- Solution 2 -->
    <div class="grid flip-card">
      <div class="flip-card-inner">
        <div class="flip-card-front">
          <img src="images/electrocoagulation.png" alt="Électrocoagulation">
          <h3>Électrocoagulation</h3>
        </div>
        <div class="flip-card-back">
          <p>
            Cette méthode utilise un courant électrique pour regrouper les particules de plastique, facilitant ensuite leur séparation par filtration. Adaptée aux stations semi-industrielles ou urbaines.
          </p>
        </div>
      </div>
    </div>

    <!-- Solution 3 -->
    <div class="grid flip-card">
      <div class="flip-card-inner">
        <div class="flip-card-front">
          <img src="images/filtration.png" alt="Filtration granulaire">
          <h3>Filtration granulaire</h3>
        </div>
        <div class="flip-card-back">
          <p>
            Notre solution low-tech principale, combinant sable et coke. Accessible, durable, et capable d’éliminer jusqu’à 98,3% des microplastiques avec un coût réduit. Idéal pour les milieux ruraux.
          </p>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- banner section ends -->

<!-- menu section starts  -->

<section class="menu" id="kits">
    <div class="heading">
        <span>PureWave</span>
        <h3>Nos kits de filtration</h3>
    </div>

    <div class="box-container">

        <div class="box">
            <img src="images/sable-kit.png" alt="">
            <div class="content">
                <h3>Filtre à sable simple</h3>
                <p>Idéal pour les environnements ruraux. Facile à mettre en œuvre.</p>
            </div>
        </div>

        <div class="box">
            <img src="images/charbon-kit.png" alt="">
            <div class="content">
                <h3>Filtre sable + charbon</h3>
                <p>Améliore la purification des particules fines et odeurs.</p>
            </div>
        </div>

        <div class="box">
            <img src="images/coke-kit.png" alt="">
            <div class="content">
                <h3>Filtre sable + coke</h3>
                <p>Notre meilleure solution low-tech contre les microplastiques.</p>
            </div>
        </div>

    </div>
</section>


<!-- menu section ends -->



<!-- blogs section starts  -->

<section class="blogs" id="blogs">
    <div class="heading">
        <span>PureWave</span>
        <h3>Journal de bord</h3>
    </div>

    <div class="box-container">

        <div class="box">
            <div class="images">
                <h3> <i class="fas fa-calendar"></i> 15 avril 2025 </h3>
                <img src="images/labo-visite.png" alt="">
            </div>
            <div class="content">
                <h3>Visite du laboratoire de Beaulieu</h3>
                <p>Rencontre avec des chercheurs pour tester nos prototypes sur eau chargée en microplastiques.</p>
                <a href="avancement.php" class="btn">Lire plus</a>
            </div>
        </div>

        <div class="box">
            <div class="images">
                <h3> <i class="fas fa-calendar"></i> 2 mars 2025 </h3>
                <img src="images/test-filtre.png" alt="">
            </div>
            <div class="content">
                <h3>Tests de filtration</h3>
                <p>Tests réalisés sur différents mélanges sable + charbon actif. Résultats encourageants !</p>
                <a href="avancement.php" class="btn">Lire plus</a>
            </div>
        </div>

        <div class="box">
            <div class="images">
                <h3> <i class="fas fa-calendar"></i> 10 février 2025 </h3>
                <img src="images/recherche.jpg" alt="">
            </div>
            <div class="content">
                <h3>Analyse documentaire</h3>
                <p>Étude comparative des méthodes de filtration low-tech dans différents pays du Sud.</p>
                <a href="mission.php" class="btn">Lire plus</a>
            </div>
        </div>

    </div>
</section>


<!-- blogs section ends -->

<!-- order section starts  -->

<section class="order" id="order" style="padding: 40px 20px; max-width: 900px; margin: auto; font-family: Arial, sans-serif;">

  <div class="heading" style="text-align: center; margin-bottom: 30px;">
    <span >PureWave</span>
    <h3>Nous contacter</h3>
  </div>

  <div class="icons-container" style="display: flex; justify-content: space-around; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">

    <div class="icons" style="flex: 1; min-width: 220px; text-align: center;">
      <img src="images/icon-2.png" alt="Téléphone">
      <h3 style="font-weight: normal; font-size: 18px;">+33 06 11 22 3344</h3>
    </div>

    <div class="icons" style="flex: 1; min-width: 220px; text-align: center;">
      <img src="images/icon-3.png" alt="Adresse">
      <h3 style="font-weight: normal; font-size: 18px;">École supérieure d'ingénieurs de Rennes - ESIR</h3>
    </div>

    <div class="icons" style="flex: 1; min-width: 220px; text-align: center;">
      <img src="images/icon-4.png" alt="Email">
      <h3 style="font-weight: normal; font-size: 18px; text-transform: lowercase;">contact@purewave.com</h3>
    </div>

  </div>


<form id="contact-form" style="display: flex; flex-wrap: wrap; gap: 20px;">

  <!-- Champs gauche -->
    <div class="flex" style="flex: 1 1 45%; display: flex; flex-direction: column; gap: 10px;">
      <input type="text" placeholder="Nom" name="nom" id="nom" required
             style="padding: 10px; border: 1.5px solid #3db3cc; border-radius: 5px; font-size: 16px; outline: none; transition: border-color 0.3s;">
      <input type="text" placeholder="Prénom" name="prenom" id="prenom" required
             style="padding: 10px; border: 1.5px solid #3db3cc; border-radius: 5px; font-size: 16px; outline: none; transition: border-color 0.3s;">
    </div>

  <!-- Champs droite -->
    <div class="flex" style="flex: 1 1 45%; display: flex; flex-direction: column; gap: 10px;">
      <input type="text" placeholder="Objet" name="objet" id="objet" required
             style="padding: 10px; border: 1.5px solid #3db3cc; border-radius: 5px; font-size: 16px; outline: none; transition: border-color 0.3s;">
      <input type="tel" placeholder="Téléphone" name="telephone" id="telephone" pattern="[0-9+ ]{6,15}"
             style="padding: 10px; border: 1.5px solid #3db3cc; border-radius: 5px; font-size: 16px; outline: none; transition: border-color 0.3s;">
    </div>

  <!-- Message -->
  <div class="flex" style="flex: 1 1 100%; display: flex; flex-wrap: wrap;">
    <textarea placeholder="Message" name="message" id="message" cols="30" rows="10" required style="flex: 1 1 60%; padding: 15px; border: 1.5px solid #3db3cc; border-radius: 5px; font-size: 16px; resize: vertical; outline: none; transition: border-color 0.3s;"></textarea>
  </div>

  <!-- Message de confirmation -->
  <div id="contact-message" style="text-align: center; color: green; width: 100%; margin-top: 10px;"></div>

  <!-- Bouton -->
  <div style="flex: 1 1 100%; text-align: center;">
    <input type="submit" value="Envoyer" class="btn">
  </div>
</form>

      <iframe class="map" 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5327.186051834745!2d-1.6364056999999999!3d48.118086!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x480edee61c343fdf%3A0x4fcdcb86b92f107d!2s%C3%89cole%20sup%C3%A9rieure%20d'ing%C3%A9nieurs%20de%20Rennes%20(ESIR)!5e0!3m2!1sfr!2sfr!4v1739791033675!5m2!1sfr!2sfr" 
              width="100%" height="100%" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
</section>
<!-- order section ends -->
<!-- footer section starts  -->
<section class="footer">

<div class="newsletter" style="background-color: #fff; padding: 30px 20px; border-radius: 10px; max-width: 600px; margin: 40px auto; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
  <h3 style="font-size: 24px; color: #333; margin-bottom: 20px;">Abonnez-vous à notre newsletter</h3>

  <form id="newsletter-form" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px;">
    <input type="email" name="email" placeholder="Entrez votre email" required
           style="flex: 1 1 300px; padding: 12px 16px; border: 1.5px solid #3db3cc; border-radius: 25px; font-size: 16px; outline: none;">
    
    <input type="submit" value="S'inscrire"
           style="padding: 12px 24px; border: none; border-radius: 25px; background-color: #3db3cc; color: white; font-size: 16px; cursor: pointer;">

    <!-- Zone pour le message -->
    <div id="newsletter-message" style="text-align: center; width: 100%; font-size: 14px;"></div>
  </form>
</div>


    <div class="box-container">
        <div class="box">
            <h3>Navigation</h3>
            <a href="index.php"><i class="fas fa-arrow-right"></i> Accueil</a>
            <a href="mission.php"><i class="fas fa-arrow-right"></i> Mission</a>
            <a href="avancement.php"><i class="fas fa-arrow-right"></i> Avancements</a>
            <a href="solutions.php"><i class="fas fa-arrow-right"></i> Solutions</a>
            <a href="contact.php"><i class="fas fa-arrow-right"></i> Contact</a>
        </div>

        <div class="box">
            <h3>Coordonnées</h3>
            <p><i class="fas fa-map-marker-alt"></i> ESIR, Rennes, France</p>
            <p><i class="fas fa-envelope"></i> contact@purewave.com</p>
        </div>

        <div class="box">
            <h3>Suivez-nous</h3>
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
        </div>
    </div>

    <div class="bottom">
        <div class="credit">PureWave &copy; 2025 | Tous droits réservés.</div>
    </div>
</section>
<!-- footer section ends -->

<script src="js/script.js"></script>
<script src="js/newsletter.js"></script>
<script src="js/contact.js"></script>
</body>
</html>