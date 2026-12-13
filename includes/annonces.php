<?php
 
// 1. Récupérer les 10 dernières annonces
 
function getDernieresAnnonces(PDO $pdo): array
{
    $sql = "
        SELECT
            a.id_annonce,
            a.titre,
            a.prix,
            a.ville,
            a.date_publication,
            c.nom AS categorie,
            (
                SELECT p.chemin
                FROM photo p
                WHERE p.id_annonce = a.id_annonce
                ORDER BY p.ordre_affichage ASC
                LIMIT 1
            ) AS chemin
 
        FROM annonce a
 
        INNER JOIN categorie c
            ON a.id_categorie = c.id_categorie
 
        WHERE a.statut = 'en_ligne'
 
        ORDER BY a.date_publication DESC
 
        LIMIT 10
    ";
 
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
 
    return $stmt->fetchAll();
}
 
 
// 2. Récupérer toutes les catégories
 
function getCategories(PDO $pdo): array
{
    $sql = "
        SELECT id_categorie, nom
        FROM categorie
        ORDER BY nom ASC
    ";
 
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
 
    return $stmt->fetchAll();
}
 
 
// 3. Vérifier si une catégorie existe
 
function getCategorieParId(PDO $pdo, int $id): ?array
{
    $sql = "
        SELECT id_categorie, nom
        FROM categorie
        WHERE id_categorie = :id
    ";
 
    $stmt = $pdo->prepare($sql);
 
    $stmt->execute([
        'id' => $id
    ]);
 
    $categorie = $stmt->fetch();
 
    return $categorie === false ? null : $categorie;
}
 
 
// 4. Récupérer les annonces d'une catégorie
 
function getAnnoncesParCategorie(PDO $pdo, int $idCategorie): array
{
    $sql = "
        SELECT
            a.id_annonce,
            a.titre,
            a.prix,
            a.ville,
            a.date_publication,
            (
                SELECT p.chemin
                FROM photo p
                WHERE p.id_annonce = a.id_annonce
                ORDER BY p.ordre_affichage ASC
                LIMIT 1
            ) AS chemin
 
        FROM annonce a
 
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
 
function rechercherAnnonces(PDO $pdo, string $mot, ?float $prixMax, ?int $idCategorie): array
{
    $sql = "
        SELECT
            a.id_annonce,
            a.titre,
            a.prix,
            a.ville,
            a.date_publication,
            c.nom AS categorie,
            (
                SELECT p.chemin
                FROM photo p
                WHERE p.id_annonce = a.id_annonce
                ORDER BY p.ordre_affichage ASC
                LIMIT 1
            ) AS chemin
 
        FROM annonce a
 
        INNER JOIN categorie c
            ON a.id_categorie = c.id_categorie
 
        WHERE a.statut = 'en_ligne'
        AND (
            a.titre LIKE :motTitre
            OR a.description LIKE :motDescription
        )
    ";
 
    $params = [
        'motTitre' => '%' . $mot . '%',
        'motDescription' => '%' . $mot . '%',
    ];
 
    if ($prixMax !== null) {
 
        $sql .= " AND a.prix <= :prix ";
 
        $params['prix'] = $prixMax;
    }
 
    if ($idCategorie !== null) {
 
        $sql .= " AND a.id_categorie = :categorie ";
 
        $params['categorie'] = $idCategorie;
    }
 
    $sql .= " ORDER BY a.prix ASC";
 
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
 
    return $stmt->fetchAll();
}
 
 
// 6. Récupérer les détails d'une annonce
 
function getAnnonceParId(PDO $pdo, int $id): ?array
{
    $sql = "
        SELECT
            a.*,
            c.nom AS categorie,
            u.prenom AS vendeur_prenom,
            u.telephone AS vendeur_telephone
 
        FROM annonce a
 
        INNER JOIN categorie c
            ON a.id_categorie = c.id_categorie
 
        INNER JOIN utilisateur u
            ON a.id_utilisateur = u.id_utilisateur
 
        WHERE a.id_annonce = :id
    ";
 
    $stmt = $pdo->prepare($sql);
 
    $stmt->execute([
        'id' => $id
    ]);
 
    $annonce = $stmt->fetch();
 
    return $annonce === false ? null : $annonce;
}
 
 
// 7. Récupérer les photos d'une annonce
 
function getPhotosAnnonce(PDO $pdo, int $idAnnonce): array
{
    $sql = "
        SELECT chemin
        FROM photo
        WHERE id_annonce = :id
        ORDER BY ordre_affichage ASC
    ";
 
    $stmt = $pdo->prepare($sql);
 
    $stmt->execute([
        'id' => $idAnnonce
    ]);
 
    return $stmt->fetchAll();
}
 
function retirerAnnonce(PDO $pdo, int $idAnnonce): void
{
    $sql = "
        UPDATE annonce
        SET statut = 'retiree'
        WHERE id_annonce = :id
    ";
 
    $stmt = $pdo->prepare($sql);
 
    $stmt->execute([
        'id' => $idAnnonce
    ]);
}