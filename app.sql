-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 06, 2025 at 09:15 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `app`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `service` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `specialization` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `doctor_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `problem_details` text COLLATE utf8mb4_general_ci,
  `tracking_code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `name`, `email`, `service`, `appointment_date`, `appointment_time`, `status`, `created_at`, `specialization`, `doctor_name`, `problem_details`, `tracking_code`) VALUES
(22, 10, 'Shahadat', 'ddd@ff.com', 'Consultation', '2025-05-28', '16:35:00', 'confirmed', '2025-05-28 15:34:59', 'Fever', 'Andrei Aman', 'fev', 'APT-68372D23225DC');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_profiles`
--

CREATE TABLE `doctor_profiles` (
  `doctor_id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `specialization` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `education` text COLLATE utf8mb4_general_ci,
  `experience` text COLLATE utf8mb4_general_ci,
  `bio` text COLLATE utf8mb4_general_ci,
  `profile_pic` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_profiles`
--

INSERT INTO `doctor_profiles` (`doctor_id`, `name`, `specialization`, `education`, `experience`, `bio`, `profile_pic`) VALUES
(8, 'Uma Uma', 'Testilogy', '1', '1', 'test', 'doctor_8.jpg'),
(14, 'Test test', 'Fever', 'MBBS', '5 Years', 'A good doctor', 'doctor_14.png'),
(15, 'test', 'Neurology', 'MBBS, FCS, MDS', '5 Years', 'Passion', NULL),
(16, 'Aman', 'Neurology', 'MBBS, FCS, MDS, BDS', '5 Years', 'Biology Hunter!', NULL),
(17, 'LUI LUI', 'Comology', 'MBBS, FCS, MDS', '5 Years', 'I AM I AM', 'doctor_17.png'),
(18, 'am am am am', '123', '123', '10000', '😍😍😍', '1748313118_doc photo.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_schedules`
--

CREATE TABLE `doctor_schedules` (
  `id` int NOT NULL,
  `doctor_id` int DEFAULT NULL,
  `weekday` enum('Mon','Tue','Wed','Thu','Fri','Sat','Sun') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lab_reports`
--

CREATE TABLE `lab_reports` (
  `id` int NOT NULL,
  `patient_id` int DEFAULT NULL,
  `doctor_id` int DEFAULT NULL,
  `report_title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `uploaded_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `tracking_code` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_reports`
--

INSERT INTO `lab_reports` (`id`, `patient_id`, `doctor_id`, `report_title`, `file_path`, `uploaded_at`, `tracking_code`) VALUES
(1, 4545, 8, 'Fever', '1748266830_Weibull_Distribution_Jarin_Sumiya.pdf', '2025-05-26 14:40:30', NULL),
(2, 10, 8, '10', '1748291488_Malaysia eVISA Certificate_SOLAMAN_MIAH.pdf', '2025-05-26 21:31:28', NULL),
(5, 10, 14, 'fff', '1748446547_Tutition fees 2024.pdf', '2025-05-28 16:35:47', 'APT-68372D23225DC');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `sent_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `content`, `sent_at`) VALUES
(1, 8, 10, 'Hello', '2025-05-26 20:30:45'),
(2, 10, 1, 'hello doc', '2025-05-26 20:32:08'),
(3, 10, 1, 'hi', '2025-05-26 20:32:12'),
(4, 8, 13, 'hey uman', '2025-05-26 20:56:26'),
(5, 14, 10, 'hey uma', '2025-05-26 21:26:57'),
(6, 8, 2, 'lal la', '2025-05-27 14:13:01');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int NOT NULL,
  `appointment_id` int DEFAULT NULL,
  `doctor_id` int DEFAULT NULL,
  `patient_id` int DEFAULT NULL,
  `text` text COLLATE utf8mb4_general_ci,
  `date_issued` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `appointment_id`, `doctor_id`, `patient_id`, `text`, `date_issued`) VALUES
(1, 4545, 8, 4545, 'Hello', '2025-05-26 14:45:42'),
(2, 10, 8, 10, 'Hello', '2025-05-26 21:31:09'),
(3, 13, 8, 13, 'test uman', '2025-05-26 21:56:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('user','admin','doctor') COLLATE utf8mb4_general_ci DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@email.com', '$2y$10$Cigb.rjBXFZpLt3Qf575i.PRAWZcvF5ILf3EkvznIO9CueXIGSzcK', 'admin', '2025-05-16 02:15:22'),
(2, 'admin', 'admin@admin.com', '$2y$10$CoXReJ68ByHWr49IezB0oOnc1fAjTnCzfKngJztwFkbRnFqxBLLaK', 'doctor', '2025-05-16 02:15:44'),
(7, 'Dr. Rahman', 'dr@t.com', '$2y$10$zfKkAKR5Q2Rjc07YgVN1m.MSGWBOktv/FBosKri8AOPWlKD0I3vdy', 'user', '2025-05-16 04:12:43'),
(8, 'Dr. Rahman', 'dr@example.com', '$2y$10$zfKkAKR5Q2Rjc07YgVN1m.MSGWBOktv/FBosKri8AOPWlKD0I3vdy', 'doctor', '2025-05-16 04:15:15'),
(10, 'SHAHADAT HOSSAIN', 'mdshahadat196@gmail.com', '$2y$10$iSSrJixyzRPCb0FC69L3yOzp.SVSmNQX5UyrC2XPpG96zde03GZ4e', 'user', '2025-05-16 17:11:31'),
(13, 'Uman', 'u@u.com', '$2y$10$/1V1.91CHVPKzuN22ANFKutvgdwSaJDPI2DcbRQO1v9Nb64Bb9o5y', 'user', '2025-05-26 20:53:29'),
(14, 'Andrei Aman', 'andrei@email.com', '$2y$10$xsWJWvU7wQIKHG1If1nwUuPGOO6UQBSLi0koS3Y7oP44XrpuBrjxy', 'doctor', '2025-05-26 21:10:33'),
(15, 'Shail Alex', 'dralex@email.com', '$2y$10$66teopNjPIW3SBa9gVla3./xMDHmU8ebNwLXELdY.NduB7jNO0Gvq', 'doctor', '2025-05-27 01:15:45'),
(16, 'Cescu Jon', 'jon@email.com', '$2y$10$z/ETwhH7Pi67orBxq7Ng9uvCdXvZlXHSifbZebRsjjU8KtBgr1I2C', 'doctor', '2025-05-27 01:16:38'),
(17, 'Lui Lector', 'lui@email.com', '$2y$10$.EpvWc3ONpHBGtp/L8S8vezDst1EtBCBc5fs8jLiHmxGTyNg6ooEO', 'doctor', '2025-05-27 02:25:50'),
(18, 'am am am am', 'am@am.com', '$2y$10$4h14pDzh6YhZruLiOfATne2fVuvq5IpHm9K9OamH1As6DYkTpBmtC', 'doctor', '2025-05-27 02:31:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tracking_code` (`tracking_code`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `doctor_profiles`
--
ALTER TABLE `doctor_profiles`
  ADD PRIMARY KEY (`doctor_id`);

--
-- Indexes for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lab_reports`
--
ALTER TABLE `lab_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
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
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `doctor_schedules`
--
ALTER TABLE `doctor_schedules`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lab_reports`
--
ALTER TABLE `lab_reports`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
