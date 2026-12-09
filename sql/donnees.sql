-- =====================================================================
-- Campus Troc : jeu de données de test (donnees.sql)
-- À exécuter après creation.sql.
-- Tous les comptes ont le mot de passe Campus2026!
-- Données fictives (domaine example.com réservé aux exemples).
-- =====================================================================

USE campus_troc;
SET NAMES utf8mb4;


-- ---------------------------------------------------------------------
-- Utilisateurs : 20 comptes, dont 2 administrateurs (2 et 20)
-- Inscriptions entre septembre 2025 et août 2026, avant toute annonce.
-- ---------------------------------------------------------------------
INSERT INTO utilisateur
    (id_utilisateur, nom, prenom, email, mot_de_passe, telephone, date_inscription, role)
VALUES
(1, 'Martin', 'Lucas', 'lucas.martin@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000001', '2025-09-02 10:12:00', 'membre'),
(2, 'Dupont', 'Sarah', 'sarah.dupont@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000002', '2025-09-03 14:30:00', 'admin'),
(3, 'Bernard', 'Adam', 'adam.bernard@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000003', '2025-09-10 09:05:00', 'membre'),
(4, 'Petit', 'Ines', 'ines.petit@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, '2025-09-15 18:22:00', 'membre'),
(5, 'Robert', 'Yanis', 'yanis.robert@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000005', '2025-10-01 11:47:00', 'membre'),
(6, 'Richard', 'Lina', 'lina.richard@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000006', '2025-10-12 20:15:00', 'membre'),
(7, 'Durand', 'Mehdi', 'mehdi.durand@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000007', '2025-11-04 16:03:00', 'membre'),
(8, 'Moreau', 'Nour', 'nour.moreau@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000008', '2025-11-20 08:40:00', 'membre'),
(9, 'Simon', 'Amine', 'amine.simon@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, '2026-01-08 13:10:00', 'membre'),
(10, 'Laurent', 'Maya', 'maya.laurent@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000010', '2026-01-19 19:55:00', 'membre'),
(11, 'Lefebvre', 'Rayan', 'rayan.lefebvre@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000011', '2026-02-02 10:30:00', 'membre'),
(12, 'Michel', 'Aya', 'aya.michel@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000012', '2026-02-25 15:18:00', 'membre'),
(13, 'Garcia', 'Noah', 'noah.garcia@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, '2026-03-10 12:00:00', 'membre'),
(14, 'David', 'Yasmine', 'yasmine.david@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000014', '2026-04-03 17:42:00', 'membre'),
(15, 'Bertrand', 'Ilyes', 'ilyes.bertrand@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000015', '2026-05-14 09:26:00', 'membre'),
(16, 'Roux', 'Louna', 'louna.roux@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000016', '2026-06-01 21:08:00', 'membre'),
(17, 'Vincent', 'Sami', 'sami.vincent@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', NULL, '2026-06-22 14:50:00', 'membre'),
(18, 'Fournier', 'Jade', 'jade.fournier@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000018', '2026-07-09 11:33:00', 'membre'),
(19, 'Girard', 'Karim', 'karim.girard@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000019', '2026-08-18 18:05:00', 'membre'),
(20, 'Fontaine', 'Imane', 'imane.fontaine@example.com', '$2y$10$ouvEivQIfYRkOKIAtBPjreL14vwSmm8UmguDa97fTdmnahXXhlmv2', '0600000020', '2026-08-28 10:00:00', 'admin');


-- ---------------------------------------------------------------------
-- Catégories
-- 8 Logement et 9 Cours particuliers : annonces sans état.
-- 10 Billetterie : volontairement vide (pour la requête 8).
-- ---------------------------------------------------------------------
INSERT INTO categorie (id_categorie, nom)
VALUES
(1, 'Livres et cours'),
(2, 'Informatique'),
(3, 'Téléphonie'),
(4, 'Mobilier'),
(5, 'Électroménager'),
(6, 'Vêtements'),
(7, 'Sport et loisirs'),
(8, 'Logement'),
(9, 'Cours particuliers'),
(10, 'Billetterie');


-- ---------------------------------------------------------------------
-- Annonces
-- ---------------------------------------------------------------------
INSERT INTO annonce
    (id_annonce, titre, description, prix, ville, etat, statut, date_publication, id_utilisateur, id_categorie)
VALUES
-- Livres et cours (1)
(1,  'Livre Analyse L1', 'Manuel d''analyse pour la première année, quelques annotations au crayon.', 15.00, 'Paris', 'bon_etat', 'vendue', '2026-09-02 10:15:00', 3, 1),
(2,  'Lot d''annales de partiels', 'Annales de maths et de physique de L1, à récupérer près de la BU.', 0.00, 'Saint-Denis', 'etat_correct', 'en_ligne', '2026-09-03 18:40:00', 4, 1),
(23, 'Calculatrice graphique Casio', 'Calculatrice graphique avec mode examen, livrée avec son câble.', 45.00, 'Créteil', 'tres_bon_etat', 'en_ligne', '2026-10-12 09:30:00', 7, 1),
(29, 'Lot de romans de poche', 'Une dizaine de romans classiques au programme de lettres.', 5.00, 'Saint-Denis', 'etat_correct', 'en_ligne', '2026-11-08 16:05:00', 13, 1),

-- Informatique (2)
(3,  'Ordinateur portable Lenovo ThinkPad', 'ThinkPad 14 pouces, 16 Go de RAM, SSD 512 Go, batterie récente.', 320.00, 'Paris', 'tres_bon_etat', 'en_ligne', '2026-09-05 14:20:00', 5, 2),
(4,  'Écran 24 pouces', 'Écran Full HD avec câble HDMI, idéal pour un double affichage.', 80.00, 'Saint-Denis', 'bon_etat', 'en_ligne', '2026-09-07 11:00:00', 6, 2),
(5,  'Clavier mécanique', 'Clavier mécanique AZERTY rétroéclairé, utilisé deux mois.', 35.00, 'Paris', 'comme_neuf', 'reservee', '2026-09-08 20:10:00', 7, 2),
(24, 'Souris sans fil', 'Souris sans fil avec récepteur USB, piles fournies.', 10.00, 'Paris', 'bon_etat', 'en_ligne', '2026-10-15 13:45:00', 8, 2),
(25, 'Disque dur externe 1 To', 'Disque dur USB 3.0, formaté et vide.', 40.00, 'Saint-Denis', 'tres_bon_etat', 'vendue', '2026-10-18 17:25:00', 9, 2),

-- Téléphonie (3)
(6,  'iPhone 12 128 Go', 'Téléphone débloqué, écran sans rayure, batterie à 85 %.', 290.00, 'Créteil', 'bon_etat', 'vendue', '2026-09-10 12:30:00', 8, 3),
(7,  'Chargeur USB-C 65 W', 'Chargeur rapide compatible téléphone et ordinateur portable.', 12.00, 'Paris', 'tres_bon_etat', 'en_ligne', '2026-09-12 08:50:00', 9, 3),
(28, 'Samsung Galaxy A52', 'Téléphone avec coque et verre trempé, quelques traces d''usure.', 150.00, 'Paris', 'bon_etat', 'en_ligne', '2026-11-02 19:15:00', 12, 3),

-- Mobilier (4)
(8,  'Bureau en bois 120 x 60', 'Bureau solide avec un tiroir, à démonter sur place.', 45.00, 'Saint-Denis', 'bon_etat', 'en_ligne', '2026-09-14 15:00:00', 10, 4),
(9,  'Chaise de bureau ergonomique', 'Chaise réglable en hauteur avec accoudoirs, très confortable.', 40.00, 'Paris', 'tres_bon_etat', 'en_ligne', '2026-09-15 10:40:00', 11, 4),
(10, 'Étagère cube 4 cases', 'Étagère blanche à donner, quelques traces sur le dessus.', 0.00, 'Nanterre', 'etat_correct', 'retiree', '2026-09-17 17:55:00', 12, 4),
(26, 'Lampe de bureau LED', 'Lampe à intensité réglable, je la donne car je déménage.', 0.00, 'Paris', 'bon_etat', 'en_ligne', '2026-10-22 21:00:00', 10, 4),

-- Électroménager (5)
(11, 'Micro-ondes 20 L', 'Micro-ondes simple et propre, fonctionne parfaitement.', 30.00, 'Paris', 'bon_etat', 'vendue', '2026-09-18 09:10:00', 13, 5),
(12, 'Bouilloire électrique', 'Bouilloire 1,7 L à donner, un peu entartrée mais fonctionnelle.', 0.00, 'Saint-Denis', 'etat_correct', 'en_ligne', '2026-09-20 14:35:00', 14, 5),
(13, 'Mini-frigo 45 L', 'Petit réfrigérateur parfait pour une chambre étudiante.', 60.00, 'Créteil', 'tres_bon_etat', 'en_ligne', '2026-09-22 18:20:00', 15, 5),

-- Vêtements (6)
(14, 'Blouse de chimie taille M', 'Blouse blanche en coton, portée pour un seul semestre de TP.', 8.00, 'Saint-Denis', 'tres_bon_etat', 'en_ligne', '2026-09-24 12:00:00', 16, 6),
(15, 'Doudoune homme taille L', 'Doudoune chaude et légère, noire, sans défaut.', 35.00, 'Paris', 'bon_etat', 'en_ligne', '2026-09-26 16:45:00', 17, 6),

-- Sport et loisirs (7)
(16, 'Vélo de ville', 'Vélo 7 vitesses avec antivol et éclairage, révisé en août.', 90.00, 'Paris', 'bon_etat', 'reservee', '2026-09-28 11:20:00', 18, 7),
(17, 'Deux raquettes de badminton', 'Deux raquettes avec housse et trois volants.', 15.00, 'Nanterre', 'tres_bon_etat', 'en_ligne', '2026-10-01 19:30:00', 19, 7),
(27, 'Tapis de yoga', 'Tapis antidérapant de 6 mm, acheté cette année.', 10.00, 'Nanterre', 'comme_neuf', 'en_ligne', '2026-10-27 08:15:00', 11, 7),

-- Logement (8) : pas d'état
(18, 'Studio meublé 18 m² près du campus', 'Studio meublé à 5 minutes à pied du campus, loyer charges comprises.', 450.00, 'Saint-Denis', NULL, 'en_ligne', '2026-10-02 10:00:00', 20, 8),
(19, 'Chambre en colocation', 'Chambre dans un T4 avec deux étudiants, cuisine équipée.', 380.00, 'Paris', NULL, 'reservee', '2026-10-04 15:30:00', 3, 8),
(30, 'Chambre libre en janvier dans un T3', 'Chambre de 12 m² disponible au second semestre, proche du tram.', 420.00, 'Créteil', NULL, 'en_ligne', '2026-11-15 20:40:00', 14, 8),

-- Cours particuliers (9) : pas d'état, prix à l'heure
(20, 'Cours de maths niveau L1 et L2', 'Étudiant en master propose du soutien en analyse et algèbre, prix à l''heure.', 15.00, 'Paris', NULL, 'en_ligne', '2026-10-06 17:00:00', 4, 9),
(21, 'Préparation au TOEIC', 'Cours d''anglais pour préparer le TOEIC, exercices fournis, prix à l''heure.', 18.00, 'Saint-Denis', NULL, 'en_ligne', '2026-10-08 13:10:00', 5, 9),
(22, 'Entraide gratuite en SQL', 'Je propose une séance gratuite pour revoir les jointures avant les partiels.', 0.00, 'Paris', NULL, 'retiree', '2026-10-10 18:25:00', 6, 9);


-- ---------------------------------------------------------------------
-- Photos : 25 annonces sur 30 ont des photos.
-- Les annonces 26 à 30 n'en ont pas (pour la requête 9).
-- ---------------------------------------------------------------------
INSERT INTO photo (id_annonce, chemin, ordre_affichage) VALUES
(1,  'uploads/annonces/1_1.jpg', 1),
(1,  'uploads/annonces/1_2.jpg', 2),
(2,  'uploads/annonces/2_1.jpg', 1),
(3,  'uploads/annonces/3_1.jpg', 1),
(3,  'uploads/annonces/3_2.jpg', 2),
(4,  'uploads/annonces/4_1.jpg', 1),
(5,  'uploads/annonces/5_1.jpg', 1),
(6,  'uploads/annonces/6_1.jpg', 1),
(7,  'uploads/annonces/7_1.jpg', 1),
(8,  'uploads/annonces/8_1.jpg', 1),
(8,  'uploads/annonces/8_2.jpg', 2),
(9,  'uploads/annonces/9_1.jpg', 1),
(10, 'uploads/annonces/10_1.jpg', 1),
(11, 'uploads/annonces/11_1.jpg', 1),
(12, 'uploads/annonces/12_1.jpg', 1),
(13, 'uploads/annonces/13_1.jpg', 1),
(14, 'uploads/annonces/14_1.jpg', 1),
(15, 'uploads/annonces/15_1.jpg', 1),
(16, 'uploads/annonces/16_1.jpg', 1),
(17, 'uploads/annonces/17_1.jpg', 1),
(18, 'uploads/annonces/18_1.jpg', 1),
(19, 'uploads/annonces/19_1.jpg', 1),
(20, 'uploads/annonces/20_1.jpg', 1),
(21, 'uploads/annonces/21_1.jpg', 1),
(22, 'uploads/annonces/22_1.jpg', 1),
(23, 'uploads/annonces/23_1.jpg', 1),
(24, 'uploads/annonces/24_1.jpg', 1),
(25, 'uploads/annonces/25_1.jpg', 1);


-- ---------------------------------------------------------------------
-- Favoris : 30 favoris. Jamais sur sa propre annonce. Toujours après la publication de l'annonce et l'inscription de l'utilisateur.
-- ---------------------------------------------------------------------
INSERT INTO favori (id_utilisateur, id_annonce, date_ajout) VALUES
(2 , 1 , '2026-11-03 10:00:00'),
(6 , 1 , '2026-11-04 11:30:00'),
(1 , 2 , '2026-11-02 12:00:00'),
(7 , 2 , '2026-11-05 09:15:00'),
(1 , 3 , '2026-11-03 14:20:00'),
(8 , 3 , '2026-11-06 08:45:00'),
(2 , 4 , '2026-11-04 16:10:00'),
(9 , 4 , '2026-11-07 10:25:00'),
(3 , 5 , '2026-11-06 13:00:00'),
(10, 5 , '2026-11-08 11:40:00'),
(1 , 6 , '2026-11-06 15:30:00'),
(11, 6 , '2026-11-09 09:00:00'),
(4 , 7 , '2026-11-08 12:15:00'),
(12, 7 , '2026-11-10 10:10:00'),
(2 , 8 , '2026-11-08 17:00:00'),
(13, 8 , '2026-11-11 08:30:00'),
(5 , 9 , '2026-11-09 14:00:00'),
(14, 9 , '2026-11-12 09:45:00'),
(3 , 10, '2026-11-10 16:20:00'),
(15, 10, '2026-11-13 11:10:00'),
(6 , 11, '2026-11-11 13:35:00'),
(16, 11, '2026-11-14 10:00:00'),
(4 , 12, '2026-11-12 15:50:00'),
(17, 12, '2026-11-15 09:20:00'),
(7 , 13, '2026-11-13 12:40:00'),
(18, 13, '2026-11-16 08:55:00'),
(8 , 14, '2026-11-14 14:15:00'),
(19, 14, '2026-11-17 10:30:00'),
(9 , 15, '2026-11-15 16:45:00'),
(20, 15, '2026-11-18 09:05:00');

-- ---------------------------------------------------------------------
-- Messages : 20 messages, 9 conversations.
-- Dans chaque conversation, le vendeur est l'auteur de l'annonce. Les messages alternent entre l'acheteur et le vendeur et sont tous envoyés après la publication de l'annonce.
-- ---------------------------------------------------------------------
INSERT INTO message (id_message, id_expediteur, id_destinataire, id_annonce, contenu, date_envoi, est_lu) VALUES
(1, 4, 3, 1, 'Bonjour, votre annonce est toujours disponible ?', '2026-09-02 11:15:00', TRUE),
(2, 3, 4, 1, 'Oui, toujours disponible ! Vous pouvez passer sur le campus cette semaine.', '2026-09-02 12:45:00', TRUE),
(3, 4, 3, 1, 'Super, je peux venir jeudi à 17h devant la bibliothèque ?', '2026-09-02 15:15:00', TRUE),
(4, 3, 4, 1, 'Jeudi 17h, c''est parfait. À jeudi !', '2026-09-02 17:15:00', FALSE),
(5, 5, 4, 2, 'Bonjour, c''est bien gratuit ? Je suis intéressé.', '2026-09-03 19:10:00', TRUE),
(6, 4, 5, 2, 'Oui, c''est un don. Il faut juste venir le récupérer.', '2026-09-03 21:40:00', FALSE),
(7, 6, 5, 3, 'Salut, tu peux m''en dire plus sur l''état ?', '2026-09-05 15:05:00', TRUE),
(8, 5, 6, 3, 'Bien sûr, il est en très bon état, juste quelques traces d''usage.', '2026-09-05 17:40:00', TRUE),
(9, 6, 5, 3, 'Merci, je réfléchis et je te redis ça demain.', '2026-09-05 20:20:00', FALSE),
(10, 8, 7, 5, 'Bonjour, est-ce que le prix est négociable ?', '2026-09-08 22:10:00', TRUE),
(11, 7, 8, 5, 'Je peux baisser un peu si vous le prenez rapidement.', '2026-09-09 02:50:00', TRUE),
(12, 8, 7, 5, 'D''accord, je vous le prends ce week-end.', '2026-09-09 07:50:00', FALSE),
(13, 11, 10, 8, 'Bonjour, serait-il possible de venir voir ce week-end ?', '2026-09-14 16:30:00', TRUE),
(14, 10, 11, 8, 'Oui, samedi après-midi me convient, je vous confirme l''heure.', '2026-09-14 23:20:00', TRUE),
(15, 14, 13, 11, 'Bonjour, vous livrez ou je dois venir le chercher ?', '2026-09-18 10:25:00', TRUE),
(16, 13, 14, 11, 'Je ne livre pas, mais on peut se retrouver à la fac.', '2026-09-18 13:10:00', FALSE),
(17, 17, 16, 14, 'Bonjour, la blouse est-elle en bon état ?', '2026-09-24 13:40:00', TRUE),
(18, 16, 17, 14, 'Oui, elle est en très bon état, je ne l''ai portée qu''un semestre.', '2026-09-24 17:30:00', TRUE),
(19, 20, 19, 17, 'Bonjour, accepteriez-vous un échange contre un autre objet ?', '2026-10-01 22:00:00', FALSE),
(20, 5, 4, 20, 'Bonjour, je suis intéressé, quand pouvons-nous nous voir ?', '2026-10-06 18:00:00', FALSE);
