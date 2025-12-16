<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// URL du webhook Make
$webhook_url = 'https://hook.eu2.make.com/1qcxzrx89cha8u5drmgvxdl8mqkjuiy1'; // lien make

// Récupération des données
$data = [
    'prenom' => $_POST['prenom'],
    'societe' => $_POST['societe'],
    'code_postal' => $_POST['code_postal'],
    'email' => $_POST['email'],
    'telephone' => $_POST['telephone'],
    'secteur_activite' => $_POST['secteur_activite'],
    'defis' => isset($_POST['defis']) ? implode(', ', $_POST['defis']) : '',
    'site_web' => $_POST['site_web'],
    'facebook' => $_POST['facebook'],
    'instagram' => $_POST['instagram'],
    'tiktok' => $_POST['tiktok'],
    'linkedin' => $_POST['linkedin']
];

// Envoi via CURL
$ch = curl_init($webhook_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
curl_close($ch);

// Redirection ou message de confirmation
echo "Merci, votre demande a été envoyée avec succès.";
