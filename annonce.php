<?php

require_once __DIR__ . '/includes/init.php';

require_once __DIR__ . '/includes/annonces.php';
 
$id = filter_input(

    INPUT_GET,

    'id',

    FILTER_VALIDATE_INT

);
 
if ($id === null || $id === false || $id <= 0) {

    pageIntrouvable("Cette annonce n'existe pas.");

}
 
$annonce = getAnnonceParId($pdo, $id);
 
if ($annonce === null) {

    pageIntrouvable("Cette annonce n'existe pas.");

}
 
// Vérifier la connexion
 
$utilisateur = utilisateurConnecte();
 
$estAuteur = $utilisateur !== null
&& $utilisateur['id_utilisateur'] === $annonce['id_utilisateur'];
 
$estAdmin = aLeRole(['admin']);
 
// Traitement du retrait d'une annonce

if ($_SERVER['REQUEST_METHOD'] === 'POST'
&& isset($_POST['retirer_annonce'])) {
 
    if (!$estAdmin) {

        accesRefuse("Action réservée aux administrateurs.");

    }
 
    retirerAnnonce($pdo, $id);
 
    ajouterFlash('succes', "L'annonce a été retirée.");

    rediriger('annonce.php?id=' . $id);

}
 
// Vérifier le statut de l'annonce
 
if (

    $annonce['statut'] !== 'en_ligne'
&& !$estAuteur
&& !$estAdmin

) {

    accesRefuse("Cette annonce n'est plus en ligne.");

}
 
$photos = getPhotosAnnonce($pdo, $id);
 
$titre = $annonce['titre'];

$pageActive = '';

require __DIR__ . '/includes/header.php';

?>
 
<div class="fiche">
 
    <div class="galerie">
<?php if (count($photos) === 0): ?>
 
            <img class="galerie__principale" src="<?= e(urlPhoto(null)) ?>" alt="">
 
        <?php else: ?>
 
            <img class="galerie__principale" src="<?= e(urlPhoto($photos[0]['chemin'])) ?>" alt="<?= e($annonce['titre']) ?>">
 
            <?php if (count($photos) > 1): ?>
<div class="galerie__miniatures">
<?php foreach ($photos as $photo): ?>
<img src="<?= e(urlPhoto($photo['chemin'])) ?>" alt="">
<?php endforeach; ?>
</div>
<?php endif; ?>
 
        <?php endif; ?>
</div>
 
    <div>
<p class="carte__categorie"><?= e($annonce['categorie']) ?></p>
 
        <h1><?= e($annonce['titre']) ?></h1>
 
        <?php if ($annonce['statut'] !== 'en_ligne'): ?>
<span class="badge badge--<?= e($annonce['statut']) ?>"><?= e(libelleStatut($annonce['statut'])) ?></span>
<?php endif; ?>
 
        <p class="fiche__prix <?= $annonce['prix'] == 0 ? 'prix--don' : '' ?>">
<?= e(formaterPrix($annonce['prix'])) ?>
</p>
 
        <dl class="fiche__infos">
<?php if ($annonce['etat'] !== null): ?>
<dt>État</dt>
<dd><?= e(libelleEtat($annonce['etat'])) ?></dd>
<?php endif; ?>
 
            <dt>Ville</dt>
<dd><?= e($annonce['ville']) ?></dd>
 
            <dt>Publiée le</dt>
<dd><?= e(formaterDate($annonce['date_publication'])) ?></dd>
 
            <dt>Vendeur</dt>
<dd><?= e($annonce['vendeur_prenom']) ?></dd>
 
            <?php if ($utilisateur !== null && $annonce['vendeur_telephone'] !== null): ?>
<dt>Téléphone</dt>
<dd><?= e($annonce['vendeur_telephone']) ?></dd>
<?php endif; ?>
</dl>
 
        <h2>Description</h2>
<p class="fiche__description"><?= e($annonce['description']) ?></p>
<?php require __DIR__ . '/includes/actions_annonce.php'; ?>
 
        <?php if ($estAdmin && $annonce['statut'] !== 'retiree'): ?>
<form method="POST">
<?= champCsrf() ?>
<button type="submit" name="retirer_annonce" class="btn btn--danger">

                    Retirer cette annonce
</button>
</form>
<?php endif; ?>
 
    </div>
 
</div>
 
<?php require __DIR__ . '/includes/footer.php'; ?>
 