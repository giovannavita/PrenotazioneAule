-- phpMyAdmin SQL Dump
-- version 5.2.2deb1+deb13u1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 24, 2026 at 10:28 AM
-- Server version: 11.8.3-MariaDB-0+deb13u1 from Debian
-- PHP Version: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `prenota_aule`
--

-- --------------------------------------------------------

--
-- Table structure for table `aule`
--

CREATE TABLE `aule` (
  `id` int(11) NOT NULL,
  `nome_aula` varchar(60) NOT NULL,
  `piano` int(11) DEFAULT NULL,
  `tipo` varchar(40) DEFAULT NULL,
  `stato` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classi_alunni`
--

CREATE TABLE `classi_alunni` (
  `id` int(11) NOT NULL,
  `nomeClasse` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orario_standard_aule`
--

CREATE TABLE `orario_standard_aule` (
  `id` int(11) NOT NULL,
  `idSlot` int(11) NOT NULL,
  `idAula` int(11) NOT NULL,
  `idClasse` int(11) NOT NULL,
  `giornoSettimana` enum('LUN','MAR','MER','GIO','VEN','SAB','DOM') NOT NULL,
  `materia` varchar(60) NOT NULL,
  `docente` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prenotazioni`
--

CREATE TABLE `prenotazioni` (
  `id` int(11) NOT NULL,
  `id_aula` int(11) NOT NULL,
  `id_slot` int(11) NOT NULL,
  `id_classe` int(11) NOT NULL,
  `utenteLoggato` varchar(120) NOT NULL,
  `data_prenotazione` date NOT NULL,
  `motivo_prenotazione` varchar(255) DEFAULT NULL,
  `timestamp_creazione` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `slot`
--

CREATE TABLE `slot` (
  `id` int(11) NOT NULL,
  `descrizione_slot` varchar(40) NOT NULL,
  `ora_inizio` time NOT NULL,
  `ora_fine` time NOT NULL,
  `stato` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aule`
--
ALTER TABLE `aule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classi_alunni`
--
ALTER TABLE `classi_alunni`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_nomeClasse` (`nomeClasse`);

--
-- Indexes for table `orario_standard_aule`
--
ALTER TABLE `orario_standard_aule`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_classe_giorno_slot` (`idClasse`,`giornoSettimana`,`idSlot`),
  ADD UNIQUE KEY `uq_aula_giorno_slot` (`idAula`,`giornoSettimana`,`idSlot`),
  ADD KEY `idSlot` (`idSlot`);

--
-- Indexes for table `prenotazioni`
--
ALTER TABLE `prenotazioni`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_aula_data_slot` (`id_aula`,`data_prenotazione`,`id_slot`),
  ADD KEY `id_slot` (`id_slot`),
  ADD KEY `idx_pren_data` (`data_prenotazione`),
  ADD KEY `idx_pren_classe_data` (`id_classe`,`data_prenotazione`);

--
-- Indexes for table `slot`
--
ALTER TABLE `slot`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aule`
--
ALTER TABLE `aule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `classi_alunni`
--
ALTER TABLE `classi_alunni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orario_standard_aule`
--
ALTER TABLE `orario_standard_aule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prenotazioni`
--
ALTER TABLE `prenotazioni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `slot`
--
ALTER TABLE `slot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orario_standard_aule`
--
ALTER TABLE `orario_standard_aule`
  ADD CONSTRAINT `orario_standard_aule_ibfk_1` FOREIGN KEY (`idSlot`) REFERENCES `slot` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `orario_standard_aule_ibfk_2` FOREIGN KEY (`idAula`) REFERENCES `aule` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `orario_standard_aule_ibfk_3` FOREIGN KEY (`idClasse`) REFERENCES `classi_alunni` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `prenotazioni`
--
ALTER TABLE `prenotazioni`
  ADD CONSTRAINT `prenotazioni_ibfk_1` FOREIGN KEY (`id_aula`) REFERENCES `aule` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `prenotazioni_ibfk_2` FOREIGN KEY (`id_slot`) REFERENCES `slot` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `prenotazioni_ibfk_3` FOREIGN KEY (`id_classe`) REFERENCES `classi_alunni` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;