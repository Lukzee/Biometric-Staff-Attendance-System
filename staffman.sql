-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 31, 2025 at 12:47 PM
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
-- Database: `staffman`
--
CREATE DATABASE IF NOT EXISTS `staffman` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `staffman`;

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `id` int(11) NOT NULL,
  `classname` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`id`, `classname`) VALUES
(3, 'Dip/ND 1'),
(4, 'Dip/ND 2'),
(5, 'HND 1'),
(6, 'HND 2');

-- --------------------------------------------------------

--
-- Table structure for table `dep`
--

CREATE TABLE `dep` (
  `id` int(11) NOT NULL,
  `depname` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `dep`
--

INSERT INTO `dep` (`id`, `depname`) VALUES
(1, 'Computer Science'),
(2, 'Mechanical Engineering'),
(4, 'Food Science Technology'),
(5, 'Civil Engineering'),
(6, 'Math and Statistics'),
(7, 'Mass Communication');

-- --------------------------------------------------------

--
-- Table structure for table `records`
--

CREATE TABLE `records` (
  `id` int(11) NOT NULL,
  `regno` varchar(200) NOT NULL,
  `date` varchar(30) NOT NULL,
  `time` varchar(20) NOT NULL,
  `emotion` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `records`
--

INSERT INTO `records` (`id`, `regno`, `date`, `time`, `emotion`) VALUES
(3, 'olasko', '2022-08-20', '01-49pm', ''),
(4, 'olasko', '2023-04-18', '04-53pm', ''),
(5, 'olasko', '2023-06-23', '06-37pm', ''),
(6, 'Jboy', '2023-06-23', '06-37pm', ''),
(7, 'Jboy', '2025-07-30', '09-21am', 'neutral'),
(8, 'olasko', '2025-07-30', '12-05pm', 'sad'),
(9, 'olasko', '2025-07-31', '11-06am', 'sad'),
(10, 'Jboy', '2025-07-31', '11-32am', 'neutral');

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE `subject` (
  `id` int(11) NOT NULL,
  `subjectID` varchar(50) NOT NULL,
  `subjectName` varchar(200) NOT NULL,
  `subjectType` int(11) NOT NULL,
  `subDepId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`id`, `subjectID`, `subjectName`, `subjectType`, `subDepId`) VALUES
(1, 'COM 101', 'INTRODUCTION TO COMPUTER', 3, 1),
(2, 'MECH 223', 'INTRODUCTION TO AUTOMOBILES', 4, 2),
(3, 'COM 221', 'INTRODUCTION TO TROUBLESHOOTING', 4, 1),
(4, 'GNS 123', 'Citizenship', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `Username` varchar(30) NOT NULL,
  `Password` varchar(256) NOT NULL,
  `Role` varchar(30) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `depid` int(11) NOT NULL,
  `courseid` int(11) NOT NULL,
  `voice_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `Username`, `Password`, `Role`, `fullname`, `depid`, `courseid`, `voice_data`) VALUES
(1, 'admin', '$2y$10$IDJhjFoHEbL816MwRwWzku0veBQyGGTRtGPo29QStYwB78lYGlFyC', 'Admin', '', 0, 0, ''),
(4, 'olasko', '$2y$10$E.7my.0cXNoM9g57pYfMf.hsnu2eb1JJhCqH7ScYLXrQ7EYtDItHC', 'Lecturer', 'Ola dele', 1, 1, 'test one'),
(6, 'Jboy', '$2y$10$.RE3fvgRnatCFuSShDOH6.0k0OAerxSMF6YFrH.LEwEn0mztyL9Hu', 'Lecturer', 'Jubril Musa', 1, 3, 'amazon');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dep`
--
ALTER TABLE `dep`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `records`
--
ALTER TABLE `records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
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
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `dep`
--
ALTER TABLE `dep`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `records`
--
ALTER TABLE `records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
