-- ============================================================
-- POULET CHIC — Schéma base de données MySQL
-- Encodage : utf8mb4 | Moteur : InnoDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS `poulet_chic_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `poulet_chic_db`;

-- ── Utilisateurs ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id`                 INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `nom`                VARCHAR(120)     NOT NULL,
  `email`              VARCHAR(180)     NOT NULL UNIQUE,
  `mot_de_passe`       VARCHAR(255)     NOT NULL COMMENT 'Hash bcrypt',
  `telephone`          VARCHAR(30)      NOT NULL DEFAULT '',
  `role`               ENUM('admin','gerant','client','livreur') NOT NULL DEFAULT 'client',
  `statut_compte`      ENUM('actif','suspendu','desactive')      NOT NULL DEFAULT 'actif',
  `derniere_connexion` DATETIME         DEFAULT NULL,
  `cree_le`            DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_role`   (`role`),
  INDEX `idx_statut` (`statut_compte`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Produits ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `produits` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `nom`         VARCHAR(150)  NOT NULL,
  `categorie`   VARCHAR(80)   NOT NULL,
  `prix`        INT UNSIGNED  NOT NULL COMMENT 'Prix en FCFA',
  `disponible`  TINYINT(1)    NOT NULL DEFAULT 1,
  `icone`       VARCHAR(10)   NOT NULL DEFAULT '🍗',
  `cree_le`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_categorie`  (`categorie`),
  INDEX `idx_disponible` (`disponible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Commandes ────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `commandes` (
  `id`                INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `reference`         VARCHAR(30)   NOT NULL UNIQUE,
  `id_client`         INT UNSIGNED  DEFAULT NULL,
  `montant_total`     INT UNSIGNED  NOT NULL DEFAULT 0 COMMENT 'En FCFA',
  `statut`            ENUM('en_attente','en_preparation','pret','livre','annule') NOT NULL DEFAULT 'en_attente',
  `mode_recuperation` ENUM('livraison','emporter','sur_place') NOT NULL DEFAULT 'livraison',
  `methode_paiement`  ENUM('especes','mtn_momo','moov_money','kkiapay')  NOT NULL DEFAULT 'especes',
  `adresse_livraison` VARCHAR(255)  NOT NULL DEFAULT '',
  `numero_table`      SMALLINT      NOT NULL DEFAULT 0,
  `date_commande`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_statut`     (`statut`),
  INDEX `idx_client`     (`id_client`),
  INDEX `idx_date`       (`date_commande`),
  CONSTRAINT `fk_commande_client`
    FOREIGN KEY (`id_client`) REFERENCES `utilisateurs`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Lignes de commande ────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `lignes_commande` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_commande`   INT UNSIGNED NOT NULL,
  `id_produit`    INT UNSIGNED DEFAULT NULL,
  `quantite`      TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `prix_unitaire` INT UNSIGNED NOT NULL DEFAULT 0,
  `cuisson`       VARCHAR(50)  NOT NULL DEFAULT '',
  `decoupe`       VARCHAR(50)  NOT NULL DEFAULT '',
  `accompagnement`VARCHAR(80)  NOT NULL DEFAULT '',
  `sauce`         VARCHAR(80)  NOT NULL DEFAULT '',
  `note`          TEXT         DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_commande` (`id_commande`),
  CONSTRAINT `fk_ligne_commande`
    FOREIGN KEY (`id_commande`) REFERENCES `commandes`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ligne_produit`
    FOREIGN KEY (`id_produit`)  REFERENCES `produits`(`id`)  ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Livraisons ───────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `livraisons` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_commande` INT UNSIGNED NOT NULL UNIQUE,
  `id_livreur`  INT UNSIGNED DEFAULT NULL,
  `adresse`     VARCHAR(255) NOT NULL DEFAULT '',
  `statut`      ENUM('en_attente','en_route','livre','echoue') NOT NULL DEFAULT 'en_attente',
  `date_maj`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_livraison_commande`
    FOREIGN KEY (`id_commande`) REFERENCES `commandes`(`id`)   ON DELETE CASCADE,
  CONSTRAINT `fk_livraison_livreur`
    FOREIGN KEY (`id_livreur`)  REFERENCES `utilisateurs`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Paiements ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `paiements` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_commande`   INT UNSIGNED NOT NULL,
  `methode`       ENUM('especes','mtn_momo','moov_money','kkiapay') NOT NULL,
  `montant`       INT UNSIGNED NOT NULL DEFAULT 0,
  `statut`        ENUM('en_attente','reussi','echoue')    NOT NULL DEFAULT 'en_attente',
  `reference_tx`  VARCHAR(80)  DEFAULT NULL COMMENT 'Référence opérateur mobile',
  `date_paiement` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_commande` (`id_commande`),
  CONSTRAINT `fk_paiement_commande`
    FOREIGN KEY (`id_commande`) REFERENCES `commandes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Données de démonstration ──────────────────────────────────────────────────

INSERT INTO `utilisateurs` (`nom`,`email`,`mot_de_passe`,`telephone`,`role`,`statut_compte`) VALUES
('Super Admin', 'admin@pouletchic.com', '$2y$10$kfdCyO5qznjwi6hF/zA//.D/a.IvqjaKz2XiWxJEneybRgwHXJMp2', '+229 97 00 00 00', 'admin', 'actif'),
('Jean Gérant', 'gerant@pouletchic.com', '$2y$10$fjBgm/oDkvEuSRV0h3FFieJTgmps3U8DhY5zad8ma1R34vuqp8Kbe', '+229 97 00 00 01', 'gerant', 'actif'),
('Kofi Livreur', 'livreur@pouletchic.com', '$2y$10$e6zvV6ykmz5A7v0Vt5yHaO7XdUr3pyv5ELYdjqASxRxFv4vjBncmm', '+229 97 00 00 02', 'livreur', 'actif'),
('Alice Client', 'alice@example.com', '$2y$10$oheRx7ETmTuxnccA0GxVquXF50Ay7CFmq5QBlJT5VUDvquWJHTAqa', '+229 97 00 00 03', 'client', 'actif');

-- Produits
INSERT INTO `produits` (`nom`,`categorie`,`prix`,`disponible`,`icone`) VALUES
('Poulet braisé entier', 'Poulet',         4500, 1, '🍗'),
('Demi poulet braisé',   'Poulet',         2500, 1, '🍗'),
('Lapin braisé',         'Lapin',          4000, 1, '🐰'),
('Lapin entier',         'Lapin',          7000, 0, '🐰'),
('Brochette de viande',  'Viandes',        2000, 1, '🍢'),
('Duo de brochettes',    'Viandes',        2000, 1, '🥩'),
('Alloko Chic',          'Accompagnement', 1500, 1, '🍌'),
('Pomme Frite',          'Accompagnement', 1800, 1, '🍟'),
('Sauce piquante',       'Sauce',           500, 1, '🌶️');

-- Commandes de démonstration
INSERT INTO `commandes`
  (`reference`,`id_client`,`montant_total`,`statut`,`mode_recuperation`,`methode_paiement`,`adresse_livraison`)
VALUES
  ('CMD-245', 4, 14500, 'livre',          'livraison', 'mtn_momo',    'Cotonou, Cadjèhoun rue 12'),
  ('CMD-246', 4,  9000, 'en_attente',     'livraison', 'moov_money',  'Cotonou, Akpakpa'),
  ('CMD-247', 4, 10000, 'en_attente',     'livraison', 'especes',     'Cotonou, Fidjrosse'),
  ('CMD-243', 4,  9000, 'pret',           'sur_place', 'especes',     ''),
  ('CMD-242', 4,  4500, 'livre',          'livraison', 'mtn_momo',    'Cotonou, Agla'),
  ('CMD-241', 4,  9000, 'en_attente',     'emporter',  'moov_money',  '');
