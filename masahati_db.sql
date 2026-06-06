-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 07 mai 2026 à 12:15
-- Version du serveur : 10.4.24-MariaDB
-- Version de PHP : 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `masahati_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `localisations`
--

CREATE TABLE `localisations` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom_ville` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `localisations`
--

INSERT INTO `localisations` (`id`, `nom_ville`) VALUES
(8, 'Benzart'),
(4, 'Gabès'),
(7, 'Gasrine'),
(6, 'Jendouba'),
(5, 'Nabeul'),
(2, 'Sfax'),
(9, 'siliena'),
(3, 'Sousse'),
(1, 'Tunis');

-- --------------------------------------------------------

--
-- Structure de la table `medecins`
--

CREATE TABLE `medecins` (
  `medecin_id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `specialite_id` int(10) UNSIGNED NOT NULL,
  `ville_id` int(10) UNSIGNED NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `medecins`
--

INSERT INTO `medecins` (`medecin_id`, `nom`, `specialite_id`, `ville_id`, `adresse`, `telephone`, `email`, `password`) VALUES
(1, 'Mejda Bouzidi', 5, 5, 'Habib Bourguiba 312,Maamoura ', '97278764', NULL, NULL),
(2, 'Ali Zemni', 2, 1, 'habib bourguiba', '20295000', NULL, NULL),
(3, 'Hela Helal', 3, 2, 'Immeuble VINCI, Rue Ennasria, début Route Gremda, Sfax', '74 402 068', NULL, NULL),
(4, 'Slim Chtourou', 4, 3, 'Avenue Magida Boulila, Immeuble Lafrane Centre', '99 403 612', NULL, NULL),
(5, 'Mourad Hentati', 6, 4, 'Avenue Majida Boulila, Immeuble City Centre, Bloc C, 2ᵉ étage', '96 236 278', NULL, NULL),
(6, 'JAD ALLAH BOUZIDI', 1, 7, 'AVENUE Tabarka, Jandouba', '23546744', NULL, NULL),
(7, 'HAMZA KAABAR', 2, 8, 'AVENUE ETTAHRIR', '45362727', NULL, NULL),
(8, 'WISSAL HFAIDH', 3, 6, 'AVENUE GASRIN', '24567886', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `rendez_vous`
--

CREATE TABLE `rendez_vous` (
  `rdv_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `medecin_id` int(10) UNSIGNED NOT NULL,
  `date_rdv` date NOT NULL,
  `heure_rdv` time NOT NULL,
  `statut` enum('confirmé','annulé','en attente') DEFAULT 'en attente',
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `specialites`
--

CREATE TABLE `specialites` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom_specialite` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `specialites`
--

INSERT INTO `specialites` (`id`, `nom_specialite`) VALUES
(2, 'Cardiologie'),
(3, 'Dermatologie'),
(5, 'Médecine Générale'),
(6, 'neurologue'),
(1, 'Pédiatrie'),
(4, 'Pédologue');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `pseudo` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `date_enregistrement` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` text NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `Pseudo` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `Mot de passe` varchar(100) NOT NULL,
  `date de naissance` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `telephone`, `Pseudo`, `email`, `Mot de passe`, `date de naissance`) VALUES
(1, 'Mansouri', 'Dorsaf', '55900249', '', 'hamzakaabar808@gmail.com', '', NULL),
(2, 'kaabar', 'hamza', '22111333', '', 'hamzakaabar808@gmail.com', '', NULL),
(4, '1234', '123456', '23356633', '', 'hamzakaabar808@gmail.com', '', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `localisations`
--
ALTER TABLE `localisations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom_ville` (`nom_ville`);

--
-- Index pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD PRIMARY KEY (`medecin_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `specialite_id` (`specialite_id`),
  ADD KEY `ville_id` (`ville_id`);

--
-- Index pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD PRIMARY KEY (`rdv_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `medecin_id` (`medecin_id`);

--
-- Index pour la table `specialites`
--
ALTER TABLE `specialites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom_specialite` (`nom_specialite`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `localisations`
--
ALTER TABLE `localisations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `medecins`
--
ALTER TABLE `medecins`
  MODIFY `medecin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  MODIFY `rdv_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `specialites`
--
ALTER TABLE `specialites`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD CONSTRAINT `medecins_ibfk_1` FOREIGN KEY (`specialite_id`) REFERENCES `specialites` (`id`),
  ADD CONSTRAINT `medecins_ibfk_2` FOREIGN KEY (`ville_id`) REFERENCES `localisations` (`id`);

--
-- Contraintes pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD CONSTRAINT `rendez_vous_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `rendez_vous_ibfk_2` FOREIGN KEY (`medecin_id`) REFERENCES `medecins` (`medecin_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
