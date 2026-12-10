<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/annonces_membre.php';

$utilisateur = exigerConnexion();

$idAnnonce = (int) ($_GET['id'] ?? 0);
$annonce = $idAnnonce > 0 ? trouver_annonce($pdo, $idAnnonce) : null;

if ($annonce === null) {
    pageIntrouvable("Cette annonce n'existe pas.");
}
if ((int) $annonce['id_utilisateur'] !== $utilisateur['id_utilisateur']) {
    accesRefuse("Seul l'auteur de cette annonce peut la modifier.");
}

$categories = lister_categories($pdo);
$erreurs = [];
$valeurs = [
    'titre'        => $annonce['titre'],
    'description'  => $annonce['description'],
    'id_categorie' => $annonce['id_categorie'],
    'prix'         => $annonce['prix'],
    'ville'        => $annonce['ville'],
    'etat'         => $annonce['etat'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$erreurs, $donnees] = valider_annonce($pdo, $_POST);
    $valeurs = array_merge($valeurs, array_intersect_key($_POST, $valeurs));

    if (!$erreurs) {
        try {
            mettre_a_jour_annonce($pdo, $idAnnonce, $donnees);
            ajouterFlash('succes', 'Votre annonce est modifiée.');
            rediriger('mes-annonces.php');
        } catch (PDOException $ex) {
            $erreurs['general'] = "L'annonce n'a pas pu être modifiée. Réessayez.";
        }
    }
}

$titre = 'Modifier une annonce';
$pageActive = 'mes-annonces';
$action = BASE_URL . 'annonce-modifier.php?id=' . $idAnnonce;
$bouton = 'Enregistrer';
require __DIR__ . '/includes/header.php';
?>
<h1>Modifier une annonce</h1>
<?php if (isset($erreurs['general'])): ?><p class="alerte alerte--erreur"><?= e($erreurs['general']) ?></p><?php endif; ?>
<section class="boite">
    <?php require __DIR__ . '/includes/formulaire_annonce.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
