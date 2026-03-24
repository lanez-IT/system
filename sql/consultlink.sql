-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 16, 2026 at 05:44 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `consultlink`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password`, `created_at`) VALUES
(1, 'Main Admin', 'admin@consultlink.com', '$2y$10$7pZBJpqB6cPCLgTTH4SBJeYorFYBXqBXN9bEH37AVMH1cpM73oUpG', '2026-02-10 14:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `instructor_id` int NOT NULL,
  `student_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `section_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_booking_slot` (`instructor_id`,`booking_date`,`start_time`),
  UNIQUE KEY `uniq_booking_slot` (`instructor_id`,`booking_date`,`start_time`,`end_time`),
  KEY `idx_student` (`student_id`),
  KEY `idx_instructor` (`instructor_id`),
  KEY `idx_status` (`status`),
  KEY `idx_date` (`booking_date`),
  KEY `fk_booking_subject` (`subject_id`),
  KEY `idx_booking_status` (`instructor_id`,`status`,`booking_date`),
  KEY `idx_bookings_section` (`section_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `instructor_id`, `student_id`, `subject_id`, `booking_date`, `start_time`, `end_time`, `note`, `status`, `created_at`, `updated_at`, `section_id`) VALUES
(5, 12, 23, 3, '2026-03-04', '13:10:00', '13:40:00', '', 'approved', '2026-03-03 15:54:31', '2026-03-03 15:55:13', NULL),
(4, 12, 23, 3, '2026-02-25', '15:27:00', '15:57:00', '', 'rejected', '2026-03-03 15:09:40', '2026-03-03 15:10:47', NULL),
(8, 12, 23, 3, '2026-03-13', '13:16:00', '13:46:00', '', 'approved', '2026-03-12 16:15:13', '2026-03-12 16:40:55', 2),
(7, 12, 30, 3, '2026-03-04', '15:19:00', '16:19:00', '', 'cancelled', '2026-03-03 16:20:54', '2026-03-12 16:41:08', NULL),
(9, 12, 23, 3, '2026-03-13', '13:46:00', '14:16:00', '', 'pending', '2026-03-12 16:58:44', '2026-03-12 16:58:44', 2),
(10, 6, 27, 3, '2026-03-18', '14:26:00', '14:56:00', '', 'approved', '2026-03-16 16:28:20', '2026-03-16 16:50:58', 1),
(11, 6, 27, 3, '2026-03-18', '14:56:00', '15:26:00', 'blahhhhh blahhhhh', 'approved', '2026-03-16 16:36:23', '2026-03-16 17:41:15', 1),
(12, 6, 27, 3, '2026-03-19', '14:50:00', '15:20:00', '', 'pending', '2026-03-16 16:52:22', '2026-03-16 16:52:22', 1),
(13, 6, 27, 3, '2026-03-19', '15:20:00', '15:50:00', '', 'pending', '2026-03-16 17:28:59', '2026-03-16 17:28:59', 1);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES
(1, 'COLLEGE OF ARTS AND SCIENCES', '2026-02-15 12:41:54'),
(3, 'COLLEGE OF CRIMINAL JUSTICE EDUCATION', '2026-02-17 14:17:05'),
(4, 'COLLEGE OF AGRICULTURE, FORESTRY, AND FISHERIES', '2026-02-17 14:18:26'),
(5, 'COLLEGE OF INDUSTRIAL TECHNOLOGY', '2026-02-17 14:20:13'),
(6, 'COLLEGE OF BUSINESS ADMINISTRATION', '2026-02-17 14:28:52');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

DROP TABLE IF EXISTS `instructors`;
CREATE TABLE IF NOT EXISTS `instructors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `middle_name` varchar(225) NOT NULL,
  `last_name` varchar(225) NOT NULL,
  `position` varchar(225) NOT NULL,
  `employee_id_no` int NOT NULL,
  `email` varchar(160) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `is_active` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `department_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_instructor_department` (`department_id`),
  KEY `fk_instructor_program` (`program_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`id`, `first_name`, `middle_name`, `last_name`, `position`, `employee_id_no`, `email`, `password`, `avatar_url`, `is_active`, `created_at`, `department_id`, `program_id`) VALUES
(15, 'Dickhart', '', 'Deguenio', 'Staff', 2143658709, 'dickhartgolisao@gmail.com', '$2y$10$dHEUpvUURGHOLTHT4/Eacu9ebPbfxL7TwtSjQtSGNK3ztG4TKieVW', NULL, '1', '2026-03-16 15:57:25', 4, 0),
(6, 'Jetty', '', 'Casido', 'MSIT', 1234509876, 'babyallainecondem@gmail.com', '$2y$10$MYZtZPnkJwE44fOrVsAd1eYFgLzQ.QgDVjd61g//dNE9vDmMDiCVm', '/ConsultLink/uploads/instructors/6_1772295588.jpg', '1', '2026-02-11 16:10:00', 1, 1),
(12, 'Allanez', 'Guzarem', 'Condaraan', 'Staff', 1234567890, 'condaraan.allanezguzarem@gmail.com', '$2y$10$l9WO8B4mymmL4H3z8c2dveZnKxqtxZAEnINzHJ2Khqaq9o2e50iBW', NULL, '1', '2026-02-15 14:47:06', 1, 1),
(14, 'Rechiel', 'Torino', 'Calibo', 'Dean', 909090909, 'emarie@gmail.com', '$2y$10$CgELuiMP1WtWj4lLDsdM.ezK9wy2BOxYQNsePXTJmMC8aTpNH705.', NULL, '1', '2026-02-18 08:38:30', 4, 0);

-- --------------------------------------------------------

--
-- Table structure for table `instructor_schedules`
--

DROP TABLE IF EXISTS `instructor_schedules`;
CREATE TABLE IF NOT EXISTS `instructor_schedules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `instructor_id` int NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_minutes` int NOT NULL DEFAULT '30',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `booking_date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `instructor_id` (`instructor_id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `instructor_schedules`
--

INSERT INTO `instructor_schedules` (`id`, `instructor_id`, `start_time`, `end_time`, `slot_minutes`, `created_at`, `is_available`, `booking_date`) VALUES
(1, 1, '09:00:00', '11:00:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(2, 1, '14:00:00', '16:00:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(3, 2, '10:00:00', '12:00:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(4, 2, '13:00:00', '15:00:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(5, 3, '13:00:00', '15:00:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(6, 3, '09:00:00', '10:30:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(7, 4, '15:00:00', '17:00:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(8, 4, '10:00:00', '12:00:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(9, 5, '08:00:00', '09:00:00', 0, '2026-02-15 18:48:49', 1, '0000-00-00'),
(11, 7, '04:01:00', '03:01:00', 0, '2026-02-15 18:48:49', 0, '0000-00-00'),
(15, 6, '16:01:00', '17:01:00', 30, '2026-02-18 08:01:15', 1, '0000-00-00'),
(24, 6, '15:36:00', '16:36:00', 30, '2026-02-22 16:36:26', 1, '2026-02-24'),
(23, 6, '15:34:00', '16:34:00', 30, '2026-02-22 16:34:58', 1, '0000-00-00'),
(20, 12, '15:25:00', '16:25:00', 30, '2026-02-22 16:26:01', 1, '2026-02-24'),
(21, 12, '15:27:00', '16:28:00', 30, '2026-02-22 16:28:10', 1, '2026-02-25'),
(22, 12, '15:29:00', '16:29:00', 30, '2026-02-22 16:29:48', 1, '2026-02-26'),
(25, 6, '15:37:00', '16:37:00', 30, '2026-02-22 16:37:39', 1, '2026-02-25'),
(26, 12, '13:10:00', '14:10:00', 30, '2026-03-03 15:10:33', 1, '2026-03-04'),
(27, 12, '15:19:00', '16:19:00', 60, '2026-03-03 16:20:07', 1, '2026-03-04'),
(28, 6, '22:40:00', '23:40:00', 30, '2026-03-12 14:40:40', 1, '2026-03-13'),
(29, 12, '13:16:00', '14:16:00', 30, '2026-03-12 15:17:10', 1, '2026-03-13'),
(30, 6, '14:26:00', '15:26:00', 30, '2026-03-16 16:27:11', 1, '2026-03-18'),
(31, 6, '14:50:00', '15:50:00', 30, '2026-03-16 16:50:47', 1, '2026-03-19');

-- --------------------------------------------------------

--
-- Table structure for table `instructor_subjects`
--

DROP TABLE IF EXISTS `instructor_subjects`;
CREATE TABLE IF NOT EXISTS `instructor_subjects` (
  `instructor_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `school_year_start` int DEFAULT NULL,
  `semester` tinyint DEFAULT '1',
  `section_id` int DEFAULT NULL,
  PRIMARY KEY (`instructor_id`,`subject_id`),
  UNIQUE KEY `uniq_ins_sub_term` (`instructor_id`,`subject_id`,`school_year_start`,`semester`),
  UNIQUE KEY `uniq_instructor_subject_term_section` (`instructor_id`,`subject_id`,`school_year_start`,`semester`,`section_id`),
  KEY `fk_is_subject` (`subject_id`),
  KEY `idx_instructor_subjects_section` (`section_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `instructor_subjects`
--

INSERT INTO `instructor_subjects` (`instructor_id`, `subject_id`, `created_at`, `school_year_start`, `semester`, `section_id`) VALUES
(12, 3, '2026-03-12 15:07:56', 2025, 2, 2),
(6, 3, '2026-03-12 14:58:42', 2025, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_role` varchar(30) NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(180) NOT NULL,
  `message` text,
  `link_url` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_lookup` (`user_role`,`user_id`,`is_read`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_role`, `user_id`, `title`, `message`, `link_url`, `is_read`, `created_at`) VALUES
(1, 'student', 27, 'Instructor booking Approved', 'Your consultation with Jetty Casido is now APPROVED for 2026-03-18 14:26:00-14:56:00.', '/ConsultLink/public/student/stu_my_bookings.php', 1, '2026-03-16 16:51:02'),
(2, 'instructor', 6, 'New booking request', 'Rechiel Calibo sent a consultation request on 2026-03-19 from 15:20:00 - 15:50:00.', '/ConsultLink/public/instructor/ins_bookings.php', 1, '2026-03-16 17:28:59'),
(3, 'student', 27, 'Instructor booking Approved', 'Your consultation with Jetty Casido is now APPROVED for 2026-03-18 14:56:00-15:26:00.', '/ConsultLink/public/student/stu_my_bookings.php', 1, '2026-03-16 17:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

DROP TABLE IF EXISTS `programs`;
CREATE TABLE IF NOT EXISTS `programs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `department_id` int NOT NULL,
  `name` varchar(120) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_program` (`department_id`,`name`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `department_id`, `name`, `created_at`) VALUES
(1, 1, 'Bachelor of Science in Information Technology', '2026-02-15 12:50:25'),
(2, 1, 'Bachelor of Science in Computer Science', '2026-02-17 15:03:12'),
(3, 3, 'Bachelor of Science in Criminology', '2026-02-17 15:04:52');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

DROP TABLE IF EXISTS `sections`;
CREATE TABLE IF NOT EXISTS `sections` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subject_id` int NOT NULL,
  `school_year_start` int NOT NULL,
  `semester` tinyint NOT NULL,
  `section_name` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_section` (`subject_id`,`school_year_start`,`semester`,`section_name`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `subject_id`, `school_year_start`, `semester`, `section_name`) VALUES
(1, 3, 2025, 2, 'AAA'),
(2, 3, 2025, 2, 'BBB');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `student_id_no` varchar(50) NOT NULL,
  `department` text NOT NULL,
  `program` text NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(225) NOT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `department_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `otp` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id_no` (`student_id_no`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_student_department` (`department_id`),
  KEY `fk_student_program` (`program_id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `middle_name`, `last_name`, `student_id_no`, `department`, `program`, `email`, `password`, `avatar_url`, `is_verified`, `created_at`, `department_id`, `program_id`, `otp`) VALUES
(23, 'Allanez', 'Guzarem', 'Condaraan', '202201111', '', '', 'condaraan.allanezguzarem@gmail.com', '$2y$10$X/eejMlc7A4wA2.Zv1l9JOMDechw1PA1H4L1RxXYAFx3Xn6wnBt2i', '/ConsultLink/uploads/students/23_1771940029.jpg', 1, '2026-02-22 18:39:51', 1, 1, 0),
(28, 'Paolo Miguel', '', 'Robles', '202201027', '', '', 'paolomiguel100@gmail.com', '$2y$10$7yU7M3fyC5SQpVAxFyVI5OZfwe.x8AtMD1UdKTev0PdpTZno.3Vl.', '/ConsultLink/uploads/students/28_1771941715.jpg', 1, '2026-02-24 13:54:11', 1, 1, 0),
(27, 'Rechiel', 'Torino', 'Calibo', '202201095', '', '', 'rechielcalibo20@gmail.com', '$2y$10$1DXc1WRpf6bkCDuSu/7nBeRoDt6hYUt5w1QRgAkFMUeJOwFFu/jwm', '/ConsultLink/uploads/students/27_1771941791.jpg', 1, '2026-02-24 13:51:56', 1, 1, 0),
(26, 'Argelyn', 'Garofil', 'Garsula', '202201119', '', '', 'argelyngarsula1@gmail.com', '$2y$10$2dCdyX7zCDw1eZEORIUt.ux3ajm/xJrh86Ob/7VDLoEwu3Cg3nsvO', '/ConsultLink/uploads/students/26_1771941462.jpg', 1, '2026-02-24 13:46:37', 1, 1, 0),
(30, 'Dickhart', '', 'Deguenio', '123456789', 'COLLEGE OF CRIMINAL JUSTICE EDUCATION', 'Bachelor of Science in Criminology', 'dickhartgolisao28@gmail.com', '$2y$10$.liOeC.V.dqytJzLnWHTsuHLeOgBcgq8fAxGGfXjbpzSjxqAx1RCe', NULL, 1, '2026-03-03 16:04:53', 3, 3, 0),
(31, 'Allanez', '', 'Condaraan', '987654321', 'COLLEGE OF CRIMINAL JUSTICE EDUCATION', 'Bachelor of Science in Criminology', 'babyallainecondem@gmail.com', '$2y$10$TfhFMG7wmEGXJ8ARKIQXROR74LO5xBiSuDpayZ4ALIUCPqQuCnuwO', NULL, 1, '2026-03-04 04:04:50', 3, 3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `student_subjects`
--

DROP TABLE IF EXISTS `student_subjects`;
CREATE TABLE IF NOT EXISTS `student_subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `school_year_start` int NOT NULL,
  `semester` tinyint NOT NULL,
  `enrolled_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `subject_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_subject_term` (`student_id`,`school_year_start`,`semester`),
  KEY `idx_student_subjects_section` (`section_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `student_subjects`
--

INSERT INTO `student_subjects` (`id`, `student_id`, `school_year_start`, `semester`, `enrolled_at`, `subject_id`, `section_id`) VALUES
(5, 23, 2025, 2, '2026-03-11 03:01:54', 3, 2),
(6, 27, 2025, 2, '2026-03-16 15:02:14', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subject_code` varchar(30) NOT NULL,
  `name` varchar(180) NOT NULL,
  `department_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `school_year_start` int NOT NULL,
  `semester` tinyint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_subject_code` (`subject_code`),
  KEY `fk_subject_department` (`department_id`),
  KEY `fk_subject_program` (`program_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_code`, `name`, `department_id`, `program_id`, `created_at`, `school_year_start`, `semester`) VALUES
(3, 'ITS201', 'Computer Programming II', 1, 1, '2026-02-17 15:12:21', 2025, 2);

-- --------------------------------------------------------

--
-- Table structure for table `user_settings`
--

DROP TABLE IF EXISTS `user_settings`;
CREATE TABLE IF NOT EXISTS `user_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_role` varchar(30) NOT NULL,
  `user_id` int NOT NULL,
  `email_notifications` tinyint(1) NOT NULL DEFAULT '1',
  `booking_notifications` tinyint(1) NOT NULL DEFAULT '1',
  `marketing_notifications` tinyint(1) NOT NULL DEFAULT '0',
  `theme_preference` varchar(20) NOT NULL DEFAULT 'system',
  `timezone` varchar(80) NOT NULL DEFAULT 'Asia/Manila',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_settings_role_id` (`user_role`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
