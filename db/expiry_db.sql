-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2025 at 05:33 PM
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
-- Database: `expiry_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `expiry_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `user_id`, `item_name`, `expiry_date`) VALUES
(4, 1, 'ดิวโด้', '2025-07-12'),
(6, 1, 'ดิวโด้', '2025-07-03'),
(7, 2, 'ดิวโด้', '2025-07-17'),
(8, 2, 'ดิวโด้', '2030-01-01'),
(10, 5, 'ดิวโด้', '2025-08-21'),
(11, 5, 'ดิวโด้', '2025-08-13'),
(12, 5, 'ดิวโด้', '2025-07-31'),
(13, 1, 'ดิวโด้', '2025-08-16'),
(14, 1, 'ดิวโด้ดดดด', '2025-08-22'),
(15, 1, 'ดิวโด้ดดดด้าาาาาา', '2025-08-31'),
(16, 1, 'ดิวโด้ดดดด้าาาาาาดุวววววว', '2025-08-23'),
(17, 1, 'ดิวโด้ดป๋าเดฟ', '2025-08-14'),
(18, 6, 'ดิวโด้', '2025-08-14'),
(19, 6, 'ดิวโด้ยนย', '2025-08-22'),
(20, 9, 'ดิวโด้1', '2025-08-15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`) VALUES
(6, 'นาย ครรชิต ศรีหนองเป็ด', 'earth111111@gmail.com', '$2y$10$A11uQM1B0YkDAeZPp7HXveMS463GzuFyLrjOTr1elnr4ajMxGaECO'),
(7, 'ครรชิต ศรีหนองเป็ด', 'earth222222@gmail.com', '$2y$10$SC1/0Kq1bcUbVwqIiWCyrOZxr8eYMJViQrhCPujfNvjXJHyEq8Fyu'),
(8, '', '', '$2y$10$FnRGQrjPY0MSWP5JpB7D9e9YXYEcAIVFFPMn1/ihINGAfMDDqZcPK'),
(9, 'applevictoria', 'applevictoria@gmail.com', '$2y$10$tjayvAFngvAokWl4qCna6eZ2xFf2sgDr5tj7OFF8Swnm3xmxuPk3G');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
