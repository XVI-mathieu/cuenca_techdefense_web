-- ============================================================
-- HOSTINGER — ÉTAPE 3 : un compte « utilisateur » est celui d'un employé OU d'un client
-- À importer UNE SEULE FOIS (phpMyAdmin > base u943054996_techdefense > Importer).
-- Ajoute à la table utilisateur : email, role, typeCompte (employe / client) et idClient (lien vers client).
-- ============================================================

ALTER TABLE utilisateur
    ADD COLUMN email      VARCHAR(100) NULL,
    ADD COLUMN role       VARCHAR(20) NOT NULL DEFAULT 'lecteur',
    ADD COLUMN typeCompte ENUM('employe', 'client') NOT NULL DEFAULT 'employe',
    ADD COLUMN idClient   INT NULL,
    ADD CONSTRAINT fk_utilisateur_client FOREIGN KEY (idClient) REFERENCES client(id) ON DELETE SET NULL;

-- Les administrateurs existants sont des employés de rôle « admin »
UPDATE utilisateur SET role = 'admin' WHERE isAdmin = 1;
