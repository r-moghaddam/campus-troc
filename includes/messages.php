<?php
// Requêtes sur la table message.
// La fonction ci-dessous est déjà utilisée dans header.php (la pastille du menu). Ne pas la modifier ou renommer.

// Nombre de messages non lus reçus par un utilisateur
function compterMessagesNonLus(PDO $pdo, int $idUtilisateur): int
{
    $requete = $pdo->prepare('
        SELECT COUNT(*)
        FROM message
        WHERE id_destinataire = ? AND est_lu = FALSE
    ');
    $requete->execute([$idUtilisateur]);
    return (int) $requete->fetchColumn();
}