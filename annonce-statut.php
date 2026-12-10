<?php
// Traitement du changement de statut (POST uniquement), puis redirection.
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/annonces_membre.php';

$utilisateur = exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rediriger('mes-annonces.php');
}

$idAnnonce = (int) ($_POST['id'] ?? 0);
$statut = $_POST['statut'] ?? '';

$annonce = $idAnnonce > 0 ? trouver_annonce($pdo, $idAnnonce) : null;
if ($annonce === null) {
    pageIntrouvable("Cette annonce n'existe pas.");
}
if ((int) $annonce['id_utilisateur'] !== $utilisateur['id_utilisateur']) {
    accesRefuse("Seul l'auteur de cette annonce peut changer son statut.");
}

if (!array_key_exists($statut, STATUTS)) {
    ajouterFlash('erreur', 'Statut inconnu.');
} else {
    changer_statut_annonce($pdo, $idAnnonce, $statut);
    ajouterFlash('succes', 'Statut mis à jour : ' . STATUTS[$statut] . '.');
}

rediriger('mes-annonces.php');
