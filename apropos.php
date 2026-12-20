<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';

$titrePage  = 'À propos – ' . NOM_SITE;
$pageActive = 'apropos';


$chiffres = [
    ["valeur" => "10+",    "libelle" => "Années d'expérience"],
    ["valeur" => "5 000+", "libelle" => "Voyageurs satisfaits"],
    ["valeur" => "40",     "libelle" => "Destinations"],
    ["valeur" => "24/7",   "libelle" => "Assistance"],
];

$valeurs = [
    ["icone" => "🧭", "titre" => "Sur-mesure",   "texte" => "Chaque voyage est conçu selon vos envies, votre budget et votre rythme."],
    ["icone" => "🤝", "titre" => "Confiance",    "texte" => "Des prix transparents, sans frais cachés, et un conseiller dédié du début à la fin."],
    ["icone" => "🌍", "titre" => "Authenticité", "texte" => "Nous privilégions les hébergements et expériences qui respectent les populations locales."],
];

// "photo" = nom du fichier dans le dossier images/
$equipe = [
    ["nom" => "Sara Alaoui",    "role" => "Directrice & fondatrice", "photo" => "sara.jpg",    "emoji" => "👩‍💼"],
    ["nom" => "Youssef Benali", "role" => "Conseiller voyages",      "photo" => "youssef.jpg", "emoji" => "🧑‍💻"],
    ["nom" => "Nadia Idrissi",  "role" => "Responsable clientèle",   "photo" => "nadia.jpg",   "emoji" => "👩‍🎤"],
];

require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>À propos de nous</h1>
        <p>Des voyages pensés avec passion, depuis Casablanca.</p>
    </div>
</section>

<main>
    <!-- Histoire -->
    <section class="container section apropos-intro">
        <div class="apropos-image">
            <img src="images/agences.png" alt="Notre agence">
        </div>
        <div>
            <h2 class="titre-section">Notre histoire <span>Qui sommes-nous ?</span></h2>
            <p><?= e(NOM_SITE) ?> est une agence de voyages marocaine spécialisée dans l'organisation de séjours complets : vols, hôtels, location de voitures et circuits sur-mesure.</p>
            <p>Notre mission est simple : vous faire gagner du temps et vous faire vivre des vacances inoubliables, sans stress et au meilleur prix.</p>
            <a href="contact.php" class="btn">Parlons de votre voyage</a>
        </div>
    </section>

    <!-- Chiffres -->
    <section class="bandeau-chiffres">
        <div class="container stats">
            <?php foreach ($chiffres as $c) { ?>
                <div class="stat">
                    <strong><?= e($c['valeur']) ?></strong>
                    <span><?= e($c['libelle']) ?></span>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- Valeurs -->
    <section class="container section">
        <h2 class="titre-section">Nos valeurs <span>Ce qui nous guide</span></h2>
        <div class="grille">
            <?php foreach ($valeurs as $v) { ?>
                <div class="valeur">
                    <div class="valeur-icone"><?= $v['icone'] ?></div>
                    <h3><?= e($v['titre']) ?></h3>
                    <p><?= e($v['texte']) ?></p>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- Équipe -->
    <section class="container section">
        <h2 class="titre-section">Notre équipe <span>Des experts à votre écoute</span></h2>
        <div class="grille">
            <?php foreach ($equipe as $m) { ?>
                <div class="membre">
                    <div class="membre-photo">
                        <img src="images/<?= e($m['photo']) ?>" alt="<?= e($m['nom']) ?>">
                    </div>
                    <h3><?= e($m['nom']) ?></h3>
                    <p><?= e($m['role']) ?></p>
                </div>
            <?php } ?>
        </div>
    </section>
</main>

<?php require 'includes/footer.php'; ?>