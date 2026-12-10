<?php
// Requêtes sur la table message
// La fonction ci-dessous est déjà utilisée par header.php (la pastille du menu).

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

const MESSAGE_MAX = 2000;

// Liste des conversations : une par couple (annonce, interlocuteur).
// Pour un message, l'interlocuteur est l'autre personne : expéditeur + destinataire - moi.
function messages_conversations(PDO $pdo, int $idUtilisateur): array
{
    $st = $pdo->prepare(
        'SELECT c.id_annonce, c.id_interlocuteur, c.dernier_message, c.nb_non_lus,
                a.titre, a.statut, u.prenom, u.nom
         FROM (
             SELECT m.id_annonce,
                    (m.id_expediteur + m.id_destinataire - :moi1) AS id_interlocuteur,
                    MAX(m.date_envoi) AS dernier_message,
                    SUM(CASE WHEN m.id_destinataire = :moi2 AND m.est_lu = 0 THEN 1 ELSE 0 END) AS nb_non_lus
             FROM message m
             WHERE m.id_expediteur = :moi3 OR m.id_destinataire = :moi4
             GROUP BY m.id_annonce, id_interlocuteur
         ) c
         JOIN annonce a ON a.id_annonce = c.id_annonce
         JOIN utilisateur u ON u.id_utilisateur = c.id_interlocuteur
         ORDER BY c.dernier_message DESC'
    );
    $st->execute(['moi1' => $idUtilisateur, 'moi2' => $idUtilisateur, 'moi3' => $idUtilisateur,
                  'moi4' => $idUtilisateur]);
    return $st->fetchAll();
}

// Messages échangés entre moi et un interlocuteur au sujet d'une annonce, du plus ancien au plus récent.
function messages_fil(PDO $pdo, int $idAnnonce, int $moi, int $autre): array
{
    $st = $pdo->prepare(
        'SELECT m.id_message, m.contenu, m.date_envoi, m.est_lu, m.id_expediteur
         FROM message m
         WHERE m.id_annonce = :a
           AND ((m.id_expediteur = :moi1 AND m.id_destinataire = :autre1)
             OR (m.id_expediteur = :autre2 AND m.id_destinataire = :moi2))
         ORDER BY m.date_envoi ASC, m.id_message ASC'
    );
    $st->execute(['a' => $idAnnonce, 'moi1' => $moi, 'autre1' => $autre, 'autre2' => $autre, 'moi2' => $moi]);
    return $st->fetchAll();
}

function messages_conversation_existe(PDO $pdo, int $idAnnonce, int $moi, int $autre): bool
{
    return count(messages_fil($pdo, $idAnnonce, $moi, $autre)) > 0;
}

// Les messages reçus de cet interlocuteur, dans cette conversation, passent à "lu".
function messages_marquer_lus(PDO $pdo, int $idAnnonce, int $moi, int $autre): void
{
    $st = $pdo->prepare(
        'UPDATE message SET est_lu = 1
         WHERE id_annonce = :a AND id_destinataire = :moi AND id_expediteur = :autre AND est_lu = 0'
    );
    $st->execute(['a' => $idAnnonce, 'moi' => $moi, 'autre' => $autre]);
}

// Renvoie un message d'erreur ou null si le texte est valide.
function messages_valider_contenu(string $contenu): ?string
{
    $contenu = trim($contenu);
    if ($contenu === '') {
        return 'Le message ne peut pas être vide.';
    }
    if (mb_strlen($contenu) > MESSAGE_MAX) {
        return 'Le message ne peut pas dépasser ' . MESSAGE_MAX . ' caractères.';
    }
    return null;
}

function messages_envoyer(PDO $pdo, int $idAnnonce, int $expediteur, int $destinataire, string $contenu): void
{
    $st = $pdo->prepare(
        'INSERT INTO message (id_expediteur, id_destinataire, id_annonce, contenu)
         VALUES (:exp, :dest, :a, :contenu)'
    );
    $st->execute(['exp' => $expediteur, 'dest' => $destinataire, 'a' => $idAnnonce, 'contenu' => trim($contenu)]);
}
