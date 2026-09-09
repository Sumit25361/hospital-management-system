-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2025 at 06:44 AM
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
-- Database: `hospital_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `number` varchar(15) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `disease` varchar(255) NOT NULL,
  `room` varchar(255) NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp(),
  `deposit` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `number`, `name`, `gender`, `disease`, `room`, `time`, `deposit`) VALUES
(100404, '9876543210', 'Ravi Kumar', 'Male', 'Fever and cold', '101', '2025-11-04 21:58:21', 2000.00),
(100405, '9823456789', 'Sneha Patil', 'Female', 'Fracture in leg', '102', '2025-11-04 21:58:21', 3500.00),
(100406, '8739409467', 'sujal', 'Male', 'canser', '104', '2023-12-12 21:59:00', 1000000.00),
(100407, '9876543210', 'Ravi Kumar', 'Male', 'Fever and cold', '101', '2025-11-04 22:17:50', 2000.00),
(100408, '9823456789', 'Sneha Patil', 'Female', 'Fracture in leg', '102', '2025-11-04 22:17:50', 3500.00),
(100409, '9765432109', 'Amit Deshmukh', 'Male', 'Stomach pain and vomiting', '103', '2025-11-04 22:17:50', 2500.00),
(100410, '9988776655', 'Pooja Sharma', 'Female', 'Migraine and dizziness', '104', '2025-11-04 22:17:50', 2200.00),
(100411, '9876501234', 'Vikram Joshi', 'Male', 'Chest infection and cough', '105', '2025-11-04 22:17:50', 4000.00),
(100412, '9898123456', 'Anjali Nair', 'Female', 'Allergy and throat pain', '106', '2025-11-04 22:17:50', 1800.00),
(100413, '9767809090', 'Rahul Patil', 'Male', 'High fever and weakness', '107', '2025-11-04 22:17:50', 2700.00),
(100414, '9955443322', 'Meena Gupta', 'Female', 'Diabetes follow-up check', '108', '2025-11-04 22:17:50', 3100.00),
(100415, '9845123789', 'Suresh Iyer', 'Male', 'Back pain and leg pain', '109', '2025-11-04 22:17:50', 2900.00),
(100416, '9812345678', 'Kavita More', 'Female', 'Blood pressure monitoring', '110', '2025-11-04 22:17:50', 3300.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100417;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
