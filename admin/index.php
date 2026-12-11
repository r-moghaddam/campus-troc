<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/statistiques.php';

// Réservé aux administrateurs : utilise la fonction du groupe si elle existe.
exigerRole(['admin']);

$parCategorie = stats_nombre_annonces_par_categorie($pdo);
$prixMoyens   = stats_prix_moyen_par_categorie($pdo);

$titre = 'Tableau de bord – Administration';
$pageActive = 'admin';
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
<?php require __DIR__ . '/../includes/footer.php'; ?>
