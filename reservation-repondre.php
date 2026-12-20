<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';

exigerAdmin();

// 1. Valider l'id et charger la demande depuis la base
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$reservation = ($id !== false) ? trouverReservation($pdo, $id) : null;

if ($reservation === null) {
    definirMessage('erreur', "Demande introuvable.");
    header('Location: admin-reservations.php');
    exit;
}

// 2. Préremplir avec la réponse existante (s'il y en a une)
$reponse = $reservation['reponse_admin'] ?? '';
$erreur  = '';

// 3. Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();

    $reponse = trim($_POST['reponse'] ?? '');

    if (mb_strlen($reponse) < 5 || mb_strlen($reponse) > 1000) {
        $erreur = "La réponse doit contenir entre 5 et 1000 caractères.";
    } else {
        repondreReservation($pdo, $id, $reponse);
        definirMessage('succes', "Votre réponse à la demande n°$id a été enregistrée.");
        header('Location: admin-reservations.php');
        exit;
    }
}

$dejaRepondu = $reservation['statut'] === 'traitee';
$date        = (new DateTime($reservation['date_reservation']))->format('d/m/Y à H:i');

$titrePage  = 'Répondre à la demande n°' . $id . ' – ' . NOM_SITE;
$pageActive = 'reservations';
require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Demande n°<?= (int) $reservation['id'] ?></h1>
        <p><?= e($reservation['destination']) ?></p>
    </div>
</section>

<main class="container section">

    <!-- La demande du client -->
    <div class="detail-demande">
        <p><strong>Client :</strong> <?= e($reservation['nom']) ?> (<?= e($reservation['email']) ?>)</p>
        <p><strong>Envoyée le :</strong> <?= e($date) ?></p>
        <p><strong>Objet :</strong> <?= e(ucfirst($reservation['objet'])) ?></p>
        <p><strong>Message :</strong></p>
        <div class="message-client"><?= e($reservation['message'] ?? '') ?></div>
    </div>

    <!-- La réponse de l'admin -->
    <form method="post" class="formulaire" novalidate>
        <?= champCsrf() ?>

        <?php if ($erreur !== '') { ?>
            <div class="alerte alerte-erreur"><?= e($erreur) ?></div>
        <?php } ?>

        <label for="reponse">Votre réponse</label>
        <textarea id="reponse" name="reponse" rows="6" maxlength="1000"><?= e($reponse) ?></textarea>

        <button type="submit" class="btn">
            <?= $dejaRepondu ? 'Modifier la réponse' : 'Envoyer la réponse' ?>
        </button>
        <a href="admin-reservations.php" class="lien-annuler">Retour à la liste</a>
    </form>
</main>

<?php require 'includes/footer.php'; ?>