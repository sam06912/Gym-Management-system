-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2025 at 12:31 PM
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
-- Database: `gym12db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `package` varchar(255) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `full_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `package`, `booking_date`, `full_name`) VALUES
(1, 17, '10-Day Free Trial', '2025-02-22 08:56:12', ''),
(2, 18, 'Special Ability Care', '2025-02-22 09:11:06', 'Salman Khan'),
(3, 19, '10-Day Free Trial', '2025-02-22 09:25:33', 'Gita maharjan'),
(4, 20, 'Senior Wellness', '2025-02-23 03:26:01', 'Ramesh chowdary'),
(5, 22, '10-Day Free Trial', '2025-02-23 06:16:00', 'uaer12 '),
(6, 23, 'Senior Wellness', '2025-02-23 06:32:00', 'user901'),
(7, 24, 'Special Ability Care', '2025-02-23 06:38:05', 'user888'),
(8, 26, 'Women Only Yoga', '2025-02-24 07:31:11', 'balidan maharjan'),
(9, 0, '10-Day Free Trial', '2025-02-24 08:02:29', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `submission_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `submission_date`) VALUES
(1, 'Bidhan', 'bidhan12@gmail.com', '98363637773', 'training', 'how many personal trainer are there', '2025-02-14 07:26:27'),
(2, 'user b', 'userb567@gmail.com', '87447784848', 'membership', 'how many member are there', '2025-02-14 07:32:23'),
(3, 'user45', 'user45@gmail.com', '938387383', 'membership', 'anasdnoansdsandonaosd', '2025-02-24 05:17:05'),
(4, 'user45', 'user45@gmail.com', '938387383', 'membership', 'anasdnoansdsandonaosd', '2025-02-24 05:28:21');

-- --------------------------------------------------------

--
-- Table structure for table `membership`
--

CREATE TABLE `membership` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registration_date` date NOT NULL,
  `package` int(11) NOT NULL,
  `payment_status` varchar(25) NOT NULL DEFAULT 'Unpaid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership`
--

INSERT INTO `membership` (`id`, `user_id`, `registration_date`, `package`, `payment_status`) VALUES
(3, 13, '2025-02-21', 1, 'Paid'),
(4, 14, '2025-02-21', 2, 'Unpaid'),
(5, 15, '2025-02-21', 3, 'Unpaid'),
(9, 30, '2025-03-14', 6, 'Unpaid');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `max_members` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `description`, `duration`, `price`, `discount_price`, `max_members`, `start_date`, `end_date`, `status`) VALUES
(1, '10-DAY FREE TRIAL', 'Free trial package for first 5 registrations for 6 day each month', '10 days', 0.00, 0.00, 5, '2025-07-01', '2025-07-06', 'active'),
(2, 'SPECIAL ABILITY CARE', 'Special package for physically disabled individuals', '1 month', 10000.00, 5000.00, NULL, NULL, NULL, 'active'),
(3, 'SENIOR WELLNESS', 'Package for age group for 50 above ', '5 months', 6500.00, NULL, NULL, NULL, NULL, 'active'),
(6, '1 day tourist ', 'Only for tourist, identity required', 'One whole day', 500.00, 350.00, 5, NULL, NULL, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `fullname` varchar(40) NOT NULL,
  `address` varchar(40) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `role` varchar(20) NOT NULL,
  `salary` varchar(30) NOT NULL,
  `working_hour` varchar(20) NOT NULL,
  `starting_time` time DEFAULT NULL,
  `ending_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `fullname`, `address`, `phone`, `role`, `salary`, `working_hour`, `starting_time`, `ending_time`) VALUES
(1, 'Sameer', 'chettrapati', '98765432', 'Accountant', '123', '9am-4pm', NULL, NULL),
(3, 'balidan magar', 'chabil', '9874646464', 'Trainer', '2500', '10am-5pm', NULL, NULL),
(4, 'rakesh', 'ason', '9837363636', 'Trainer', '3400', '2pm-6pm', NULL, NULL),
(5, 'Sarita', 'paknajol', '9865326212', 'Accountant', '3000', '10am-7pm', NULL, NULL),
(9, 'Harold', 'thamel', '9837373631', 'Trainer', '3000', '1:00 PM TO 4:30 PM', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `gender`, `age`, `created_at`) VALUES
(1, 'sameer manandhar', 'sam123@gmail.com', '$2y$10$rZvTjlMYs7GtmsXx729nXes/tXEFt.3V0Qrh8yjG83iR9Vzr4N1kq', '9188191991', 'tokha', 'male', 23, '2025-02-13 11:03:25'),
(2, 'rojan shah', 'rojan12@gmail.com', '$2y$10$KrKwJCa8N6JhcdsWHkNeI.4yUi4ngFrHn7m4lbm0057vT3uMtwvKy', '9827282929', 'ason', 'female', 22, '2025-02-21 06:04:45'),
(3, 'Ram bhahadur', 'ram1234@gmail.com', '$2y$10$CiZ7HlyqBmQzRakd3IeuVuMnVfr5wAbH.NsBNht7s3sYjx2H2VFOa', '98287272721', 'dallu', 'male', 21, '2025-02-21 07:37:42'),
(13, 'Sameer', NULL, '', NULL, 'dallu', 'male', 24, '2025-02-21 12:54:39'),
(14, 'user b', NULL, '', NULL, 'tokha', 'male', 55, '2025-02-21 12:55:24'),
(15, 'rksir', NULL, '', NULL, 'Chhetrapati1', 'male', 43, '2025-02-21 13:03:21'),
(16, 'user c', NULL, '', NULL, 'teku', 'male', 45, '2025-02-21 16:19:02'),
(17, 'Aakash panday', 'aakash12@aab.com', '$2y$10$SovXMaDg5BTeCkYsDyfM0eaCZmjfJrnNU4TfM622GY/jktWDGJ/4m', '9288272728', 'dallu', 'male', 54, '2025-02-22 08:42:57'),
(18, 'Salman Khan', 'Sal123@bbg.com', '$2y$10$dumuPDJbj4dJ0S8pmIdnSOprcTBL0rTvqZEyIz7dD/fG.GIr7EJWe', '9838373731', 'dhulikhel', 'male', 40, '2025-02-22 09:10:36'),
(19, 'Gita maharjan', 'gita12@upp.com', '$2y$10$pbumg.KZLi30hqzeEtOytOv7bjgXNrZCzzOZzhW/j0fI0z5lKgXYG', '9876363631', 'tokha', 'female', 18, '2025-02-22 09:24:55'),
(20, 'Ramesh chowdary', 'ramesh047@gmail.com', '$2y$10$YqRkmdzGz27qcpSKsyALUOWFco0WtERNOVwVoo/NP6TctNGqAiOiW', '9838838383', 'bouddha', 'male', 45, '2025-02-23 03:25:40'),
(21, 'sam shrestha', 'sam830@gmail.com', '$2y$10$wSqr/2JwL4JLhSk5R0fkVOeEX1INZh1CZrvX4HqlO5T6k/q.Kgbwm', '9882722662', 'ason', 'male', 32, '2025-02-23 05:33:18'),
(22, 'uaer12 ', 'user12@gmail.com', '$2y$10$UvQT3nFQ3tq0d/eiLT.bDecbNyPwco7iI.V4KwpJdfANfDEA2/iee', '9847474737', 'Chhetrapati', 'male', 23, '2025-02-23 06:14:40'),
(23, 'user901', 'user901@gmail.com', '$2y$10$jJWL6d9mY3Yw3PhFahIhROtVdNROygVC5LJJEOoJFjsMrHctNFgCS', '98383883383', 'ason', 'male', 23, '2025-02-23 06:28:00'),
(24, 'user888', 'user888@gmail.com', '$2y$10$aUM/8Bdk4zi5RcAIkRlHru/IOSFin7lhMoMYIkuGdg0JlCQSe1XRe', '9828773737', 'ason', 'female', 45, '2025-02-23 06:36:39'),
(25, 'aakash', NULL, '', NULL, 'tokha', 'male', 12, '2025-02-24 03:29:37'),
(26, 'balidan maharjan', 'balidan345@gmail.com', '$2y$10$qJHi5lfP7.9hjjvJCbyopORtcXJ8oSIiRjPk4Hw2/i67PbwyPtFRS', '9837737373', 'chagal', 'male', 34, '2025-02-24 07:30:49'),
(27, 'sujan shrestha', 'sujan123@gmail.com', '$2y$10$Zm4M3l9wwqfdXQRisY7fCeipejRTVoQc7eUiWpMMVuZ9ttMTnYTIi', '9843127376', 'bouddha', 'male', 21, '2025-02-27 16:46:31'),
(28, 'mahesh', NULL, '', NULL, 'bouddha', 'male', 21, '2025-02-28 18:53:06'),
(29, 'shyam thapa', 'shyam12@gmail.com', '$2y$10$z1AEJv93EQc2Tnk/KY/8A.ohGoeq/pMZXfuI14LqwkTfqJY6B3Jeq', '9846278912', 'paknajol', 'male', 23, '2025-03-14 07:17:43'),
(30, 'peter', NULL, '', NULL, 'baneshwor', 'male', 21, '2025-03-14 15:21:51'),
(31, 'Shreejan shrest', 'shreejan@gmail.com', '$2y$10$TnE1YPwgpQafT/FuBHLCsOOBXVgPUEI4YHHhe1jwblhqwGgDixWRG', '987456123', 'Jhochhen', 'male', 21, '2025-04-06 06:04:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `membership`
--
ALTER TABLE `membership`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package` (`package`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `membership`
--
ALTER TABLE `membership`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `membership`
--
ALTER TABLE `membership`
  ADD CONSTRAINT `membership_ibfk_1` FOREIGN KEY (`package`) REFERENCES `packages` (`id`),
  ADD CONSTRAINT `membership_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
