USE campus_troc;

-- Requête 1 : Accueil
-- Les 10 annonces en ligne les plus récentes, avec le nom de leur catégorie.
SELECT a.id_annonce, a.titre, a.prix, a.ville, a.date_publication, c.nom AS categorie
FROM annonce a
JOIN categorie c ON c.id_categorie = a.id_categorie
WHERE a.statut = 'en_ligne'
ORDER BY a.date_publication DESC
LIMIT 10;

-- Requête 2 : Page d'une catégorie
-- Les annonces en ligne de la catégorie « Informatique » de la moins chère à la plus chère.
SELECT a.id_annonce, a.titre, a.prix, a.ville, a.etat, a.date_publication
FROM annonce a
JOIN categorie c ON c.id_categorie = a.id_categorie
WHERE a.statut = 'en_ligne'
  AND c.nom = 'Informatique'
ORDER BY a.prix ASC;

-- Requête 3 : Recherche
-- Les annonces en ligne dont le titre ou la description contient « bureau », pour 50 € maximum.
SELECT a.id_annonce, a.titre, a.prix, a.ville, c.nom AS categorie
FROM annonce a
JOIN categorie c ON c.id_categorie = a.id_categorie
WHERE a.statut = 'en_ligne'
  AND (a.titre LIKE '%bureau%' OR a.description LIKE '%bureau%')
  AND a.prix <= 50
ORDER BY a.prix ASC;

-- Requête 4 : Page d'une annonce
-- Toutes les informations de l'annonce n°8, sa catégorie, et le prénom, le nom et le téléphone du vendeur.
SELECT a.*, c.nom AS categorie, u.prenom AS prenom_vendeur, u.nom AS nom_vendeur, u.telephone AS telephone_vendeur
FROM annonce a
JOIN categorie c ON c.id_categorie = a.id_categorie
JOIN utilisateur u ON u.id_utilisateur = a.id_utilisateur
WHERE a.id_annonce = 8;

-- Les photos de l'annonce n°8, dans leur ordre d'affichage.
SELECT p.chemin, p.ordre_affichage
FROM photo p
WHERE p.id_annonce = 8
ORDER BY p.ordre_affichage ASC;

-- Requête 5 : Mes favoris
-- Les annonces mises en favori par l'utilisateur n°2, de la plus récemment ajoutée à la plus ancienne.
SELECT a.id_annonce, a.titre, a.prix, a.statut, f.date_ajout
FROM favori f
JOIN annonce a ON a.id_annonce = f.id_annonce
WHERE f.id_utilisateur = 2
ORDER BY f.date_ajout DESC;

-- Requête 6 : Messagerie
-- Le nombre de messages non lus de chaque utilisateur qui en a au moins un.
SELECT u.id_utilisateur, u.prenom, u.nom, COUNT(*) AS nb_non_lus
FROM message m
JOIN utilisateur u ON u.id_utilisateur = m.id_destinataire
WHERE m.est_lu = FALSE
GROUP BY u.id_utilisateur, u.prenom, u.nom
ORDER BY nb_non_lus DESC;

-- Requête 7 : Conversation
-- Les messages échangés au sujet de l'annonce n°3, du plus ancien au plus récent avec le prénom de l'expéditeur et celui du destinataire.
SELECT m.date_envoi, e.prenom AS expediteur, d.prenom AS destinataire, m.contenu, m.est_lu
FROM message m
JOIN utilisateur e ON e.id_utilisateur = m.id_expediteur
JOIN utilisateur d ON d.id_utilisateur = m.id_destinataire
WHERE m.id_annonce = 3
ORDER BY m.date_envoi ASC;

-- Requête 8 : Administration
-- Le nombre d'annonces de chaque catégorie, y compris les catégories qui n'en ont aucune.
SELECT c.id_categorie, c.nom AS categorie, COUNT(a.id_annonce) AS nb_annonces
FROM categorie c
LEFT JOIN annonce a ON a.id_categorie = c.id_categorie
GROUP BY c.id_categorie, c.nom
ORDER BY nb_annonces DESC, c.nom ASC;

-- Requête 9 : Administration
-- Les annonces en ligne qui n'ont aucune photo.
SELECT a.id_annonce, a.titre, a.date_publication
FROM annonce a
LEFT JOIN photo p ON p.id_annonce = a.id_annonce
WHERE a.statut = 'en_ligne'
  AND p.id_photo IS NULL
ORDER BY a.id_annonce ASC;

-- Requête 10 : Statistiques
-- Le prix moyen des annonces en ligne de chaque catégorie, sans compter les dons.
SELECT c.nom AS categorie, ROUND(AVG(a.prix), 2) AS prix_moyen
FROM annonce a
JOIN categorie c ON c.id_categorie = a.id_categorie
WHERE a.statut = 'en_ligne'
  AND a.prix > 0
GROUP BY c.id_categorie, c.nom
ORDER BY prix_moyen DESC;
