-- ============================================================
-- TechDefense — Traitements côté SERVEUR (à importer APRÈS cuenca_techdefense.sql)
--   * 1 table d'historique alimentée par un trigger
--   * 1 fonction stockée       : fn_total_commande
--   * 2 procédures de consultation : sp_produits_par_categorie, sp_commandes_client
--   * 1 procédure d'action     : sp_ajouter_ligne_commande
--   * 2 triggers               : trg_produit_prix_historique, trg_ligne_quantite_valide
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
) ENGINE=InnoDB;

DROP TRIGGER   IF EXISTS trg_produit_prix_historique;
DROP TRIGGER   IF EXISTS trg_ligne_quantite_valide;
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

-- TRIGGER : refuse une ligne de commande dont la quantité est inférieure à 1
CREATE TRIGGER trg_ligne_quantite_valide
BEFORE INSERT ON lignedecommande
FOR EACH ROW
BEGIN
    IF NEW.quantite IS NULL OR NEW.quantite < 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La quantité d''une ligne de commande doit être supérieure ou égale à 1.';
    END IF;
END$$

DELIMITER ;
