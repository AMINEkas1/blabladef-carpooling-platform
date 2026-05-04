-- 1. Création de la base de données
CREATE DATABASE IF NOT EXISTS blabladef CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. Création de l'utilisateur technique 'pool_auto'
-- On limite cet utilisateur à une connexion locale pour plus de sécurité
CREATE USER 'pool_auto'@'localhost' IDENTIFIED BY '2@@3_Polytech_2@26';

-- 3. Attribution des droits uniquement sur la base blabladef
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER ON blabladef.* TO 'pool_auto'@'localhost';

-- 4. Application des changements
FLUSH PRIVILEGES;
