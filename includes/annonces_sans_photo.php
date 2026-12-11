<?php
// Requête 9 : annonces en ligne sans aucune photo.
function annonces_en_ligne_sans_photo(PDO $pdo): array
{
    $st = $pdo->query(
        "SELECT a.id_annonce, a.titre, a.date_publication
         FROM annonce a
         LEFT JOIN photo p ON p.id_annonce = a.id_annonce
         WHERE a.statut = 'en_ligne' AND p.id_photo IS NULL
         ORDER BY a.id_annonce ASC"
    );
    return $st->fetchAll();
}
