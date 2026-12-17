-- ============================================================
-- HOSTINGER — ÉTAPE 2 / 2 : trigger de l'historique des prix
-- À importer APRÈS l'étape 1, de la même façon.
-- (Les triggers de contrôle du STOCK à la commande sont dans hostinger_5_stock_et_triggers.sql.)
-- Si MySQL répond « You do not have the SUPER privilege and binary logging is enabled » (erreur 1419),
-- l'hébergement interdit les triggers : ce n'est pas bloquant, le site fonctionne sans.
-- Dans ce cas, montrer les triggers avec la base locale (WampServer) pour la fiche d'évaluation.
-- ============================================================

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

DELIMITER ;
