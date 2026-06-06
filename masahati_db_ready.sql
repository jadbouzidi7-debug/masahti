-- Base de données complète Masahati
-- Importez ce fichier dans MySQL pour créer le schéma de l'application.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `rendez_vous`;
DROP TABLE IF EXISTS `medecins`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `specialites`;
DROP TABLE IF EXISTS `localisations`;

CREATE TABLE `localisations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_ville` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom_ville` (`nom_ville`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `specialites` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_specialite` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom_specialite` (`nom_specialite`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `pseudo` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `date_enregistrement` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `medecins` (
  `medecin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `specialite_id` int(10) UNSIGNED NOT NULL,
  `ville_id` int(10) UNSIGNED NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`medecin_id`),
  UNIQUE KEY `email` (`email`),
  KEY `specialite_id` (`specialite_id`),
  KEY `ville_id` (`ville_id`),
  CONSTRAINT `medecins_ibfk_1` FOREIGN KEY (`specialite_id`) REFERENCES `specialites` (`id`),
  CONSTRAINT `medecins_ibfk_2` FOREIGN KEY (`ville_id`) REFERENCES `localisations` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `rendez_vous` (
  `rdv_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `medecin_id` int(10) UNSIGNED NOT NULL,
  `date_rdv` date NOT NULL,
  `heure_rdv` time NOT NULL,
  `statut` enum('confirmé','annulé','en attente') DEFAULT 'en attente',
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`rdv_id`),
  KEY `user_id` (`user_id`),
  KEY `medecin_id` (`medecin_id`),
  CONSTRAINT `rendez_vous_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `rendez_vous_ibfk_2` FOREIGN KEY (`medecin_id`) REFERENCES `medecins` (`medecin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Données de localisation
INSERT INTO `localisations` (`nom_ville`) VALUES
('Benzart'),
('Gabès'),
('Gasrine'),
('Jendouba'),
('Nabeul'),
('Sfax'),
('siliena'),
('Sousse'),
('Tunis');

-- Données de spécialités
INSERT INTO `specialites` (`nom_specialite`) VALUES
('Cardiologie'),
('Dermatologie'),
('Médecine Générale'),
('neurologue'),
('Pédiatrie'),
('Pédologue');

-- Exemples de médecins (connexion possible après ajout d'email et mot de passe)
INSERT INTO `medecins` (`nom`, `specialite_id`, `ville_id`, `adresse`, `telephone`, `email`, `password`) VALUES
('Mejda Bouzidi', 3, 5, 'Habib Bourguiba 312, Maamoura', '97278764', NULL, NULL),
('Ali Zemni', 1, 9, 'Habib Bourguiba', '20295000', NULL, NULL),
('Hela Helal', 2, 6, 'Immeuble VINCI, Rue Ennasria, début Route Gremda, Sfax', '74402068', NULL, NULL),
('Slim Chtourou', 6, 8, 'Avenue Magida Boulila, Immeuble Lafrane Centre', '99403612', NULL, NULL),
('Mourad Hentati', 4, 4, 'Avenue Majida Boulila, Immeuble City Centre, Bloc C, 2ᵉ étage', '96236278', NULL, NULL),
('JAD ALLAH BOUZIDI', 5, 6, 'AVENUE Tabarka, Jandouba', '23546744', NULL, NULL),
('HAMZA KAABAR', 1, 1, 'AVENUE ETTAHRIR', '45362727', NULL, NULL),
('WISSAL HFAIDH', 2, 4, 'AVENUE GASRIN', '24567886', NULL, NULL);

-- Exemples d'utilisateurs patients
INSERT INTO `users` (`nom`, `prenom`, `telephone`, `email`, `pseudo`, `password`) VALUES
('Mansouri', 'Dorsaf', '55900249', 'hamzakaabar808@gmail.com', 'dorsaf', NULL),
('kaabar', 'hamza', '22111333', 'hamzakaabar808@gmail.com', 'hamza', NULL);

-- Exemple de rendez-vous
INSERT INTO `rendez_vous` (`user_id`, `medecin_id`, `date_rdv`, `heure_rdv`, `statut`) VALUES
(1, 1, '2026-06-10', '09:30:00', 'en attente');

-- Note:
-- 1) Les médecins peuvent se connecter lorsque leur champ email et password sont remplis.
-- 2) Utilisez le formulaire d'administration ou un script PHP pour ajouter un mot de passe haché avec password_hash().
