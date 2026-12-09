<?php
// À inclure dans les pages qui en ont besoin : require_once __DIR__ . '/includes/utilisateurs.php';

function trouverUtilisateur(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare('
        SELECT id_utilisateur, nom, prenom, email, mot_de_passe, telephone, date_inscription, role
        FROM utilisateur
        WHERE id_utilisateur = ?
    ');
    $requete->execute([$id]);
    $utilisateur = $requete->fetch();
    return $utilisateur === false ? null : $utilisateur;
}

function trouverUtilisateurParEmail(PDO $pdo, string $email): ?array
{
    $requete = $pdo->prepare('
        SELECT id_utilisateur, prenom, mot_de_passe, role
        FROM utilisateur
        WHERE email = ?
    ');
    $requete->execute([$email]);
    $utilisateur = $requete->fetch();
    return $utilisateur === false ? null : $utilisateur;
}

// L'email est-il déjà utilisé par un compte ?
function emailDejaUtilise(PDO $pdo, string $email): bool
{
    $requete = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = ?');
    $requete->execute([$email]);
    return $requete->fetchColumn() > 0;
}

// Crée un compte et renvoie son identifiant. Le rôle est "membre" par défaut dans la base.
function creerUtilisateur(PDO $pdo, string $nom, string $prenom, string $email, ?string $telephone, string $motDePasse): int
{
    $requete = $pdo->prepare('
        INSERT INTO utilisateur (nom, prenom, email, telephone, mot_de_passe)
        VALUES (?, ?, ?, ?, ?)
    ');
    $requete->execute([$nom, $prenom, $email, $telephone, password_hash($motDePasse, PASSWORD_DEFAULT)]);
    return (int) $pdo->lastInsertId();
}

function modifierUtilisateur(PDO $pdo, int $id, string $nom, string $prenom, string $email, ?string $telephone): void
{
    $requete = $pdo->prepare('
        UPDATE utilisateur
        SET nom = ?, prenom = ?, email = ?, telephone = ?
        WHERE id_utilisateur = ?
    ');
    $requete->execute([$nom, $prenom, $email, $telephone, $id]);
}

function modifierMotDePasse(PDO $pdo, int $id, string $motDePasse): void
{
    $requete = $pdo->prepare('UPDATE utilisateur SET mot_de_passe = ? WHERE id_utilisateur = ?');
    $requete->execute([password_hash($motDePasse, PASSWORD_DEFAULT), $id]);
}

// Supprime le compte. Grâce aux ON DELETE CASCADE de creation.sql.
// MySQL supprime aussi ses annonces (et leurs photos), ses favoris et ses messages.
function supprimerUtilisateur(PDO $pdo, int $id): void
{
    $requete = $pdo->prepare('DELETE FROM utilisateur WHERE id_utilisateur = ?');
    $requete->execute([$id]);
}
