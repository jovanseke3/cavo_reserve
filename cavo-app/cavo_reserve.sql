-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 04:50 PM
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
-- Database: `cavo_reserve`
--

-- --------------------------------------------------------

--
-- Table structure for table `klijent`
--

CREATE TABLE `klijent` (
  `sifra_klijenta` varchar(8) NOT NULL,
  `ime_prezime` varchar(55) NOT NULL,
  `broj_telefona` varchar(15) NOT NULL,
  `email` varchar(55) NOT NULL,
  `datum_rodjenja` date NOT NULL,
  `lozinka` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `klijent`
--

INSERT INTO `klijent` (`sifra_klijenta`, `ime_prezime`, `broj_telefona`, `email`, `datum_rodjenja`, `lozinka`) VALUES
('K-001', 'Jovan', '+3812626262662', 'seke@gmail.com', '2025-10-08', 'jovanseke'),
('K-002', 'Jovana', '+381626252', 'vukovic@gmail.com', '2025-12-30', 'jolejole');

-- --------------------------------------------------------

--
-- Table structure for table `refundacija`
--

CREATE TABLE `refundacija` (
  `sifra_refundacije` varchar(8) NOT NULL,
  `sifra_uplate` varchar(8) NOT NULL,
  `datum_refundacije` date NOT NULL,
  `iznos_refunacije` int(11) NOT NULL,
  `status_refundacije` enum('Isplaceno','Na cekanju','Odbijeno','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rezervacija`
--

CREATE TABLE `rezervacija` (
  `sifra_rezervacije` varchar(8) NOT NULL,
  `sifra_klijenta` varchar(8) NOT NULL,
  `sifra_smestajne_jedinice` varchar(8) NOT NULL,
  `datum_prijavljivanja` date NOT NULL,
  `datum_odlaska` date NOT NULL,
  `broj_gostiju` int(11) NOT NULL,
  `datum_rezervacije` date NOT NULL,
  `status_rezervacije` enum('Na cekanju','Aktivno','Zavrseno','Otkazano','Odbijeno','Rezervisano') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rezervacija`
--

INSERT INTO `rezervacija` (`sifra_rezervacije`, `sifra_klijenta`, `sifra_smestajne_jedinice`, `datum_prijavljivanja`, `datum_odlaska`, `broj_gostiju`, `datum_rezervacije`, `status_rezervacije`) VALUES
('R001', 'K-001', 'SJ500037', '2026-01-21', '2026-01-23', 2, '2026-01-14', 'Rezervisano'),
('R002', 'K-001', 'SJ15', '2026-02-05', '2026-02-27', 1, '2026-01-14', 'Rezervisano');

-- --------------------------------------------------------

--
-- Table structure for table `smestaj`
--

CREATE TABLE `smestaj` (
  `sifra_smestaja` varchar(8) NOT NULL,
  `sifra_vlasnika` varchar(8) NOT NULL,
  `adresa_smestaja` varchar(100) NOT NULL,
  `tip_smestaja` enum('Kuca','Stan','Apartman','Vila','Hotel/motel') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `smestaj`
--

INSERT INTO `smestaj` (`sifra_smestaja`, `sifra_vlasnika`, `adresa_smestaja`, `tip_smestaja`) VALUES
('SM101', 'VL1', 'Novi Sad, Zmaj Jovina 12', 'Apartman'),
('SM103', 'VL2', 'Novi Sad, Petrovaradin', 'Kuca'),
('SM111', 'VL3', 'Niš, Obrenovićeva 8', 'Apartman'),
('SM112', 'VL4', 'Niš, Durlan', 'Stan'),
('SM113', 'VL5', 'Niš, Niška Banja', 'Vila'),
('SM123', 'VL6', 'Kopaonik, Brzeće', 'Apartman'),
('SM124', 'VL7', 'Kopaonik, Centar', 'Hotel/motel'),
('SM201', 'VL8', 'Beograd, Knez Mihailova 10', 'Apartman'),
('SM203', 'VL9', 'Beograd, Zemun', 'Kuca'),
('SM204', 'VL10', 'Beograd, Slavija', 'Hotel/motel'),
('SM205', 'VL11', 'Beograd, Dorćol', 'Apartman'),
('SM221', 'VL12', 'Dubai, Marina', 'Apartman'),
('SM222', 'VL13', 'Dubai, Downtown', 'Stan'),
('SM224', 'VL14', 'Dubai, Business Bay', 'Hotel/motel'),
('SM225', 'VL14', 'Dubai, Jumeirah Beach', 'Apartman');

-- --------------------------------------------------------

--
-- Table structure for table `smestajna_jedinca`
--

CREATE TABLE `smestajna_jedinca` (
  `sifra_smestajne_jedinice` varchar(8) NOT NULL,
  `sifra_smestaja` varchar(8) NOT NULL,
  `naziv_jedinice` varchar(200) NOT NULL,
  `kapacitet` int(11) NOT NULL,
  `cena` int(11) NOT NULL,
  `tip_jedinice` enum('Jednosoban','Dvosoban','Trosoban','Hotelska soba','Hotelska soba - Apartman 2.0','Hotelska soba - Apartman 3.0','') NOT NULL,
  `status_jedinice` enum('Rezervisano','Slobodno','','') NOT NULL,
  `slika` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `smestajna_jedinca`
--

INSERT INTO `smestajna_jedinca` (`sifra_smestajne_jedinice`, `sifra_smestaja`, `naziv_jedinice`, `kapacitet`, `cena`, `tip_jedinice`, `status_jedinice`, `slika`) VALUES
('SJ01', 'SM101', 'Apartman Boba', 4, 95, 'Dvosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ02', 'SM103', 'Stan 1 ', 4, 110, 'Dvosoban', 'Slobodno', 'slike/stan.jpg'),
('SJ03', 'SM201', 'Apartman Ljubičica', 2, 85, 'Jednosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ04', 'SM101', 'Apartman Detelina', 2, 60, 'Jednosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ05', 'SM111', 'Apartman Kula', 2, 55, 'Jednosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ06', 'SM111', 'Apartman Nišava', 4, 85, 'Dvosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ07', 'SM112', 'Stan 2', 4, 95, 'Dvosoban', 'Slobodno', 'slike/stan.jpg'),
('SJ08', 'SM113', 'Vila Milena', 6, 160, 'Trosoban', 'Slobodno', 'slike/vila.jpg'),
('SJ09', 'SM121', 'Apartman Zlatnik', 2, 70, 'Jednosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ10', 'SM121', 'Apartman Jezero', 4, 110, 'Dvosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ11', 'SM122', 'Stan ZL', 4, 120, 'Dvosoban', 'Slobodno', 'slike/stan.jpg'),
('SJ12', 'SM123', 'Vila Zlatibor', 8, 220, 'Trosoban', 'Slobodno', 'slike/vila.jpg'),
('SJ13', 'SM124', 'Hotel Mona soba 101', 2, 120, 'Jednosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ14', 'SM124', 'Hotel Mona soba 102', 2, 120, 'Jednosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ15', 'SM124', 'Hotel Mona soba 201', 3, 160, 'Dvosoban', 'Rezervisano', 'slike/hotel.jpg'),
('SJ16', 'SM124', 'Hotel Mona soba 202', 3, 160, 'Dvosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ17', 'SM124', 'Hotel Mona soba 301', 4, 210, 'Trosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ18', 'SM201', 'Apartman Knez', 4, 130, 'Dvosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ19', 'SM203', 'Kuća Zemun', 6, 180, 'Trosoban', 'Slobodno', 'slike/kuca.jpg'),
('SJ20', 'SM204', 'Hotel Slavija soba 101', 2, 150, 'Jednosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ21', 'SM204', 'Hotel Slavija soba 102', 2, 150, 'Jednosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ22', 'SM204', 'Hotel Slavija soba 201', 3, 190, 'Dvosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ23', 'SM204', 'Hotel Slavija soba 202', 3, 190, 'Dvosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ24', 'SM204', 'Hotel Slavija soba 301', 4, 240, 'Trosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ25', 'SM205', 'Apartman Dunav', 2, 90, 'Jednosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ500027', 'SM205', 'Apartman Kula', 4, 140, 'Dvosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ500028', 'SM221', 'Apartman Kalifa', 2, 220, 'Jednosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ500029', 'SM221', 'Apartman Šeik', 4, 320, 'Dvosoban', 'Slobodno', 'slike/apartman.jpg'),
('SJ500030', 'SM222', 'Stan Dubai', 4, 360, 'Dvosoban', 'Slobodno', 'slike/stan.jpg'),
('SJ500031', 'SM223', 'Vila King', 10, 850, 'Trosoban', 'Slobodno', 'slike/vila.jpg'),
('SJ500032', 'SM224', 'Hotel Business Bay soba 101', 2, 300, 'Jednosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ500033', 'SM224', 'Hotel Business Bay soba 102', 2, 300, 'Jednosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ500034', 'SM224', 'Hotel Business Bay soba 201', 3, 420, 'Dvosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ500035', 'SM224', 'Hotel Business Bay soba 202', 3, 420, 'Dvosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ500036', 'SM224', 'Hotel Business Bay soba 301', 4, 520, 'Trosoban', 'Slobodno', 'slike/hotel.jpg'),
('SJ500037', 'SM225', 'Apartman Gold', 2, 260, 'Jednosoban', 'Rezervisano', 'slike/apartman.jpg'),
('SJ500038', 'SM225', 'Apartman Silver', 4, 360, 'Dvosoban', 'Slobodno', 'slike/apartman.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `uplata`
--

CREATE TABLE `uplata` (
  `sifra_uplate` varchar(8) NOT NULL,
  `sifra_rezervacije` varchar(8) NOT NULL,
  `iznos` int(11) NOT NULL,
  `datum_uplate` date NOT NULL,
  `nacin_uplate` enum('Visa','Mastercard','Debit','PayPall','Cavocard') NOT NULL,
  `status_uplate` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `uplata`
--

INSERT INTO `uplata` (`sifra_uplate`, `sifra_rezervacije`, `iznos`, `datum_uplate`, `nacin_uplate`, `status_uplate`) VALUES
('U001', 'R001', 520, '2026-01-14', 'Visa', 'Plaćeno'),
('U001', 'R002', 3520, '2026-01-14', 'Debit', 'Plaćeno');

-- --------------------------------------------------------

--
-- Table structure for table `vlasnik`
--

CREATE TABLE `vlasnik` (
  `sifra_vlasnika` varchar(8) NOT NULL,
  `ime_prezime_vlasnika` varchar(55) NOT NULL,
  `broj_telefona` varchar(15) NOT NULL,
  `email` varchar(55) NOT NULL,
  `maticni_broj` char(13) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vlasnik`
--

INSERT INTO `vlasnik` (`sifra_vlasnika`, `ime_prezime_vlasnika`, `broj_telefona`, `email`, `maticni_broj`) VALUES
('VL1', 'Marko Jovanovic', '0601234567', 'marko@gmail.com', '0101990123456'),
('VL10', 'Luka Mitrovic', '0690123456', 'luka@gmail.com', '1010900123456'),
('VL11', 'Mahmut Vasic', '0601112223', 'mahmut@gmail.com', '1111890123456'),
('VL12', 'Mehemet Djordjevic', '0612223334', 'mehmet@gmail.com', '1212880123456'),
('VL13', 'Sulejman Radovanovic', '0623334445', 'sule@gmail.com', '1313870123456'),
('VL14', 'Selim Simic', '0634445556', 'selim@gmail.com', '1414860123456'),
('VL2', 'Nikola Petrovic', '0612345678', 'nikola@gmail.com', '0202980123456'),
('VL3', 'Ana Markovic', '0623456789', 'ana@gmail.com', '0303970123456'),
('VL4', 'Jelena Nikolic', '0634567890', 'jelena@gmail.com', '0404960123456'),
('VL5', 'Stefan Ilic', '0645678901', 'stefan@gmail.com', '0505950123456'),
('VL6', 'Milica Pavlovic', '0656789012', 'milica@gmail.com', '0606940123456'),
('VL7', 'Ivana Ristic', '0667890123', 'ivana@gmail.com', '0707930123456'),
('VL8', 'Dusan Stojanovic', '0678901234', 'dusan@gmail.com', '0808920123456'),
('VL9', 'Tamara Kovacevic', '0689012345', 'tamara@gmail.com', '0909910123456');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `klijent`
--
ALTER TABLE `klijent`
  ADD PRIMARY KEY (`sifra_klijenta`),
  ADD UNIQUE KEY `lozinka` (`lozinka`);

--
-- Indexes for table `smestaj`
--
ALTER TABLE `smestaj`
  ADD PRIMARY KEY (`sifra_smestaja`),
  ADD KEY `sifra_vlasnika` (`sifra_vlasnika`);

--
-- Indexes for table `smestajna_jedinca`
--
ALTER TABLE `smestajna_jedinca`
  ADD PRIMARY KEY (`sifra_smestajne_jedinice`),
  ADD KEY `sifra_smestaja` (`sifra_smestaja`);

--
-- Indexes for table `vlasnik`
--
ALTER TABLE `vlasnik`
  ADD PRIMARY KEY (`sifra_vlasnika`),
  ADD UNIQUE KEY `maticni_broj` (`maticni_broj`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
