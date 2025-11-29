-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 06:20 AM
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
-- Database: `coursework`
--

-- --------------------------------------------------------

--
-- Table structure for table `author`
--

CREATE TABLE `author` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `author`
--

INSERT INTO `author` (`id`, `name`, `email`) VALUES
(1, 'Johnaaaaaa', 'john@example.com'),
(2, 'Anna', 'anna@example.com'),
(3, 'David', 'david@example.com'),
(4, 'Mary', 'mary@example.com'),
(5, 'Chris', 'chris@example.com'),
(7, 'Minh Hoang', 'tan0979876976@gmail.com'),
(9, 'Ben', 'Ben@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `categoryName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `categoryName`) VALUES
(1, 'Science'),
(2, 'Technology'),
(3, 'Education'),
(4, 'Entertainment'),
(5, 'Sports'),
(7, 'Java');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `img`) VALUES
(1, '1.jpg'),
(2, '2.jpg'),
(3, '3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `id` int(11) NOT NULL,
  `questiontext` text DEFAULT NULL,
  `questiondate` date DEFAULT NULL,
  `imageid` int(11) DEFAULT NULL,
  `authorid` int(11) DEFAULT NULL,
  `categoryid` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`id`, `questiontext`, `questiondate`, `imageid`, `authorid`, `categoryid`, `status`) VALUES
(2, 'dadfaaaaaaaaaa', '2025-11-14', 3, 1, 1, 'approved'),
(4, 'aaaaaaaaaaaaa', '2025-11-14', 2, 4, 2, 'approved'),
(5, 'aaaaaaaaaaaaaa', '2025-11-14', 1, 3, 3, 'approved'),
(6, 'vvvvvvvvbbbbbbbbbbbnnnnnnnnnn', '2025-11-15', 1, 2, 3, 'approved'),
(9, 'BBBBBBBBBBBBBBBB', '2025-11-15', 2, 2, 3, 'approved'),
(10, 'gggggggggggggggg', '2025-11-15', 2, 2, 2, 'rejected'),
(11, 'aaaaaaaaaaaaa', '2025-11-15', 2, 2, 3, 'approved'),
(12, 'ddddddddddddddddddddddddd', '2025-11-15', 1, 1, 1, 'approved'),
(13, 'ssssssssssssssssssss', '2025-11-15', 2, 2, 2, 'approved'),
(14, 'vvvvvvvvvvvvvvvvvvvvvvvvvv', '2025-11-15', 3, 3, 3, 'approved'),
(15, 'hhhhhhhhhhhhhhhhhhhhhh', '2025-11-15', 1, 4, 4, 'approved'),
(16, 'jjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjjj', '2025-11-15', 3, 5, 5, 'approved'),
(18, 'aaaaaaaaaaaa', '2025-11-16', 2, 3, 2, 'approved'),
(19, 'aaaaaaaaa', '2025-11-16', 2, 1, 2, 'approved'),
(20, 'aaaaaaaaa', '2025-11-16', 2, 2, 2, 'approved'),
(21, 'aaaaaaaaaaa', '2025-11-16', 1, 2, 2, 'approved'),
(22, 'aaaaaaaa', '2025-11-16', 2, 2, 2, 'approved'),
(23, 'aaaaaaaa', '2025-11-16', 2, 2, 1, 'approved'),
(24, 'aaaaaaaaaaaaaa', '2025-11-16', 2, 2, 2, 'approved'),
(25, 'addddddddd', '2025-11-21', 1, 4, 3, 'approved'),
(27, '', '2025-11-21', 2, 7, 2, 'approved'),
(28, 'how to study easy java?????', '2025-11-21', 2, 9, 7, 'approved');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`id`),
  ADD KEY `authorid` (`authorid`),
  ADD KEY `categoryid` (`categoryid`),
  ADD KEY `image` (`imageid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `author`
--
ALTER TABLE `author`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `question`
--
ALTER TABLE `question`
  ADD CONSTRAINT `question_ibfk_1` FOREIGN KEY (`categoryid`) REFERENCES `category` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `question_ibfk_2` FOREIGN KEY (`imageid`) REFERENCES `images` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `question_ibfk_3` FOREIGN KEY (`authorid`) REFERENCES `author` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
