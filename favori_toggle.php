<?php
// Ajoute ou retire une annonce des favoris (POST), puis redirige.
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/favoris.php';
require_once __DIR__ . '/includes/annonces_membre.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('favoris.php');
}
$moi = exigerConnexion();
$moiId = (int) $moi['id_utilisateur'];

$idAnnonce = filter_var($_POST['id_annonce'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($idAnnonce === false) {
    pageIntrouvable("Cette annonce n'existe pas.");
}
$action = $_POST['action'] ?? '';
$retour = (($_POST['retour'] ?? '') === 'favoris') ? 'favoris.php' : 'annonce.php?id=' . $idAnnonce;

try {
    if ($action === 'ajouter') {
        $annonce = trouver_annonce($pdo, $idAnnonce);
        if ($annonce === null || ($annonce['statut'] !== 'en_ligne' && !aLeRole(['admin']))) {
            pageIntrouvable("Cette annonce n'existe pas.");
        }
        if ((int) $annonce['id_utilisateur'] === $moiId) {
            ajouterFlash('erreur', 'Vous ne pouvez pas mettre votre propre annonce en favori.');
        } elseif (favoris_existe($pdo, $moiId, $idAnnonce)) {
            ajouterFlash('info', 'Cette annonce est déjà dans vos favoris.');
        } else {
            favoris_ajouter($pdo, $moiId, $idAnnonce);
            ajouterFlash('succes', 'Annonce ajoutée à vos favoris.');
        }
    } elseif ($action === 'retirer') {
        // Retirer reste possible même si l'annonce n'est plus en ligne.
        favoris_retirer($pdo, $moiId, $idAnnonce);
        ajouterFlash('succes', 'Annonce retirée de vos favoris.');
    } else {
        pageIntrouvable('Cette action n\'existe pas.');
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    if ($ex->getCode() === '23000') {
        ajouterFlash('info', 'Cette annonce est déjà dans vos favoris.');
    } else {
        ajouterFlash('erreur', "Une erreur est survenue, l'action n'a pas pu être effectuée. Réessayez plus tard.");
    }
}
rediriger($retour);
