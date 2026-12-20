<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';

exigerAdmin(); // 1. seul un administrateur connecté peut supprimer

// 2. Uniquement en POST : un lien ?id=3 tapé dans le navigateur ne supprime rien
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin-voyages.php');
    exit;
}

verifierCsrf(); // 3. le jeton doit correspondre à celui de la session

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    definirMessage('erreur', "Identifiant invalide.");
} else {
    try {
        if (supprimerVoyage($pdo, $id) === 1) {
            definirMessage('succes', "Le voyage a été supprimé.");
        } else {
            definirMessage('erreur', "Voyage introuvable : rien n'a été supprimé.");
        }
    } catch (PDOException $e) {
        // 23000 = contrainte de clé étrangère (des réservations utilisent ce voyage)
        if ($e->getCode() === '23000') {
            definirMessage('erreur', "Impossible de supprimer : ce voyage a des réservations.");
        } else {
            definirMessage('erreur', "Erreur lors de la suppression.");
        }
    }
}

header('Location: admin-voyages.php');
exit;