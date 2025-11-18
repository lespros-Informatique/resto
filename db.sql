-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 16 nov. 2025 à 01:24
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `db_resto`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id_category` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_category`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id_category`, `nom`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Entrées', 'Petites portions pour commencer', '2025-11-14 02:06:51', '2025-11-14 02:06:51'),
(2, 'Plats principaux', 'Repas complets', '2025-11-14 02:06:51', '2025-11-14 02:06:51'),
(3, 'Desserts', 'Douceurs sucrées', '2025-11-14 02:06:51', '2025-11-14 02:06:51'),
(4, 'Boissons', 'Boissons froides et chaudes', '2025-11-14 02:06:51', '2025-11-14 02:06:51');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `id_client` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `code_client` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `adresse` text NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_client`),
  UNIQUE KEY `code_client` (`code_client`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id_client`, `code_client`, `nom`, `telephone`, `adresse`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'CLI-MU4D35F7', 'camara Georges', '0566015517', 'Zone', 'camara.georges1313@gmail.com', '$2y$10$5txNbPdR.WbB2LIvRjOSZ.Oj522NmPJXBk3pL6NJCuotKoxVjFlvy', '2025-11-14 20:01:43', '2025-11-14 20:30:41'),
(2, 'CLI-OO9DNDD0', 'camara', '0599009988', 'Zone', 'camara.georges1313d@gmail.com', '$2y$10$g9iGlYjT68CWSXjkwEHva.Be3vMzJSlMbbW.d0ohQD8QdFu6NJfgi', '2025-11-15 14:23:43', '2025-11-15 14:23:43');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id_commande` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `code_commande` varchar(50) NOT NULL,
  `client_id` int UNSIGNED NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `frais_livraison` decimal(10,2) DEFAULT '0.00',
  `statut` enum('reçue','en préparation','en route','livrée') DEFAULT 'reçue',
  `paiement` enum('à la livraison','en ligne') DEFAULT 'à la livraison',
  `adresse_livraison` text NOT NULL,
  `instructions` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_commande`),
  UNIQUE KEY `code_commande` (`code_commande`),
  KEY `idx_commandes_client` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ligne_commande`
--

DROP TABLE IF EXISTS `ligne_commande`;
CREATE TABLE IF NOT EXISTS `ligne_commande` (
  `id_ligne` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `commande_id` int UNSIGNED NOT NULL,
  `plat_id` int UNSIGNED NOT NULL,
  `quantite` int UNSIGNED NOT NULL DEFAULT '1',
  `prix_unitaire` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_ligne`),
  KEY `plat_id` (`plat_id`),
  KEY `idx_ligne_commande` (`commande_id`,`plat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ligne_panier`
--

DROP TABLE IF EXISTS `ligne_panier`;
CREATE TABLE IF NOT EXISTS `ligne_panier` (
  `id_ligne` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `panier_id` int UNSIGNED NOT NULL,
  `plat_id` int UNSIGNED NOT NULL,
  `quantite` int UNSIGNED NOT NULL DEFAULT '1',
  `prix_unitaire` decimal(10,2) NOT NULL,
  `nom_plat` varchar(150) NOT NULL,
  `image_plat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_ligne`),
  KEY `idx_ligne_panier` (`panier_id`),
  KEY `idx_ligne_plat` (`plat_id`),
  KEY `idx_ligne_panier_plat` (`panier_id`,`plat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `ligne_panier`
--

INSERT INTO `ligne_panier` (`id_ligne`, `panier_id`, `plat_id`, `quantite`, `prix_unitaire`, `nom_plat`, `image_plat`, `created_at`, `updated_at`) VALUES
(3, 1, 9, 2, 1000.00, 'Jus de bissap', 'uploads/plats/1763255085_f4.png', '2025-11-16 01:23:24', '2025-11-16 01:23:50');

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

DROP TABLE IF EXISTS `paiements`;
CREATE TABLE IF NOT EXISTS `paiements` (
  `id_paiement` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `commande_id` int UNSIGNED NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `methode` enum('à la livraison','carte de crédit','paypal','stripe','virement') DEFAULT 'à la livraison',
  `statut` enum('en attente','complété','échoué','remboursé') DEFAULT 'en attente',
  `transaction_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_paiement`),
  KEY `idx_paiements_commande` (`commande_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paniers`
--

DROP TABLE IF EXISTS `paniers`;
CREATE TABLE IF NOT EXISTS `paniers` (
  `id_panier` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` int UNSIGNED NOT NULL,
  `statut` enum('actif','validé','abandonné') DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_panier`),
  UNIQUE KEY `panier_client_unique` (`client_id`,`statut`),
  KEY `idx_panier_client` (`client_id`),
  KEY `idx_panier_statut` (`statut`),
  KEY `idx_panier_client_statut` (`client_id`,`statut`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `paniers`
--

INSERT INTO `paniers` (`id_panier`, `client_id`, `statut`, `created_at`, `updated_at`) VALUES
(1, 2, 'actif', '2025-11-16 01:14:11', '2025-11-16 01:14:11');

-- --------------------------------------------------------

--
-- Structure de la table `plats`
--

DROP TABLE IF EXISTS `plats`;
CREATE TABLE IF NOT EXISTS `plats` (
  `id_plat` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `code_plat` varchar(50) NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text,
  `prix` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_plat`),
  UNIQUE KEY `code_plat` (`code_plat`),
  KEY `idx_plats_category` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `plats`
--

INSERT INTO `plats` (`id_plat`, `code_plat`, `category_id`, `nom`, `description`, `prix`, `image`, `disponible`, `created_at`, `updated_at`) VALUES
(1, 'PLT001', 1, 'Salade César', 'Salade avec poulet, parmesan et croûtons', 5000.00, 'uploads/plats/1763255137_f6.png', 1, '2025-11-14 02:06:51', '2025-11-16 01:05:37'),
(2, 'PLT002', 2, 'Pizza Margherita', 'Tomate, mozzarella, basilic', 12000.00, 'uploads/plats/1763255123_f5.png', 1, '2025-11-14 02:06:51', '2025-11-16 01:05:23'),
(3, 'PLT003', 3, 'Tiramisu', 'Dessert italien classique', 6000.00, 'uploads/plats/1763255148_f2.png', 1, '2025-11-14 02:06:51', '2025-11-16 01:05:48'),
(4, 'PLT004', 4, 'Coca-Cola 33cl', 'Boisson gazeuse', 2000.00, 'uploads/plats/1763255161_about-img.png', 1, '2025-11-14 02:06:51', '2025-11-16 01:06:01'),
(7, 'PLAT003', 2, 'Hamburger spécial', 'Burger + frites + boisson.', 2500.00, 'uploads/plats/1763255100_f3.png', 1, '2025-11-15 22:17:48', '2025-11-16 01:05:00'),
(8, 'PLAT004', 2, 'Tacos viande', 'Tacos viande hachée 2 viandes.', 3000.00, 'uploads/plats/1763255112_f4.png', 1, '2025-11-15 22:17:48', '2025-11-16 01:05:12'),
(9, 'PLAT005', 3, 'Jus de bissap', 'Jus naturel maison.', 1000.00, 'uploads/plats/1763255085_f4.png', 1, '2025-11-15 22:17:48', '2025-11-16 01:04:45'),
(10, 'PLAT006', 3, 'Jus de gingembre', 'Jus maison très rafraîchissant.', 1000.00, 'uploads/plats/1763255072_o1.jpg', 1, '2025-11-15 22:17:48', '2025-11-16 01:04:32'),
(11, 'PLAT-090', 4, 'TRAORE', 'un plat delicieux', 2000.00, 'uploads/plats/1763252076_o2.jpg', 0, '2025-11-16 00:03:36', '2025-11-16 00:22:02');

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id_setting` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `key_name` varchar(100) NOT NULL,
  `value` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_setting`),
  UNIQUE KEY `key_name` (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `suivi_livraison`
--

DROP TABLE IF EXISTS `suivi_livraison`;
CREATE TABLE IF NOT EXISTS `suivi_livraison` (
  `id_suivi` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `commande_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `statut` enum('en préparation','en route','livrée') DEFAULT 'en préparation',
  `mise_a_jour` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_suivi`),
  KEY `commande_id` (`commande_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `code_user` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `telephone` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `role` enum('admin','staff','livreur') DEFAULT 'staff',
  `actif` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `code_user` (`code_user`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `code_user`, `nom`, `telephone`, `email`, `password`, `role`, `actif`, `created_at`, `updated_at`) VALUES
(1, 'US-12345', 'CAMARA GEORGES', '0566015517', 'lespros1313@gmail.com', '$2y$10$Gwo3/Jus0WHiiX2gcK9Acu7bEgediiRUZVddlI/Zs.qJcx5bPLeiO', 'admin', 0, '2025-11-15 11:36:23', '2025-11-15 22:34:22'),
(2, 'US-G8Q5MJ', 'camara', '0599009988', 'camara.georges1313@gmail.com', '$2y$10$IivWxbarwIPgKJAxRQmZxOdA4ig7d8xfZSI7BBN1Y/eQYZaVivsvC', 'admin', 0, '2025-11-15 16:57:27', '2025-11-15 22:24:13');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id_client`) ON DELETE CASCADE;

--
-- Contraintes pour la table `ligne_commande`
--
ALTER TABLE `ligne_commande`
  ADD CONSTRAINT `ligne_commande_ibfk_1` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE,
  ADD CONSTRAINT `ligne_commande_ibfk_2` FOREIGN KEY (`plat_id`) REFERENCES `plats` (`id_plat`) ON DELETE CASCADE;

--
-- Contraintes pour la table `ligne_panier`
--
ALTER TABLE `ligne_panier`
  ADD CONSTRAINT `ligne_panier_ibfk_1` FOREIGN KEY (`panier_id`) REFERENCES `paniers` (`id_panier`) ON DELETE CASCADE,
  ADD CONSTRAINT `ligne_panier_ibfk_2` FOREIGN KEY (`plat_id`) REFERENCES `plats` (`id_plat`) ON DELETE CASCADE;

--
-- Contraintes pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD CONSTRAINT `paiements_ibfk_1` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE;

--
-- Contraintes pour la table `paniers`
--
ALTER TABLE `paniers`
  ADD CONSTRAINT `paniers_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id_client`) ON DELETE CASCADE;

--
-- Contraintes pour la table `plats`
--
ALTER TABLE `plats`
  ADD CONSTRAINT `plats_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id_category`) ON DELETE CASCADE;

--
-- Contraintes pour la table `suivi_livraison`
--
ALTER TABLE `suivi_livraison`
  ADD CONSTRAINT `suivi_livraison_ibfk_1` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE,
  ADD CONSTRAINT `suivi_livraison_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
