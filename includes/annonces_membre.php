<?php
// (publication, modification, statut, "Mes annonces").

// Catégories dont les annonces n'ont pas d'état (service ou logement).
const CATEGORIES_SANS_ETAT = ['Logement', 'Cours particuliers'];

function lister_categories(PDO $pdo): array
{
    return $pdo->query('SELECT id_categorie, nom FROM categorie ORDER BY nom')->fetchAll();
}

function trouver_categorie(PDO $pdo, int $idCategorie): ?array
{
    $stmt = $pdo->prepare('SELECT id_categorie, nom FROM categorie WHERE id_categorie = :id');
    $stmt->execute([':id' => $idCategorie]);
    return $stmt->fetch() ?: null;
}

function trouver_annonce(PDO $pdo, int $idAnnonce): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM annonce WHERE id_annonce = :id');
    $stmt->execute([':id' => $idAnnonce]);
    return $stmt->fetch() ?: null;
}

// Toutes les annonces d'un utilisateur, tous statuts confondus.
function lister_annonces_utilisateur(PDO $pdo, int $idUtilisateur): array
{
    $sql = 'SELECT a.id_annonce, a.titre, a.prix, a.statut, a.date_publication,
                   c.nom AS categorie
            FROM annonce a
            JOIN categorie c ON c.id_categorie = a.id_categorie
            WHERE a.id_utilisateur = :id
            ORDER BY a.date_publication DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $idUtilisateur]);
    return $stmt->fetchAll();
}

function inserer_annonce(PDO $pdo, int $idUtilisateur, array $d): int
{
    $sql = 'INSERT INTO annonce (titre, description, prix, etat, ville, id_utilisateur, id_categorie)
            VALUES (:titre, :description, :prix, :etat, :ville, :id_utilisateur, :id_categorie)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titre'          => $d['titre'],
        ':description'    => $d['description'],
        ':prix'           => $d['prix'],
        ':etat'           => $d['etat'],
        ':ville'          => $d['ville'],
        ':id_utilisateur' => $idUtilisateur,
        ':id_categorie'   => $d['id_categorie'],
    ]);
    return (int) $pdo->lastInsertId();
}

function mettre_a_jour_annonce(PDO $pdo, int $idAnnonce, array $d): void
{
    $sql = 'UPDATE annonce
            SET titre = :titre, description = :description, prix = :prix,
                etat = :etat, ville = :ville, id_categorie = :id_categorie
            WHERE id_annonce = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titre'        => $d['titre'],
        ':description'  => $d['description'],
        ':prix'         => $d['prix'],
        ':etat'         => $d['etat'],
        ':ville'        => $d['ville'],
        ':id_categorie' => $d['id_categorie'],
        ':id'           => $idAnnonce,
    ]);
}

function changer_statut_annonce(PDO $pdo, int $idAnnonce, string $statut): void
{
    $stmt = $pdo->prepare('UPDATE annonce SET statut = :statut WHERE id_annonce = :id');
    $stmt->execute([':statut' => $statut, ':id' => $idAnnonce]);
}

// Valide la saisie d'un formulaire d'annonce.
// Retourne (erreurs, données nettoyées prêtes pour la base)
function valider_annonce(PDO $pdo, array $saisie): array
{
    $erreurs = [];

    $titre       = trim($saisie['titre'] ?? '');
    $description = trim($saisie['description'] ?? '');
    $ville       = trim($saisie['ville'] ?? '');
    $prixBrut    = str_replace(',', '.', trim($saisie['prix'] ?? ''));
    $idCategorie = (int) ($saisie['id_categorie'] ?? 0);
    $etat        = $saisie['etat'] ?? '';

    if ($titre === '') {
        $erreurs['titre'] = 'Le titre est obligatoire.';
    } elseif (mb_strlen($titre) > 100) {
        $erreurs['titre'] = 'Le titre ne doit pas dépasser 100 caractères.';
    }

    if ($description === '') {
        $erreurs['description'] = 'La description est obligatoire.';
    }

    if ($ville === '') {
        $erreurs['ville'] = 'La ville est obligatoire.';
    } elseif (mb_strlen($ville) > 100) {
        $erreurs['ville'] = 'La ville ne doit pas dépasser 100 caractères.';
    }

    if ($prixBrut === '' || !is_numeric($prixBrut)) {
        $erreurs['prix'] = 'Le prix doit être un nombre (0 pour un don).';
    } elseif ((float) $prixBrut < 0) {
        $erreurs['prix'] = 'Le prix ne peut pas être négatif.';
    } elseif ((float) $prixBrut > 999999.99) {
        $erreurs['prix'] = 'Le prix est trop élevé.';
    }

    $categorie = $idCategorie > 0 ? trouver_categorie($pdo, $idCategorie) : null;
    if ($categorie === null) {
        $erreurs['id_categorie'] = 'Choisissez une catégorie existante.';
    } else {
        $sansEtat = in_array($categorie['nom'], CATEGORIES_SANS_ETAT, true);
        if ($sansEtat) {
            $etat = null;
        } elseif (!array_key_exists($etat, ETATS)) {
            $erreurs['etat'] = 'Un objet doit avoir un état.';
        }
    }

    $donnees = [
        'titre'        => $titre,
        'description'  => $description,
        'ville'        => $ville,
        'prix'         => is_numeric($prixBrut) ? round((float) $prixBrut, 2) : null,
        'id_categorie' => $idCategorie,
        'etat'         => $etat === '' ? null : $etat,
    ];

    return [$erreurs, $donnees];
}
