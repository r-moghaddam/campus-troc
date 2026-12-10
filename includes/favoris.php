<?php
function favoris_existe(PDO $pdo, int $idUtilisateur, int $idAnnonce): bool
{
    $st = $pdo->prepare('SELECT 1 FROM favori WHERE id_utilisateur = :u AND id_annonce = :a');
    $st->execute(['u' => $idUtilisateur, 'a' => $idAnnonce]);
    return (bool) $st->fetchColumn();
}

function favoris_ajouter(PDO $pdo, int $idUtilisateur, int $idAnnonce): void
{
    $st = $pdo->prepare('INSERT INTO favori (id_utilisateur, id_annonce) VALUES (:u, :a)');
    $st->execute(['u' => $idUtilisateur, 'a' => $idAnnonce]);
}

function favoris_retirer(PDO $pdo, int $idUtilisateur, int $idAnnonce): void
{
    $st = $pdo->prepare('DELETE FROM favori WHERE id_utilisateur = :u AND id_annonce = :a');
    $st->execute(['u' => $idUtilisateur, 'a' => $idAnnonce]);
}

// Favoris d'un utilisateur, du plus récemment ajouté au plus ancien, avec le statut actuel de l'annonce.
function favoris_lister(PDO $pdo, int $idUtilisateur): array
{
    $st = $pdo->prepare(
        'SELECT a.id_annonce, a.titre, a.prix, a.ville, a.statut, f.date_ajout,
                c.nom AS categorie
         FROM favori f
         JOIN annonce a ON a.id_annonce = f.id_annonce
         JOIN categorie c ON c.id_categorie = a.id_categorie
         WHERE f.id_utilisateur = :u
         ORDER BY f.date_ajout DESC, a.id_annonce DESC'
    );
    $st->execute(['u' => $idUtilisateur]);
    return $st->fetchAll();
}
