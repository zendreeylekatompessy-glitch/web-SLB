-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 29, 2025 at 05:53 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `slb_abc_leleani2`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int NOT NULL,
  `class_id` int NOT NULL,
  `student_id` int NOT NULL,
  `date` date NOT NULL,
  `status` enum('H','S','I','A') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'H',
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `category` enum('tuna_rungu','tuna_netra','tuna_wicara','autis','disabilitas_lain') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `teacher_user_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `category`, `teacher_user_id`, `created_at`) VALUES
(47, 'Tuna Netra 1', 'tuna_netra', 31, '2025-08-29 14:35:22'),
(48, 'Tuna Netra 2', 'tuna_netra', 32, '2025-08-29 14:35:22'),
(49, 'Tuna Netra 3', 'tuna_netra', 33, '2025-08-29 14:35:22'),
(50, 'Tuna Netra 4', 'tuna_netra', 34, '2025-08-29 14:35:22'),
(51, 'Tuna Netra 5', 'tuna_netra', 35, '2025-08-29 14:35:22'),
(52, 'Tuna Netra 6', 'tuna_netra', 36, '2025-08-29 14:35:22'),
(53, 'Tuna Rungu 1', 'tuna_rungu', 37, '2025-08-29 14:35:22'),
(54, 'Tuna Rungu 2', 'tuna_rungu', 38, '2025-08-29 14:35:22'),
(55, 'Tuna Rungu 3', 'tuna_rungu', 39, '2025-08-29 14:35:22'),
(56, 'Tuna Rungu 4', 'tuna_rungu', 48, '2025-08-29 14:35:22'),
(57, 'Tuna Rungu 5', 'tuna_rungu', 49, '2025-08-29 14:35:22'),
(58, 'Tuna Rungu 6', 'tuna_rungu', 50, '2025-08-29 14:35:22'),
(59, 'Tuna Wicara 1', 'tuna_wicara', 51, '2025-08-29 14:35:22'),
(60, 'Tuna Wicara 2', 'tuna_wicara', 31, '2025-08-29 14:35:22'),
(61, 'Tuna Wicara 3', 'tuna_wicara', 32, '2025-08-29 14:35:22'),
(62, 'Tuna Wicara 4', 'tuna_wicara', 33, '2025-08-29 14:35:22'),
(63, 'Tuna Wicara 5', 'tuna_wicara', 34, '2025-08-29 14:35:22'),
(64, 'Tuna Wicara 6', 'tuna_wicara', 35, '2025-08-29 14:35:22'),
(65, 'Autis 1', 'autis', 36, '2025-08-29 14:35:22'),
(66, 'Autis 2', 'autis', 37, '2025-08-29 14:35:22'),
(67, 'Autis 3', 'autis', 38, '2025-08-29 14:35:22'),
(68, 'Autis 4', 'autis', 39, '2025-08-29 14:35:22'),
(69, 'Autis 5', 'autis', 48, '2025-08-29 14:35:22'),
(70, 'Autis 6', 'autis', 49, '2025-08-29 14:35:22'),
(71, 'Disabilitas 1', 'disabilitas_lain', 50, '2025-08-29 14:35:22'),
(72, 'Disabilitas 2', 'disabilitas_lain', 51, '2025-08-29 14:35:22'),
(73, 'Disabilitas 3', 'disabilitas_lain', 31, '2025-08-29 14:35:22'),
(74, 'Disabilitas 4', 'disabilitas_lain', 32, '2025-08-29 14:35:22'),
(75, 'Disabilitas 5', 'disabilitas_lain', 33, '2025-08-29 14:35:22'),
(76, 'Disabilitas 6', 'disabilitas_lain', 34, '2025-08-29 14:35:22');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int NOT NULL,
  `class_id` int NOT NULL,
  `student_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int NOT NULL,
  `subject_id` int NOT NULL,
  `student_id` int NOT NULL,
  `assessment_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `score` decimal(5,2) NOT NULL,
  `max_score` decimal(5,2) NOT NULL DEFAULT '100.00',
  `date` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `category` enum('tuna_rungu','tuna_netra','tuna_wicara','autis','disabilitas_lain') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `parent_user_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `category`, `parent_user_id`, `created_at`) VALUES
(18, 'Arman Latumahina', 'tuna_rungu', 2, '2025-08-29 14:42:18'),
(19, 'Sinta Latuconsina', 'tuna_netra', 3, '2025-08-29 14:42:18'),
(20, 'Dani Latupeirissa', 'tuna_wicara', 4, '2025-08-29 14:42:18'),
(21, 'Maya Latumakulay', 'autis', 5, '2025-08-29 14:42:18'),
(22, 'Riko Latumakulay', 'disabilitas_lain', 6, '2025-08-29 14:42:18'),
(23, 'Nina Latumakulay', 'tuna_rungu', 7, '2025-08-29 14:42:18'),
(24, 'Faris Latupeirissa', 'tuna_netra', 8, '2025-08-29 14:42:18'),
(25, 'Lia Latuconsina', 'tuna_wicara', 9, '2025-08-29 14:42:18'),
(26, 'Bayu Latumahina', 'autis', 10, '2025-08-29 14:42:18'),
(27, 'Citra Latumakulay', 'disabilitas_lain', 11, '2025-08-29 14:42:18'),
(28, 'Rian Latuconsina', 'tuna_rungu', 12, '2025-08-29 14:42:18'),
(29, 'Tina Latumahina', 'tuna_netra', 13, '2025-08-29 14:42:18'),
(30, 'Bima Latupeirissa', 'tuna_wicara', 14, '2025-08-29 14:42:18'),
(31, 'Sari Latumakulay', 'autis', 15, '2025-08-29 14:42:18'),
(32, 'Yudi Latuconsina', 'disabilitas_lain', 16, '2025-08-29 14:42:18'),
(33, 'Vina Latumakulay', 'tuna_rungu', 17, '2025-08-29 14:42:18'),
(34, 'Hadi Latumahina', 'tuna_netra', 18, '2025-08-29 14:42:18'),
(35, 'Niko Latupeirissa', 'tuna_wicara', 19, '2025-08-29 14:42:18'),
(36, 'Rina Latuconsina', 'autis', 20, '2025-08-29 14:42:18'),
(37, 'Fajar Latumakulay', 'disabilitas_lain', 21, '2025-08-29 14:42:18'),
(38, 'Gita Latumahina', 'tuna_rungu', 22, '2025-08-29 14:42:18'),
(39, 'Doni Latupeirissa', 'tuna_netra', 23, '2025-08-29 14:42:18'),
(40, 'Mira Latumakulay', 'tuna_wicara', 24, '2025-08-29 14:42:18'),
(41, 'Yoga Latuconsina', 'autis', 25, '2025-08-29 14:42:18'),
(42, 'Alya Latumakulay', 'disabilitas_lain', 26, '2025-08-29 14:42:18'),
(43, 'Rendy Latumahina', 'tuna_rungu', 27, '2025-08-29 14:42:18'),
(44, 'Sari Latupeirissa', 'tuna_netra', 28, '2025-08-29 14:42:18'),
(45, 'Feri Latumakulay', 'tuna_wicara', 29, '2025-08-29 14:42:18'),
(46, 'Lina Latuconsina', 'autis', 30, '2025-08-29 14:42:18'),
(47, 'Nando Latumakulay', 'disabilitas_lain', 2, '2025-08-29 14:42:18'),
(48, 'Cindy Latumahina', 'tuna_rungu', 3, '2025-08-29 14:42:18'),
(49, 'Arif Latupeirissa', 'tuna_netra', 4, '2025-08-29 14:42:18'),
(50, 'Vita Latuconsina', 'tuna_wicara', 5, '2025-08-29 14:42:18'),
(51, 'Rafael Latumakulay', 'autis', 6, '2025-08-29 14:42:18'),
(52, 'Leni Latumahina', 'disabilitas_lain', 7, '2025-08-29 14:42:18'),
(53, 'Dewa Latuconsina', 'tuna_rungu', 8, '2025-08-29 14:42:18'),
(54, 'Fiona Latumakulay', 'tuna_netra', 9, '2025-08-29 14:42:18'),
(55, 'Roni Latupeirissa', 'tuna_wicara', 10, '2025-08-29 14:42:18'),
(56, 'Tina Latumakulay', 'autis', 11, '2025-08-29 14:42:18'),
(57, 'Hendra Latumahina', 'disabilitas_lain', 12, '2025-08-29 14:42:18'),
(58, 'Santi Latumakulay', 'tuna_rungu', 13, '2025-08-29 14:42:18'),
(59, 'Dimas Latupeirissa', 'tuna_netra', 14, '2025-08-29 14:42:18'),
(60, 'Nadia Latumahina', 'tuna_wicara', 15, '2025-08-29 14:42:18'),
(61, 'Rizal Latuconsina', 'autis', 16, '2025-08-29 14:42:18'),
(62, 'Mela Latumakulay', 'disabilitas_lain', 17, '2025-08-29 14:42:18'),
(63, 'Vino Latumahina', 'tuna_rungu', 18, '2025-08-29 14:42:18'),
(64, 'Rima Latupeirissa', 'tuna_netra', 19, '2025-08-29 14:42:18'),
(65, 'Fauzi Latumakulay', 'tuna_wicara', 20, '2025-08-29 14:42:18'),
(66, 'Dina Latuconsina', 'autis', 21, '2025-08-29 14:42:18'),
(67, 'Beni Latumakulay', 'disabilitas_lain', 22, '2025-08-29 14:42:18'),
(68, 'Lulu Latumahina', 'tuna_rungu', 23, '2025-08-29 14:42:18'),
(69, 'Reza Latupeirissa', 'tuna_netra', 24, '2025-08-29 14:42:18'),
(70, 'Nina Latumakulay', 'tuna_wicara', 25, '2025-08-29 14:42:18'),
(71, 'Fadli Latuconsina', 'autis', 26, '2025-08-29 14:42:18'),
(72, 'Mila Latumakulay', 'disabilitas_lain', 27, '2025-08-29 14:42:18'),
(73, 'Dani Latumahina', 'tuna_rungu', 28, '2025-08-29 14:42:18'),
(74, 'Tari Latupeirissa', 'tuna_netra', 29, '2025-08-29 14:42:18'),
(75, 'Rendy Latumakulay', 'tuna_wicara', 30, '2025-08-29 14:42:18'),
(76, 'Sinta Latumakulay', 'autis', 2, '2025-08-29 14:42:18'),
(77, 'Yoga Latumahina', 'disabilitas_lain', 3, '2025-08-29 14:42:18'),
(78, 'Ari Latumakulay', 'tuna_rungu', 4, '2025-08-29 14:42:18'),
(79, 'Vina Latupeirissa', 'tuna_netra', 5, '2025-08-29 14:42:18'),
(80, 'Rian Latumahina', 'tuna_wicara', 6, '2025-08-29 14:42:18'),
(81, 'Mira Latuconsina', 'autis', 7, '2025-08-29 14:42:18'),
(82, 'Fajar Latumakulay', 'disabilitas_lain', 8, '2025-08-29 14:42:18');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int NOT NULL,
  `class_id` int NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `role` enum('admin','guru','ortu') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `username`, `password_hash`, `name`, `email`, `created_at`) VALUES
(1, 'admin', 'admin', '$2a$12$jWMWPbWw9OF4Q7qW2ecAcurtMkPwR.VwKAnJ7XAxTV0mW6vTd76t6', 'Administrator', 'admin@slb.local', '2025-08-28 15:30:04'),
(2, 'ortu', 'siti', '12345', 'Siti Latumahina', 'siti@mail.com', '2025-08-29 14:22:26'),
(3, 'ortu', 'budi', '12345', 'Budi Leihitu', 'budi@mail.com', '2025-08-29 14:22:26'),
(4, 'ortu', 'maria', '12345', 'Maria Latumeten', 'maria@mail.com', '2025-08-29 14:22:26'),
(5, 'ortu', 'rina', '12345', 'Rina Latuheru', 'rina@mail.com', '2025-08-29 14:22:26'),
(6, 'ortu', 'jefri', '12345', 'Jefri Leihitu', 'jefri@mail.com', '2025-08-29 14:22:26'),
(7, 'ortu', 'anna', '12345', 'Anna Latumeten', 'anna@mail.com', '2025-08-29 14:22:26'),
(8, 'ortu', 'hendrik', '12345', 'Hendrik Latuconsina', 'hendrik@mail.com', '2025-08-29 14:22:26'),
(9, 'ortu', 'samantha', '12345', 'Samantha Latumahina', 'samantha@mail.com', '2025-08-29 14:22:26'),
(10, 'ortu', 'jonathan', '12345', 'Jonathan Leihitu', 'jonathan@mail.com', '2025-08-29 14:22:26'),
(11, 'ortu', 'dina', '12345', 'Dina Latumeten', 'dina@mail.com', '2025-08-29 14:22:26'),
(12, 'ortu', 'rafael', '12345', 'Rafael Latuheru', 'rafael@mail.com', '2025-08-29 14:22:26'),
(13, 'ortu', 'esther', '12345', 'Esther Latumahina', 'esther@mail.com', '2025-08-29 14:22:26'),
(14, 'ortu', 'samuel', '12345', 'Samuel Latuconsina', 'samuel@mail.com', '2025-08-29 14:22:26'),
(15, 'ortu', 'claudia', '12345', 'Claudia Leihitu', 'claudia@mail.com', '2025-08-29 14:22:26'),
(16, 'ortu', 'victor', '12345', 'Victor Latumeten', 'victor@mail.com', '2025-08-29 14:22:26'),
(17, 'ortu', 'grace', '12345', 'Grace Latuheru', 'grace@mail.com', '2025-08-29 14:22:26'),
(18, 'ortu', 'felix', '12345', 'Felix Latumahina', 'felix@mail.com', '2025-08-29 14:22:26'),
(19, 'ortu', 'natalie', '12345', 'Natalie Latuconsina', 'natalie@mail.com', '2025-08-29 14:22:26'),
(20, 'ortu', 'brian', '12345', 'Brian Leihitu', 'brian@mail.com', '2025-08-29 14:22:26'),
(21, 'ortu', 'melinda', '12345', 'Melinda Latumeten', 'melinda@mail.com', '2025-08-29 14:22:26'),
(22, 'ortu', 'andreas', '12345', 'Andreas Latuheru', 'andreas@mail.com', '2025-08-29 14:22:26'),
(23, 'ortu', 'sophia1', '12345', 'Sophia Latumahina', 'sophia1@mail.com', '2025-08-29 14:22:26'),
(24, 'ortu', 'daniel1', '12345', 'Daniel Latuconsina', 'daniel1@mail.com', '2025-08-29 14:22:26'),
(25, 'ortu', 'regina', '12345', 'Regina Leihitu', 'regina@mail.com', '2025-08-29 14:22:26'),
(26, 'ortu', 'mario', '12345', 'Mario Latumeten', 'mario@mail.com', '2025-08-29 14:22:26'),
(27, 'ortu', 'jessica', '12345', 'Jessica Latuheru', 'jessica@mail.com', '2025-08-29 14:22:26'),
(28, 'ortu', 'kevin', '12345', 'Kevin Latumahina', 'kevin@mail.com', '2025-08-29 14:22:26'),
(29, 'ortu', 'clara', '12345', 'Clara Latuconsina', 'clara@mail.com', '2025-08-29 14:22:26'),
(30, 'ortu', 'martin', '12345', 'Martin Leihitu', 'martin@mail.com', '2025-08-29 14:22:26'),
(31, 'guru', 'rudy', '12345', 'Rudy Latumeten', 'rudy@mail.com', '2025-08-29 14:22:26'),
(32, 'guru', 'lina', '12345', 'Lina Latuheru', 'lina@mail.com', '2025-08-29 14:22:26'),
(33, 'guru', 'erik', '12345', 'Erik Latumahina', 'erik@mail.com', '2025-08-29 14:22:26'),
(34, 'guru', 'vera', '12345', 'Vera Latuconsina', 'vera@mail.com', '2025-08-29 14:22:26'),
(35, 'guru', 'tony', '12345', 'Tony Leihitu', 'tony@mail.com', '2025-08-29 14:22:26'),
(36, 'guru', 'melanie', '12345', 'Melanie Latumeten', 'melanie@mail.com', '2025-08-29 14:22:26'),
(37, 'guru', 'andi1', '12345', 'Andi Latuheru', 'andi1@mail.com', '2025-08-29 14:22:26'),
(38, 'guru', 'sophia2', '12345', 'Sophia Latumahina', 'sophia2@mail.com', '2025-08-29 14:22:26'),
(39, 'guru', 'daniel2', '12345', 'Daniel Latuconsina', 'daniel2@mail.com', '2025-08-29 14:22:26'),
(40, 'guru', 'claudia1', '12345', 'Claudia Leihitu', 'claudia1@mail.com', '2025-08-29 14:22:26'),
(47, 'ortu', 'andi', '12345', 'Andi Latuconsina', 'andi@mail.com', '2025-08-29 14:22:26'),
(48, 'guru', 'tata', '$2y$10$isBLPLN/N1HBdVjszOlTOeNmDXySr6.022zP5Q0SFKdtwztTM0Fhu', 'Talitha unawekla', 'thalita@slb.com', '2025-08-29 14:12:30'),
(49, 'guru', 'yohan', '$2y$10$Mm4xZHelygssDlG5RUHIYOe.wexTm8LgFmVELTMhCqwCkALJVLGQS', 'Yohanes Pattikawa', 'Yohan@slb.com', '2025-08-29 14:14:53'),
(50, 'guru', 'adel', '$2y$10$5YImd2gn6imkqp/rCzj5suF9MQz/EdQny4MZWgQ3wSa.wrRPOTySy', 'Adelia putri', 'adel@slb.com', '2025-08-29 14:16:36'),
(51, 'ortu', 'mendi', '$2y$10$xt8qiIRYZv8aFBgCUAji3.TpBioZcuZPofOdJOBXQBv0zrzz5AOMu', 'mendi latumeten', 'mendi@slb.com', '2025-08-29 14:17:21'),
(52, 'guru', 'en', '$2y$10$yUkEXKoD44Cx4lYuavB.XusHVZT2m068ldQW2VRsmOy85IyaY8bLm', 'zendrey', 'zen@slb.com', '2025-08-29 14:47:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uniq_att` (`class_id`,`student_id`,`date`) USING BTREE,
  ADD KEY `student_id` (`student_id`) USING BTREE;

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `teacher_user_id` (`teacher_user_id`) USING BTREE;

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `uniq_enroll` (`class_id`,`student_id`) USING BTREE,
  ADD KEY `student_id` (`student_id`) USING BTREE;

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `subject_id` (`subject_id`) USING BTREE,
  ADD KEY `student_id` (`student_id`) USING BTREE;

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `parent_user_id` (`parent_user_id`) USING BTREE;

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD KEY `class_id` (`class_id`) USING BTREE;

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `username` (`username`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`teacher_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `grades_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`parent_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
