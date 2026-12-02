-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 02, 2026 at 06:11 PM
-- Server version: 8.0.44
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `filmlibrary`
--

-- --------------------------------------------------------

--
-- Table structure for table `films`
--

CREATE TABLE `films` (
  `id` int NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `genre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `release_year` int NOT NULL,
  `director` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` decimal(3,1) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `films`
--

INSERT INTO `films` (`id`, `title`, `genre`, `release_year`, `director`, `rating`, `description`) VALUES
(1, 'Inception', 'Sci-Fi', 2010, 'Christopher Nolan', 8.8, 'A thief enters dreams to plant an idea.'),
(2, 'Interstellar', 'Sci-Fi', 2014, 'Christopher Nolan', 8.7, 'Explorers travel through a wormhole.'),
(3, 'Dune: Part Two', 'Sci-Fi', 2024, 'Denis Villeneuve', 8.5, 'Paul Atreides unites with the Fremen.'),
(4, 'The Godfather', 'Crime', 1972, 'Francis Ford Coppola', 9.2, 'A crime family patriarch hands over control.'),
(5, 'Parasite', 'Thriller', 2019, 'Bong Joon-ho', 8.5, 'A poor family infiltrates a rich household.'),
(6, 'Toy Story', 'Animation', 1995, 'John Lasseter', 8.3, 'Toys come to life when humans are away.'),
(7, 'Get Out', 'Horror', 2017, 'Jordan Peele', 7.8, 'A visit to the girlfriend\'s family turns sinister.'),
(8, 'La La Land', 'Musical', 2016, 'Damien Chazelle', 8.0, 'A musician and an actress fall in love in LA.'),
(9, 'Oppenheimer', 'Drama', 2023, 'Christopher Nolan', 8.3, 'The story of the atomic bomb\'s creator.'),
(10, 'Barbie', 'Comedy', 2023, 'Greta Gerwig', 7.0, 'Barbie leaves Barbieland for the real world.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`) VALUES
(1, 'tara', '$2y$10$ckD5OVxvYGXeTeH8cTdxMObMDzVg0XJlKlmqfamNQSZQVjFCynKRO'),
(2, 'ZAP', '$2y$10$km8U3LId/WdAl90cyjhug.Xch.unLmM8J3/U3GmcZGR2mpHbzVEqK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `films`
--
ALTER TABLE `films`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
