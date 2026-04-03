-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql
-- Generation Time: Apr 03, 2026 at 01:09 PM
-- Server version: 12.0.2-MariaDB-ubu2404
-- PHP Version: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `developmentdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `exercises`
--

CREATE TABLE `exercises` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `muscle_group` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `exercises`
--

INSERT INTO `exercises` (`id`, `name`, `muscle_group`, `description`, `created_at`) VALUES
(3, 'Squat', 'Legs', 'A full-body compound movement that mainly targets the quadriceps, glutes, and hamstrings by lowering and lifting a weighted barbell.', '2026-02-22 13:45:34'),
(4, 'Bench Press', 'Chest', 'A compound pushing exercise performed with a barbell on a flat bench to primarily train the chest, shoulders, and triceps.', '2026-02-22 13:46:18'),
(5, 'Pull-Up', 'Back', 'A bodyweight exercise where you pull your body upward using your back and biceps, great for upper body strength.', '2026-02-22 13:46:53'),
(6, 'Deadlift', 'Full Body', 'A powerful compound lift that trains the lower back, glutes, hamstrings, core, and grip strength by lifting a barbell from the floor.', '2026-02-22 13:47:52'),
(7, 'Shoulder Press', 'Shoulders', 'An overhead pressing movement that targets the shoulder muscles, mainly the deltoids, while also engaging the triceps and core.', '2026-02-22 13:48:48'),
(8, 'Bicep Curl', 'Biceps', 'An isolation exercise focused on strengthening the biceps by curling dumbbells or a barbell upward.', '2026-02-22 13:49:51'),
(9, 'Tricep Dips', 'Triceps', 'A bodyweight or assisted exercise that targets the triceps by lowering and pushing the body up using parallel bars or a bench.', '2026-02-22 13:50:50'),
(10, 'Hammer curls', 'Arms', 'A strong exercise focused on the heads of the biceps', '2026-02-23 09:15:56'),
(11, 'Trademill', 'Cardio', 'A 3hour runing program ', '2026-02-23 14:30:36');

-- --------------------------------------------------------

--
-- Table structure for table `plan_exercises`
--

CREATE TABLE `plan_exercises` (
  `id` int(11) NOT NULL,
  `workout_plan_id` int(11) NOT NULL,
  `exercise_id` int(11) NOT NULL,
  `order_number` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `plan_exercises`
--

INSERT INTO `plan_exercises` (`id`, `workout_plan_id`, `exercise_id`, `order_number`) VALUES
(1, 1, 10, 1),
(2, 5, 11, 1),
(3, 4, 6, 1),
(4, 2, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(3, 'Terkuma Uker', 'terkumauker@gmail.com', '$2y$12$kkJWjmaWx7gru5VJsQB.rejMMRNM0Pm34Yqf3MCaFllAuJl2HTndK', 'admin', '2026-02-22 13:00:30'),
(4, 'Sefa Uker', 'sefa@gmail.com', '$2y$12$HVuSLWYujm4DEpXVL0J0K.rSXTofff2Qqnz.UbRvx4pM35gR1gZHe', 'admin', '2026-02-22 13:02:02'),
(5, 'Raen', 'ranyauker@gmail.com', '$2y$12$R6aNQp/./9FQKsWTWRz8Keb1sO3.dgriGDPQEDFzU2RS36CdOEGbS', 'user', '2026-03-02 15:20:28'),
(6, 'Romeny Leito', 'romeny.leito@hotmail.com', '$2y$12$zNNnPf8vrlVJJPI0DcRIiuA9cUeNiGq6dCpib680JBLNOf5Bq537i', 'user', '2026-03-17 08:21:27'),
(7, 'Terkuma Uker', 'terkumauker50@gmail.com', '$2y$12$Fe/Wa/pfaQytHqS688Q26uBuVMlVfEF2WKtjhW3D0VfDPz8LolwNy', 'admin', '2026-04-03 10:56:02');

-- --------------------------------------------------------

--
-- Table structure for table `user_workout_plans`
--

CREATE TABLE `user_workout_plans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `workout_plan_id` int(11) NOT NULL,
  `assigned_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `user_workout_plans`
--

INSERT INTO `user_workout_plans` (`id`, `user_id`, `workout_plan_id`, `assigned_at`) VALUES
(1, 4, 4, '2026-02-24 09:49:04'),
(35, 3, 1, '2026-02-24 12:21:01'),
(37, 6, 4, '2026-03-18 08:27:50'),
(45, 7, 4, '2026-04-03 10:58:06');

-- --------------------------------------------------------

--
-- Table structure for table `workouts`
--

CREATE TABLE `workouts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `workout_plan_id` int(11) DEFAULT NULL,
  `workout_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `workouts`
--

INSERT INTO `workouts` (`id`, `user_id`, `workout_plan_id`, `workout_date`, `notes`, `created_at`) VALUES
(1, 4, NULL, '2026-03-04', NULL, '2026-03-19 13:32:29'),
(2, 4, NULL, '2026-03-17', NULL, '2026-03-19 13:35:45'),
(3, 4, NULL, '2026-03-19', NULL, '2026-03-19 14:26:23'),
(4, 6, NULL, '2026-03-20', NULL, '2026-03-21 00:50:35'),
(5, 6, NULL, '2026-04-02', NULL, '2026-04-03 10:51:10');

-- --------------------------------------------------------

--
-- Table structure for table `workout_entries`
--

CREATE TABLE `workout_entries` (
  `id` int(11) NOT NULL,
  `workout_id` int(11) NOT NULL,
  `exercise_id` int(11) NOT NULL,
  `sets` int(11) NOT NULL,
  `reps` int(11) NOT NULL,
  `weight` decimal(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `workout_entries`
--

INSERT INTO `workout_entries` (`id`, `workout_id`, `exercise_id`, `sets`, `reps`, `weight`) VALUES
(1, 1, 8, 4, 8, 20.00),
(2, 2, 6, 3, 10, 40.00),
(3, 3, 10, 3, 6, 25.00),
(4, 4, 9, 3, 9, 40.00),
(5, 5, 8, 4, 8, 20.00);

-- --------------------------------------------------------

--
-- Table structure for table `workout_plans`
--

CREATE TABLE `workout_plans` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by_admin_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `workout_plans`
--

INSERT INTO `workout_plans` (`id`, `name`, `description`, `created_by_admin_id`, `created_at`) VALUES
(1, 'Hypertrophy Split Program', 'A 5-day split workout plan designed to increase muscle mass and strength. Includes progressive overload and balanced muscle group training.', 3, '2026-02-23 14:16:07'),
(2, 'Beginner Full Body Program', 'A 3-day full body workout plan focused on building basic strength and improving overall fitness for beginners.', 3, '2026-02-23 14:23:41'),
(3, 'Push Pull Legs Routine', 'A structured 6-day push, pull, and legs split targeting all major muscle groups for balanced development.', 3, '2026-02-23 14:24:12'),
(4, 'Upper Lower Strength Plan', 'A 4-day upper and lower body split focused on improving compound lift strength and muscle growth.', 3, '2026-02-23 14:29:09'),
(5, 'Fat Loss Conditioning Plan', 'A 4-day program combining strength training and cardio to support fat loss and endurance.', 3, '2026-02-23 14:29:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `exercises`
--
ALTER TABLE `exercises`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plan_exercises`
--
ALTER TABLE `plan_exercises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `workout_plan_id` (`workout_plan_id`),
  ADD KEY `exercise_id` (`exercise_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_workout_plans`
--
ALTER TABLE `user_workout_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `workout_plan_id` (`workout_plan_id`);

--
-- Indexes for table `workouts`
--
ALTER TABLE `workouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `workout_plan_id` (`workout_plan_id`);

--
-- Indexes for table `workout_entries`
--
ALTER TABLE `workout_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `workout_id` (`workout_id`),
  ADD KEY `exercise_id` (`exercise_id`);

--
-- Indexes for table `workout_plans`
--
ALTER TABLE `workout_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by_admin_id` (`created_by_admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `exercises`
--
ALTER TABLE `exercises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `plan_exercises`
--
ALTER TABLE `plan_exercises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_workout_plans`
--
ALTER TABLE `user_workout_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `workouts`
--
ALTER TABLE `workouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `workout_entries`
--
ALTER TABLE `workout_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `workout_plans`
--
ALTER TABLE `workout_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `plan_exercises`
--
ALTER TABLE `plan_exercises`
  ADD CONSTRAINT `plan_exercises_ibfk_1` FOREIGN KEY (`workout_plan_id`) REFERENCES `workout_plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `plan_exercises_ibfk_2` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_workout_plans`
--
ALTER TABLE `user_workout_plans`
  ADD CONSTRAINT `user_workout_plans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_workout_plans_ibfk_2` FOREIGN KEY (`workout_plan_id`) REFERENCES `workout_plans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workouts`
--
ALTER TABLE `workouts`
  ADD CONSTRAINT `workouts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workouts_ibfk_2` FOREIGN KEY (`workout_plan_id`) REFERENCES `workout_plans` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `workout_entries`
--
ALTER TABLE `workout_entries`
  ADD CONSTRAINT `workout_entries_ibfk_1` FOREIGN KEY (`workout_id`) REFERENCES `workouts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workout_entries_ibfk_2` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workout_plans`
--
ALTER TABLE `workout_plans`
  ADD CONSTRAINT `workout_plans_ibfk_1` FOREIGN KEY (`created_by_admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
