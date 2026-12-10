<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/annonces_membre.php';

$utilisateur = exigerConnexion();

$categories = lister_categories($pdo);
$erreurs = [];
$valeurs = ['titre' => '', 'description' => '', 'id_categorie' => '', 'prix' => '', 'ville' => '', 'etat' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$erreurs, $donnees] = valider_annonce($pdo, $_POST);
    $valeurs = array_merge($valeurs, array_intersect_key($_POST, $valeurs));

    if (!$erreurs) {
        try {
            $id = inserer_annonce($pdo, $utilisateur['id_utilisateur'], $donnees);
            ajouterFlash('succes', 'Votre annonce est publiée.');
            rediriger('annonce.php?id=' . $id);
        } catch (PDOException $ex) {
            $erreurs['general'] = "L'annonce n'a pas pu être enregistrée. Réessayez.";
        }
    }
}

$titre = 'Publier une annonce';
$pageActive = '';
$action = BASE_URL . 'annonce-publier.php';
$bouton = 'Publier';
require __DIR__ . '/includes/header.php';
?>
<h1>Publier une annonce</h1>
<?php if (isset($erreurs['general'])): ?><p class="alerte alerte--erreur"><?= e($erreurs['general']) ?></p><?php endif; ?>
<section class="boite">
    <?php require __DIR__ . '/includes/formulaire_annonce.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
