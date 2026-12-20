<?php
// header.php : <head> et barre de navigation
// Avant de l'inclure, définissez $titrePage et $pageActive dans la page.
$titrePage  = $titrePage  ?? NOM_SITE;
$pageActive = $pageActive ?? '';

// Numéro de version du CSS = date de dernière modification du fichier.
$versionCss = @filemtime(__DIR__ . '/../css/style.css') ?: 1;

// Message flash éventuel (les pages qui l'ont déjà lu avant header.php ne le verront plus ici)
$flashHeader = recupererMessage();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e(DESCRIPTION_SITE) ?>">
    <title><?= e($titrePage) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= $versionCss ?>">
</head>
<body>

<header class="site-header">
    <div class="container nav">
        <a href="index.php" class="logo">✈ <?= e(NOM_SITE) ?></a>

        <nav>
            <a href="index.php"     class="<?= $pageActive === 'accueil'   ? 'actif' : '' ?>">Accueil</a>
            <a href="catalogue.php" class="<?= $pageActive === 'catalogue' ? 'actif' : '' ?>">Catalogue</a>
            <a href="apropos.php"   class="<?= $pageActive === 'apropos'   ? 'actif' : '' ?>">À propos</a>
            <a href="contact.php"   class="<?= $pageActive === 'contact'   ? 'actif' : '' ?>">Contact</a>
        </nav>

        <div class="nav-compte">
            <?php if (utilisateurConnecte()) {
                // Seulement le premier mot du nom complet
                $prenom = explode(' ', trim($_SESSION['utilisateur']['nom']))[0];
            ?>
                <a href="compte.php" title="Mon compte"
                   class="lien-compte <?= $pageActive === 'compte' ? 'actif' : '' ?>">👤 <?= e($prenom) ?></a>

                <!-- Déconnexion : formulaire POST + jeton CSRF, jamais un simple lien -->
                <form method="post" action="deconnexion.php">
                    <?= champCsrf() ?>
                    <button type="submit" class="btn-deconnexion">Déconnexion</button>
                </form>
            <?php } else { ?>
                <a href="connexion.php" class="lien-compte <?= $pageActive === 'connexion' ? 'actif' : '' ?>">Connexion</a>
                <a href="inscription.php" class="btn btn-petit">Inscription</a>
            <?php } ?>
        </div>
    </div>

    <?php if (estAdmin()) { ?>
        <div class="admin-bar">
            <div class="container">
                <span class="admin-bar-titre">Espace admin</span>
                <?php foreach ($menuAdmin as $lien) { ?>
                    <a href="<?= e($lien['fichier']) ?>"
                       class="<?= $pageActive === $lien['page'] ? 'actif' : '' ?>"><?= e($lien['libelle']) ?></a>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</header>
<?php if ($flashHeader !== null) { ?>
    <div class="container flash-global">
        <?= afficherMessage($flashHeader) ?>
    </div>
<?php } ?>