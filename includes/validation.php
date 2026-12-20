<?php
// includes/validation.php : lire et valider le formulaire d'un voyage


const PACKS_VALIDES = ['Basic', 'Standard', 'Premium', 'Extra'];


function lireFormulaireVoyage(): array {
    return [
        'destination' => trim($_POST['destination'] ?? ''),
        'pack'        => trim($_POST['pack'] ?? ''),
        'prix'        => trim($_POST['prix'] ?? ''),
        'duree_jours' => trim($_POST['duree_jours'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'image'       => trim($_POST['image'] ?? ''),
    ];
}

// Retourne la liste des erreurs (tableau vide = tout est valide)
function validerVoyage(array $d): array {
    $erreurs = [];

    if ($d['destination'] === '') {
        $erreurs[] = "La destination est obligatoire.";
    } elseif (mb_strlen($d['destination']) > 100) {
        $erreurs[] = "La destination ne doit pas dépasser 100 caractères.";
    }

    if (!in_array($d['pack'], PACKS_VALIDES, true)) {
        $erreurs[] = "Le type de pack est invalide.";
    }

    if (filter_var($d['prix'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $erreurs[] = "Le prix doit être un nombre entier positif.";
    }

    if (filter_var($d['duree_jours'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 365]]) === false) {
        $erreurs[] = "La durée doit être un nombre de jours entre 1 et 365.";
    }

    if ($d['description'] === '') {
        $erreurs[] = "La description est obligatoire.";
    } elseif (mb_strlen($d['description']) > 500) {
        $erreurs[] = "La description ne doit pas dépasser 500 caractères.";
    }

    // Image facultative, mais si elle est remplie : images/nom.jpg|png|webp
    if ($d['image'] !== '' && !preg_match('#^images/[\w\-]+\.(jpg|jpeg|png|webp)$#i', $d['image'])) {
        $erreurs[] = "L'image doit ressembler à images/paris.jpg (jpg, png ou webp).";
    }

    return $erreurs;
}
//  Formulaire de réservation / contact 

function lireFormulaireReservation(): array {
    return [
        'voyage_id' => trim($_POST['voyage_id'] ?? ''),
        'nom'       => trim($_POST['nom'] ?? ''),
        'email'     => trim($_POST['email'] ?? ''),
        'message'   => trim($_POST['message'] ?? ''),
    ];
}

// Retourne les erreurs PAR CHAMP :
// (tableau vide = tout est valide)
function validerReservation(PDO $pdo, array $d): array {
    $erreurs = [];

    $voyageId = filter_var($d['voyage_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($voyageId === false || trouverVoyage($pdo, $voyageId) === null) {
        $erreurs['voyage_id'] = "Veuillez choisir une destination valide.";
    }

    if ($d['nom'] === '') {
        $erreurs['nom'] = "Le nom est obligatoire.";
    } elseif (mb_strlen($d['nom']) > 100) {
        $erreurs['nom'] = "Le nom ne doit pas dépasser 100 caractères.";
    }

    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Veuillez saisir une adresse email valide.";
    } elseif (mb_strlen($d['email']) > 150) {
        $erreurs['email'] = "L'email ne doit pas dépasser 150 caractères.";
    }

    if (mb_strlen($d['message']) > 1000) {
        $erreurs['message'] = "Le message ne doit pas dépasser 1000 caractères.";
    }

    return $erreurs;
}
// ---------- Inscription ----------

// Lit le formulaire d'inscription.
// Attention : on ne fait PAS trim() sur les mots de passe (les espaces peuvent en faire partie).
function lireFormulaireInscription(): array {
    return [
        'nom'          => trim($_POST['nom'] ?? ''),
        'email'        => mb_strtolower(trim($_POST['email'] ?? '')),
        'mot_de_passe' => (string) ($_POST['mot_de_passe'] ?? ''),
        'confirmation' => (string) ($_POST['confirmation'] ?? ''),
    ];
}

// Retourne les erreurs PAR CHAMP (tableau vide = tout est valide)
function validerInscription(PDO $pdo, array $d): array {
    $erreurs = [];

    if (mb_strlen($d['nom']) < 2 || mb_strlen($d['nom']) > 50) {
        $erreurs['nom'] = "Le nom doit contenir entre 2 et 50 caractères.";
    }

    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 150) {
        $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
    } elseif (trouverUtilisateurParEmail($pdo, $d['email']) !== null) {
        $erreurs['email'] = "Un compte existe déjà avec cette adresse e-mail.";
    }

    $mdp = $d['mot_de_passe'];
    if (strlen($mdp) < 8) {
        $erreurs['mot_de_passe'] = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif (strlen($mdp) > 72) {
        $erreurs['mot_de_passe'] = "Le mot de passe ne doit pas dépasser 72 caractères.";
    } elseif (!preg_match('/[A-Za-z]/', $mdp) || !preg_match('/\d/', $mdp)) {
        $erreurs['mot_de_passe'] = "Le mot de passe doit contenir au moins une lettre et un chiffre.";
    }

    if (!isset($erreurs['mot_de_passe']) && $d['confirmation'] !== $mdp) {
        $erreurs['confirmation'] = "Les deux mots de passe ne correspondent pas.";
    }

    return $erreurs;
}