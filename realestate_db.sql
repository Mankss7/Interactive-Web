-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 13, 2025 at 05:08 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `realestate_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `agent_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

DROP TABLE IF EXISTS `properties`;
CREATE TABLE IF NOT EXISTS `properties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `price` decimal(10,2) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `listed_by` int DEFAULT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'house',
  `status` varchar(50) NOT NULL DEFAULT 'sale',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `bedrooms` int DEFAULT '0',
  `agent_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_agent` (`listed_by`),
  KEY `fk_agent_id` (`agent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `title`, `description`, `price`, `location`, `image`, `image_path`, `listed_by`, `type`, `status`, `created_at`, `bedrooms`, `agent_id`) VALUES
(46, 'Lushant', 'free', 1.00, 'canberra', 'images/1760324529_68ec6bb13ec84.jpeg', NULL, NULL, 'house', 'rent', '2025-10-13 03:02:09', 0, 13),
(45, 'sas', 'dffe', 233.00, 'fdff', 'images/1760314105_68ec42f9a1e57.jpeg', NULL, NULL, 'house', 'rent', '2025-10-13 00:08:25', 0, 13),
(44, 'sas', NULL, 233.00, 'fdff', 'uploads/1760314087_house12.jpeg', NULL, NULL, 'house', 'rent', '2025-10-13 00:08:07', 0, 13),
(43, 'House2', 'Its not free', 200000.00, 'Sydney', 'images/1760313546_68ec40cab6778.jpeg', NULL, NULL, 'house', 'sale', '2025-10-12 23:59:06', 0, 13);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','agent','admin') DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(16, 'Admin', 'admin@realestate.com', '$2y$10$OyL3Ww3C.CHyr/fa18tPQOBFIYf3mTslnf4LyJFuGxzX1JXJfm.YK', 'admin'),
(13, 'Josh', 'j@gmail.com', '$2y$10$8kgiTlYOw4t3.3tQNZOy5.cv01F3DUaPUaTpoAtDn/TNpdeFJOz2a', 'agent'),
(6, 'Cr7', 'c@gmail.com', '$2y$10$LfjTSgqvwbr0uxQvFuE5ROL3aRyjsKt4pfzVCHEd0N5i6uxWbn.NO', 'user'),
(18, 'Manik Balami', 'manik@gmail.com', '$2y$10$ZZT0NukkA2ufZyVjuM25UeUcojEhIs/Nax/oSgM9xFYdKpMyHgZtC', 'admin');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
