-- ============================================================
-- HOSTINGER — ÉTAPE 4 : un compte utilisateur pour chaque client
-- À importer APRÈS l'étape 3 (phpMyAdmin > base u943054996_techdefense > Importer).
--   login        = nom de famille du client
--   mot de passe = prénom + identifiant du client   (ex. Jean1, Sophie2), stocké en SHA-1
-- Sûr à rejouer : un client qui a déjà un compte est ignoré.
-- ============================================================
INSERT IGNORE INTO utilisateur(login, passe, email, isAdmin, role, typeCompte, idClient)
SELECT nom, SHA1(CONCAT(prenom, id)), email, 0, 'lecteur', 'client', id
FROM client
WHERE id NOT IN (SELECT idClient FROM utilisateur WHERE idClient IS NOT NULL);
