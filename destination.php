<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';

// 1. Récupération et validation de l'identifiant
$id_brut = $_GET['id'] ?? null;

// FILTER_VALIDATE_INT vérifie que c'est un entier, avec une valeur minimum de 1
$id = filter_var($id_brut, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);

// 2. Recherche du voyage dans la base de données
$voyage = null;
if ($id !== false) {
    $voyage = trouverVoyage($pdo, $id);
}

// 3. Gestion de l'erreur (ID invalide OU voyage introuvable)
if ($id === false || $voyage === null) {
    // On envoie le code HTTP 404
    http_response_code(404);

    $titrePage = 'Voyage introuvable – ' . NOM_SITE;
    memoriserDernierVoyage((int) $voyage['id']); //  mémorise ce voyage dans un cookie

    require 'includes/header.php';
    ?>

    <main class="container section" style="text-align: center; padding: 5rem 0;">
        <h1 style="color: var(--sun); font-size: 4rem; margin-bottom: 1rem;">404</h1>
        <h2>Voyage introuvable</h2>
        <p style="margin: 1.5rem 0;">L'identifiant demandé est invalide ou n'existe pas dans notre catalogue.</p>
        <a href="catalogue.php" class="btn">Retour au catalogue</a>
    </main>

    <?php
    require 'includes/footer.php';
    exit; // On arrête le script ici pour ne pas afficher la suite
}

// 4. Préparation des données (si tout est valide)
$titrePage  = $voyage['destination'] . ' – ' . NOM_SITE;
$pageActive = 'catalogue';
$duree      = (int) $voyage['duree_jours'];
$image      = !empty($voyage['image']) ? $voyage['image'] : 'images/default.jpg';

require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1><?= e($voyage['destination']) ?></h1>
        <p>Pack <?= e($voyage['pack']) ?></p>
    </div>
</section>

<main class="container section">
    <!-- On utilise une grille pour séparer l'image et le texte -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; background: var(--white); padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">

        <!-- Image (affiche default.jpg si l'image n'existe pas encore) -->
        <div class="carte-image" style="height: 400px; border-radius: 10px;">
            <img src="<?= e($image) ?>"
                 alt="<?= e($voyage['destination']) ?>"
                 style="width: 100%; height: 100%; object-fit: cover;"
                 onerror="this.onerror=null;this.src='images/default.jpg'">
        </div>

        <!-- Détails -->
        <div>
            <h2 style="color: var(--ocean-dark); margin-bottom: 1rem;">À propos de ce séjour</h2>
            <p style="margin-bottom: 1.5rem; font-size: 1.1rem; line-height: 1.8;">
                <?= e($voyage['description']) ?>
            </p>

            <ul style="list-style: none; padding: 0; margin-bottom: 2rem; line-height: 2.2; font-size: 1.1rem;">
                <li>🕒 <strong>Durée :</strong> <?= $duree ?> jours</li>
                <li>🏷️ <strong>Type de pack :</strong> <?= e($voyage['pack']) ?></li>
                <li>💰 <strong>Prix :</strong> <?= afficherDetailsPrix($voyage['prix'], $duree) ?></li>
            </ul>

            <!-- Boutons d'action -->
            <a href="contact.php?destination=<?= urlencode($voyage['destination']) ?>" class="btn btn-block">Réserver ce voyage</a>

            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="catalogue.php" style="color: var(--muted); text-decoration: underline;">← Retour au catalogue</a>
            </div>
        </div>
    </div>
</main>

<?php require 'includes/footer.php'; ?>