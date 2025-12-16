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

<?php include 'includes/header.php';?>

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
<!-- custom js file link  -->
<script src="js/script.js"></script>
<script src="js/newsletter.js"></script>
<script src="js/contact.js"></script>