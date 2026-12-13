<?php

require_once __DIR__ . '/database.php';

// 1. Récupérer les 10 dernières annonces

function getDernieresAnnonces($pdo)
{
    $sql = "
        SELECT
            a.id,
            a.titre,
            a.prix,
            a.ville,
            c.nom AS categorie,
            (
                SELECT p.chemin
                FROM photos p
                WHERE p.id_annonce = a.id
                ORDER BY p.ordre_affichage ASC
                LIMIT 1
            ) AS photo

        FROM annonces a

        INNER JOIN categories c
            ON a.id_categorie = c.id

        WHERE a.statut = 'en_ligne'

        ORDER BY a.date_creation DESC

        LIMIT 10
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}


// 2. Récupérer toutes les catégories

function getCategories($pdo)
{
    $sql = "
        SELECT id, nom
        FROM categories
        ORDER BY nom ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}


// 3. Vérifier si une catégorie existe

function getCategorieParId($pdo, $id)
{
    $sql = "
        SELECT id, nom
        FROM categories
        WHERE id = :id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    return $stmt->fetch();
}


// 4. Récupérer les annonces d'une catégorie

function getAnnoncesParCategorie($pdo, $idCategorie)
{
    $sql = "
        SELECT
            a.id,
            a.titre,
            a.prix,
            a.ville,
            c.nom AS categorie,
            (
                SELECT p.chemin
                FROM photos p
                WHERE p.id_annonce = a.id
                ORDER BY p.ordre_affichage ASC
                LIMIT 1
            ) AS photo

        FROM annonces a

        INNER JOIN categories c
            ON a.id_categorie = c.id

        WHERE a.statut = 'en_ligne'
        AND a.id_categorie = :id

        ORDER BY a.prix ASC
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $idCategorie
    ]);

    return $stmt->fetchAll();
}


// 5. Rechercher des annonces

function rechercherAnnonces(
    $pdo,
    $mot,
    $prixMax,
    $idCategorie
) {

    $sql = "
        SELECT
            a.id,
            a.titre,
            a.prix,
            a.ville,
            c.nom AS categorie,
            (
                SELECT p.chemin
                FROM photos p
                WHERE p.id_annonce = a.id
                ORDER BY p.ordre_affichage ASC
                LIMIT 1
            ) AS photo

        FROM annonces a

        INNER JOIN categories c
            ON a.id_categorie = c.id

        WHERE a.statut = 'en_ligne'
    ";

    $params = [];

    if ($mot !== '') {

        $sql .= "
            AND (
                a.titre LIKE :motTitre
                OR a.description LIKE :motDescription
            )
        ";

        $params['motTitre'] = '%' . $mot . '%';
        $params['motDescription'] = '%' . $mot . '%';
    }

    if ($prixMax !== '') {

        $sql .= " AND a.prix <= :prix ";

        $params['prix'] = $prixMax;
    }

    if ($idCategorie !== '') {

        $sql .= " AND a.id_categorie = :categorie ";

        $params['categorie'] = $idCategorie;
    }

    $sql .= " ORDER BY a.date_creation DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}


// 6. Récupérer les détails d'une annonce

function getAnnonceParId($pdo, $id)
{
    $sql = "
        SELECT
            a.*,
            c.nom AS categorie,
            u.prenom AS vendeur_prenom,
            u.telephone AS vendeur_telephone

        FROM annonces a

        INNER JOIN categories c
            ON a.id_categorie = c.id

        INNER JOIN utilisateurs u
            ON a.id_utilisateur = u.id

        WHERE a.id = :id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    return $stmt->fetch();
}


// 7. Récupérer les photos d'une annonce

function getPhotosAnnonce($pdo, $idAnnonce)
{
    $sql = "
        SELECT chemin
        FROM photos
        WHERE id_annonce = :id
        ORDER BY ordre_affichage ASC
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $idAnnonce
    ]);

    return $stmt->fetchAll();
}

// 8. Retirer une annonce (modération)
function retirerAnnonce($pdo, $id)
{
    $sql = "
        UPDATE annonces
        SET statut = 'retiree'
        WHERE id = :id
    ";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'id' => $id
    ]);
}
