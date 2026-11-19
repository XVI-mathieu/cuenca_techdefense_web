-- ============================================================
-- HOSTINGER — ÉTAPE 1 / 2 : table d'historique, fonction et procédures stockées
-- phpMyAdmin > base u943054996_techdefense > onglet « Importer » > choisir ce fichier > Importer.
-- (phpMyAdmin comprend les lignes DELIMITER.)
-- Sans cette étape le site fonctionne quand même (SQL équivalent), mais les procédures stockées ne seront pas visibles.
-- ============================================================

-- Les prix de l'ancien script étaient limités à 9999,99 € : on élargit la colonne
ALTER TABLE produit MODIFY prix DECIMAL(8,2);

CREATE TABLE IF NOT EXISTS historique_prix (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    idProduit   INT NOT NULL,
    ancienPrix  DECIMAL(8,2) NOT NULL,
    nouveauPrix DECIMAL(8,2) NOT NULL,
    dateModif   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    utilisateur VARCHAR(100) NULL,
    INDEX idx_historique_produit (idProduit)
);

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

DELIMITER ;
