<?php
require_once 'includes/config.php';
require_once 'includes/fonctions.php';
require_once 'includes/db.php';
require_once 'includes/requetes.php';
require_once 'includes/pagination.php';
exigerAdmin();

$flash = recupererMessage(); 

// Pagination : 5 voyages par page
$parPage = 5;
$total   = compterVoyages($pdo);
$pagi    = calculerPagination($total, $parPage);
$voyages = obtenirVoyages($pdo, 'Toutes', '', $parPage, $pagi['offset']);

$titrePage  = 'Gestion des voyages – ' . NOM_SITE;
$pageActive = 'admin';
require 'includes/header.php';
?>

<section class="page-titre">
    <div class="container">
        <h1>Gestion des voyages</h1>
        <p><?= $total ?> voyage(s) au total</p>
    </div>
</section>

<main class="container section">
    <?= afficherMessage($flash) ?>

    <p><a href="voyage-ajouter.php" class="btn">+ Ajouter un voyage</a></p>

    <div class="tableau-conteneur">
        <table class="tableau-admin">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Destination</th>
                    <th>Pack</th>
                    <th>Prix</th>
                    <th>Durée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($voyages)) { ?>
                <tr><td colspan="6">Aucun voyage pour le moment.</td></tr>
            <?php } else { foreach ($voyages as $v) { ?>
                <tr>
                    <td><?= (int) $v['id'] ?></td>
                    <td><?= e($v['destination']) ?></td>
                    <td><?= e($v['pack']) ?></td>
                    <td><?= number_format((int) $v['prix'], 0, ',', ' ') ?> <?= e(DEVISE) ?></td>
                    <td><?= (int) $v['duree_jours'] ?> j</td>
                    <td class="actions">
                        <a href="voyage-modifier.php?id=<?= (int) $v['id'] ?>">Modifier</a>

                        <!-- Suppression : méthode POST + confirmation, jamais un simple lien -->
                        <form method="post" action="voyage-supprimer.php" class="form-inline"
                              onsubmit="return confirm('Supprimer ce voyage définitivement ?');">
                            <input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                            <button type="submit" class="btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php } } ?>
            </tbody>
        </table>
    </div>

    <?= afficherPagination($pagi['page'], $pagi['totalPages']) ?>
</main>

<?php require 'includes/footer.php'; ?>