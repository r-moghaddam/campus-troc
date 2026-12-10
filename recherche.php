<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/annonces.php';

$categories = getCategories($pdo);

$mot = trim($_GET['q'] ?? '');
$prixMax = trim($_GET['prix_max'] ?? '');
$idCategorie = trim($_GET['categorie'] ?? '');

$erreurs = [];
$annonces = [];

$rechercheEnvoyee = isset($_GET['q']);

if ($rechercheEnvoyee) {

    if ($mot === '') {
        $erreurs[] = 'Saisissez un mot à rechercher.';
    }

    if ($prixMax !== '') {
        if (
            !is_numeric($prixMax)
            || (float) $prixMax < 0
        ) {
            $erreurs[] = 'Le prix maximum doit être un nombre positif ou nul.';
        }
    }

    if ($idCategorie !== '') {
        if (
            filter_var($idCategorie, FILTER_VALIDATE_INT) === false
            || (int) $idCategorie <= 0
            || getCategorieParId($pdo, (int) $idCategorie) === null
        ) {
            $erreurs[] = "Cette catégorie n'existe pas.";
        }
    }

    if (count($erreurs) === 0) {

        $annonces = rechercherAnnonces(
            $pdo,
            $mot,
            $prixMax === '' ? null : (float) $prixMax,
            $idCategorie === '' ? null : (int) $idCategorie
        );
    }
}

$titre = 'Recherche';
$pageActive = 'recherche';
require __DIR__ . '/includes/header.php';
?>

<section class="bandeau">
    <h1>Rechercher une annonce</h1>

    <form class="recherche" method="get" action="<?= BASE_URL ?>recherche.php">
        <div class="champ">
            <label for="q">Mot recherché</label>
            <input type="search" id="q" name="q" value="<?= e($mot) ?>" placeholder="Ex. : bureau, calculatrice…" required>
        </div>

        <div class="champ">
            <label for="prix_max">Prix maximum (€)</label>
            <input type="number" id="prix_max" name="prix_max" min="0" step="0.01" value="<?= e($prixMax) ?>">
        </div>

        <div class="champ">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id_categorie'] ?>" <?= $idCategorie === (string) $cat['id_categorie'] ? 'selected' : '' ?>>
                        <?= e($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn--orange">Rechercher</button>
    </form>
</section>

<?php foreach ($erreurs as $erreur): ?>
    <p class="alerte alerte--erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>

<?php if ($rechercheEnvoyee && count($erreurs) === 0): ?>

    <h2 class="titre-section">
        <?= count($annonces) ?> résultat<?= count($annonces) > 1 ? 's' : '' ?> pour « <?= e($mot) ?> »
    </h2>

    <?php if (count($annonces) === 0): ?>

        <p class="vide">Aucune annonce ne correspond à votre recherche.</p>

    <?php else: ?>

        <div class="grille">
            <?php foreach ($annonces as $annonce): ?>
                <?php require __DIR__ . '/includes/carte-annonce.php'; ?>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
