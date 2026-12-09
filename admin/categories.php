<?php
// La liste des catégories, un formulaire d'ajout, renommer et supprimer.
// Trois formulaires POST sur la même page, distingués par le champ caché "action".
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/categories.php';

$utilisateur = exigerRole(['admin']);

// Formulaire d'ajout
$nomAjout = '';
$erreurAjout = '';

// Formulaire pour renommer : la ligne concernée garde le nom saisi en cas d'erreur
$idRenommage = 0;
$nomRenommage = '';
$erreurRenommage = '';

// Suppression
$erreurSuppression = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Ajouter une catégorie
    if ($action === 'ajouter') {
        $nomAjout = trim($_POST['nom'] ?? '');

        if ($nomAjout === '') {
            $erreurAjout = 'Le nom de la catégorie est obligatoire.';
        } elseif (mb_strlen($nomAjout) > 100) {
            $erreurAjout = 'Le nom ne doit pas dépasser 100 caractères.';
        } else {
            try {
                ajouterCategorie($pdo, $nomAjout);
                ajouterFlash('succes', 'La catégorie « ' . $nomAjout . ' » a été ajoutée.');
                rediriger('admin/categories.php');
            } catch (PDOException $e) {
                if ($e->errorInfo[1] === 1062) {
                    $erreurAjout = 'Une catégorie porte déjà ce nom.';
                } else {
                    throw $e;
                }
            }
        }
    }

    // Renommer une catégorie
    if ($action === 'renommer') {
        $idRenommage = (int) ($_POST['id_categorie'] ?? 0);
        $nomRenommage = trim($_POST['nom'] ?? '');

        $categorie = trouverCategorie($pdo, $idRenommage);
        if ($categorie === null) {
            pageIntrouvable("Cette catégorie n'existe pas.");
        }

        if ($nomRenommage === '') {
            $erreurRenommage = 'Le nom de la catégorie est obligatoire.';
        } elseif (mb_strlen($nomRenommage) > 100) {
            $erreurRenommage = 'Le nom ne doit pas dépasser 100 caractères.';
        } else {
            try {
                renommerCategorie($pdo, $idRenommage, $nomRenommage);
                ajouterFlash('succes', 'La catégorie « ' . $categorie['nom'] . ' » s\'appelle maintenant « ' . $nomRenommage . ' ».');
                rediriger('admin/categories.php');
            } catch (PDOException $e) {
                if ($e->errorInfo[1] === 1062) {
                    $erreurRenommage = 'Une autre catégorie porte déjà ce nom.';
                } else {
                    throw $e;
                }
            }
        }
    }

    // Supprimer une catégorie
    if ($action === 'supprimer') {
        $idSuppression = (int) ($_POST['id_categorie'] ?? 0);

        $categorie = trouverCategorie($pdo, $idSuppression);
        if ($categorie === null) {
            pageIntrouvable("Cette catégorie n'existe pas.");
        }

        try {
            supprimerCategorie($pdo, $idSuppression);
            ajouterFlash('succes', 'La catégorie « ' . $categorie['nom'] . ' » a été supprimée.');
            rediriger('admin/categories.php');
        } catch (PDOException $e) {
            if ($e->errorInfo[1] === 1451) {
                $erreurSuppression = 'La catégorie « ' . $categorie['nom'] . ' » contient encore des annonces : '
                    . 'déplacez-les dans une autre catégorie avant de la supprimer.';
            } else {
                throw $e;
            }
        }
    }
}

$categories = listerCategoriesAvecNombre($pdo);

$titre = 'Catégories – Administration';
$pageActive = 'admin';
require __DIR__ . '/../includes/header.php';
?>

<h1>Catégories</h1>

<?php if ($erreurSuppression !== ''): ?>
    <p class="alerte alerte--erreur"><?= e($erreurSuppression) ?></p>
<?php endif; ?>

<?php if ($erreurRenommage !== ''): ?>
    <p class="alerte alerte--erreur"><?= e($erreurRenommage) ?></p>
<?php endif; ?>

<!-- Ajout -->
<section class="boite">
    <h2>Ajouter une catégorie</h2>

    <form method="post" class="formulaire">
        <?= champCsrf() ?>
        <input type="hidden" name="action" value="ajouter">

        <div class="champ <?= $erreurAjout !== '' ? 'champ--erreur' : '' ?>">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($nomAjout) ?>" maxlength="100" required>
            <?php if ($erreurAjout !== ''): ?>
                <p class="champ-erreur"><?= e($erreurAjout) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn">Ajouter</button>
    </form>
</section>

<!-- Liste, renommage et suppression -->
<div class="tableau-conteneur">
    <table class="tableau">
        <thead>
            <tr>
                <th>Nom</th>
                <th class="nombre">Annonces</th>
                <th>Supprimer</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $categorie): ?>
                <tr>
                    <td>
                        <form method="post">
                            <?= champCsrf() ?>
                            <input type="hidden" name="action" value="renommer">
                            <input type="hidden" name="id_categorie" value="<?= $categorie['id_categorie'] ?>">

                            <!-- En cas d'erreur la ligne renommée garde le nom saisi -->
                            <input type="text" name="nom" maxlength="100" required
                                   aria-label="Nom de la catégorie <?= e($categorie['nom']) ?>"
                                   value="<?= e($categorie['id_categorie'] === $idRenommage ? $nomRenommage : $categorie['nom']) ?>">
                            <button type="submit" class="btn btn--petit btn--secondaire">Renommer</button>
                        </form>
                    </td>

                    <td class="nombre"><?= $categorie['nb_annonces'] ?></td>

                    <td>
                        <form method="post">
                            <?= champCsrf() ?>
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id_categorie" value="<?= $categorie['id_categorie'] ?>">
                            <button type="submit" class="btn btn--petit btn--danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
