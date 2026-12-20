<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';
require_once 'includes/pagination.php';

$titrePage  = 'Catalogue – ' . NOM_SITE;
$pageActive = 'catalogue';

// 1. Catégories (types de packs) depuis la base de données
$listeCategories = obtenirCategories($pdo);

// 2. Paramètres GET
$categorie = $_GET['categorie'] ?? 'Toutes';
$q         = trim($_GET['q'] ?? '');

// Si la catégorie est invalide, on repasse sur "Toutes"
if ($categorie !== 'Toutes' && !in_array($categorie, $listeCategories, true)) {
    $categorie = 'Toutes';
}

// 3. Pagination : 6 voyages par page
$parPage = 6;
$total   = compterVoyages($pdo, $categorie, $q);
$pagi    = calculerPagination($total, $parPage);

// 4. Résultats de la page courante (LIMIT / OFFSET)
$resultats = obtenirVoyages($pdo, $categorie, $q, $parPage, $pagi['offset']);

// 5. Paramètres à conserver dans les liens de pagination
$paramsUrl = [];
if ($categorie !== 'Toutes') { $paramsUrl['categorie'] = $categorie; }
if ($q !== '')               { $paramsUrl['q'] = $q; }

require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Notre catalogue</h1>

        <!-- Nombre total de résultats (toutes pages confondues) -->
        <p>
            <?= $total ?> résultat(s)
            <?php if ($q !== '') { ?>
                pour « <?= e($q) ?> »
            <?php } ?>
        </p>
    </div>
</section>

<main class="container section">

    <!-- Formulaire de recherche -->
    <div class="barre-recherche">
        <form method="get" action="catalogue.php" class="form-recherche">
            <!-- On garde la catégorie sélectionnée lors de la recherche -->
            <?php if ($categorie !== 'Toutes') { ?>
                <input type="hidden" name="categorie" value="<?= e($categorie) ?>">
            <?php } ?>

            <input type="text" name="q" class="champ-recherche"
                   placeholder="Rechercher un voyage..." value="<?= e($q) ?>">

            <?php if ($q !== '') { ?>
                <a class="btn-effacer"
                   href="catalogue.php<?= $categorie !== 'Toutes' ? '?categorie=' . urlencode($categorie) : '' ?>">Effacer</a>
            <?php } ?>

            <button type="submit" class="btn-recherche">Rechercher</button>
        </form>
    </div>

    <!-- Liens des catégories (Toutes + les autres) -->
    <div class="filtres">
        <a href="catalogue.php<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>"
           class="<?= $categorie === 'Toutes' ? 'actif' : '' ?>">Toutes</a>

        <?php foreach ($listeCategories as $cat) {
            // On conserve la recherche si elle existe
            $lien = 'catalogue.php?categorie=' . urlencode($cat);
            if ($q !== '') {
                $lien .= '&q=' . urlencode($q);
            }
        ?>
            <a href="<?= e($lien) ?>" class="<?= $categorie === $cat ? 'actif' : '' ?>">
                <?= e($cat) ?>
            </a>
        <?php } ?>
    </div>

    <!-- Grille des résultats -->
    <div class="grille">
        <?php if (empty($resultats)) { ?>
            <p>Aucun voyage ne correspond à votre recherche.</p>
        <?php } else { ?>
            <?php foreach ($resultats as $voyage) {
                echo afficherCarte($voyage);
            } ?>
        <?php } ?>
    </div>

    <!-- Liens de pagination -->
    <?= afficherPagination($pagi['page'], $pagi['totalPages'], $paramsUrl) ?>

</main>

<?php require 'includes/footer.php'; ?>