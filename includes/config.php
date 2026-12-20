<?php
// config.php : constantes et réglages globaux du site

date_default_timezone_set("Africa/Casablanca");

define("NOM_SITE", "Horizon Voyages");
define("DESCRIPTION_SITE", "Votre agence experte pour l'organisation de vos vacances : vols, hôtels, voitures et séjours sur-mesure.");
define("DEVISE", "MAD");
define("EMAIL_CONTACT", "contact@horizonvoyages.ma");
define("TELEPHONE", "+212 5 22 00 00 00");
define("ADRESSE", "Casablanca, Maroc");
require_once __DIR__ . '/session.php';

// ---------- Gestion des erreurs ----------
// Aucun détail technique n'est affiché aux visiteurs
ini_set('display_errors', '0');

// Toute exception non attrapée affiche un message générique
set_exception_handler(function (Throwable $e) {
    http_response_code(500);
    echo '<h1>Erreur</h1><p>Une erreur est survenue. Veuillez réessayer plus tard.</p>';
    exit;
});
// Menu réservé aux administrateurs
$menuAdmin = [
    ['fichier' => 'admin-voyages.php',      'page' => 'admin',        'libelle' => 'Gestion'],
    ['fichier' => 'admin-reservations.php', 'page' => 'reservations', 'libelle' => 'Réservations'],
];

// Session : doit rester la DERNIÈRE ligne du fichier
require_once __DIR__ . '/session.php';
