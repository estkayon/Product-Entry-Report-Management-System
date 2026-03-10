-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2026 at 09:45 AM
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
-- Database: `product_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `model` varchar(100) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `color` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `model`, `brand`, `color`, `image`, `created_at`) VALUES
(1, 'iphone 12', 'apple', 'red', '', '2026-02-16'),
(2, 'Galaxy s23', 'Samsung', 'Blue', '1771222945_Capture.PNG', '2026-02-16'),
(3, 'Redmi Note 8', 'Xiaomi', 'Black', '1771223016_Capture.PNG', '2026-02-16'),
(4, 'X9B', 'Honor', 'Orange', '1771223062_Capture.PNG', '2026-02-16'),
(6, 'iphone 14 pro', 'apple', 'gold', '', '2026-02-16'),
(7, 'Galaxy A52s', 'Samsung', 'Green', '', '2026-02-16'),
(9, 'OnePlus 15', 'OnePlus', 'Aqua', '', '2026-02-16'),
(11, 'Samsung A72', 'Samsung', 'Black', '', '2026-02-16'),
(14, 'iphone 17 pro', 'apple', 'white', '', '2026-02-18'),
(15, 'vivo v15', 'vivo', 'Black', '', '2026-02-18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
