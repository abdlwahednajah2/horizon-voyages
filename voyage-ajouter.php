<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';
require_once 'includes/validation.php';
exigerAdmin();

// Valeurs par défaut du formulaire vide
$valeurs = [
    'destination' => '',
    'pack'        => 'Standard',
    'prix'        => '',
    'duree_jours' => '',
    'description' => '',
    'image'       => '',
];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = lireFormulaireVoyage();
    $erreurs = validerVoyage($valeurs);

    if (empty($erreurs)) {
        $nouvelId = ajouterVoyage($pdo, $valeurs);
        definirMessage('succes', "Le voyage « {$valeurs['destination']} » a été ajouté (n°$nouvelId).");
        header('Location: admin-voyages.php');
        exit;
    }
    // sinon : on réaffiche le formulaire avec les erreurs et les valeurs saisies
}

$titrePage  = 'Ajouter un voyage – ' . NOM_SITE;
$pageActive = 'admin';
require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Ajouter un voyage</h1>
    </div>
</section>

<main class="container section">
    <?php
    $libelleBouton = 'Ajouter le voyage';
    require 'includes/formulaire-voyage.php';
    ?>
</main>

<?php require 'includes/footer.php'; ?>