<?php
// Statistiques du tableau de bord administrateur.

// Requête 8 : nombre d'annonces par catégorie, y compris les catégories vides.
function stats_nombre_annonces_par_categorie(PDO $pdo): array
{
    $sql = 'SELECT c.id_categorie, c.nom, COUNT(a.id_annonce) AS nb_annonces
            FROM categorie c
            LEFT JOIN annonce a ON a.id_categorie = c.id_categorie
            GROUP BY c.id_categorie, c.nom
            ORDER BY c.nom';
    return $pdo->query($sql)->fetchAll();
}

// Requête 10 : prix moyen des annonces en ligne par catégorie, sans les dons (prix = 0).
// Les conditions sont dans le ON pour garder les catégories sans annonce (moyenne NULL).
function stats_prix_moyen_par_categorie(PDO $pdo): array
{
    $sql = "SELECT c.id_categorie, c.nom, AVG(a.prix) AS prix_moyen
            FROM categorie c
            LEFT JOIN annonce a ON a.id_categorie = c.id_categorie
                               AND a.statut = 'en_ligne'
                               AND a.prix > 0
            GROUP BY c.id_categorie, c.nom
            ORDER BY c.nom";
    return $pdo->query($sql)->fetchAll();
}
