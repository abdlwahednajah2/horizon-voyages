<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';

exigerConnexion(); // formulaire réservé aux utilisateurs connectés

// Fonction pour récupérer un champ POST de façon sécurisée
function champ(string $nom): string {
    return isset($_POST[$nom]) && is_string($_POST[$nom]) ? trim($_POST[$nom]) : '';
}

// Le nom et l'e-mail viennent du COMPTE, pas du formulaire
$moi = trouverUtilisateurParId($pdo, $_SESSION['utilisateur']['id']);
if ($moi === null) {
    deconnecter();
    definirMessage('erreur', "Votre compte n'existe plus.");
    header('Location: connexion.php');
    exit;
}

$titrePage  = 'Contact – ' . NOM_SITE;
$pageActive = 'contact';

$voyages  = obtenirDestinations($pdo);
$erreurs  = [];
$voyageId = $objet = $message = '';
$consentement = false;

// Présélection : ?destination=Bali, Indonésie (vient du bouton « Réserver »)
$destinationUrl = trim($_GET['destination'] ?? '');
foreach ($voyages as $v) {
    if ($v['destination'] === $destinationUrl) {
        $voyageId = (string) $v['id'];
        break;
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf(); // toujours en premier dans un traitement POST

    $voyageId     = champ('voyage_id');
    $objet        = champ('objet');
    $message      = champ('message');
    $consentement = isset($_POST['consentement']);

    // -- Validation --
    $idValide = filter_var($voyageId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($idValide === false || trouverVoyage($pdo, $idValide) === null) {
        $erreurs['voyage_id'] = "Veuillez choisir une destination valide.";
    }

    $objetsValides = ['question', 'commande', 'autre'];
    if (!in_array($objet, $objetsValides, true)) {
        $erreurs['objet'] = "L'objet choisi n'est pas valide.";
    }

    if (mb_strlen($message) < 10 || mb_strlen($message) > 1000) {
        $erreurs['message'] = "Le message doit contenir entre 10 et 1000 caractères.";
    }

    if (!$consentement) {
        $erreurs['consentement'] = "Vous devez accepter l'utilisation de vos données.";
    }

    // -- Succès : INSERT puis redirection PRG (Post/Redirect/Get) --
    if (empty($erreurs)) {
        $numero = ajouterReservation(
            $pdo,
            (int) $moi['id'],
            $idValide,
            $moi['nom'],
            $moi['email'],
            $objet,
            $message
        );

        definirMessage('succes', "Merci ! Votre demande n°$numero a bien été enregistrée. Notre réponse apparaîtra dans votre espace « Mon compte ».");
        header('Location: contact.php');
        exit;
    }
}

require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Contactez-nous</h1>
        <p>Un conseiller vous répond sous 24 h.</p>
    </div>
</section>

<main class="container section contact-grille">
    <form method="post" class="formulaire" autocomplete="off" novalidate>
        <?= champCsrf() ?>

        <!-- Résumé des erreurs -->
        <?php if (count($erreurs) > 0) { ?>
            <div class="alerte alerte-erreur">
                <p style="margin-top: 0;"><strong>Le formulaire contient <?= count($erreurs) ?> erreur<?= count($erreurs) > 1 ? 's' : '' ?> :</strong></p>
                <ul style="margin-bottom: 0;">
                    <?php foreach ($erreurs as $messageErreur) { ?>
                        <li><?= e($messageErreur) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <!-- Expéditeur : pris du compte, non modifiable -->
        <div class="expediteur">
            Vous écrivez en tant que <strong><?= e($moi['nom']) ?></strong> (<?= e($moi['email']) ?>)
        </div>

        <!-- Champ Destination (rempli depuis la base de données) -->
        <label for="voyage_id">Destination</label>
        <select id="voyage_id" name="voyage_id">
            <option value="">-- Choisir une destination --</option>
            <?php foreach ($voyages as $v) { ?>
                <option value="<?= (int) $v['id'] ?>"
                    <?= (string) $v['id'] === (string) $voyageId ? 'selected' : '' ?>>
                    <?= e($v['destination']) ?>
                </option>
            <?php } ?>
        </select>
        <?php if (isset($erreurs['voyage_id'])) { ?>
            <p class="erreur-champ"><?= e($erreurs['voyage_id']) ?></p>
        <?php } ?>

        <!-- Champ Objet -->
        <label for="objet">Objet</label>
        <select id="objet" name="objet">
            <option value="question" <?= $objet === 'question' ? 'selected' : '' ?>>Question</option>
            <option value="commande" <?= $objet === 'commande' ? 'selected' : '' ?>>Commande</option>
            <option value="autre"    <?= $objet === 'autre'    ? 'selected' : '' ?>>Autre</option>
        </select>
        <?php if (isset($erreurs['objet'])) { ?>
            <p class="erreur-champ"><?= e($erreurs['objet']) ?></p>
        <?php } ?>

        <!-- Champ Message -->
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5"><?= e($message) ?></textarea>
        <?php if (isset($erreurs['message'])) { ?>
            <p class="erreur-champ"><?= e($erreurs['message']) ?></p>
        <?php } ?>

        <!-- Champ Consentement -->
        <div style="margin: 15px 0;">
            <label style="display: flex; align-items: center; gap: 10px; font-weight: normal; cursor: pointer;">
                <input type="checkbox" name="consentement" value="1" <?= $consentement ? 'checked' : '' ?>>
                J'accepte que mes données soient utilisées pour me répondre
            </label>
            <?php if (isset($erreurs['consentement'])) { ?>
                <p class="erreur-champ"><?= e($erreurs['consentement']) ?></p>
            <?php } ?>
        </div>

        <button type="submit" class="btn btn-block">Envoyer la demande</button>
    </form>

    <aside class="infos-contact">
        <h3>Nos coordonnées</h3>
        <p>📍 <?= e(ADRESSE) ?></p>
        <p>📞 <?= e(TELEPHONE) ?></p>
        <p>✉ <?= e(EMAIL_CONTACT) ?></p>
        <p>🕒 Lun – Sam : 9h – 19h</p>
    </aside>
</main>

<?php require 'includes/footer.php'; ?>