-- ============================================================
-- HOSTINGER — ÉTAPE 2 / 2 : triggers
-- À importer APRÈS l'étape 1, de la même façon.
-- Si MySQL répond « You do not have the SUPER privilege and binary logging is enabled » (erreur 1419),
-- l'hébergement interdit les triggers : ce n'est pas bloquant, le site fonctionne sans.
-- Dans ce cas, montrer les triggers avec la base locale (WampServer) pour la fiche d'évaluation.
-- ============================================================

DROP TRIGGER IF EXISTS trg_produit_prix_historique;
DROP TRIGGER IF EXISTS trg_ligne_quantite_valide;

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
