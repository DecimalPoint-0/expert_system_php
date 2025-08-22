-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 22, 2025 at 09:04 PM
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
-- Database: `expert_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `diseases`
--

CREATE TABLE `diseases` (
  `id` int(11) NOT NULL,
  `disease_name` varchar(255) NOT NULL,
  `symptoms` text NOT NULL,
  `first_aid` text NOT NULL,
  `category` varchar(255) NOT NULL,
  `causes` varchar(255) NOT NULL,
  `prevention` varchar(255) NOT NULL,
  `treatment` varchar(255) NOT NULL,
  `severity` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diseases`
--

INSERT INTO `diseases` (`id`, `disease_name`, `symptoms`, `first_aid`, `category`, `causes`, `prevention`, `treatment`, `severity`) VALUES
(1, 'Thyphoid', 'Cold, Dizziness', 'Take Paracetamol', '', '', '', '', ''),
(5, 'Malaria', 'Fever, Chills, Sweating, Headache, Nausea, Vomiting, Fatigue, Muscle pain', 'Encourage fluid intake, Give paracetamol for fever, Keep child cool with wet cloth, Seek immediate medical care.', 'Infectious', 'Caused by Plasmodium parasites transmitted through bites of infected Anopheles mosquitoes.', 'Use insecticide-treated mosquito nets, Indoor residual spraying, Prevent stagnant water, Use mosquito repellents', 'Artemisinin-based combination therapies (ACTs), Quinine in severe cases, Supportive therapy (fluids, antipyretics).', 'Severe');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('doctor','patient') NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`, `name`) VALUES
(1, 'doctor1', '582c825c50a6d6a8f08a91137068385f', 'doctor', '', ''),
(2, 'patient1', '03645d1e2e298b6d172c5126bded3f60', 'patient', '', ''),
(3, '', 'admin', 'doctor', 'admin@admin.com', 'Zubairu Abduljelil Adeiza'),
(4, 'shamsiya', '12345', 'doctor', 'shamsiya@gmail.com', 'NURUDEEN SHAMSIYAT OYIZA');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `diseases`
--
ALTER TABLE `diseases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
