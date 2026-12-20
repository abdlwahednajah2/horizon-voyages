<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';

$titrePage  = NOM_SITE . '  Accueil';
$pageActive = 'accueil';

// 3 offres à la une (les 3 premiers voyages)
$offres = obtenirVoyages($pdo, 'Toutes', '', 3);
// Cookie : dernier voyage consulté.
// La valeur du cookie n'est JAMAIS crue : on la valide, puis on relit le voyage dans la base.
$dernierVoyage = null;
$dernierId = lireDernierVoyage();
if ($dernierId !== null) {
    $dernierVoyage = trouverVoyage($pdo, $dernierId); // null si ce voyage n'existe plus
}

require 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <p class="salutation"><?= e(obtenirSalutation()) ?> et bienvenue !!</p>
        <h1>Partez à la découverte du monde</h1>
        <p class="hero-texte"><?= e(DESCRIPTION_SITE) ?></p>
        <a href="catalogue.php" class="btn">Voir tous nos séjours</a>
    </div>
</section>

<main class="container section">
    <?php if ($dernierVoyage !== null) { ?>
    <div class="reprise">
        <span> Vous avez consulté récemment : <strong><?= e($dernierVoyage['destination']) ?></strong></span>
        <a href="destination.php?id=<?= (int) $dernierVoyage['id'] ?>" class="btn btn-petit">Reprendre</a>
    </div>
<?php } ?>
    <h2 class="titre-section">Nos offres du moment <span>Vols + Hôtels</span></h2>
    <div class="grille">
        <?php foreach ($offres as $voyage) { echo afficherCarte($voyage); } ?>
    </div>
</main>

<?php require 'includes/footer.php'; ?>