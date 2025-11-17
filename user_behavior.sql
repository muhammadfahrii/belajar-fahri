-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 18, 2025 at 09:57 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `user_behavior`
--

-- --------------------------------------------------------

--
-- Table structure for table `user_behavior`
--

CREATE TABLE `user_behavior` (
  `id` int NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `page_visited` varchar(255) NOT NULL,
  `button_clicked` varchar(255) DEFAULT NULL,
  `duration` int DEFAULT '0',
  `timestamp` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_behavior`
--

INSERT INTO `user_behavior` (`id`, `user_id`, `page_visited`, `button_clicked`, `duration`, `timestamp`) VALUES
(1, '1rf2t9sup', 'index.php', NULL, 0, '2025-10-18 09:42:42'),
(2, '1rf2t9sup', '', 'btn-about', 0, '2025-10-18 09:42:46'),
(3, '1rf2t9sup', '', NULL, 3, '2025-10-18 09:42:47'),
(4, '1rf2t9sup', 'about.php', NULL, 0, '2025-10-18 09:42:47'),
(5, '1rf2t9sup', '', 'btn-home', 0, '2025-10-18 09:42:48'),
(6, '1rf2t9sup', 'index.php', NULL, 0, '2025-10-18 09:42:49'),
(7, '1rf2t9sup', '', 'btn-dashboard', 0, '2025-10-18 09:42:51'),
(8, '1rf2t9sup', '', NULL, 1, '2025-10-18 09:42:51'),
(9, '1rf2t9sup', 'index.php', NULL, 0, '2025-10-18 09:43:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user_behavior`
--
ALTER TABLE `user_behavior`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user_behavior`
--
ALTER TABLE `user_behavior`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
