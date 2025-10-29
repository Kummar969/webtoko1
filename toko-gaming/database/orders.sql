-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2025 at 06:02 PM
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
-- Database: `toko_gaming`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `status` enum('pending','paid','shipped','done') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `created_at`) VALUES
(1, 5, 0, 'pending', '2025-10-17 10:27:55'),
(2, 5, 0, 'pending', '2025-10-17 10:30:13'),
(11, 5, 250000, 'pending', '2025-10-17 11:00:10'),
(12, 5, 9000000, 'pending', '2025-10-17 11:18:47'),
(13, 5, 1407268, 'pending', '2025-10-18 03:06:56'),
(14, 5, 111861, 'pending', '2025-10-18 03:56:37'),
(15, 5, 111861, 'pending', '2025-10-18 05:21:11'),
(16, 5, 6163421, 'pending', '2025-10-18 07:08:29'),
(17, 5, 646142, 'pending', '2025-10-18 10:44:19'),
(18, 5, 6822488, 'pending', '2025-10-18 10:44:59'),
(19, 5, 1690012, 'pending', '2025-10-18 12:44:58'),
(20, 5, 2754763, 'pending', '2025-10-18 12:49:42'),
(21, 5, 4871006, 'pending', '2025-10-18 15:20:15'),
(22, 5, 3042022, 'pending', '2025-10-20 01:06:31'),
(23, 11, 1064751, 'pending', '2025-10-20 01:26:32'),
(24, 11, 532376, 'pending', '2025-10-20 01:27:32'),
(25, 12, 344684, 'pending', '2025-10-20 01:32:47'),
(26, 13, 724031, 'pending', '2025-10-20 01:56:55'),
(27, 13, 124207, 'pending', '2025-10-20 02:09:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
ALTER TABLE orders ADD COLUMN recipient_name VARCHAR(100), 
                    ADD COLUMN recipient_address TEXT,
                    ADD COLUMN shipping_method ENUM('Darat','Udara','Laut') DEFAULT 'Darat',
                    ADD COLUMN status VARCHAR(50) DEFAULT 'Packing';
