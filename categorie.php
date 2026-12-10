<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/annonces.php';

$categories = getCategories($pdo);

$categorie = null;
$annonces = [];

if (isset($_GET['id'])) {

    $id = filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT
    );

    if ($id === false || $id <= 0) {
        pageIntrouvable("Cette catégorie n'existe pas.");
    }

    $categorie = getCategorieParId($pdo, $id);

    if ($categorie === null) {
        pageIntrouvable("Cette catégorie n'existe pas.");
    }

    $annonces = getAnnoncesParCategorie($pdo, $id);
}

$titre = $categorie !== null ? $categorie['nom'] : 'Catégories';
$pageActive = 'categories';
require __DIR__ . '/includes/header.php';
?>

<h1>Catégories</h1>

<ul class="pilules">
    <?php foreach ($categories as $cat): ?>
        <li>
            <a class="pilule <?= $categorie !== null && $cat['id_categorie'] === $categorie['id_categorie'] ? 'pilule--active' : '' ?>"
               href="<?= BASE_URL ?>categorie.php?id=<?= $cat['id_categorie'] ?>">
                <?= e($cat['nom']) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<?php if ($categorie === null): ?>

    <p class="aide">Choisissez une catégorie pour voir ses annonces.</p>

<?php else: ?>

    <h2 class="titre-section"><?= e($categorie['nom']) ?></h2>

    <?php if (count($annonces) === 0): ?>

        <p class="vide">Aucune annonce dans cette catégorie.</p>

    <?php else: ?>

        <div class="grille">
            <?php foreach ($annonces as $annonce): ?>
                <?php require __DIR__ . '/includes/carte-annonce.php'; ?>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
