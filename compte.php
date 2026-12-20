<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';

exigerConnexion(); // page réservée aux utilisateurs connectés

// On relit l'utilisateur dans la base (sans le hash du mot de passe)
$utilisateur = trouverUtilisateurParId($pdo, $_SESSION['utilisateur']['id']);

//  le compte a été supprimé pendant que la session était encore ouverte
if ($utilisateur === null) {
    deconnecter();
    definirMessage('erreur', "Votre compte n'existe plus.");
    header('Location: connexion.php');
    exit;
}

$dateInscription = (new DateTime($utilisateur['date_inscription']))->format('d/m/Y');
$libelleRole     = $utilisateur['role'] === 'admin' ? 'Administrateur' : 'Membre';

// Les demandes de CET utilisateur, avec la réponse de l'admin
$demandes = obtenirReservationsUtilisateur($pdo, (int) $utilisateur['id']);

$titrePage  = 'Mon compte – ' . NOM_SITE;
$pageActive = 'compte';
require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Mon compte</h1>
        <p>Vos informations et vos demandes.</p>
    </div>
</section>

<main class="container section">
    <div class="carte-compte">
        <dl>
            <dt>Nom</dt>
            <dd><?= e($utilisateur['nom']) ?></dd>

            <dt>E-mail</dt>
            <dd><?= e($utilisateur['email']) ?></dd>

            <dt>Rôle</dt>
            <dd><span class="badge-role badge-role-<?= e($utilisateur['role']) ?>"><?= e($libelleRole) ?></span></dd>

            <dt>Inscrit le</dt>
            <dd><?= e($dateInscription) ?></dd>
        </dl>

        <?php if (estAdmin()) { ?>
            <a href="admin-voyages.php" class="btn">Gérer les voyages</a>
        <?php } else { ?>
            <a href="catalogue.php" class="btn">Découvrir nos voyages</a>
        <?php } ?>
    </div>

    <!-- Mes demandes + réponses de l'administrateur -->
    <section class="mes-demandes">
        <h2 class="titre-section">Mes demandes <span>Suivi et réponses</span></h2>

        <?php if (empty($demandes)) { ?>
            <p>Vous n'avez envoyé aucune demande pour le moment.
               <a href="contact.php" style="text-decoration: underline;">Envoyer une demande</a></p>
        <?php } else { foreach ($demandes as $d) {
            $traitee = $d['statut'] === 'traitee';
            $dateDemande = (new DateTime($d['date_reservation']))->format('d/m/Y à H:i');
            $dateReponse = !empty($d['date_reponse'])
                ? (new DateTime($d['date_reponse']))->format('d/m/Y à H:i')
                : '';
        ?>
            <article class="demande-carte">
                <header>
                    <div>
                        <h3>Demande n°<?= (int) $d['id'] ?> : <?= e($d['destination']) ?></h3>
                        <small><?= e($dateDemande) ?> · <?= e(ucfirst($d['objet'])) ?></small>
                    </div>
                    <span class="statut <?= $traitee ? 'statut-traitee' : 'statut-attente' ?>">
                        <?= $traitee ? 'Répondue' : 'En attente' ?>
                    </span>
                </header>

                <p class="message-client"><?= e($d['message'] ?? '') ?></p>

                <?php if ($traitee) { ?>
                    <div class="reponse-admin">
                        <strong>Réponse de l'agence<?= $dateReponse !== '' ? ' (' . e($dateReponse) . ')' : '' ?> :</strong>
                        <p><?= e($d['reponse_admin']) ?></p>
                    </div>
                <?php } else { ?>
                    <p class="attente-reponse">⏳ Notre équipe vous répondra très bientôt.</p>
                <?php } ?>
            </article>
        <?php } } ?>
    </section>
</main>

<?php require 'includes/footer.php'; ?>