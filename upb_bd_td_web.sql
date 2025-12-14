-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 14 déc. 2025 à 15:44
-- Version du serveur : 8.0.31
-- Version de PHP : 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `upb_bd_td_web`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`, `created_at`) VALUES
(1, 'admin@gmail.com', '$2y$10$9vHcQkYx1Z2y8F3F4cJt6eG6c2x5yH4m7Qwq0QYkYv7b9XG5yH6lS', '2025-12-14 00:23:00');



--
-- Structure de la table `ouvriers`
--

DROP TABLE IF EXISTS `ouvriers`;
CREATE TABLE IF NOT EXISTS `ouvriers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `specialite` varchar(50) NOT NULL,
  `experience` varchar(100) DEFAULT NULL,
  `prix` varchar(50) DEFAULT NULL,
  `photo` varchar(200) NOT NULL DEFAULT 'uploads/default.jpg',
  PRIMARY KEY (`id`)
) ;

--
-- Déchargement des données de la table `ouvriers`
--

INSERT INTO `ouvriers` (`id`, `nom`, `specialite`, `experience`, `prix`, `photo`) VALUES
(1, 'orthiniel souuuus', 'Plombier', '10 ans d’expérience', '20.000 XOF/h', 'plombier.jpeg'),
(2, 'jean jack', 'peintre', 'Rapide et fiable', '20.000 XOF/h', 'electricien.jpeg'),
(3, 'dorkounou Traoré', 'Maçon', 'Spécialiste en rénovation', '20.000 XOF/h', 'macon.jpeg'),
(4, 'Sophie samira', 'Peintre', 'Décoratrice – Finitions parfaites', '20.000 XOF/h', 'peintre.jpeg');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
