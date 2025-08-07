-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2025 at 09:15 AM
-- Server version: 8.0.32
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `carbon_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `footprint_results`
--

CREATE TABLE `footprint_results` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `total_footprint` float NOT NULL,
  `calculated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `recycle` varchar(50) DEFAULT NULL,
  `car` varchar(50) DEFAULT NULL,
  `daily_miles` float DEFAULT NULL,
  `occupants` int DEFAULT NULL,
  `kwh` float DEFAULT NULL,
  `bus_frequency` varchar(50) DEFAULT NULL,
  `train_frequency` varchar(50) DEFAULT NULL,
  `meat_consumption` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `footprint_results`
--

INSERT INTO `footprint_results` (`id`, `user_id`, `total_footprint`, `calculated_at`, `recycle`, `car`, `daily_miles`, `occupants`, `kwh`, `bus_frequency`, `train_frequency`, `meat_consumption`) VALUES
(1, 3, 8902.15, '2025-04-29 14:35:18', 'Always', 'gas', 50, 3, 60, 'Daily', 'Daily', 'Daily'),
(7, 5, 9017.81, '2025-04-29 17:20:00', 'Never', 'hybrid', 85, 6, 66, 'Daily', 'Weekly', 'Daily'),
(8, 6, 5778.01, '2025-04-29 17:20:57', 'Never', 'hybrid', 69, 1, 30, 'Never', 'Weekly', 'Never'),
(9, 7, 77896, '2025-04-29 17:21:52', 'Never', 'gas', 500, 1, 80, 'Never', 'Never', 'Daily'),
(10, 8, 5696.51, '2025-04-29 17:23:30', 'Never', 'hybrid', 50, 5, 40, 'Never', 'Never', 'Daily'),
(11, 9, 1343.26, '2025-04-29 17:24:48', 'Always', 'electric', 25, 1, 30, 'Weekly', 'Weekly', 'Rarely'),
(12, 10, 9484.01, '2025-04-29 18:02:56', 'Sometimes', 'hybrid', 100, 3, 50, 'Never', 'Never', 'Daily');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'hdljlkfsdsd', 'lssdkjlj@gmail.com', '$2y$10$/owSaBSOsa7m15/vr79ax.aprHhxM2blh.ZzEsdHkTyp2kOWLWkOy', '2025-04-29 09:15:34'),
(2, 'wewewew', 'fd@gmail.com', '$2y$10$PIJHYrBRi4WGS1tF9TonC.x17P2F96oqe9i.5SjADDp2AkOf6NBrq', '2025-04-29 09:21:14'),
(3, 'tester', 'test@gmail.com', '$2y$10$naJaE.ERnzHznXw7lREFCefoxG6nS0gbSTKDzdULyuWE7CK7htTbK', '2025-04-29 09:24:00'),
(4, 'tester2', 'tester2@gmail.com', '$2y$10$9f6fe0r8cG7aHLQBxE3tSeHNrpyrHHXGlBz7mGXMgWxX9Mk/aaF2C', '2025-04-29 10:57:17'),
(5, 'User', 'user@gmail.com', '$2y$10$m5QPPTmyoRkvhqX.iP7mUecdSjAlUU5Ay9dAJ9l7qjfG3XPCABCSe', '2025-04-29 17:17:40'),
(6, 'John', 'john@gmail.com', '$2y$10$tnamXhYkSKTLt5lKELvcNOO7glQYl0qjaksbxmd2.SMY.khvjkmSC', '2025-04-29 17:20:30'),
(7, 'high', 'high@gmail.com', '$2y$10$4az2N.YO7zB4RC1Zkys7Re.T3HrC8u1cyXtHFP/klKVwjH6hNY8Fe', '2025-04-29 17:21:26'),
(8, 'Smith', 'smith@gmail.com', '$2y$10$9qaFEVzxui/GGgFOBLfJeuCQGZAJ1EVk0sVmqEB3Z1W8RmGDH3B7u', '2025-04-29 17:23:14'),
(9, 'low', 'low@gmail.com', '$2y$10$3O4oTUtg3fEZc4aC2UG6weh3pXkeSFSL/Bq3vPEoY1JDoxhNAXWBK', '2025-04-29 17:24:02'),
(10, 'OtherTester', 'OtherTester@gmail.com', '$2y$10$MMkMnrvq50qSEJTHNgars.hGzQAEC77ejsQKoj3u4NJKy4E47Bfz6', '2025-04-29 18:02:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `footprint_results`
--
ALTER TABLE `footprint_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `footprint_results`
--
ALTER TABLE `footprint_results`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `footprint_results`
--
ALTER TABLE `footprint_results`
  ADD CONSTRAINT `footprint_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
