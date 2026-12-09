<?php
// $_SESSION['utilisateur'] = ['id_utilisateur' => …, 'prenom' => …, 'role' => …];
//
// En haut d'une page protégée :
//     $utilisateur = exigerConnexion();        // réservée aux membres connectés
//     $utilisateur = exigerRole(['admin']);    // réservée aux administrateurs

// Le tableau de l'utilisateur connecté ou null
function utilisateurConnecte(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

// L'utilisateur connecté a-t-il l'un de ces rôles?
function aLeRole(array $roles): bool
{
    $utilisateur = utilisateurConnecte();
    return $utilisateur !== null && in_array($utilisateur['role'], $roles, true);
}

// redirige vers la connexion si personne n'est connecté.
function exigerConnexion(): array
{
    $utilisateur = utilisateurConnecte();

    if ($utilisateur === null) {
        $_SESSION['retour'] = $_SERVER['REQUEST_URI'];
        ajouterFlash('erreur', 'Connectez-vous pour accéder à cette page.');
        rediriger('connexion.php');
    }

    return $utilisateur;
}

// Refuse accès (page 403) si l'utilisateur n'a aucun des rôles demandés.
function exigerRole(array $roles): array
{
    $utilisateur = exigerConnexion();

    if (!in_array($utilisateur['role'], $roles, true)) {
        accesRefuse('Vous n\'avez pas les droits nécessaires pour accéder à cette page.');
    }

    return $utilisateur;
}
