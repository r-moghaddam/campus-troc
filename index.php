<?php
// Il reste à remplir $categories et $annonces avec des fonctions écrites dans includes/annonces.php.

require_once __DIR__ . '/includes/init.php';
// membre 2 : require_once __DIR__ . '/includes/annonces.php';

// membre 2 : $categories = listerCategories($pdo);
// Chaque catégorie : id_categorie, nom
$categories = [];

//  membre 2 : $annonces = dernieresAnnonces($pdo);
// Chaque annonce : id_annonce, titre, prix, ville, date_publication, categorie, chemin (photo principale ou NULL)

$annonces = [];

$titre = 'Accueil';
$pageActive = '';
require __DIR__ . '/includes/header.php';
?>

<section class="bandeau">
    <h1>Vendez, donnez, échangez entre étudiants !</h1>

    <form class="recherche" method="get" action="<?= BASE_URL ?>recherche.php">
        <div class="champ">
            <label for="q">Mot recherché</label>
            <input type="search" id="q" name="q" placeholder="Ex. : bureau, calculatrice…">
        </div>

        <div class="champ">
            <label for="prix_max">Prix maximum (€)</label>
            <input type="number" id="prix_max" name="prix_max" min="0" step="1" placeholder="50">
        </div>

        <div class="champ">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= $categorie['id_categorie'] ?>"><?= e($categorie['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn--orange">Rechercher</button>
    </form>
</section>

<h2 class="titre-section">Catégories</h2>
<ul class="pilules">
    <?php foreach ($categories as $categorie): ?>
        <li><a class="pilule" href="<?= BASE_URL ?>categorie.php?id=<?= $categorie['id_categorie'] ?>"><?= e($categorie['nom']) ?></a></li>
    <?php endforeach; ?>
</ul>

<h2 class="titre-section">Dernières annonces</h2>
<?php if (count($annonces) > 0): ?>
    <div class="grille">
        <?php foreach ($annonces as $annonce): ?>
            <?php require __DIR__ . '/includes/carte-annonce.php'; ?>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p class="vide">Aucune annonce pour le moment.</p>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
