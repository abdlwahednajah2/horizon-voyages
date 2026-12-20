<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';
require_once 'includes/validation.php';
exigerAdmin();

// 1. Valider l'id et charger le voyage depuis la base
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$voyage = ($id !== false) ? trouverVoyage($pdo, $id) : null;

if ($voyage === null) {
    definirMessage('erreur', "Voyage introuvable.");
    header('Location: admin-voyages.php');
    exit;
}

// 2. Préremplir le formulaire avec les données de la base
$valeurs = $voyage;
$valeurs['image'] = $voyage['image'] ?? ''; // NULL en base → champ vide
$erreurs = [];

// 3. Si le formulaire est envoyé : lire, valider, enregistrer
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = lireFormulaireVoyage();
    $erreurs = validerVoyage($valeurs);

    if (empty($erreurs)) {
        $lignes = modifierVoyage($pdo, $id, $valeurs);

        if ($lignes === 1) {
            definirMessage('succes', "Le voyage « {$valeurs['destination']} » a été modifié.");
        } else {
            // rowCount() = 0 : aucune valeur n'a changé
            definirMessage('erreur', "Aucune modification n'a été détectée.");
        }
        header('Location: admin-voyages.php');
        exit;
    }
    // sinon : on réaffiche le formulaire avec les erreurs et les valeurs saisies
}

$titrePage  = 'Modifier un voyage – ' . NOM_SITE;
$pageActive = 'admin';
require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Modifier : <?= e($voyage['destination']) ?></h1>
    </div>
</section>

<main class="container section">
    <?php
    $libelleBouton = 'Enregistrer les modifications';
    require 'includes/formulaire-voyage.php';
    ?>
</main>

<?php require 'includes/footer.php'; ?>