-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Generation Time: Nov 26, 2026 at 08:51 AM
-- Server version: 12.3.3-MariaDB-ubu2404
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `szkola`
--

-- --------------------------------------------------------

--
-- Table structure for table `Ankieta`
--

CREATE TABLE `Ankieta` (
  `ID` int(11) NOT NULL,
  `Ulubiony_przedmiot` varchar(100) NOT NULL,
  `Ulubiony_nauczyciel` varchar(100) NOT NULL,
  `Godziny_w_domu` int(11) NOT NULL,
  `Data_przyjscia` date NOT NULL,
  `Lubi_szkole` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Ankieta`
--

INSERT INTO `Ankieta` (`ID`, `Ulubiony_przedmiot`, `Ulubiony_nauczyciel`, `Godziny_w_domu`, `Data_przyjscia`, `Lubi_szkole`) VALUES
(1, 'Matematyka', 'mango', 0, '2026-11-09', 1);

-- --------------------------------------------------------

--
-- Table structure for table `Klasa`
--

CREATE TABLE `Klasa` (
  `ID` int(11) NOT NULL,
  `Nazwa` varchar(50) NOT NULL,
  `Rok_szkolny` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Klasa`
--

INSERT INTO `Klasa` (`ID`, `Nazwa`, `Rok_szkolny`) VALUES
(1, '5ti', '2025/2026'),
(2, '2B', '2025/2026'),
(3, '3C', '2025/2026');

-- --------------------------------------------------------

--
-- Table structure for table `Klasa_Przedmiot`
--

CREATE TABLE `Klasa_Przedmiot` (
  `ID` int(11) NOT NULL,
  `Klasa_ID` int(11) NOT NULL,
  `Przedmiot_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Klasa_Przedmiot`
--

INSERT INTO `Klasa_Przedmiot` (`ID`, `Klasa_ID`, `Przedmiot_ID`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `konta`
--

CREATE TABLE `konta` (
  `userid` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `sudo` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `konta`
--

INSERT INTO `konta` (`userid`, `username`, `password`, `sudo`) VALUES
(1, 'admin', 'admin', 1),
(3, 'dyrektor', '5f0eecf1f31a0d7faba1541b9e3826df6cc04ced388d50d66c7bb1f3ac23e295', 1),
(4, 'pracownik', 'ce3c15c7575ddca735ebbec376c35cbb8c18cce53e8225cb146e8fdb5249956e', 0);

-- --------------------------------------------------------

--
-- Table structure for table `Przedmiot`
--

CREATE TABLE `Przedmiot` (
  `ID` int(11) NOT NULL,
  `Nazwa` varchar(100) NOT NULL,
  `Nauczyciel` varchar(100) DEFAULT NULL,
  `Poziom` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Przedmiot`
--

INSERT INTO `Przedmiot` (`ID`, `Nazwa`, `Nauczyciel`, `Poziom`) VALUES
(1, 'Matematyka', 'Jan Kowalski', 'Rozszerzony'),
(2, 'Język Polski', 'Anna Nowak', 'Podstawowy'),
(3, 'Informatyka', 'Marek Wiśniewski', 'Rozszerzony'),
(4, 'religia', 'sadjbs', 'sdssss');

-- --------------------------------------------------------

--
-- Table structure for table `Uczen`
--

CREATE TABLE `Uczen` (
  `ID` int(11) NOT NULL,
  `Imie` varchar(50) NOT NULL,
  `Nazwisko` varchar(50) NOT NULL,
  `Rocznik` int(11) DEFAULT NULL,
  `Wychowawca` varchar(100) DEFAULT NULL,
  `Kierunek` varchar(100) DEFAULT NULL,
  `Klasa_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Uczen`
--

INSERT INTO `Uczen` (`ID`, `Imie`, `Nazwisko`, `Rocznik`, `Wychowawca`, `Kierunek`, `Klasa_ID`) VALUES
(1, 'Piotr', 'Zieliński', 2008, 'Jan Kowalski', 'Informatyczny', 1),
(2, 'Katarzyna', 'Wójcik', 2007, 'Anna Nowak', 'Humanistyczny', 2),
(3, 'Michał', 'Kamiński', 2006, 'Marek Wiśniewski', 'Informatyczny', 3);

-- --------------------------------------------------------

--
-- Table structure for table `Uczen_dane_osobowe`
--

CREATE TABLE `Uczen_dane_osobowe` (
  `Uczen_ID` int(11) NOT NULL,
  `pesel` char(11) NOT NULL,
  `adres` varchar(255) DEFAULT NULL,
  `telefon_rodzica` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Uczen_dane_osobowe`
--

INSERT INTO `Uczen_dane_osobowe` (`Uczen_ID`, `pesel`, `adres`, `telefon_rodzica`) VALUES
(1, '08211512345', 'ul. Kwiatowa 5, Warszawa', '+48123456789'),
(2, '07251098765', 'ul. Słoneczna 12, Kraków', '+48987654321'),
(3, '06230854321', 'ul. Lipowa 8, Gdańsk', '+48500600700');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Ankieta`
--
ALTER TABLE `Ankieta`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `Klasa`
--
ALTER TABLE `Klasa`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `Klasa_Przedmiot`
--
ALTER TABLE `Klasa_Przedmiot`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `UQ_Klasa_Przedmiot` (`Klasa_ID`,`Przedmiot_ID`),
  ADD KEY `FK_KP_Przedmiot` (`Przedmiot_ID`);

--
-- Indexes for table `konta`
--
ALTER TABLE `konta`
  ADD PRIMARY KEY (`userid`);

--
-- Indexes for table `Przedmiot`
--
ALTER TABLE `Przedmiot`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `Uczen`
--
ALTER TABLE `Uczen`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FK_Uczen_Klasa` (`Klasa_ID`);

--
-- Indexes for table `Uczen_dane_osobowe`
--
ALTER TABLE `Uczen_dane_osobowe`
  ADD PRIMARY KEY (`Uczen_ID`),
  ADD UNIQUE KEY `pesel` (`pesel`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Ankieta`
--
ALTER TABLE `Ankieta`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Klasa`
--
ALTER TABLE `Klasa`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Klasa_Przedmiot`
--
ALTER TABLE `Klasa_Przedmiot`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `konta`
--
ALTER TABLE `konta`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Przedmiot`
--
ALTER TABLE `Przedmiot`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Uczen`
--
ALTER TABLE `Uczen`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Klasa_Przedmiot`
--
ALTER TABLE `Klasa_Przedmiot`
  ADD CONSTRAINT `FK_KP_Klasa` FOREIGN KEY (`Klasa_ID`) REFERENCES `Klasa` (`ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_KP_Przedmiot` FOREIGN KEY (`Przedmiot_ID`) REFERENCES `Przedmiot` (`ID`) ON DELETE CASCADE;

--
-- Constraints for table `Uczen`
--
ALTER TABLE `Uczen`
  ADD CONSTRAINT `FK_Uczen_Klasa` FOREIGN KEY (`Klasa_ID`) REFERENCES `Klasa` (`ID`) ON DELETE SET NULL;

--
-- Constraints for table `Uczen_dane_osobowe`
--
ALTER TABLE `Uczen_dane_osobowe`
  ADD CONSTRAINT `FK_UczenDane_Uczen` FOREIGN KEY (`Uczen_ID`) REFERENCES `Uczen` (`ID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
