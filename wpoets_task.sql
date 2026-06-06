-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 06, 2026 at 01:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wpoets_task`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `icon`, `created_at`) VALUES
(1, 'Learning', '1780733213_DL-learning.svg', '2026-06-04 07:40:25'),
(2, 'Technology', '1780733236_DL-technology.svg', '2026-06-04 07:40:25'),
(3, 'Communication', '1780733245_DL-communication.svg', '2026-06-04 07:40:25');

-- --------------------------------------------------------

--
-- Table structure for table `slides`
--

CREATE TABLE `slides` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `badge_text` varchar(255) DEFAULT NULL,
  `heading` text DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slides`
--

INSERT INTO `slides` (`id`, `category_id`, `badge_text`, `heading`, `button_text`, `button_link`, `image`, `sort_order`, `created_at`) VALUES
(3, 2, 'Technology Batch Text', 'Heading Demo', 'Learn More', '#', '1780725802_DL-Technology.jpg', 0, '2026-06-06 05:56:49'),
(4, 1, 'Learning Badge Text', 'Demo Heading', 'next', '#', '1780725836_DL-Learning-1.jpg', 0, '2026-06-06 05:59:14'),
(5, 3, 'Communication Badge Text', 'Heading Demo', 'Learn More', '#', '1780725760_DL-Communication.jpg', 0, '2026-06-06 06:02:40'),
(6, 1, 'Demo Badge 1', 'Demo Heading', 'Learn More', '#', '1780730657_handsome-business-man-posing-close-up.jpg', 1, '2026-06-06 07:21:26'),
(7, 2, 'Demo Badge 1', 'Demo Heading', 'click here', 'demo link', '1780730742_triumph-speed-400-standard1740985228351.avif', 0, '2026-06-06 07:25:42'),
(8, 3, 'Demo Badge 1', 'Demo Heading', 'next', '#', '1780742282_headway-5QgIuuBxKwM-unsplash.jpg', 0, '2026-06-06 07:27:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slides`
--
ALTER TABLE `slides`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `slides`
--
ALTER TABLE `slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `slides`
--
ALTER TABLE `slides`
  ADD CONSTRAINT `slides_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
