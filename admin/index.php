<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/statistiques.php';
require_once __DIR__ . '/../includes/annonces_sans_photo.php';
// Réservé aux administrateurs : utilise la fonction du groupe si elle existe.
exigerRole(['admin']);

$parCategorie = stats_nombre_annonces_par_categorie($pdo);
$prixMoyens   = stats_prix_moyen_par_categorie($pdo);

$titre = 'Tableau de bord – Administration';
$pageActive = 'admin';
$sansPhoto = annonces_en_ligne_sans_photo($pdo);

require __DIR__ . '/../includes/header.php';
?>
<h1>Tableau de bord</h1>
<p><a class="btn btn--secondaire" href="<?= BASE_URL ?>admin/categories.php">Gérer les catégories</a></p>

<section class="boite">
    <h2>Nombre d'annonces par catégorie</h2>
    <div class="tableau-conteneur">
    <table class="tableau">
        <thead><tr><th>Catégorie</th><th class="nombre">Annonces</th></tr></thead>
        <tbody>
        <?php foreach ($parCategorie as $ligne): ?>
            <tr>
                <td><?= e($ligne['nom']) ?></td>
                <td class="nombre"><?= (int) $ligne['nb_annonces'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>

<section class="boite">
    <h2>Prix moyen des annonces en ligne par catégorie <small>(dons exclus)</small></h2>
    <div class="tableau-conteneur">
    <table class="tableau">
        <thead><tr><th>Catégorie</th><th class="nombre">Prix moyen</th></tr></thead>
        <tbody>
        <?php foreach ($prixMoyens as $ligne): ?>
            <tr>
                <td><?= e($ligne['nom']) ?></td>
                <td class="nombre">
                    <?= $ligne['prix_moyen'] === null ? '—' : e(formaterPrix((float) $ligne['prix_moyen'])) . ' €') ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<section class="boite">
    <h2>Annonces en ligne sans photo</h2>
    <?php if (!$sansPhoto): ?>
        <p class="vide">Toutes les annonces en ligne ont au moins une photo.</p>
    <?php else: ?>
        <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th class="nombre">N°</th><th>Titre</th><th>Publiée le</th></tr></thead>
            <tbody>
            <?php foreach ($sansPhoto as $l): ?>
                <tr>
                    <td class="nombre"><?= (int) $l['id_annonce'] ?></td>
                    <td><a href="<?= BASE_URL ?>annonce.php?id=<?= (int) $l['id_annonce'] ?>"><?= e($l['titre']) ?></a></td>
                    <td><?= e(formaterDate($l['date_publication'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
