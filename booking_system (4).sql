-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2025 at 11:57 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `booking_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`, `email`, `phone_number`, `created_at`, `updated_at`) VALUES
(1, 'majava', 'safiri0123', '', NULL, '2024-09-10 07:48:49', '2024-09-10 07:48:49');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `schedule_id` int(11) DEFAULT NULL,
  `seat_number` varchar(11) NOT NULL,
  `booking_date` date NOT NULL,
  `status` enum('confirmed','cancelled') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `route_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `user_id`, `schedule_id`, `seat_number`, `booking_date`, `status`, `created_at`, `updated_at`, `route_id`) VALUES
(1, 1, 1, '7', '2024-09-11', 'confirmed', '2024-09-11 00:01:22', '2024-09-11 00:01:22', 0),
(2, 2, 1, '7', '2024-09-11', 'confirmed', '2024-09-11 00:12:51', '2024-09-11 00:12:51', 0),
(3, 3, 1, '3', '2024-09-11', 'confirmed', '2024-09-11 00:26:18', '2024-09-11 00:26:18', 0),
(4, 4, 1, '3', '2024-09-11', '', '2024-09-11 00:47:39', '2024-09-11 01:57:44', 0),
(5, 5, 1, '4A', '2024-09-11', '', '2024-09-11 00:55:43', '2024-09-11 01:57:18', 0),
(6, 6, 1, '6B', '2024-09-11', 'confirmed', '2024-09-11 01:34:58', '2024-09-11 01:34:58', 0),
(7, 7, 1, '14C', '2024-09-11', 'confirmed', '2024-09-11 04:35:03', '2024-09-11 04:35:03', 0),
(8, 8, 1, '7D', '2024-09-14', 'confirmed', '2024-09-14 15:19:16', '2024-09-14 15:19:16', 0),
(9, 9, 1, '7C', '2024-11-25', 'confirmed', '2024-11-25 11:46:40', '2024-11-25 11:46:40', 0);

-- --------------------------------------------------------

--
-- Table structure for table `bus`
--

CREATE TABLE `bus` (
  `bus_id` int(11) NOT NULL,
  `bus_number` varchar(20) NOT NULL,
  `bus_type` enum('AC','Non-AC') NOT NULL,
  `capacity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bus`
--

INSERT INTO `bus` (`bus_id`, `bus_number`, `bus_type`, `capacity`, `created_at`, `updated_at`) VALUES
(11, 'T EA123', 'AC', 0, '2024-08-23 05:28:52', '2024-08-23 06:38:06'),
(12, 'T ED124', 'AC', 0, '2024-08-23 05:28:52', '2024-08-23 06:38:16'),
(13, 'T EC345', 'AC', 0, '2024-08-23 05:28:52', '2024-08-23 06:38:31');

-- --------------------------------------------------------

--
-- Table structure for table `route`
--

CREATE TABLE `route` (
  `route_id` int(11) NOT NULL,
  `source` varchar(100) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `distance` decimal(5,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `route`
--

INSERT INTO `route` (`route_id`, `source`, `destination`, `distance`, `created_at`, `updated_at`) VALUES
(2, 'Dodoma', 'Morogoro', 0.00, '2024-08-23 05:22:47', '2024-08-23 05:22:47'),
(3, 'Dar-es-salaam', 'Singida\r\n', 695.34, '2024-08-23 06:46:48', '2024-08-23 06:49:22'),
(4, 'Dar-es-salaam', 'Dodoma', 451.30, '2024-08-23 06:46:48', '2024-08-23 06:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `schedule_id` int(11) NOT NULL,
  `bus_id` int(11) DEFAULT NULL,
  `route_id` int(11) DEFAULT NULL,
  `departure_time` time NOT NULL,
  `arrival_time` time NOT NULL,
  `fare` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`schedule_id`, `bus_id`, `route_id`, `departure_time`, `arrival_time`, `fare`, `created_at`, `updated_at`) VALUES
(1, 11, 2, '08:00:00', '12:30:00', 25000.00, '2024-08-23 05:31:48', '2024-09-10 08:02:05'),
(2, 12, 3, '09:00:00', '13:00:00', 30000.00, '2024-08-23 05:31:48', '2024-08-23 06:51:57'),
(3, 13, 4, '10:00:00', '14:00:00', 28000.00, '2024-08-23 05:31:48', '2024-08-23 06:52:04'),
(4, 11, 2, '05:00:00', '08:30:00', 28000.00, '2024-09-11 00:47:42', '2024-09-11 00:47:42'),
(5, 11, 2, '05:00:00', '08:30:00', 28000.00, '2024-09-11 00:47:52', '2024-09-11 00:47:52'),
(6, 12, 3, '08:00:00', '14:00:00', 32000.00, '2024-09-11 00:51:39', '2024-09-11 00:51:39');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `boarding` varchar(255) NOT NULL,
  `dropping` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_name`, `email`, `phone_number`, `created_at`, `updated_at`, `boarding`, `dropping`) VALUES
(1, 'marcea pele', 'moses@gmail.com', '+255715255354', '2024-09-11 00:01:22', '2024-09-11 00:01:22', 'mbezi', 'nanenane'),
(2, 'marc pelgn', 'nelic56@gmail.com', '+255715255354', '2024-09-11 00:12:51', '2024-09-11 00:12:51', 'ghtrf', 'nanenane'),
(3, 'marcea pele', 'moses@gmail.com', '+255715255354', '2024-09-11 00:26:18', '2024-09-11 00:26:18', 'mbezi', 'nanenane'),
(4, 'marcea pele', 'moses@gmail.com', '+255715255354', '2024-09-11 00:47:39', '2024-09-11 00:47:39', 'mbezi', 'nanenane'),
(5, 'marc hill', 'moses@gmail.com', '+255715255354', '2024-09-11 00:55:43', '2024-09-11 00:55:43', 'mbezi', 'area c'),
(6, 'marc hill', 'nelic56@gmail.com', '+255715255354', '2024-09-11 01:34:58', '2024-09-11 01:34:58', 'mbezi', 'area c'),
(7, 'marcea pele', 'mosesg@gmail.com', '+255715255354', '2024-09-11 04:35:03', '2024-09-11 04:35:03', 'mbezi', 'area c'),
(8, 'hyundai butin', 'chris@gmail.com', '+255767678798', '2024-09-14 15:19:16', '2024-09-14 15:19:16', 'nanenane', 'magufuli'),
(9, 'marcea hill', 'fdfgfgfcv@gmail.com', '+255715255354', '2024-11-25 11:46:40', '2024-11-25 11:46:40', 'mbezi', 'area c');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `bus`
--
ALTER TABLE `bus`
  ADD PRIMARY KEY (`bus_id`);

--
-- Indexes for table `route`
--
ALTER TABLE `route`
  ADD PRIMARY KEY (`route_id`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `bus_id` (`bus_id`),
  ADD KEY `route_id` (`route_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `bus`
--
ALTER TABLE `bus`
  MODIFY `bus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `route`
--
ALTER TABLE `route`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedule` (`schedule_id`);

--
-- Constraints for table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `schedule_ibfk_1` FOREIGN KEY (`bus_id`) REFERENCES `bus` (`bus_id`),
  ADD CONSTRAINT `schedule_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `route` (`route_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
