<?php // footer.php : pied de page, fermeture du body et du html ?>

<footer class="site-footer">
    <div class="container footer-grille">
        <div>
            <h4><?= e(NOM_SITE) ?></h4>
            <p><?= e(DESCRIPTION_SITE) ?></p>
        </div>
        <div>
            <h4>Navigation</h4>
            <p><a href="index.php">Accueil</a></p>
            <p><a href="catalogue.php">Catalogue</a></p>
            <p><a href="contact.php">Contact</a></p>
        </div>
        <div>
            <h4>Contact</h4>
            <p>📍 <?= e(ADRESSE) ?></p>
            <p>📞 <?= e(TELEPHONE) ?></p>
            <p>✉ <?= e(EMAIL_CONTACT) ?></p>
        </div>
    </div>
    <p class="copyright">© <?= date('Y') ?> <?= e(NOM_SITE) ?>. Tous droits réservés.</p>
</footer>

</body>
</html>
