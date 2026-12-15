-- ============================================================
-- TechDefense : passage d'une base DÉJÀ INSTALLÉE en InnoDB, avec ses clés étrangères.
-- Pourquoi : en MyISAM (moteur par défaut de certains WampServer), MySQL ignore les clés étrangères
-- et les transactions : on peut supprimer un produit ou un client encore utilisé.
-- À importer UNE SEULE FOIS, après une sauvegarde (phpMyAdmin > Exporter).
-- Inutile après un nouvel import de cuenca_techdefense.sql (déjà en InnoDB).
-- ============================================================

-- 1. Les lignes de commande orphelines (commande ou produit inexistant) sont mises de côté, pas perdues
CREATE TABLE IF NOT EXISTS lignedecommande_orphelines (idCommande INT, idProduit INT, quantite INT) ENGINE=InnoDB;
INSERT INTO lignedecommande_orphelines
SELECT l.idCommande, l.idProduit, l.quantite
  FROM lignedecommande l
  LEFT JOIN commande c ON c.id = l.idCommande
  LEFT JOIN produit  p ON p.id = l.idProduit
 WHERE c.id IS NULL OR p.id IS NULL;

DELETE l FROM lignedecommande l
  LEFT JOIN commande c ON c.id = l.idCommande
  LEFT JOIN produit  p ON p.id = l.idProduit
 WHERE c.id IS NULL OR p.id IS NULL;

-- 2. Changement de moteur
ALTER TABLE categorie       ENGINE=InnoDB;
ALTER TABLE fournisseur     ENGINE=InnoDB;
ALTER TABLE produit         ENGINE=InnoDB;
ALTER TABLE client          ENGINE=InnoDB;
ALTER TABLE commande        ENGINE=InnoDB;
ALTER TABLE lignedecommande ENGINE=InnoDB;
ALTER TABLE utilisateur     ENGINE=InnoDB;
ALTER TABLE historique_prix ENGINE=InnoDB;

-- 3. Clés étrangères
ALTER TABLE produit
    ADD FOREIGN KEY (idCategorie)   REFERENCES categorie(id),
    ADD FOREIGN KEY (idFournisseur) REFERENCES fournisseur(id);
ALTER TABLE commande
    ADD FOREIGN KEY (idClient) REFERENCES client(id);
ALTER TABLE lignedecommande
    ADD FOREIGN KEY (idCommande) REFERENCES commande(id),
    ADD FOREIGN KEY (idProduit)  REFERENCES produit(id);
ALTER TABLE utilisateur
    ADD FOREIGN KEY (idClient) REFERENCES client(id) ON DELETE SET NULL;
