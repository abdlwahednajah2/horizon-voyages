<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';
require_once 'includes/validation.php';

// Déjà connecté : inutile de s'inscrire
if (utilisateurConnecte()) {
    header('Location: compte.php');
    exit;
}

$valeurs = ['nom' => '', 'email' => ''];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf(); // toujours en premier dans un traitement POST

    $donnees = lireFormulaireInscription();
    // On réaffiche le nom et l'email saisis, JAMAIS les mots de passe
    $valeurs = ['nom' => $donnees['nom'], 'email' => $donnees['email']];
    $erreurs = validerInscription($pdo, $donnees);

    if (empty($erreurs)) {
        try {
            $id = creerUtilisateur($pdo, $donnees['nom'], $donnees['email'], $donnees['mot_de_passe']);

            // L'utilisateur est connecté tout de suite après l'inscription
            connecter(trouverUtilisateurParId($pdo, $id));

            definirMessage('succes', "Bienvenue {$donnees['nom']} ! Votre compte a été créé.");
            header('Location: compte.php');
            exit;
        } catch (PDOException $e) {
            // 23000 = contrainte UNIQUE : l'e-mail a été pris entre la vérification et l'INSERT
            if ($e->getCode() === '23000') {
                $erreurs['email'] = "Un compte existe déjà avec cette adresse e-mail.";
            } else {
                $erreurs['general'] = "Une erreur est survenue. Veuillez réessayer.";
            }
        }
    }
}

$titrePage  = 'Inscription – ' . NOM_SITE;
$pageActive = 'inscription';
require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Créer un compte</h1>
        <p>Inscrivez-vous pour envoyer vos demandes et suivre nos réponses.</p>
    </div>
</section>

<main class="container section">
    <form method="post" class="formulaire formulaire-auth" novalidate>
        <?= champCsrf() ?>

        <?php if (isset($erreurs['general'])) { ?>
            <div class="alerte alerte-erreur"><?= e($erreurs['general']) ?></div>
        <?php } ?>

        <label for="nom">Nom complet</label>
        <input type="text" id="nom" name="nom" maxlength="50" autocomplete="name"
               value="<?= e($valeurs['nom']) ?>">
        <?php if (isset($erreurs['nom'])) { ?>
            <p class="erreur-champ"><?= e($erreurs['nom']) ?></p>
        <?php } ?>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" maxlength="150" autocomplete="email"
               value="<?= e($valeurs['email']) ?>">
        <?php if (isset($erreurs['email'])) { ?>
            <p class="erreur-champ"><?= e($erreurs['email']) ?></p>
        <?php } ?>

        <label for="mot_de_passe">Mot de passe (8 caractères min., une lettre et un chiffre)</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="new-password">
        <?php if (isset($erreurs['mot_de_passe'])) { ?>
            <p class="erreur-champ"><?= e($erreurs['mot_de_passe']) ?></p>
        <?php } ?>

        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" autocomplete="new-password">
        <?php if (isset($erreurs['confirmation'])) { ?>
            <p class="erreur-champ"><?= e($erreurs['confirmation']) ?></p>
        <?php } ?>

        <button type="submit" class="btn btn-block">Créer mon compte</button>

        <p class="auth-lien">Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
    </form>
</main>

<?php require 'includes/footer.php'; ?>