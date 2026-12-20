<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';

// POST uniquement : un simple lien (ou une image piégée) ne peut pas te déconnecter
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

verifierCsrf();
deconnecter(); // vide $_SESSION, supprime le cookie, détruit la session

// La session est détruite : definirMessage() en démarre une nouvelle pour le message
definirMessage('succes', "Vous avez été déconnecté.");
header('Location: index.php');
exit;