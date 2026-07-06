-- ============================================================
-- POULET CHIC — Migration v3 (KkiaPay)
-- À exécuter une seule fois sur la base de données existante
-- ============================================================

-- 1. Ajouter 'kkiapay' à l'ENUM methode_paiement de commandes
ALTER TABLE commandes
  MODIFY COLUMN methode_paiement
  ENUM('especes','mtn_momo','moov_money','kkiapay')
  NOT NULL DEFAULT 'especes';

-- 2. Ajouter 'kkiapay' à l'ENUM methode de paiements
ALTER TABLE paiements
  MODIFY COLUMN methode
  ENUM('especes','mtn_momo','moov_money','kkiapay')
  NOT NULL;
