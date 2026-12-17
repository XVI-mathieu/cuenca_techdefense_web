-- ============================================================
-- TechDefense — Traitements côté SERVEUR (à importer APRÈS cuenca_techdefense.sql)
--   * 1 table d'historique alimentée par un trigger
--   * 1 fonction stockée       : fn_total_commande
--   * 2 procédures de consultation : sp_produits_par_categorie, sp_commandes_client
--   * 1 procédure d'action     : sp_ajouter_ligne_commande
--   * la colonne produit.stock et 6 triggers : trg_produit_prix_historique (historique des prix) et
--     trg_commande_verifier_stock / _decrementer_stock / _verifier_stock_maj / _ajuster_stock / _restituer_stock
--     (refus d'une commande dont la quantité dépasse le stock, puis mise à jour du stock)
-- Les mêmes objets sont installés automatiquement par l'application Windows (ObjetsServeur.cs).
-- Import : phpMyAdmin > Importer (le DELIMITER est géré), ou  mysql -u root cuenca_techdefense < ce_fichier.sql
-- ============================================================

CREATE TABLE IF NOT EXISTS historique_prix (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    idProduit   INT NOT NULL,
    ancienPrix  DECIMAL(8,2) NOT NULL,
    nouveauPrix DECIMAL(8,2) NOT NULL,
    dateModif   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur VARCHAR(100) NULL,
    INDEX idx_historique_produit (idProduit)
);

-- Colonne stock (ajoutée seulement si elle n'existe pas encore ; par défaut 20 exemplaires par produit)
SET @ajout_stock = (
    SELECT IF(COUNT(*) = 0,
              'ALTER TABLE produit ADD COLUMN stock INT NOT NULL DEFAULT 20',
              'SELECT 1')
      FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'produit' AND COLUMN_NAME = 'stock');
PREPARE instruction_stock FROM @ajout_stock;
EXECUTE instruction_stock;
DEALLOCATE PREPARE instruction_stock;

DROP TRIGGER   IF EXISTS trg_produit_prix_historique;
DROP TRIGGER   IF EXISTS trg_ligne_quantite_valide;
DROP TRIGGER   IF EXISTS trg_commande_verifier_stock;
DROP TRIGGER   IF EXISTS trg_commande_decrementer_stock;
DROP TRIGGER   IF EXISTS trg_commande_verifier_stock_maj;
DROP TRIGGER   IF EXISTS trg_commande_ajuster_stock;
DROP TRIGGER   IF EXISTS trg_commande_restituer_stock;
DROP FUNCTION  IF EXISTS fn_total_commande;
DROP PROCEDURE IF EXISTS sp_produits_par_categorie;
DROP PROCEDURE IF EXISTS sp_commandes_client;
DROP PROCEDURE IF EXISTS sp_ajouter_ligne_commande;

DELIMITER $$

-- FONCTION : total d'une commande = somme (prix x quantité) de ses lignes
CREATE FUNCTION fn_total_commande(p_idCommande INT)
RETURNS DECIMAL(12,2)
READS SQL DATA
BEGIN
    DECLARE v_total DECIMAL(12,2);
    SELECT IFNULL(SUM(p.prix * l.quantite), 0) INTO v_total
      FROM lignedecommande l JOIN produit p ON p.id = l.idProduit
     WHERE l.idCommande = p_idCommande;
    RETURN v_total;
END$$

-- PROCÉDURE de consultation : produits d'une catégorie (appelée par ModeleProduit::getParCategorie)
CREATE PROCEDURE sp_produits_par_categorie(IN p_libelle VARCHAR(50))
BEGIN
    SELECT p.*, c.libelle AS libelleCategorie
      FROM produit p JOIN categorie c ON p.idCategorie = c.id
     WHERE c.libelle = p_libelle
     ORDER BY p.nom;
END$$

-- PROCÉDURE de consultation : commandes d'un client avec leur total (appelée par ModeleCommande::getDuClient)
CREATE PROCEDURE sp_commandes_client(IN p_idClient INT)
BEGIN
    SELECT co.id, co.date, fn_total_commande(co.id) AS total
      FROM commande co
     WHERE co.idClient = p_idClient
     ORDER BY co.date DESC;
END$$

-- PROCÉDURE d'action : ajoute une ligne de commande (additionne la quantité si le produit y est déjà)
CREATE PROCEDURE sp_ajouter_ligne_commande(IN p_idCommande INT, IN p_idProduit INT, IN p_quantite INT)
BEGIN
    INSERT INTO lignedecommande(idCommande, idProduit, quantite)
    VALUES (p_idCommande, p_idProduit, p_quantite)
    ON DUPLICATE KEY UPDATE quantite = quantite + p_quantite;
END$$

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
-- Quantité < 1 ou quantité supérieure au stock : la ligne est REFUSÉE (SIGNAL) et la commande échoue.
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
