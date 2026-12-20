<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';

const MAX_ECHECS       = 5;   // tentatives autorisées
const BLOCAGE_SECONDES = 60;  // durée du blocage

// Déjà connecté : on redirige selon le rôle
if (utilisateurConnecte()) {
    header('Location: ' . (estAdmin() ? 'admin-voyages.php' : 'compte.php'));
    exit;
}

$email  = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();

    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $mdp   = (string) ($_POST['mot_de_passe'] ?? '');

    $restant = ($_SESSION['blocage_jusqua'] ?? 0) - time();

    if ($restant > 0) {
        // Bloqué : on ne teste même pas le mot de passe
        $erreur = "Trop de tentatives. Réessayez dans $restant seconde(s).";
    } else {
        $utilisateur = trouverUtilisateurParEmail($pdo, $email);

        // Un SEUL message d'erreur, que l'e-mail ou le mot de passe soit faux
        if ($utilisateur !== null && password_verify($mdp, $utilisateur['mot_de_passe'])) {
            unset($_SESSION['echecs_connexion'], $_SESSION['blocage_jusqua']);
            connecter($utilisateur); // regénère l'identifiant de session

            definirMessage('succes', "Bonjour {$utilisateur['nom']}, vous êtes connecté.");
            header('Location: ' . ($utilisateur['role'] === 'admin' ? 'admin-voyages.php' : 'compte.php'));
            exit;
        }

        // Échec : on compte, et on bloque au bout de MAX_ECHECS
        $_SESSION['echecs_connexion'] = ($_SESSION['echecs_connexion'] ?? 0) + 1;
        if ($_SESSION['echecs_connexion'] >= MAX_ECHECS) {
            $_SESSION['blocage_jusqua']   = time() + BLOCAGE_SECONDES;
            $_SESSION['echecs_connexion'] = 0;
        }
        $erreur = "E-mail ou mot de passe incorrect.";
    }
}

$titrePage  = 'Connexion – ' . NOM_SITE;
$pageActive = 'connexion';
require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Connexion</h1>
        <p>Accédez à votre compte et à vos demandes.</p>
    </div>
</section>

<main class="container section">
    <form method="post" class="formulaire formulaire-auth" novalidate>
        <?= champCsrf() ?>

        <?php if ($erreur !== '') { ?>
            <div class="alerte alerte-erreur"><?= e($erreur) ?></div>
        <?php } ?>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" maxlength="150" autocomplete="email"
               value="<?= e($email) ?>">

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password">

        <button type="submit" class="btn btn-block">Se connecter</button>

        <p class="auth-lien">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
    </form>
</main>

<?php require 'includes/footer.php'; ?>