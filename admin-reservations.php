<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';
require_once 'includes/pagination.php';

exigerAdmin(); // réservé aux administrateurs

$flash = recupererMessage(); // avant header.php

$parPage      = 8;
$total        = compterReservations($pdo);
$enAttente    = compterReservationsEnAttente($pdo);
$pagi         = calculerPagination($total, $parPage);
$reservations = obtenirReservations($pdo, $parPage, $pagi['offset']);

$titrePage  = 'Réservations – ' . NOM_SITE;
$pageActive = 'reservations';
require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Demandes de réservation</h1>
        <p><?= $total ?> demande(s) au total, dont <?= $enAttente ?> en attente</p>
    </div>
</section>

<main class="container section">
    <?= afficherMessage($flash) ?>

    <div class="tableau-conteneur">
        <table class="tableau-admin">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Destination</th>
                    <th>Objet</th>
                    <th>Message</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($reservations)) { ?>
                <tr><td colspan="8">Aucune demande pour le moment.</td></tr>
            <?php } else { foreach ($reservations as $r) {
                $traitee = $r['statut'] === 'traitee';
                $date    = (new DateTime($r['date_reservation']))->format('d/m/Y H:i');
            ?>
                <tr>
                    <td><?= (int) $r['id'] ?></td>
                    <td><?= e($date) ?></td>
                    <td>
                        <?= e($r['nom']) ?><br>
                        <small><?= e($r['email']) ?></small>
                    </td>
                    <td><?= e($r['destination']) ?></td>
                    <td><?= e(ucfirst($r['objet'])) ?></td>
                    <td class="message-extrait"><?= e(mb_strimwidth($r['message'] ?? '', 0, 70, '…')) ?></td>
                    <td>
                        <span class="statut <?= $traitee ? 'statut-traitee' : 'statut-attente' ?>">
                            <?= $traitee ? 'Traitée' : 'En attente' ?>
                        </span>
                    </td>
                    <td class="actions">
                        <a href="reservation-repondre.php?id=<?= (int) $r['id'] ?>">
                            <?= $traitee ? 'Voir / modifier' : 'Répondre' ?>
                        </a>
                    </td>
                </tr>
            <?php } } ?>
            </tbody>
        </table>
    </div>

    <?= afficherPagination($pagi['page'], $pagi['totalPages']) ?>
</main>

<?php require 'includes/footer.php'; ?>