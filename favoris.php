<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/favoris.php';
$moi = exigerConnexion();

try {
    $favoris = favoris_lister($pdo, $moi['id_utilisateur']);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $favoris = [];
    ajouterFlash('erreur', 'Vos favoris sont momentanément indisponibles.');
}

$titre = 'Mes favoris';
$pageActive = 'favoris';
require __DIR__ . '/includes/header.php';
?>
<h1>Mes favoris</h1>

<?php if (!$favoris): ?>
    <p class="vide">Vous n'avez encore aucun favori. <a href="<?= BASE_URL ?>index.php">Parcourez les annonces</a> et ajoutez celles qui vous intéressent.</p>
<?php else: ?>
    <div class="tableau-conteneur">
    <table class="tableau">
        <thead>
            <tr><th>Annonce</th><th>Catégorie</th><th class="nombre">Prix</th><th>Ville</th><th>Statut</th><th>Ajoutée le</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($favoris as $f): ?>
            <tr>
                <td><a href="<?= BASE_URL ?>annonce.php?id=<?= (int) $f['id_annonce'] ?>"><?= e($f['titre']) ?></a></td>
                <td><?= e($f['categorie']) ?></td>
                <td class="nombre"><?= e(formaterPrix($f['prix'])) ?></td>
                <td><?= e($f['ville']) ?></td>
                <td><span class="badge badge--<?= e($f['statut']) ?>"><?= e(libelleStatut($f['statut'])) ?></span></td>
                <td><?= e(formaterDateCourte($f['date_ajout'])) ?></td>
                <td>
                    <form method="post" action="<?= BASE_URL ?>favori_toggle.php">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id_annonce" value="<?= (int) $f['id_annonce'] ?>">
                        <input type="hidden" name="action" value="retirer">
                        <input type="hidden" name="retour" value="favoris">
                        <button type="submit" class="btn btn--petit btn--secondaire">Retirer des favoris</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
