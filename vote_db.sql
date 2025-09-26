-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2025 at 01:46 PM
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
-- Database: `vote_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(5, 'julianne123', '$2y$10$qWmZ4Xgb5CgX7eZTg8P38Ox4ChK.ivkWP7QLheLtr6WTQC/DaoyLK'),
(6, 'julianne0406', '$2y$10$vCo285Qs2PCa2SVvBX8B8OiD5mdPqWFI2G6nFdZwFuSvcJl3whWAi'),
(7, 'julianne1234', '$2y$10$AK9mkGNy4VqBPOPKkS4tx.0bsQOu.IJ1Y.RICK8X74mCVWFZcdvtO');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `president_name` varchar(100) DEFAULT NULL,
  `president_party` varchar(100) DEFAULT NULL,
  `vp_name` varchar(100) DEFAULT NULL,
  `vp_party` varchar(100) DEFAULT NULL,
  `secretary_name` varchar(100) DEFAULT NULL,
  `secretary_party` varchar(100) DEFAULT NULL,
  `auditor_name` varchar(100) DEFAULT NULL,
  `auditor_party` varchar(100) DEFAULT NULL,
  `media_name` varchar(100) DEFAULT NULL,
  `media_party` varchar(100) DEFAULT NULL,
  `vote_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `username`, `president_name`, `president_party`, `vp_name`, `vp_party`, `secretary_name`, `secretary_party`, `auditor_name`, `auditor_party`, `media_name`, `media_party`, `vote_time`) VALUES
(1, 'julianne123', 'Robles, Johanna', 'AKBAYAN Partylist', 'Mendoza, Kris', 'AKSYON Partylist', 'Mendoza, Kris', 'AKSYON Partylist', 'Rivera, Anna', 'AKSYON Partylist', 'Soriano, Paul', 'UNITY Partylist', '2025-09-25 11:45:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
