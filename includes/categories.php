<?php
// Requêtes de la gestion des catégories (administration).
// Les règles sont déjà dans la base (creation.sql) :
//   - nom UNIQUE                    → erreur 1062 si deux catégories ont le même nom
//   - annonce.id_categorie RESTRICT → erreur 1451 si on supprime une catégorie qui contient des annonces

// Toutes les catégories, avec leur nombre d'annonces, par ordre alphabétique
function listerCategoriesAvecNombre(PDO $pdo): array
{
    $requete = $pdo->query('
        SELECT c.id_categorie, c.nom, COUNT(a.id_annonce) AS nb_annonces
        FROM categorie c
        LEFT JOIN annonce a ON a.id_categorie = c.id_categorie
        GROUP BY c.id_categorie, c.nom
        ORDER BY c.nom ASC
    ');
    return $requete->fetchAll();
}

// Une catégorie (ou null si elle n'existe pas)
function trouverCategorie(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare('SELECT id_categorie, nom FROM categorie WHERE id_categorie = ?');
    $requete->execute([$id]);
    $categorie = $requete->fetch();
    return $categorie === false ? null : $categorie;
}

function ajouterCategorie(PDO $pdo, string $nom): void
{
    $requete = $pdo->prepare('INSERT INTO categorie (nom) VALUES (?)');
    $requete->execute([$nom]);
}

function renommerCategorie(PDO $pdo, int $id, string $nom): void
{
    $requete = $pdo->prepare('UPDATE categorie SET nom = ? WHERE id_categorie = ?');
    $requete->execute([$nom, $id]);
}

function supprimerCategorie(PDO $pdo, int $id): void
{
    $requete = $pdo->prepare('DELETE FROM categorie WHERE id_categorie = ?');
    $requete->execute([$id]);
}
