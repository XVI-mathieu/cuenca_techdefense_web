-- ============================================================
-- HOSTINGER — ÉTAPE 5 : gestion du STOCK + TRIGGERS de commande
-- phpMyAdmin > base u943054996_techdefense > onglet « Importer » > choisir ce fichier > Importer.
-- Sûr à rejouer : la colonne n'est ajoutée qu'une fois, les triggers sont supprimés puis recréés.
--
-- Ce que fait ce script :
--   1. ajoute la colonne produit.stock (20 exemplaires par produit au départ) ;
--   2. crée les triggers qui surveillent la table lignedecommande :
--        trg_commande_verifier_stock      BEFORE INSERT : REFUSE la ligne si la quantité commandée
--                                         est supérieure au stock (c'est le trigger à montrer en démo) ;
--        trg_commande_decrementer_stock   AFTER INSERT  : retire la quantité commandée du stock ;
--        trg_commande_verifier_stock_maj  BEFORE UPDATE : même contrôle si on augmente une quantité ;
--        trg_commande_ajuster_stock       AFTER UPDATE  : répercute la différence sur le stock ;
--        trg_commande_restituer_stock     AFTER DELETE  : remet en stock la quantité d'une ligne supprimée ;
--   3. recrée aussi trg_produit_prix_historique (historique des prix) ;
--      trg_ligne_quantite_valide est remplacé (son contrôle « quantité >= 1 » est dans trg_commande_verifier_stock).
-- Si MySQL répond « You do not have the SUPER privilege and binary logging is enabled » (erreur 1419),
-- l'hébergement interdit les triggers : le site fonctionne quand même (la colonne stock est créée), mais sans le contrôle.
-- ============================================================

-- 1. Colonne stock (ajoutée seulement si elle n'existe pas encore)
SET @ajout_stock = (
    SELECT IF(COUNT(*) = 0,
              'ALTER TABLE produit ADD COLUMN stock INT NOT NULL DEFAULT 20',
              'SELECT 1')
      FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produit' AND COLUMN_NAME = 'stock');
PREPARE instruction_stock FROM @ajout_stock;
EXECUTE instruction_stock;
DEALLOCATE PREPARE instruction_stock;

-- 2. Triggers
DROP TRIGGER IF EXISTS trg_ligne_quantite_valide;
DROP TRIGGER IF EXISTS trg_commande_verifier_stock;
DROP TRIGGER IF EXISTS trg_commande_decrementer_stock;
DROP TRIGGER IF EXISTS trg_commande_verifier_stock_maj;
DROP TRIGGER IF EXISTS trg_commande_ajuster_stock;
DROP TRIGGER IF EXISTS trg_commande_restituer_stock;
DROP TRIGGER IF EXISTS trg_produit_prix_historique;

DELIMITER $$

-- TRIGGER : mémorise chaque changement de prix d'un produit (qui, quand, ancien et nouveau prix)
CREATE TRIGGER trg_produit_prix_historique
AFTER UPDATE ON produit
FOR EACH ROW
BEGIN
    IF NOT (OLD.prix <=> NEW.prix) THEN
        INSERT INTO historique_prix(idProduit, ancienPrix, nouveauPrix, utilisateur)
        VALUES (OLD.id, IFNULL(OLD.prix, 0), IFNULL(NEW.prix, 0), CURRENT_USER());
    END IF;
END$$

-- TRIGGER « STOCK » : se déclenche quand on commande un produit (INSERT dans lignedecommande).
-- Si la quantité demandée dépasse le stock, la ligne est REFUSÉE (SIGNAL) et toute la commande échoue.
CREATE TRIGGER trg_commande_verifier_stock
BEFORE INSERT ON lignedecommande
FOR EACH ROW
BEGIN
    DECLARE v_stock INT;
    DECLARE v_nom   VARCHAR(50);
    DECLARE v_message VARCHAR(128);

    IF NEW.quantite IS NULL OR NEW.quantite < 1 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'La quantité d''une ligne de commande doit être supérieure ou égale à 1.';
    END IF;

    -- FOR UPDATE : deux commandes simultanées ne peuvent pas se partager le même dernier exemplaire
    SELECT stock, nom INTO v_stock, v_nom FROM produit WHERE id = NEW.idProduit FOR UPDATE;

    IF v_stock IS NOT NULL AND NEW.quantite > v_stock THEN
        SET v_message = CONCAT('Stock insuffisant pour ', v_nom, ' : ', NEW.quantite, ' demandé(s), ', v_stock, ' en stock.');
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_message;   -- SIGNAL n'accepte qu'une variable ou un texte, pas CONCAT()
    END IF;
END$$

-- Commande acceptée : le stock diminue de la quantité commandée
CREATE TRIGGER trg_commande_decrementer_stock
AFTER INSERT ON lignedecommande
FOR EACH ROW
BEGIN
    UPDATE produit SET stock = stock - NEW.quantite WHERE id = NEW.idProduit;
END$$

-- Augmenter la quantité d'une ligne existante (ex : sp_ajouter_ligne_commande sur un produit déjà commandé)
CREATE TRIGGER trg_commande_verifier_stock_maj
BEFORE UPDATE ON lignedecommande
FOR EACH ROW
BEGIN
    DECLARE v_stock INT;
    DECLARE v_nom   VARCHAR(50);
    DECLARE v_message VARCHAR(128);

    IF NEW.quantite IS NULL OR NEW.quantite < 1 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'La quantité d''une ligne de commande doit être supérieure ou égale à 1.';
    END IF;

    IF NEW.idProduit = OLD.idProduit AND NEW.quantite > OLD.quantite THEN
        SELECT stock, nom INTO v_stock, v_nom FROM produit WHERE id = NEW.idProduit FOR UPDATE;
        IF v_stock IS NOT NULL AND (NEW.quantite - OLD.quantite) > v_stock THEN
            SET v_message = CONCAT('Stock insuffisant pour ', v_nom, ' : ', NEW.quantite - OLD.quantite, ' demandé(s), ', v_stock, ' en stock.');
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_message;
        END IF;
    END IF;
END$$

CREATE TRIGGER trg_commande_ajuster_stock
AFTER UPDATE ON lignedecommande
FOR EACH ROW
BEGIN
    IF NEW.idProduit = OLD.idProduit THEN
        UPDATE produit SET stock = stock - (NEW.quantite - OLD.quantite) WHERE id = NEW.idProduit;
    END IF;
END$$

-- Ligne (ou commande) supprimée : les exemplaires retournent en stock
CREATE TRIGGER trg_commande_restituer_stock
AFTER DELETE ON lignedecommande
FOR EACH ROW
BEGIN
    UPDATE produit SET stock = stock + OLD.quantite WHERE id = OLD.idProduit;
END$$

DELIMITER ;

-- ------------------------------------------------------------
-- DÉMO du trigger (à exécuter dans l'onglet SQL de phpMyAdmin, en une seule fois) :
--   UPDATE produit SET stock = 5 WHERE nom = 'AquaDrone D7';
--   INSERT INTO commande(date, idClient) VALUES (NOW(), 1);
--   SET @commande = LAST_INSERT_ID();
--   SELECT id INTO @produit FROM produit WHERE nom = 'AquaDrone D7';
--   INSERT INTO lignedecommande(idCommande, idProduit, quantite) VALUES (@commande, @produit, 8);
--     -> REFUSÉ, erreur #1644 : « Stock insuffisant pour AquaDrone D7 : 8 demandé(s), 5 en stock. »
--   INSERT INTO lignedecommande(idCommande, idProduit, quantite) VALUES (@commande, @produit, 3);
--     -> accepté ; SELECT stock FROM produit WHERE id = @produit;  donne 2
-- (une sous-requête SELECT sur produit directement dans le VALUES serait refusée par MySQL : erreur 1442,
--  d'où la variable @produit.)
-- ------------------------------------------------------------