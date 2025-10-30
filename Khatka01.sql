-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 15, 2025 at 10:46 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Khatka01`
--

-- --------------------------------------------------------

--
-- Table structure for table `Admin`
--

CREATE TABLE `Admin` (
  `admin_id` int(11) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `admin_password` varchar(255) NOT NULL,
  `project_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Admin`
--

INSERT INTO `Admin` (`admin_id`, `admin_email`, `admin_password`, `project_id`) VALUES
(1, 'anwar@gmail.com', '123', 1),
(2, 'luckyone@gmail.com', '123', 2);

-- --------------------------------------------------------

--
-- Table structure for table `Host`
--

CREATE TABLE `Host` (
  `host_id` int(11) NOT NULL,
  `host_name` varchar(255) NOT NULL,
  `host_email` varchar(255) NOT NULL,
  `host_password` varchar(255) NOT NULL,
  `host_cnic` varchar(13) NOT NULL,
  `host_room_no` varchar(50) NOT NULL,
  `project_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Host`
--

INSERT INTO `Host` (`host_id`, `host_name`, `host_email`, `host_password`, `host_cnic`, `host_room_no`, `project_id`, `admin_id`) VALUES
(2, 'Mustufa', 'mustufa@gmail.com', '123', '1234', 'A1310', 1, 1),
(4, 'Rehan', 'rehan@gmail.com', '123', '4210111111', 'B1301', 1, 1),
(5, 'Aliyan', 'aliyan@gmail.com', '123', '4210111111', 'A0001', 2, 2),
(6, 'Ayan', 'ayan@gmail.com', '123', '4011111111', 'B1306', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `Project`
--

CREATE TABLE `Project` (
  `project_id` int(11) NOT NULL,
  `project_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Project`
--

INSERT INTO `Project` (`project_id`, `project_name`) VALUES
(1, 'SaimaRoyalResidency'),
(2, 'LuckyOne');

-- --------------------------------------------------------

--
-- Table structure for table `Visitor`
--

CREATE TABLE `Visitor` (
  `visitor_id` int(11) NOT NULL,
  `visitor_name` varchar(255) NOT NULL,
  `visitor_contact` varchar(255) NOT NULL,
  `visitor_cnic` varchar(255) NOT NULL,
  `project_id` int(11) NOT NULL,
  `host_room_no` varchar(255) NOT NULL,
  `request_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Visitor`
--

INSERT INTO `Visitor` (`visitor_id`, `visitor_name`, `visitor_contact`, `visitor_cnic`, `project_id`, `host_room_no`, `request_status`) VALUES
(4, 'Hamza', '12345678', '421011111111', 1, 'A1310', 'Not Allowed'),
(5, 'Rayyan', '12345678', '421011111111', 1, 'B1301', 'Allowed'),
(6, 'Huzaifa', '12345678', '421011111111', 2, 'A0001', 'Allowed');

-- --------------------------------------------------------

--
-- Table structure for table `VisitorInfo`
--

CREATE TABLE `VisitorInfo` (
  `visitor_id` int(11) NOT NULL,
  `visitor_email` varchar(255) NOT NULL,
  `visitor_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `VisitorInfo`
--

INSERT INTO `VisitorInfo` (`visitor_id`, `visitor_email`, `visitor_password`) VALUES
(4, 'hamza@gmail.com', '$2y$10$641xTLH4vZM2TyKqZBnkRupgKrHbTzbQvSIJVb/kvk52CvjkP0NFK'),
(5, 'rayan@gmail.com', '$2y$10$IPmzYdLediXeatKRzCexhupDJQtF6aYZxTQfBzuSW3qBoxxLOjzhu'),
(6, 'huzaifa@gmail.com', '$2y$10$LYYCpjpbEi8fRoD3j4phMepfHCBck3HEA9bFPhqMsD32inrVFRYGq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Admin`
--
ALTER TABLE `Admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_email` (`admin_email`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `Host`
--
ALTER TABLE `Host`
  ADD PRIMARY KEY (`host_id`),
  ADD UNIQUE KEY `host_email` (`host_email`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `Project`
--
ALTER TABLE `Project`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `Visitor`
--
ALTER TABLE `Visitor`
  ADD PRIMARY KEY (`visitor_id`);

--
-- Indexes for table `VisitorInfo`
--
ALTER TABLE `VisitorInfo`
  ADD PRIMARY KEY (`visitor_id`),
  ADD UNIQUE KEY `visitor_email` (`visitor_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Admin`
--
ALTER TABLE `Admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Host`
--
ALTER TABLE `Host`
  MODIFY `host_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `Project`
--
ALTER TABLE `Project`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `VisitorInfo`
--
ALTER TABLE `VisitorInfo`
  MODIFY `visitor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Admin`
--
ALTER TABLE `Admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `Project` (`project_id`) ON DELETE CASCADE;

--
-- Constraints for table `Host`
--
ALTER TABLE `Host`
  ADD CONSTRAINT `host_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `Project` (`project_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `host_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `Admin` (`admin_id`) ON DELETE CASCADE;

--
-- Constraints for table `Visitor`
--
ALTER TABLE `Visitor`
  ADD CONSTRAINT `visitor_ibfk_1` FOREIGN KEY (`visitor_id`) REFERENCES `VisitorInfo` (`visitor_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
