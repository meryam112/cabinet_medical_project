-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jun 03, 2026 at 03:27 PM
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
-- Database: `cabinet_medical`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `slot_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `statut` enum('confirme','annule') DEFAULT 'confirme'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `slot_id`, `patient_id`, `motif`, `statut`) VALUES
(2, 9, 3, 'Fièvre', 'annule'),
(3, 8, 3, 'douleur', 'confirme'),
(4, 12, 3, 'Fièvre', 'confirme'),
(5, 10, 3, 'douleur', 'confirme'),
(6, 9, 3, 'Fièvre', 'confirme');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialite` varchar(100) NOT NULL,
  `horaires` varchar(100) NOT NULL,
  `experience` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialite`, `horaires`, `experience`, `created_at`) VALUES
(1, 'Dr. Fatima Bennani', 'Médecine Générale', 'Lun - Ven / 9h - 17h', 10, '2026-05-29 23:00:09'),
(2, 'Dr. Youssef Alaoui', 'Médecine Interne', 'Mar - Sam / 10h - 18h', 15, '2026-05-29 23:00:09'),
(3, 'Dr. Sara Tazi', 'Médecine Générale', 'Lun - Ven / 8h - 16h', 8, '2026-05-29 23:00:09'),
(4, 'Dr. Karim Idrissi', 'Diabétologie & Nutrition', 'Lun - Jeu / 9h - 15h', 12, '2026-05-29 23:00:09'),
(5, 'Dr. Nadia Chraibi', 'Rhumatologie', 'Mer - Sam / 10h - 17h', 9, '2026-05-29 23:00:09'),
(6, 'Dr. Hassan Mansouri', 'Pneumologie', 'Lun - Ven / 14h - 20h', 11, '2026-05-29 23:00:09'),
(9, 'Dr. Ahmed Karim', 'Médecine Interne', 'Lun - Ven / 9h - 18h', 8, '2026-06-03 12:36:40');

-- --------------------------------------------------------

--
-- Table structure for table `slots`
--

CREATE TABLE `slots` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `heure` time NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `disponible` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slots`
--

INSERT INTO `slots` (`id`, `date`, `heure`, `doctor_id`, `disponible`) VALUES
(8, '2026-06-01', '08:30:00', 3, 0),
(9, '2026-06-01', '09:00:00', 1, 0),
(10, '2026-06-02', '12:00:00', 4, 0),
(11, '2026-06-04', '14:30:00', 5, 1),
(12, '2026-06-05', '09:27:00', 2, 0),
(13, '2026-06-06', '10:00:00', 4, 1),
(14, '2026-07-08', '14:30:00', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('patient','admin') DEFAULT 'patient',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@cabinet.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-05-25 15:18:21'),
(2, 'meryam test', 'meryam@test.com', '$2y$10$Q4WXaf/ubSURg6a3z5fcOeolhAB9/SuuWMTOHxj2EdW9GKIDDU/2i', 'patient', '2026-05-25 21:59:42'),
(3, 'meryam patient', 'meryamp@test.com', '$2y$10$97DsECb52R6qryGiSAEr2O8riPXtZSSk1c09EAFpaxNQKnYv9yo8C', 'patient', '2026-05-29 22:17:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slot_id` (`slot_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slots`
--
ALTER TABLE `slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `slots`
--
ALTER TABLE `slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`slot_id`) REFERENCES `slots` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `slots`
--
ALTER TABLE `slots`
  ADD CONSTRAINT `slots_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
