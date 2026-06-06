-- Ajouter colonnes d'authentification à la table medecins
ALTER TABLE `medecins` 
ADD COLUMN `email` varchar(150) UNIQUE DEFAULT NULL,
ADD COLUMN `password` varchar(255) DEFAULT NULL,
ADD COLUMN `telephone_perso` varchar(20) DEFAULT NULL;

-- Exemple de mise à jour avec des identifiants (à adapter selon vos besoins)
-- UPDATE medecins SET email = 'medecin1@masahati.com', password = SHA2('password123', 256) WHERE medecin_id = 1;
