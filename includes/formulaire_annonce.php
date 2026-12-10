<?php
// Variables attendues : $action, $bouton, $categories, $valeurs, $erreurs
?>
<form method="post" action="<?= e($action) ?>" class="formulaire">
    <?= champCsrf() ?>

    <?php foreach (['titre' => 'Titre', 'ville' => 'Ville', 'prix' => 'Prix (€, 0 pour un don)'] as $champ => $libelle): ?>
        <div class="champ <?= isset($erreurs[$champ]) ? 'champ--erreur' : '' ?>">
            <label for="<?= $champ ?>"><?= e($libelle) ?></label>
            <input type="text" id="<?= $champ ?>" name="<?= $champ ?>" value="<?= e((string) $valeurs[$champ]) ?>">
            <?php if (isset($erreurs[$champ])): ?><p class="champ-erreur"><?= e($erreurs[$champ]) ?></p><?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="champ <?= isset($erreurs['description']) ? 'champ--erreur' : '' ?>">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6"><?= e($valeurs['description']) ?></textarea>
        <?php if (isset($erreurs['description'])): ?><p class="champ-erreur"><?= e($erreurs['description']) ?></p><?php endif; ?>
    </div>

    <div class="formulaire__ligne">
        <div class="champ <?= isset($erreurs['id_categorie']) ? 'champ--erreur' : '' ?>">
            <label for="id_categorie">Catégorie</label>
            <select id="id_categorie" name="id_categorie">
                <option value="">-- Choisir --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id_categorie'] ?>"
                        <?= (string) $valeurs['id_categorie'] === (string) $cat['id_categorie'] ? 'selected' : '' ?>>
                        <?= e($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreurs['id_categorie'])): ?><p class="champ-erreur"><?= e($erreurs['id_categorie']) ?></p><?php endif; ?>
        </div>

        <div class="champ <?= isset($erreurs['etat']) ? 'champ--erreur' : '' ?>">
            <label for="etat">État (objets uniquement : laissez vide pour un logement ou un service)</label>
            <select id="etat" name="etat">
                <option value="">-- Aucun --</option>
                <?php foreach (ETATS as $cle => $libelle): ?>
                    <option value="<?= e($cle) ?>" <?= $valeurs['etat'] === $cle ? 'selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreurs['etat'])): ?><p class="champ-erreur"><?= e($erreurs['etat']) ?></p><?php endif; ?>
        </div>
    </div>

    <button type="submit" class="btn"><?= e($bouton) ?></button>
</form>
