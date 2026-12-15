-- phpMyAdmin SQL Dump
-- version 5.2.2deb1+deb13u1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 13, 2026 at 11:13 AM
-- Server version: 11.8.6-MariaDB-0+deb13u1 from Debian
-- PHP Version: 8.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shopping2`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `ID` int(11) NOT NULL,
  `C` int(11) NOT NULL DEFAULT 0,
  `Name` varchar(250) NOT NULL DEFAULT '',
  `Picture` varchar(250) NOT NULL DEFAULT '',
  `Type` int(11) NOT NULL DEFAULT 0,
  `Description` tinytext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_turkish_ci COMMENT='Category';

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`ID`, `C`, `Name`, `Picture`, `Type`, `Description`) VALUES
(0, 0, 'Shopping', '', 0, 'Shopping'),
(1, 0, 'Kategori 1', '', 0, 'Deneme Kategorisi. Deneme Kategorisi. Deneme Kategorisi. Deneme Kategorisi. Deneme Kategorisi. Deneme Kategorisi. Deneme Kategorisi. Deneme Kategorisi.');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `ID` int(11) NOT NULL,
  `CID` int(11) NOT NULL DEFAULT 0,
  `ND` date NOT NULL DEFAULT '0000-00-00',
  `UD` date NOT NULL DEFAULT '0000-00-00',
  `N1` varchar(100) NOT NULL DEFAULT '',
  `N2` varchar(100) NOT NULL DEFAULT '',
  `N3` varchar(100) NOT NULL DEFAULT '',
  `N4` varchar(100) NOT NULL DEFAULT '',
  `N5` varchar(100) NOT NULL DEFAULT '',
  `N6` varchar(100) NOT NULL DEFAULT '',
  `N7` varchar(100) NOT NULL DEFAULT '',
  `N8` varchar(50) NOT NULL DEFAULT '',
  `Cost` double NOT NULL,
  `CostType` varchar(50) NOT NULL,
  `Stok` varchar(50) NOT NULL DEFAULT '',
  `P1` varchar(50) NOT NULL DEFAULT '',
  `P2` varchar(50) NOT NULL DEFAULT '',
  `P3` varchar(50) NOT NULL DEFAULT '',
  `PDF` varchar(100) NOT NULL,
  `Description` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_turkish_ci COMMENT='Product';

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`ID`, `CID`, `ND`, `UD`, `N1`, `N2`, `N3`, `N4`, `N5`, `N6`, `N7`, `N8`, `Cost`, `CostType`, `Stok`, `P1`, `P2`, `P3`, `PDF`, `Description`) VALUES
(1, 1, '2026-10-13', '2026-10-13', 'Ürün 858', 'Ürün Alt Adı 607', 'Ürün Türü 272', 'Ürün Alt Türü 493', 'Model Adı 748', '341448', '13.10.2026', 'Markası794', 3834, '₺', '6', '', 'cpu.2.gif', 'cpu.3.gif', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `C` (`C`),
  ADD KEY `Name` (`Name`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `ID` (`ID`),
  ADD KEY `CID` (`CID`),
  ADD KEY `N1` (`N1`),
  ADD KEY `N6` (`N6`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
