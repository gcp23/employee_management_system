-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 20, 2025 at 11:51 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;
--
-- Database: `coditron`
--

-- --------------------------------------------------------
--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `emptype` varchar(255) NOT NULL,
  `salary` decimal(10, 0) NOT NULL,
  `birthdate` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;
--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (
    `id`,
    `name`,
    `email`,
    `position`,
    `emptype`,
    `salary`,
    `birthdate`,
    `created_at`
  )
VALUES (
    17,
    'Lewis Hamilton',
    'ham44@gmail.com',
    'Developer',
    'Full-time',
    1000000,
    '2025-06-04',
    '2025-06-20 19:14:45'
  ),
  (
    18,
    'Charles Leclerc',
    'lec16@gmail.com',
    'Developer',
    'Full-time',
    3000000,
    '2025-06-03',
    '2025-06-20 20:04:36'
  ),
  (
    19,
    'Max Verstappen',
    'ver1@gmail.com',
    'Developer',
    'Full-time',
    3000000,
    '2025-06-09',
    '2025-06-20 20:51:35'
  ),
  (
    20,
    'George Rusulle',
    'rus@gmail.com',
    'Developer',
    'Contract',
    240000,
    '2025-06-19',
    '2025-06-20 20:52:39'
  ),
  (
    21,
    'Carlos Sainz',
    'sai55@gmail.com',
    'Developer',
    'Part-time',
    150000,
    '2025-06-04',
    '2025-06-20 20:53:16'
  ),
  (
    22,
    'Oscar Piastri',
    'pia@gmail.com',
    'Developer',
    'Full-time',
    300000,
    '2025-06-18',
    '2025-06-20 20:53:50'
  );
-- --------------------------------------------------------
--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(12) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `position` varchar(255) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;
--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (
    `id`,
    `name`,
    `email`,
    `password`,
    `birthdate`,
    `position`
  )
VALUES (
    1,
    'umesh',
    'umesh@gmail.com',
    'umesh',
    '2025-06-02',
    'Developer'
  );
--
-- Indexes for dumped tables
--

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);
--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQUE` (`email`),
  ADD UNIQUE KEY `password` (`password`);
--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 23;
--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
MODIFY `id` int(12) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 2;
COMMIT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;