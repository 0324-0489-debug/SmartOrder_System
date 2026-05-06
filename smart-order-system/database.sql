-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 06, 2026 at 05:48 PM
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
-- Database: `smart_order_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_name`, `email`, `phone`) VALUES
(2, 'James Nicholas Lavapiez', 'james@gmail.com', '09234567890'),
(3, 'Dirk Meynard Villapando', 'dmvillapando@gmail.com', '09345678901'),
(4, 'Jusmine Jetomo', 'jusmine@gmail.com', '09568901234'),
(5, 'Sam Urriquia', 'sam@gmail.com', '09682312545'),
(6, 'Ashley Felix', 'ashley@gmail.com', '09231253423'),
(7, 'Russell Irene', 'russell@gmail.com', '09656986781'),
(8, 'Kier Yu', 'kier@gmail.com', '09435673492'),
(9, 'Tristan Chang', 'tristan@gmail.com', '09456798421'),
(10, 'Francine Santamena', 'francine@gmail.com', '09235667901'),
(11, 'Kristine Caturan', 'kristine@gmail.com', '09675434129');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `user_id`, `product_name`, `price`) VALUES
(1, 2, 1, 'Laptop', 1000000.00),
(2, 4, 1, 'Laptop', 13000.00),
(3, 5, 1, 'Iphone 16 ', 14000.00),
(4, 6, 1, 'Lapis', 15000.00),
(5, 7, 1, 'Tablet', 14000.00),
(6, 9, 1, 'Bags', 17000.00),
(7, 8, 1, 'T-Shirt', 800.00),
(8, 10, 1, 'Jacket', 900.00),
(9, 11, 1, 'Socks', 50.00),
(10, 9, 1, 'Mouse', 9000.00),
(11, 6, 1, 'Keyboard', 7000.00),
(12, 11, 1, 'Earphone', 9000.00),
(13, 11, 1, 'Jersey', 600.00),
(14, 2, 1, 'Pants', 400.00),
(15, 8, 1, 'Socks', 800.00),
(16, 11, 1, 'Dress', 900.00),
(17, 11, 1, 'Mouse Pad', 80.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`) VALUES
(1, 'admin', '$2y$10$dfdxPdi5uZF.Fw./yY7Z0O/Wc3qGoKS3PCR/szrZr5q7iEJBlZBvG', 'System Administrator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
