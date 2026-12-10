<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/annonces_membre.php';

$utilisateur = exigerConnexion();
$annonces = lister_annonces_utilisateur($pdo, $utilisateur['id_utilisateur']);

$titre = 'Mes annonces';
$pageActive = 'mes-annonces';
require __DIR__ . '/includes/header.php';
?>
<h1>Mes annonces</h1>
<p><a class="btn" href="<?= BASE_URL ?>annonce-publier.php">Publier une annonce</a></p>

<?php if (!$annonces): ?>
    <p class="vide">Vous n'avez publié aucune annonce.</p>
<?php else: ?>
    <div class="tableau-conteneur">
    <table class="tableau">
        <thead>
            <tr><th>Titre</th><th>Catégorie</th><th class="nombre">Prix</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($annonces as $a): ?>
            <tr>
                <td><a href="<?= BASE_URL ?>annonce.php?id=<?= (int) $a['id_annonce'] ?>"><?= e($a['titre']) ?></a></td>
                <td><?= e($a['categorie']) ?></td>
                <td class="nombre"><?= e(formaterPrix($a['prix'])) ?></td>
                <td><span class="badge badge--<?= e($a['statut']) ?>"><?= e(libelleStatut($a['statut'])) ?></span></td>
                <td>
                    <form method="post" action="<?= BASE_URL ?>annonce-statut.php">
                        <?= champCsrf() ?>
                        <a class="btn btn--petit btn--secondaire" href="<?= BASE_URL ?>annonce-modifier.php?id=<?= (int) $a['id_annonce'] ?>">Modifier</a>
                        <input type="hidden" name="id" value="<?= (int) $a['id_annonce'] ?>">
                        <select name="statut" aria-label="Statut de l'annonce <?= e($a['titre']) ?>">
                            <?php foreach (STATUTS as $cle => $libelle): ?>
                                <option value="<?= e($cle) ?>" <?= $a['statut'] === $cle ? 'selected' : '' ?>><?= e($libelle) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn--petit">Changer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
