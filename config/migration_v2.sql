-- ============================================================
-- POULET CHIC — Migration v2 (nouvelles fonctionnalités)
-- À exécuter une seule fois sur la base de données existante
-- ============================================================

-- 1. Colonnes ajoutées à la table produits
ALTER TABLE produits
  ADD COLUMN IF NOT EXISTS description TEXT DEFAULT '' AFTER prix,
  ADD COLUMN IF NOT EXISTS photo_url VARCHAR(500) DEFAULT '' AFTER description;

-- 2. Colonnes ajoutées à la table utilisateurs
ALTER TABLE utilisateurs
  ADD COLUMN IF NOT EXISTS points_fidelite INT DEFAULT 0 AFTER statut_compte,
  ADD COLUMN IF NOT EXISTS adresses_sauvegardees TEXT DEFAULT '[]' AFTER points_fidelite,
  ADD COLUMN IF NOT EXISTS date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP AFTER adresses_sauvegardees;

-- 3. Colonnes ajoutées à la table commandes
ALTER TABLE commandes
  ADD COLUMN IF NOT EXISTS id_livreur INT DEFAULT NULL AFTER id_client,
  ADD FOREIGN KEY IF NOT EXISTS fk_livreur (id_livreur) REFERENCES utilisateurs(id) ON DELETE SET NULL;

-- 4. Colonnes ajoutées à lignes_commande
ALTER TABLE lignes_commande
  ADD COLUMN IF NOT EXISTS cuisson VARCHAR(50) DEFAULT '' AFTER quantite,
  ADD COLUMN IF NOT EXISTS decoupe VARCHAR(50) DEFAULT '' AFTER cuisson,
  ADD COLUMN IF NOT EXISTS accompagnement VARCHAR(50) DEFAULT '' AFTER decoupe,
  ADD COLUMN IF NOT EXISTS sauce VARCHAR(50) DEFAULT '' AFTER accompagnement,
  ADD COLUMN IF NOT EXISTS note TEXT DEFAULT '' AFTER sauce;

-- 5. Table avis
CREATE TABLE IF NOT EXISTS avis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_client INT NOT NULL,
  id_produit INT NOT NULL,
  note TINYINT NOT NULL DEFAULT 5 CHECK (note BETWEEN 1 AND 5),
  commentaire TEXT NOT NULL,
  reponse_admin TEXT DEFAULT NULL,
  date_avis DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_client)  REFERENCES utilisateurs(id) ON DELETE CASCADE,
  FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Table codes_promo
CREATE TABLE IF NOT EXISTS codes_promo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) UNIQUE NOT NULL,
  reduction INT NOT NULL DEFAULT 10,
  type_reduction ENUM('pourcentage','montant') NOT NULL DEFAULT 'pourcentage',
  date_expiration DATE DEFAULT NULL,
  utilisations_max INT DEFAULT NULL,
  utilisations_actuelles INT DEFAULT 0,
  actif TINYINT(1) DEFAULT 1,
  date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Table zones_livraison
CREATE TABLE IF NOT EXISTS zones_livraison (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  frais INT NOT NULL DEFAULT 1000,
  delai_min INT NOT NULL DEFAULT 30,
  actif TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Données de base zones_livraison
INSERT IGNORE INTO zones_livraison (nom, frais, delai_min, actif) VALUES
  ('Centre Cotonou', 1000, 30, 1),
  ('Fidjrossè / Cadjèhoun', 1500, 40, 1),
  ('Calavi / Abomey-Calavi', 2000, 55, 1),
  ('Porto-Novo', 3000, 75, 1);

-- 9. Données de démo avis
INSERT IGNORE INTO avis (id_client, id_produit, note, commentaire) VALUES
  (1, 1, 5, 'Le meilleur poulet braisé de Cotonou, vraiment succulent !'),
  (1, 2, 4, 'Très bon demi-poulet, bien grillé. Livraison rapide.'),
  (1, 3, 5, 'Le lapin braisé est une découverte ! Je recommande vivement.');

-- 10. Code promo de bienvenue
INSERT IGNORE INTO codes_promo (code, reduction, type_reduction, date_expiration, utilisations_max, actif) VALUES
  ('BIENVENUE', 10, 'pourcentage', NULL, NULL, 1),
  ('PROMO500', 500, 'montant', DATE_ADD(CURDATE(), INTERVAL 30 DAY), 100, 1);

-- 11. Mises à jour descriptions produits (si existants)
UPDATE produits SET description = 'Poulet entier grillé à la braise avec épices maison, mariné 12h.' WHERE nom LIKE '%poulet braisé entier%' AND (description IS NULL OR description = '');
UPDATE produits SET description = 'Demi-poulet tendre et juteux, mariné 24h aux épices africaines.' WHERE nom LIKE '%demi poulet%' AND (description IS NULL OR description = '');
UPDATE produits SET description = 'Lapin entier grillé, spécialité de la maison. Viande tendre et parfumée.' WHERE nom LIKE '%lapin%' AND (description IS NULL OR description = '');

SELECT 'Migration v2 terminée avec succès !' AS statut;
