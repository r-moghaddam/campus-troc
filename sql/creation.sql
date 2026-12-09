DROP DATABASE IF EXISTS campus_troc;
CREATE DATABASE campus_troc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_0900_ai_ci;
USE campus_troc;


-- ---------------------------------------------------------------------
-- Table utilisateur
-- ---------------------------------------------------------------------
CREATE TABLE utilisateur (
    id_utilisateur    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nom               VARCHAR(100)  NOT NULL,
    prenom            VARCHAR(100)  NOT NULL,
    email             VARCHAR(255)  NOT NULL,
    -- hash produit par password_hash() (60 caractères aujourd'hui et 255 par sécurité)
    mot_de_passe      VARCHAR(255)  NOT NULL,
    -- facultatif
    telephone         VARCHAR(20)   NULL,
    date_inscription  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    role              VARCHAR(20)   NOT NULL DEFAULT 'membre',

    CONSTRAINT pk_utilisateur PRIMARY KEY (id_utilisateur),
    -- l'email sert d'identifiant -> un seul compte par adresse
    CONSTRAINT uq_utilisateur_email UNIQUE (email),
    CONSTRAINT chk_utilisateur_role CHECK (role IN ('membre', 'admin'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ---------------------------------------------------------------------
-- Table catégorie
-- ---------------------------------------------------------------------
CREATE TABLE categorie (
    id_categorie  INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nom           VARCHAR(100)  NOT NULL,

    CONSTRAINT pk_categorie PRIMARY KEY (id_categorie),
    -- deux catégories ne peuvent pas avoir le même nom
    CONSTRAINT uq_categorie_nom UNIQUE (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ---------------------------------------------------------------------
-- Table annonce
-- ---------------------------------------------------------------------
CREATE TABLE annonce (
    id_annonce        INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    titre             VARCHAR(100)  NOT NULL,
    description       TEXT          NOT NULL,
    prix              DECIMAL(8,2)  NOT NULL DEFAULT 0,
    ville             VARCHAR(100)  NOT NULL,
    -- On met NULL pour un logement ou un service <- pas d'état
    etat              ENUM('comme_neuf', 'tres_bon_etat', 'bon_etat', 'etat_correct') NULL,
    statut            ENUM('en_ligne', 'reservee', 'vendue', 'retiree') NOT NULL DEFAULT 'en_ligne',
    date_publication  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur    INT UNSIGNED  NOT NULL,
    id_categorie      INT UNSIGNED  NOT NULL,

    CONSTRAINT pk_annonce PRIMARY KEY (id_annonce),

    -- Un prix ne peut pas être négatif (0 = don)
    CONSTRAINT chk_annonce_prix CHECK (prix >= 0),

    -- ON DELETE CASCADE : quand un utilisateur supprime son compte -> ses annonces sont supprimées avec lui.
    CONSTRAINT fk_annonce_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE,

    -- ON DELETE RESTRICT : on ne peut pas supprimer une catégorie qui contient encore des annonces.
    CONSTRAINT fk_annonce_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie (id_categorie) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ---------------------------------------------------------------------
-- Table photo
-- ---------------------------------------------------------------------
CREATE TABLE photo (
    id_photo         INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    id_annonce       INT UNSIGNED      NOT NULL,
    chemin           VARCHAR(255)      NOT NULL,
    ordre_affichage  TINYINT UNSIGNED  NOT NULL,

    CONSTRAINT pk_photo PRIMARY KEY (id_photo),
    -- une seule photo par position pour une même annonce
    CONSTRAINT uq_photo_ordre UNIQUE (id_annonce, ordre_affichage),
    -- 5 photos au maximum, numérotées à partir de 1
    CONSTRAINT chk_photo_ordre CHECK (ordre_affichage BETWEEN 1 AND 5),

    -- ON DELETE CASCADE : si une annonce est supprimée, ses photos le sont aussi
    CONSTRAINT fk_photo_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce (id_annonce) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ---------------------------------------------------------------------
-- Table favori
-- ---------------------------------------------------------------------
CREATE TABLE favori (
    id_utilisateur  INT UNSIGNED  NOT NULL,
    id_annonce      INT UNSIGNED  NOT NULL,
    date_ajout      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- la clé primaire empêche de mettre deux fois la même annonce en favori
    CONSTRAINT pk_favori PRIMARY KEY (id_utilisateur, id_annonce),

    -- ON DELETE CASCADE : si l'utilisateur supprime son compte, ses favoris disparaissent
    CONSTRAINT fk_favori_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    -- ON DELETE CASCADE : si l'annonce est supprimée, elle disparaît des favoris
    CONSTRAINT fk_favori_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce (id_annonce) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ---------------------------------------------------------------------
-- Table message
-- ---------------------------------------------------------------------
CREATE TABLE message (
    id_message       INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    id_expediteur    INT UNSIGNED  NOT NULL,
    id_destinataire  INT UNSIGNED  NOT NULL,
    id_annonce       INT UNSIGNED  NOT NULL,
    contenu          TEXT          NOT NULL,
    date_envoi       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    est_lu           BOOLEAN       NOT NULL DEFAULT FALSE,

    CONSTRAINT pk_message PRIMARY KEY (id_message),
    -- Un message ne peut pas être vide
    CONSTRAINT chk_message_contenu CHECK (CHAR_LENGTH(TRIM(contenu)) > 0),

    -- ON DELETE CASCADE : un utilisateur peut supprimer son compte et ses messages (envoyés ou reçus) n'ont plus de sens sans lui. On les supprime pour ne laisser aucune ligne orpheline.
    CONSTRAINT fk_message_expediteur FOREIGN KEY (id_expediteur)
        REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE,
    CONSTRAINT fk_message_destinataire FOREIGN KEY (id_destinataire)
        REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE,

    -- ON DELETE CASCADE : si l'annonce disparaît (par exemple quand son auteur supprime son compte), la conversation associée disparaît aussi.
    CONSTRAINT fk_message_annonce FOREIGN KEY (id_annonce)
        REFERENCES annonce (id_annonce) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Règle « on ne s'envoie pas de message à soi-même ». On utilise deux triggers, à l'insertion et à la modification.
DELIMITER //
CREATE TRIGGER trg_message_pas_soi_meme_insert
BEFORE INSERT ON message
FOR EACH ROW
BEGIN
    IF NEW.id_expediteur = NEW.id_destinataire THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Un utilisateur ne peut pas s''envoyer un message';
    END IF;
END//

CREATE TRIGGER trg_message_pas_soi_meme_update
BEFORE UPDATE ON message
FOR EACH ROW
BEGIN
    IF NEW.id_expediteur = NEW.id_destinataire THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Un utilisateur ne peut pas s''envoyer un message';
    END IF;
END//
DELIMITER ;
