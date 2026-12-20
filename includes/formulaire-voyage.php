<?php


?>
<?php if (!empty($erreurs)) { ?>
    <div class="alerte alerte-erreur">
        <ul>
            <?php foreach ($erreurs as $erreur) { ?>
                <li><?= e($erreur) ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<form method="post" class="formulaire" novalidate>
    <?= champCsrf() ?>
    <label for="destination">Destination</label>
    <input type="text" id="destination" name="destination" maxlength="100"
           value="<?= e($valeurs['destination']) ?>">

    <label for="pack">Type de pack</label>
    <select id="pack" name="pack">
        <?php foreach (PACKS_VALIDES as $p) { ?>
            <option value="<?= e($p) ?>" <?= $valeurs['pack'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
        <?php } ?>
    </select>

    <label for="prix">Prix (<?= e(DEVISE) ?>)</label>
    <input type="number" id="prix" name="prix" min="1" value="<?= e($valeurs['prix']) ?>">

    <label for="duree_jours">Durée (jours)</label>
    <input type="number" id="duree_jours" name="duree_jours" min="1" max="365"
           value="<?= e($valeurs['duree_jours']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" maxlength="500"><?= e($valeurs['description']) ?></textarea>

    <label for="image">Image (ex : images/paris.jpg)</label>
    <input type="text" id="image" name="image" value="<?= e($valeurs['image']) ?>">

    <button type="submit" class="btn"><?= e($libelleBouton) ?></button>
    <a href="admin-voyages.php" class="lien-annuler">Annuler</a>
</form>