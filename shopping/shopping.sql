-- phpMyAdmin SQL Dump
-- version 5.2.2deb1+deb13u1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 13, 2026 at 11:11 AM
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
-- Database: `shopping`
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
(0, 0, 'Shopping', '', 0, 'password'),
(33, 70, 'Kristaller', 'kat.quartz.gif', 0, 'Kristaller'),
(75, 74, '5x20 Şase Tipi', 'JF-204.gif', 0, '5x20 Şase Tipi'),
(72, 70, 'Box Header', 'kat.kon.box.gif', 0, 'Box header, erkek IDC'),
(74, 70, 'Sigorta Yuvaları', 'kat.fuse.gif', 0, 'Sigorta Yuvalararı'),
(70, 312, 'Konnektör', 'kat.kon.gif', 0, 'Konnektörler'),
(71, 70, 'IDC Konnektörler', 'kat.kon.idc.gif', 0, 'IDC konnektörler rler ve box headerlar'),
(67, 33, 'HC-49S', 'kat.quartz.s.gif', 1, 'HC-49S'),
(46, 87, 'Diğer Çeşitler 1111', '', 0, 'Diğer çeşitli katagori. Diğer çeşitli katagori. Diğer çeşitli katagori. Diğer çeşitli katagori. Diğer çeşitli katagori. Diğer çeşitli katagori. Diğer çeşitli katagori. '),
(47, 63, 'Çeşitler 21', '', 0, 'Çeşitler 21'),
(48, 63, 'Diğer Çeşitler 45', '', 0, 'Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 Diğer Çeşitler 45 '),
(127, 70, 'Let Kategori Adı 01', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(51, 63, 'Diğer Çeşitler 6', '', 0, 'Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 Diğer Çeşitler 7 '),
(52, 63, 'Diğer Çeşitler 7', '', 0, 'Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7Diğer Çeşitler 7'),
(53, 63, 'Diğer Çeşitler 8', '', 0, 'Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 Diğer Çeşitler 8 '),
(54, 63, 'Diğer Çeşitler 9', '', 0, 'Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 Diğer Çeşitler 9 '),
(55, 63, 'Diğer Çeşitler 10', '', 0, 'Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 Diğer Çeşitler 10 '),
(56, 63, 'Diğer Çeşitler 11', '', 0, 'Diğer Çeşitler 11 Diğer Çeşitler 11 Diğer Çeşitler 11 Diğer Çeşitler 11 Diğer Çeşitler 11 Diğer Çeşitler 11 Diğer Çeşitler 11 Diğer Çeşitler 11 '),
(63, 0, 'Diğer Çeşitler 1511', '', 0, 'Diğer Çeşitler 15 Diğer Çeşitler 15Diğer Çeşitler 15 Diğer Çeşitler 15Diğer Çeşitler 15 Diğer Çeşitler 15Diğer Çeşitler 15 Diğer Çeşitler 15Diğer Çeşitler 15 Diğer Çeşitler 15'),
(73, 98, 'JU1-JU2', 'kat.quartz.ju1.gif', 0, 'JU1-JU2'),
(68, 33, 'HC49-U', 'kat.quartz.u.gif', 0, 'HC49-U'),
(69, 52, 'Yüzeye Montaj Kristaller', 'kat.quartz.smd.gif', 0, 'Yüzeye Montaj KristallerYüzeye Montaj KristallerYüzeye Montaj KristallerYüzeye Montaj KristallerYüzeye Montaj KristallerYüzeye Montaj KristallerYüzeye Montaj KristallerYüzeye Montaj KristallerYüzeye Montaj Kristaller'),
(231, 85, 'Kategori 235', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(83, 0, 'Power Supply 2', 'kat.adaptor.gif', 0, 'Power Supply, Adapt?rler, trafolu adapt?rler, meanwell smps ler'),
(84, 0, 'Potansiyometreler', 'kat.potans.gif', 0, 'Potansiyometreler, ?ok turlu potansiyometreler, linear potansiyometreler, logaritmik potansiyometreler'),
(85, 0, 'Kondansatörler', 'kat.kondansator.gif', 0, 'multilayer, polyester kondansatorler,multilayer, polyester kondansatorler,multilayer, polyester kondansatorler,multilayer, polyester kondansatorler,'),
(86, 0, 'Trimpotlar', 'kat.trimpot.gif', 0, 'Trimpotlar'),
(87, 0, 'Diyotlar', 'kat.diyot.gif', 0, 'Diyotlar'),
(89, 172, 'DELETE 121', 'kat.lcd.gif', 0, 'delete 12 delete 12 delete 12 delete 12 delete 12 delete 12 delete 12 delete 12 delete 12 delete 12 delete 12 delete 12 delete 12 '),
(91, 0, 'Roleler', 'kat.role.gif', 0, 'Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler Roleler '),
(289, 101, 'Kategori 103', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(93, 0, 'Soketler', 'kat.soket.gif', 0, 'Soketler'),
(94, 140, 'DC/DC Converter', 'kat.converter.gif', 1, 'DC/DC ConverterDC/DC ConverterDC/DC ConverterDC/DC ConverterDC/DC ConverterDC/DC ConverterDC/DC ConverterDC/DC ConverterDC/DC Converter'),
(95, 0, 'Led', 'kat.led.gif', 0, 'Led'),
(97, 0, 'Switch', 'kat.switch.gif', 0, 'Switch'),
(98, 0, 'Filtre', 'kat.filtre.gif', 0, 'Filtre'),
(101, 0, 'Jack', 'kat.jack.gif', 1, 'Jack'),
(104, 93, 'Alt Soket 1', '', 1, 'fwecsdcfsdcfsdxcfdscfdsv s fs fsdf '),
(105, 104, 'Alt sOKET 2', '', 1, 'SD SD DS DS DS DS DS'),
(109, 86, 'Delete 10', '', 0, 'Uzun ürün açıklaması Uzun ürün açıklaması Uzun ürün açıklaması Uzun ürün açıklaması Uzun ürün açıklaması Uzun ürün açıklaması Uzun ürün açıklaması Uzun ürün açıklaması '),
(110, 86, 'Konnektörler2', '', 0, 'Uzun ürün açıklaması'),
(265, 140, 'Kategori 467', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(266, 87, 'Kategori 212', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(264, 140, 'Kategori 572', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(215, 98, 'Kategori 772', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(140, 0, 'Kategori Adı', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(263, 98, 'Kategori 448', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(262, 98, 'Kategori 115', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(260, 75, 'Kategori 895', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(259, 101, 'Kategori 869', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(328, 95, 'Kategori 403', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(347, 101, 'Kategori 734', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(390, 73, 'Kategori 179', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(367, 95, 'Kategori 826', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(255, 140, 'Kategori 610', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(253, 105, 'Kategori 203', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(252, 98, 'Kategori 329', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(251, 98, 'Kategori 312', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(247, 95, 'Kategori 178', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(248, 72, 'Kategori 253', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(249, 101, 'Kategori 907', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(327, 95, 'Kategori 371', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(365, 73, 'Kategori 456', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(239, 97, 'Kategori 391', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(250, 101, 'Kategori 798', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(222, 86, 'Kategori 981', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(225, 93, 'Kategori 170', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(226, 86, 'Kategori 352', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(227, 86, 'Kategori 515', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(228, 86, 'Kategori 515', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(229, 86, 'Kategori 515', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(439, 84, 'Kategori 542', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(233, 98, 'Kategori 280', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(234, 70, 'Kategori 393', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(172, 0, 'Kategori Adı', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(242, 73, 'Kategori 716', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(243, 97, 'Kategori 137', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(240, 72, 'Kategori 824', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(472, 91, 'Kategori 115', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(236, 140, 'Kategori 917', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(237, 98, 'Kategori 823', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(216, 86, 'Kategori 129', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(217, 87, 'Kategori 260', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(218, 87, 'Kategori 974', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(352, 87, 'Kategori 805', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(346, 101, 'Kategori 815', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(291, 0, 'Kategori 338', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(467, 75, 'Kategori 327', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(271, 101, 'Kategori 992', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(272, 98, 'Kategori 789', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(273, 98, 'Kategori 646', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(391, 63, 'Kategori 334', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(275, 234, 'Kategori 981', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(276, 101, 'Kategori 170', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(277, 101, 'Kategori 887', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(288, 101, 'Kategori 415', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(348, 98, 'Kategori 241', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(281, 98, 'Kategori 559', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(282, 98, 'Kategori 539', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(290, 101, 'Kategori 494', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(292, 87, 'Kategori 269', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(293, 87, 'Kategori 782', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(364, 359, 'Kategori 828', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(297, 291, 'Kategori 654', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(333, 95, 'Kategori 758', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(299, 98, 'Kategori 837', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(300, 172, 'Kategori 802', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(301, 172, 'Kategori 682', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(302, 95, 'Kategori 519', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(369, 72, 'Kategori 700', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(304, 84, 'Kategori 780', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(305, 97, 'Kategori 982', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(306, 97, 'Kategori 237', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(307, 97, 'Kategori 821', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(308, 0, 'Kategori 842', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(309, 308, 'Kategori 649', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(392, 63, 'Kategori 129', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(312, 101, 'Kategori 204', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(314, 312, 'Kategori 856', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(441, 95, 'Kategori 505', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(316, 95, 'Kategori 886', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(317, 95, 'Kategori 593', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(318, 308, 'Kategori 499', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(319, 308, 'Kategori 499', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(372, 83, 'Kategori 372', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(373, 83, 'Kategori 129', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(389, 73, 'Kategori 891', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(324, 308, 'Kategori 582', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(325, 308, 'Kategori 582', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(326, 308, 'Kategori 582', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(334, 95, 'Kategori 758', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(368, 95, 'Kategori 826', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(361, 83, 'Kategori 974', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(359, 0, 'Kategori 358', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(382, 72, 'Kategori 537', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(381, 87, 'Kategori 624', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(362, 83, 'Kategori 619', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(342, 140, 'Kategori 168', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(371, 83, 'Kategori 361', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(370, 72, 'Kategori 771', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(440, 91, 'Kategori 955', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(396, 73, 'Kategori 127', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(397, 73, 'Kategori 691', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(398, 95, 'Kategori 912', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(399, 95, 'Kategori 783', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(438, 101, 'Kategori 479', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(473, 0, 'Kategori 805', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(474, 0, 'Kategori 997', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(475, 0, 'Kategori 150', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(476, 0, 'Kategori 707', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(477, 0, 'Kategori 676', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(478, 476, 'Kategori 133', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(479, 0, 'Kategori 216', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(480, 0, 'Kategori 475', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(413, 101, 'Kategori 654', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(415, 98, 'Kategori 567', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(416, 98, 'Kategori 567', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(417, 95, 'Kategori 779', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(418, 95, 'Kategori 779', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(419, 95, 'Kategori 779', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(420, 95, 'Kategori 779', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(421, 95, 'Kategori 779', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(422, 95, 'Kategori 779', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(423, 95, 'Kategori 779', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(424, 101, 'Kategori 853', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(425, 101, 'Kategori 410', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(426, 101, 'Kategori 410', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(436, 101, 'Kategori 261', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(435, 85, 'Kategori 976', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(434, 85, 'Kategori 353', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(432, 85, 'Kategori 204', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(433, 85, 'Kategori 719', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(471, 91, 'Kategori 115', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(470, 98, 'Kategori 443', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(468, 75, 'Kategori 148', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(469, 75, 'Kategori 541', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(447, 83, 'Kategori 573', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(448, 83, 'Kategori 573', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(449, 91, 'Kategori 896', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(450, 91, 'Kategori 896', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(451, 308, 'Kategori 581', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(452, 308, 'Kategori 581', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(453, 308, 'Kategori 581', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(454, 308, 'Kategori 581', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(455, 85, 'Kategori 294', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(456, 52, 'Kategori 706', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(457, 52, 'Kategori 316', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(458, 52, 'Kategori 270', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(459, 97, 'Kategori 796', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(460, 85, 'Kategori 135', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(461, 85, 'Kategori 391', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(462, 86, 'Kategori 727', '', 1, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(464, 101, 'Kategori 889', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.'),
(465, 95, 'Kategori 267', '', 0, 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.');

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
(19172, 74, '2026-09-29', '2026-10-04', 'Ürün Adı 248', 'Ürün Alt Adı 169', 'Ürün Türü 623', 'Ürün Alt Türü 868', 'Model Adı 656', 'Seri No 909989', '29.09.2026', 'Markası922', 1837, '$', '2', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19152, 72, '2009-01-04', '2026-10-04', 'ALTERS53', 'alter', 'alter', 'alter', 'ALTER', 'ALT123123', '1', '1', 23.8, 'TL', '-1', 'kat.filtre.gif', '1', '1', '1', '1'),
(19154, 33, '2009-07-06', '2026-09-29', 'WWWWW', 'w', '', '', '', '12345', '', '', 25.8, '$', '100', '', '', '', '', 'frft'),
(19155, 105, '2009-09-16', '2026-09-29', 'fffffff', 'ASLKASLKJ ', 'LASJKDKL', 'SDLFKJ', 'DSKLFJ', 'DC', '123', '', 23, '$', '100', '', '', '', '', 'EERFER FE R ER FER EERFER FE R ER FER EERFER FE R ER FER EERFER FE R ER FER EERFER FE R ER FER '),
(19157, 52, '2009-09-21', '2026-10-04', 'TEST3', '', '', '', '', '', '', '', 123, 'YEN', '100', '', '', '', '', 'asdasd'),
(19341, 222, '2026-10-11', '2026-10-11', 'Ürün Adı 888', 'Ürün Alt Adı 608', 'Ürün Türü 959', 'Ürün Alt Türü 332', 'Model Adı 346', 'Seri No 692134', '11.10.2026', 'Markası294', 3189, '₺', '29', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19347, 127, '2026-10-11', '2026-10-11', 'Ürün Adı 373', 'Ürün Alt Adı 906', 'Ürün Türü 525', 'Ürün Alt Türü 703', 'Model Adı 218', 'Seri No 532788', '11.10.2026', 'Markası955', 8060, '₺', '48', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19161, 71, '2009-09-21', '2026-10-04', 'ALT TEST 8', '2', '2', '2', '2', '2', '2', '2', 24, 'TL', '100', '', '', '', '', ''),
(19162, 72, '2009-09-21', '2026-10-03', 'TEST5', '', '', '', '', '', '', '', 34, 'TL', '100', '', '', '', '', 'asdsa as as '),
(19164, 73, '2009-09-21', '2009-10-01', 'WWWWW11', '', '', '', '', '123123123', '', '', 33.5, '$', '100', '', '', '', '', 'asa as as as '),
(19165, 94, '2009-09-21', '2026-10-03', 'TEST133', 'Ürün Alt Adı 169', 'Ürün Türü 623', '', '', '', '', '', 19.43, 'YEN', '100', '', '', '', '', 'as as as as '),
(19242, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 739', 'Ürün Alt Adı 527', 'Ürün Türü 763', 'Ürün Alt Türü 377', 'Model Adı 938', 'Seri No 709548', '04.10.2026', 'Markası728', 1585, '₺', '8', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19170, 70, '2026-09-29', '2026-10-09', '8', '8', '8', '8', '8', '8', '8', '8', 8, '$', '8', '', '', '', '8', '8888888'),
(19171, 70, '2026-09-29', '2026-09-29', 'Ürün Adı 232', 'Ürün Alt Adı 603', 'Ürün Türü 462', 'Ürün Alt Türü 643', 'Model Adı 560', 'Seri No 874764', '29.09.2026', 'Markası925', 9799, '$', '36', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19295, 51, '2026-10-04', '2026-10-04', 'Ürün Adı 924', 'Ürün Alt Adı 443', 'Ürün Türü 493', 'Ürün Alt Türü 144', 'Model Adı 383', 'Seri No 123738', '04.10.2026', 'Markası877', 1202, '₺', '20', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19227, 51, '2026-09-29', '2026-09-29', 'Ürün Adı 890', 'Ürün Alt Adı 941', 'Ürün Türü 398', 'Ürün Alt Türü 200', 'Model Adı 293', 'Seri No 618166', '29.09.2026', 'Markası560', 1823, '$', '39', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19173, 72, '2026-09-29', '2026-09-29', 'Ürün Adı 390', 'Ürün Alt Adı 537', 'Ürün Türü 500', 'Ürün Alt Türü 811', 'Model Adı 693', 'Seri No 688854', '29.09.2026', 'Markası386', 4683, '$', '49', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19174, 52, '2026-09-29', '2026-09-29', 'Ürün Adı 989', 'Ürün Alt Adı 328', 'Ürün Türü 582', 'Ürün Alt Türü 781', 'Model Adı 944', 'Seri No 869186', '29.09.2026', 'Markası943', 1740, '$', '47', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19175, 71, '2026-09-29', '2026-09-29', 'Ürün Adı 761', 'Ürün Alt Adı 612', 'Ürün Türü 382', 'Ürün Alt Türü 706', 'Model Adı 951', 'Seri No 998087', '29.09.2026', 'Markası447', 7641, '$', '26', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19176, 74, '2026-09-29', '2026-10-04', 'Ürün Adı 466', 'Ürün Alt Adı 794', 'Ürün Türü 175', 'Ürün Alt Türü 794', 'Model Adı 404', 'Seri No 193305', '29.09.2026', 'Markası540', 3797, '$', '23', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19177, 75, '2026-09-29', '2026-09-29', 'Ürün Adı 469', 'Ürün Alt Adı 495', 'Ürün Türü 437', 'Ürün Alt Türü 833', 'Model Adı 589', 'Seri No 617628', '29.09.2026', 'Markası495', 1135, '$', '46', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19178, 51, '2026-09-29', '2026-10-12', 'Ürün Adı 594', 'Ürün Alt Adı 287', 'Ürün Türü 459', 'Ürün Alt Türü 977', 'Model Adı 363', 'Seri No 618270', '29.09.2026', 'Markası300', 1053, '$', '7', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19296, 51, '2026-10-04', '2026-10-04', 'Ürün Adı 416', 'Ürün Alt Adı 814', 'Ürün Türü 306', 'Ürün Alt Türü 975', 'Model Adı 199', 'Seri No 826971', '04.10.2026', 'Markası897', 8683, '₺', '32', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19179, 52, '2026-09-29', '2026-09-29', 'Ürün Adı 124', 'Ürün Alt Adı 987', 'Ürün Türü 750', 'Ürün Alt Türü 641', 'Model Adı 661', 'Seri No 277971', '29.09.2026', 'Markası406', 7901, '$', '41', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19180, 70, '2026-09-29', '2026-09-29', 'Ürün Adı 334', 'Ürün Alt Adı 380', 'Ürün Türü 979', 'Ürün Alt Türü 355', 'Model Adı 336', 'Seri No 631391', '29.09.2026', 'Markası245', 7440, '$', '38', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19181, 72, '2026-09-29', '2026-09-29', 'Ürün Adı 204', 'Ürün Alt Adı 551', 'Ürün Türü 693', 'Ürün Alt Türü 856', 'Model Adı 181', 'Seri No 970291', '29.09.2026', 'Markası815', 9456, '$', '14', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19182, 75, '2026-09-29', '2026-09-29', 'Ürün Adı 481', 'Ürün Alt Adı 434', 'Ürün Türü 374', 'Ürün Alt Türü 223', 'Model Adı 386', 'Seri No 300759', '29.09.2026', 'Markası604', 5807, '$', '21', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19183, 86, '2026-09-29', '2026-09-29', 'Ürün Adı 487', 'Ürün Alt Adı 908', 'Ürün Türü 580', 'Ürün Alt Türü 451', 'Model Adı 630', 'Seri No 496431', '29.09.2026', 'Markası816', 1423, '$', '35', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19184, 48, '2026-09-29', '2026-09-29', 'Ürün Adı 861', 'Ürün Alt Adı 724', 'Ürün Türü 506', 'Ürün Alt Türü 658', 'Model Adı 238', 'Seri No 381771', '29.09.2026', 'Markası902', 9742, '$', '43', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19186, 84, '2026-09-29', '2026-09-29', 'Ürün Adı 765', 'Ürün Alt Adı 249', 'Ürün Türü 862', 'Ürün Alt Türü 861', 'Model Adı 930', 'Seri No 341311', '29.09.2026', 'Markası430', 8028, '$', '43', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19187, 63, '2026-09-29', '2026-09-29', 'Ürün Adı 773', 'Ürün Alt Adı 197', 'Ürün Türü 197', 'Ürün Alt Türü 533', 'Model Adı 601', 'Seri No 299239', '29.09.2026', 'Markası768', 4010, '$', '5', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19188, 47, '2026-09-29', '2026-10-04', 'Ürün Adı 211', 'Ürün Alt Adı 876', 'Ürün Türü 793', 'Ürün Alt Türü 350', 'Model Adı 210', 'Seri No 140008', '29.09.2026', 'Markası763', 1169, '$', '16', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19189, 67, '2026-09-29', '2026-09-29', 'Ürün Adı 603', 'Ürün Alt Adı 635', 'Ürün Türü 996', 'Ürün Alt Türü 696', 'Model Adı 839', 'Seri No 295872', '29.09.2026', 'Markası933', 4043, '$', '45', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19190, 98, '2026-09-29', '2026-10-04', 'Ürün Adı 254', 'Ürün Alt Adı 713', 'Ürün Türü 574', 'Ürün Alt Türü 697', 'Model Adı 184', 'Seri No 978966', '29.09.2026', 'Markası370', 8597, '$', '33', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19191, 73, '2026-09-29', '2026-10-04', 'Ürün Adı 533', 'Ürün Alt Adı 138', 'Ürün Türü 166', 'Ürün Alt Türü 221', 'Model Adı 106', 'Seri No 248371', '29.09.2026', 'Markası355', 6098, '$', '44', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19192, 75, '2026-09-29', '2026-09-29', 'Ürün Adı 249', 'Ürün Alt Adı 358', 'Ürün Türü 975', 'Ürün Alt Türü 638', 'Model Adı 465', 'Seri No 885168', '29.09.2026', 'Markası104', 4555, '$', '45', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19240, 94, '2026-10-03', '2026-10-03', 'Ürün Adı 3', 'Ürün Alt Adı 3', 'Ürün Türü 3', 'Ürün Alt Türü 3', 'Model Adı 3', 'Seri No 294046', '03.10.2026', 'Markası345', 1039, '₺', '37', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19194, 89, '2026-09-29', '2026-09-29', 'Ürün Adı 874', 'Ürün Alt Adı 103', 'Ürün Türü 966', 'Ürün Alt Türü 686', 'Model Adı 275', 'Seri No 423652', '29.09.2026', 'Markası811', 5905, '$', '29', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19195, 73, '2026-09-29', '2026-09-29', 'Ürün Adı 264', 'Ürün Alt Adı 355', 'Ürün Türü 780', 'Ürün Alt Türü 618', 'Model Adı 510', 'Seri No 224638', '29.09.2026', 'Markası490', 4841, '$', '29', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19277, 89, '2026-10-04', '2026-10-04', 'Ürün Adı 885', 'Ürün Alt Adı 729', 'Ürün Türü 651', 'Ürün Alt Türü 264', 'Model Adı 544', 'Seri No 718057', '04.10.2026', 'Markası795', 4919, '₺', '20', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19197, 71, '2026-09-29', '2026-09-29', 'Ürün Adı 321', 'Ürün Alt Adı 423', 'Ürün Türü 248', 'Ürün Alt Türü 936', 'Model Adı 262', 'Seri No 872178', '29.09.2026', 'Markası342', 4711, '$', '40', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19231, 33, '2026-10-02', '2026-10-09', 'Ürün Adı 910', 'Ürün Alt Adı 243', 'Ürün Türü 771', 'Ürün Alt Türü 366', 'Model Adı 324', 'Seri No 875701', '02.10.2026', 'Markası599', 8604, '$', '32', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19198, 83, '2026-09-29', '2026-09-29', 'Ürün Adı 910', 'Ürün Alt Adı 615', 'Ürün Türü 159', 'Ürün Alt Türü 254', 'Model Adı 227', 'Seri No 793701', '29.09.2026', 'Markası902', 3948, '$', '4', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19199, 46, '2026-09-29', '2026-10-05', 'Ürün Adı 8461', 'Ürün Alt Adı 515', 'Ürün Türü 111', 'Ürün Alt Türü 300', 'Model Adı 770', 'Seri No 785626', '29.09.2026', 'Markası769', 1364, '$', '9', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19200, 46, '2026-09-29', '2026-09-29', 'Ürün Adı 966', 'Ürün Alt Adı 248', 'Ürün Türü 279', 'Ürün Alt Türü 807', 'Model Adı 968', 'Seri No 312439', '29.09.2026', 'Markası327', 3270, '$', '18', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19249, 55, '2026-10-04', '2026-10-04', 'Ürün Adı 230', 'Ürün Alt Adı 145', 'Ürün Türü 557', 'Ürün Alt Türü 340', 'Model Adı 896', 'Seri No 697159', '04.10.2026', 'Markası141', 9844, '₺', '3', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19202, 54, '2026-09-29', '2026-09-29', 'Ürün Adı 139', 'Ürün Alt Adı 192', 'Ürün Türü 337', 'Ürün Alt Türü 868', 'Model Adı 486', 'Seri No 470280', '29.09.2026', 'Markası764', 7365, '$', '19', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19203, 55, '2026-09-29', '2026-10-04', 'Ürün Adı 119', 'Ürün Alt Adı 287', 'Ürün Türü 702', 'Ürün Alt Türü 815', 'Model Adı 111', 'Seri No 276652', '29.09.2026', 'Markası775', 7669, '$', '49', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19204, 56, '2026-09-29', '2026-09-29', 'Ürün Adı 692', 'Ürün Alt Adı 305', 'Ürün Türü 670', 'Ürün Alt Türü 625', 'Model Adı 241', 'Seri No 359755', '29.09.2026', 'Markası595', 4987, '$', '28', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19299, 68, '2026-10-04', '2026-10-04', 'Ürün Adı 518', 'Ürün Alt Adı 519', 'Ürün Türü 175', 'Ürün Alt Türü 683', 'Model Adı 444', 'Seri No 705721', '04.10.2026', 'Markası604', 6639, '₺', '27', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19206, 53, '2026-09-29', '2026-09-29', 'Ürün Adı 478', 'Ürün Alt Adı 177', 'Ürün Türü 605', 'Ürün Alt Türü 604', 'Model Adı 552', 'Seri No 444587', '29.09.2026', 'Markası700', 5575, '$', '16', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19207, 74, '2026-09-29', '2026-09-29', 'Ürün Adı 736', 'Ürün Alt Adı 313', 'Ürün Türü 169', 'Ürün Alt Türü 893', 'Model Adı 796', 'Seri No 758347', '29.09.2026', 'Markası766', 9756, '$', '25', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19209, 87, '2026-09-29', '2026-09-29', 'Ürün Adı 484', 'Ürün Alt Adı 456', 'Ürün Türü 837', 'Ürün Alt Türü 810', 'Model Adı 589', 'Seri No 282089', '29.09.2026', 'Markası183', 3597, '$', '45', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19330, 74, '2026-10-05', '2026-10-11', 'Ürün Adı 518', 'Ürün Alt Adı 761', 'Ürün Türü 480', 'Ürün Alt Türü 745', 'Model Adı 321', 'Seri No 383783', '05.10.2026', 'Markası736', 3371, '₺', '34', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19211, 110, '2026-09-29', '2026-09-29', 'Ürün Adı 547', 'Ürün Alt Adı 992', 'Ürün Türü 783', 'Ürün Alt Türü 959', 'Model Adı 974', 'Seri No 670621', '29.09.2026', 'Markası128', 1430, '$', '35', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19230, 33, '2026-10-02', '2026-10-04', 'Ürün Adı 8781', 'Ürün Alt Adı 244', 'Ürün Türü 843', 'Ürün Alt Türü 356', 'Model Adı 635', 'Seri No 627787', '02.10.2026', 'Markası782', 6989, '$', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19212, 110, '2026-09-29', '2026-09-29', 'Ürün Adı 846', 'Ürün Alt Adı 757', 'Ürün Türü 869', 'Ürün Alt Türü 441', 'Model Adı 701', 'Seri No 522692', '29.09.2026', 'Markası537', 8733, '$', '38', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19213, 86, '2026-09-29', '2026-10-05', 'Ürün Adı 796', 'Ürün Alt Adı 656', 'Ürün Türü 691', 'Ürün Alt Türü 509', 'Model Adı 623', '201669', '29.09.2026', 'Markası804', 7218, '$', '1', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19214, 110, '2026-09-29', '2026-09-29', 'Ürün Adı 362', 'Ürün Alt Adı 899', 'Ürün Türü 963', 'Ürün Alt Türü 607', 'Model Adı 707', 'Seri No 610137', '29.09.2026', 'Markası965', 1371, '$', '17', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19215, 109, '2026-09-29', '2026-09-29', 'Ürün Adı 176', 'Ürün Alt Adı 173', 'Ürün Türü 514', 'Ürün Alt Türü 758', 'Model Adı 997', 'Seri No 139452', '29.09.2026', 'Markası420', 8465, '$', '12', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19216, 110, '2026-09-29', '2026-09-29', 'Ürün Adı 205', 'Ürün Alt Adı 950', 'Ürün Türü 225', 'Ürün Alt Türü 160', 'Model Adı 584', 'Seri No 215455', '29.09.2026', 'Markası792', 9638, '$', '41', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19217, 110, '2026-09-29', '2026-09-29', 'Ürün Adı 116', 'Ürün Alt Adı 767', 'Ürün Türü 879', 'Ürün Alt Türü 200', 'Model Adı 532', 'Seri No 155594', '29.09.2026', 'Markası424', 1547, '$', '9', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19218, 109, '2026-09-29', '2026-09-29', 'Ürün Adı 539', 'Ürün Alt Adı 997', 'Ürün Türü 953', 'Ürün Alt Türü 503', 'Model Adı 579', 'Seri No 373947', '29.09.2026', 'Markası270', 1786, '$', '2', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19219, 109, '2026-09-29', '2026-09-29', 'Ürün Adı 673', 'Ürün Alt Adı 300', 'Ürün Türü 615', 'Ürün Alt Türü 124', 'Model Adı 826', 'Seri No 974526', '29.09.2026', 'Markası626', 8650, '$', '26', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19310, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19224, 48, '2026-09-29', '2026-09-29', 'Ürün Adı 562', 'Ürün Alt Adı 735', 'Ürün Türü 726', 'Ürün Alt Türü 283', 'Model Adı 259', 'Seri No 815223', '29.09.2026', 'Markası497', 5843, '$', '48', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19225, 55, '2026-09-29', '2026-10-04', 'Ürün Adı 344', 'Ürün Alt Adı 389', 'Ürün Türü 301', 'Ürün Alt Türü 479', 'Model Adı 783', 'Seri No 219122', '29.09.2026', 'Markası396', 5863, '$', '33', '', '', '', 'default.pdf', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19309, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19294, 51, '2026-10-04', '2026-10-04', 'Ürün Adı 977', 'Ürün Alt Adı 528', 'Ürün Türü 447', 'Ürün Alt Türü 500', 'Model Adı 688', 'Seri No 666306', '04.10.2026', 'Markası793', 2164, '₺', '8', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19288, 101, '2026-10-04', '2026-10-05', 'Ürün Adı 565', 'Ürün Alt Adı 945', 'Ürün Türü 284', 'Ürün Alt Türü 163', 'Model Adı 223', 'Seri No 318857', '04.10.2026', 'Markası311', 4923, '₺', '42', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19289, 85, '2026-10-04', '2026-10-04', 'Ürün Adı 789', 'Ürün Alt Adı 312', 'Ürün Türü 668', 'Ürün Alt Türü 555', 'Model Adı 624', 'Seri No 333347', '04.10.2026', 'Markası836', 1134, '₺', '32', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19290, 51, '2026-10-04', '2026-10-04', 'Ürün Adı 294', 'Ürün Alt Adı 948', 'Ürün Türü 958', 'Ürün Alt Türü 985', 'Model Adı 281', 'Seri No 774792', '04.10.2026', 'Markası663', 8341, '₺', '34', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19236, 33, '2026-10-03', '2026-10-03', 'Ürün Adı 846', 'Ürün Alt Adı 436', 'Ürün Türü 633', 'Ürün Alt Türü 834', 'Model Adı 895', 'Seri No 302533', '03.10.2026', 'Markası555', 992, '₺', '8', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19237, 70, '2026-10-03', '2026-10-03', 'Ürün Adı 276', 'Ürün Alt Adı 958', 'Ürün Türü 975', 'Ürün Alt Türü 505', 'Model Adı 265', 'Seri No 952001', '03.10.2026', 'Markası470', 9212, '₺', '33', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19238, 72, '2026-10-03', '2026-10-03', 'Ürün Adı 608', 'Ürün Alt Adı 332', 'Ürün Türü 523', 'Ürün Alt Türü 393', 'Model Adı 811', 'Seri No 646515', '03.10.2026', 'Markası895', 8816, '₺', '43', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19239, 89, '2026-10-03', '2026-10-03', 'Ürün Adı 792', 'Ürün Alt Adı 698', 'Ürün Türü 993', 'Ürün Alt Türü 532', 'Model Adı 374', 'Seri No 908645', '03.10.2026', 'Markası663', 6455, '₺', '47', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19241, 94, '2026-10-03', '2026-10-03', 'Ürün Adı 844', 'Ürün Alt Adı 118', 'Ürün Türü 831', 'Ürün Alt Türü 768', 'Model Adı 895', 'Seri No 175954', '03.10.2026', 'Markası267', 8739, '₺', '21', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19259, 67, '2026-10-04', '2026-10-04', 'Ürün Adı 519', 'Ürün Alt Adı 830', 'Ürün Türü 922', 'Ürün Alt Türü 400', 'Model Adı 676', 'Seri No 477676', '04.10.2026', 'Markası884', 8113, '₺', '49', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19311, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19284, 68, '2026-10-04', '2026-10-04', 'Ürün Adı 941', 'Ürün Alt Adı 732', 'Ürün Türü 488', 'Ürün Alt Türü 523', 'Model Adı 856', 'Seri No 312706', '04.10.2026', 'Markası762', 3708, '₺', '41', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama mehttp://172.28.168.84/~ferditekin/shopping/img/tl.giftni. Uzun açıklama metni. '),
(19245, 52, '2026-10-04', '2026-10-04', 'Ürün Adı 392', 'Ürün Alt Adı 511', 'Ürün Türü 182', 'Ürün Alt Türü 350', 'Model Adı 215', 'Seri No 683256', '04.10.2026', 'Markası560', 1784, '₺', '35', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19246, 55, '2026-10-04', '2026-10-04', 'Ürün Adı 753', 'Ürün Alt Adı 324', 'Ürün Türü 863', 'Ürün Alt Türü 182', 'Model Adı 638', 'Seri No 701481', '04.10.2026', 'Markası987', 7277, '₺', '21', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19247, 67, '2026-10-04', '2026-10-04', 'Ürün Adı 710', 'Ürün Alt Adı 643', 'Ürün Türü 797', 'Ürün Alt Türü 261', 'Model Adı 599', 'Seri No 392306', '04.10.2026', 'Markası134', 7834, '₺', '24', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19248, 67, '2026-10-04', '2026-10-04', 'Ürün Adı 710', 'Ürün Alt Adı 643', 'Ürün Türü 797', 'Ürün Alt Türü 261', 'Model Adı 599', 'Seri No 392306', '04.10.2026', 'Markası134', 7834, '₺', '24', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19250, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 872', 'Ürün Alt Adı 256', 'Ürün Türü 795', 'Ürün Alt Türü 832', 'Model Adı 278', 'Seri No 428299', '04.10.2026', 'Markası193', 4200, '₺', '3', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19251, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 737', 'Ürün Alt Adı 923', 'Ürün Türü 927', 'Ürün Alt Türü 732', 'Model Adı 676', 'Seri No 859401', '04.10.2026', 'Markası770', 1553, '₺', '1', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19252, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 737', 'Ürün Alt Adı 923', 'Ürün Türü 927', 'Ürün Alt Türü 732', 'Model Adı 676', 'Seri No 859401', '04.10.2026', 'Markası770', 1553, '₺', '1', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19253, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 854', 'Ürün Alt Adı 895', 'Ürün Türü 146', 'Ürün Alt Türü 147', 'Model Adı 389', 'Seri No 468575', '04.10.2026', 'Markası687', 3903, '₺', '15', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19297, 51, '2026-10-04', '2026-10-04', 'Ürün Adı 635', 'Ürün Alt Adı 222', 'Ürün Türü 663', 'Ürün Alt Türü 128', 'Model Adı 144', 'Seri No 119895', '04.10.2026', 'Markası916', 7513, '₺', '11', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19298, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 806', 'Ürün Alt Adı 228', 'Ürün Türü 771', 'Ürün Alt Türü 763', 'Model Adı 270', 'Seri No 666872', '04.10.2026', 'Markası702', 3107, '₺', '31', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19256, 51, '2026-10-04', '2026-10-04', 'Ürün Adı 462', 'Ürün Alt Adı 832', 'Ürün Türü 415', 'Ürün Alt Türü 928', 'Model Adı 563', 'Seri No 853631', '04.10.2026', 'Markası248', 4545, '₺', '28', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19257, 51, '2026-10-04', '2026-10-04', 'Ürün Adı 462', 'Ürün Alt Adı 832', 'Ürün Türü 415', 'Ürün Alt Türü 928', 'Model Adı 563', 'Seri No 853631', '04.10.2026', 'Markası248', 4545, '₺', '28', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19260, 67, '2026-10-04', '2026-10-04', 'Ürün Adı 519', 'Ürün Alt Adı 830', 'Ürün Türü 922', 'Ürün Alt Türü 400', 'Model Adı 676', 'Seri No 477676', '04.10.2026', 'Markası884', 8113, '₺', '49', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19261, 73, '2026-10-04', '2026-10-04', 'Ürün Adı 978', 'Ürün Alt Adı 800', 'Ürün Türü 388', 'Ürün Alt Türü 871', 'Model Adı 303', 'Seri No 373209', '04.10.2026', 'Markası116', 8064, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19283, 127, '2026-10-04', '2026-10-04', 'Ürün Adı 378', 'Ürün Alt Adı 777', 'Ürün Türü 791', 'Ürün Alt Türü 875', 'Model Adı 878', 'Seri No 833473', '04.10.2026', 'Markası915', 5607, '₺', '15', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19262, 70, '2026-10-04', '2026-10-04', 'Ürün Adı 121', 'Ürün Alt Adı 155', 'Ürün Türü 622', 'Ürün Alt Türü 732', 'Model Adı 491', 'Seri No 437827', '04.10.2026', 'Markası948', 1187, '₺', '33', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19300, 70, '2026-10-04', '2026-10-04', 'Ürün Adı 112', 'Ürün Alt Adı 387', 'Ürün Türü 431', 'Ürün Alt Türü 946', 'Model Adı 567', 'Seri No 732690', '04.10.2026', 'Markası907', 8712, '₺', '38', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19265, 67, '2026-10-04', '2026-10-04', 'Ürün Adı 806', 'Ürün Alt Adı 481', 'Ürün Türü 299', 'Ürün Alt Türü 445', 'Model Adı 999', 'Seri No 961372', '04.10.2026', 'Markası678', 1437, '₺', '23', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19266, 73, '2026-10-04', '2026-10-04', 'Ürün Adı 248', 'Ürün Alt Adı 926', 'Ürün Türü 157', 'Ürün Alt Türü 811', 'Model Adı 176', 'Seri No 354467', '04.10.2026', 'Markası976', 2377, '₺', '20', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19267, 68, '2026-10-04', '2026-10-04', 'Ürün Adı 178', 'Ürün Alt Adı 125', 'Ürün Türü 926', 'Ürün Alt Türü 956', 'Model Adı 722', 'Seri No 181629', '04.10.2026', 'Markası687', 9587, '₺', '45', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19268, 68, '2026-10-04', '2026-10-04', 'Ürün Adı 523', 'Ürün Alt Adı 761', 'Ürün Türü 577', 'Ürün Alt Türü 106', 'Model Adı 397', 'Seri No 371283', '04.10.2026', 'Markası768', 2810, '₺', '42', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19269, 68, '2026-10-04', '2026-10-04', 'Ürün Adı 791', 'Ürün Alt Adı 781', 'Ürün Türü 352', 'Ürün Alt Türü 238', 'Model Adı 173', 'Seri No 880393', '04.10.2026', 'Markası575', 4526, '₺', '32', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19271, 89, '2026-10-04', '2026-10-04', 'Ürün Adı 318', 'Ürün Alt Adı 141', 'Ürün Türü 990', 'Ürün Alt Türü 902', 'Model Adı 424', 'Seri No 286523', '04.10.2026', 'Markası386', 8735, '₺', '32', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19272, 89, '2026-10-04', '2026-10-04', 'Ürün Adı 187', 'Ürün Alt Adı 531', 'Ürün Türü 841', 'Ürün Alt Türü 782', 'Model Adı 879', 'Seri No 941435', '04.10.2026', 'Markası143', 75621, '₺', '44', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19273, 47, '2026-10-04', '2026-10-04', 'Ürün Adı 596', 'Ürün Alt Adı 817', 'Ürün Türü 897', 'Ürün Alt Türü 461', 'Model Adı 830', 'Seri No 466304', '04.10.2026', 'Markası732', 9497, '₺', '6', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19274, 54, '2026-10-04', '2026-10-04', 'Ürün Adı 346', 'Ürün Alt Adı 704', 'Ürün Türü 703', 'Ürün Alt Türü 271', 'Model Adı 361', 'Seri No 385860', '04.10.2026', 'Markası261', 9635, '₺', '31', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19275, 72, '2026-10-04', '2026-10-04', 'Ürün Adı 418', 'Ürün Alt Adı 523', 'Ürün Türü 115', 'Ürün Alt Türü 546', 'Model Adı 371', 'Seri No 456612', '04.10.2026', 'Markası641', 4374, '₺', '5', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19276, 72, '2026-10-04', '2026-10-04', 'Ürün Adı 418', 'Ürün Alt Adı 523', 'Ürün Türü 115', 'Ürün Alt Türü 546', 'Model Adı 371', 'Seri No 456612', '04.10.2026', 'Markası641', 4374, '₺', '5', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19278, 47, '2026-10-04', '2026-10-04', 'Ürün Adı 739', 'Ürün Alt Adı 595', 'Ürün Türü 252', 'Ürün Alt Türü 161', 'Model Adı 430', 'Seri No 562684', '04.10.2026', 'Markası294', 1495, '₺', '40', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19279, 73, '2026-10-04', '2026-10-04', 'Ürün Adı 138', 'Ürün Alt Adı 890', 'Ürün Türü 168', 'Ürün Alt Türü 280', 'Model Adı 614', 'Seri No 809436', '04.10.2026', 'Markası643', 4152, '₺', '9', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19280, 73, '2026-10-04', '2026-10-04', 'Ürün Adı 117', 'Ürün Alt Adı 290', 'Ürün Türü 604', 'Ürün Alt Türü 102', 'Model Adı 283', 'Seri No 799354', '04.10.2026', 'Markası103', 9480, '₺', '0', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19281, 47, '2026-10-04', '2026-10-04', 'Ürün Adı 802', 'Ürün Alt Adı 529', 'Ürün Türü 867', 'Ürün Alt Türü 451', 'Model Adı 362', 'Seri No 187212', '04.10.2026', 'Markası770', 4965, '₺', '23', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19282, 67, '2026-10-04', '2026-10-04', 'Ürün Adı 944', 'Ürün Alt Adı 425', 'Ürün Türü 736', 'Ürün Alt Türü 438', 'Model Adı 577', 'Seri No 939853', '04.10.2026', 'Markası177', 5049, '₺', '4', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19285, 74, '2026-10-04', '2026-10-04', 'Ürün Adı 125', 'Ürün Alt Adı 256', 'Ürün Türü 697', 'Ürün Alt Türü 101', 'Model Adı 720', 'Seri No 863603', '04.10.2026', 'Markası456', 5427, '₺', '32', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19306, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 911', 'Ürün Alt Adı 970', 'Ürün Türü 335', 'Ürün Alt Türü 981', 'Model Adı 272', 'Seri No 120390', '04.10.2026', 'Markası874', 2599, '₺', '42', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19287, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 995', 'Ürün Alt Adı 641', 'Ürün Türü 369', 'Ürün Alt Türü 567', 'Model Adı 560', 'Seri No 152010', '04.10.2026', 'Markası184', 7930, '₺', '49', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19307, 98, '2026-10-04', '2026-10-04', 'Ürün Adı 489', 'Ürün Alt Adı 606', 'Ürün Türü 138', 'Ürün Alt Türü 659', 'Model Adı 279', 'Seri No 134914', '04.10.2026', 'Markası162', 9768, '₺', '6', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19302, 89, '2026-10-04', '2026-10-04', 'Ürün Adı 628', 'Ürün Alt Adı 392', 'Ürün Türü 226', 'Ürün Alt Türü 809', 'Model Adı 673', 'Seri No 276146', '04.10.2026', 'Markası315', 8878, '₺', '19', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19303, 89, '2026-10-04', '2026-10-04', 'Ürün Adı 893', 'Ürün Alt Adı 180', 'Ürün Türü 585', 'Ürün Alt Türü 702', 'Model Adı 591', 'Seri No 173487', '04.10.2026', 'Markası259', 2924, '₺', '34', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19304, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 966', 'Ürün Alt Adı 997', 'Ürün Türü 387', 'Ürün Alt Türü 368', 'Model Adı 560', 'Seri No 745142', '04.10.2026', 'Markası569', 3544, '₺', '0', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19305, 33, '2026-10-04', '2026-10-04', 'Ürün Adı 845', 'Ürün Alt Adı 335', 'Ürün Türü 173', 'Ürün Alt Türü 626', 'Model Adı 449', 'Seri No 810622', '04.10.2026', 'Markası500', 6789, '₺', '12', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19313, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19314, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19315, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19316, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19317, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19318, 33, '2026-10-05', '2026-10-05', 'Ürün Adı 674', 'Ürün Alt Adı 960', 'Ürün Türü 186', 'Ürün Alt Türü 991', 'Model Adı 939', 'Seri No 754335', '05.10.2026', 'Markası913', 6564, '₺', '36', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19321, 33, '2026-10-05', '2026-10-12', 'Ürün Adı 611', 'Ürün Alt Adı 700', 'Ürün Türü 333', 'Ürün Alt Türü 850', 'Model Adı 662', 'Seri No 789984', '05.10.2026', 'Markası176', 2629, '₺', '21', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19351, 67, '2026-10-12', '2026-10-12', 'Ürün Adı 963', 'Ürün Alt Adı 615', 'Ürün Türü 580', 'Ürün Alt Türü 549', 'Model Adı 989', 'Seri No 220550', '12.10.2026', 'Markası714', 1053, '₺', '9', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19350, 67, '2026-10-12', '2026-10-12', 'Ürün Adı 714', 'Ürün Alt Adı 368', 'Ürün Türü 907', 'Ürün Alt Türü 354', 'Model Adı 645', 'Seri No 479360', '12.10.2026', 'Markası859', 9509, '₺', '45', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19349, 67, '2026-10-12', '2026-10-12', 'Ürün Adı 833', 'Ürün Alt Adı 425', 'Ürün Türü 438', 'Ürün Alt Türü 702', 'Model Adı 461', 'Seri No 406900', '12.10.2026', 'Markası388', 7783, '₺', '7', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19348, 54, '2026-10-11', '2026-10-11', 'Ürün Adı 931', 'Ürün Alt Adı 520', 'Ürün Türü 760', 'Ürün Alt Türü 662', 'Model Adı 149', 'Seri No 451334', '11.10.2026', 'Markası413', 4887, '₺', '19', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19329, 47, '2026-10-05', '2026-10-05', 'Ürün Adı 157', 'Ürün Alt Adı 375', 'Ürün Türü 692', 'Ürün Alt Türü 742', 'Model Adı 767', 'Seri No 955996', '05.10.2026', 'Markası515', 4418, '₺', '22', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19331, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 856', 'Ürün Alt Adı 531', 'Ürün Türü 241', 'Ürün Alt Türü 775', 'Model Adı 339', 'Seri No 118179', '05.10.2026', 'Markası454', 5199, '₺', '20', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. ');
INSERT INTO `product` (`ID`, `CID`, `ND`, `UD`, `N1`, `N2`, `N3`, `N4`, `N5`, `N6`, `N7`, `N8`, `Cost`, `CostType`, `Stok`, `P1`, `P2`, `P3`, `PDF`, `Description`) VALUES
(19332, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 924', 'Ürün Alt Adı 430', 'Ürün Türü 253', 'Ürün Alt Türü 655', 'Model Adı 525', 'Seri No 830216', '05.10.2026', 'Markası811', 4315, '₺', '45', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19333, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 167', 'Ürün Alt Adı 685', 'Ürün Türü 729', 'Ürün Alt Türü 703', 'Model Adı 413', 'Seri No 901722', '05.10.2026', 'Markası969', 4893, '₺', '14', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19334, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 148', 'Ürün Alt Adı 521', 'Ürün Türü 236', 'Ürün Alt Türü 668', 'Model Adı 471', 'Seri No 164219', '05.10.2026', 'Markası600', 5023, '₺', '7', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19335, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 267', 'Ürün Alt Adı 888', 'Ürün Türü 256', 'Ürün Alt Türü 307', 'Model Adı 168', 'Seri No 392846', '05.10.2026', 'Markası951', 8651, '₺', '30', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19336, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 946', 'Ürün Alt Adı 502', 'Ürün Türü 815', 'Ürün Alt Türü 930', 'Model Adı 242', 'Seri No 664694', '05.10.2026', 'Markası623', 4210, '₺', '9', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19337, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 506', 'Ürün Alt Adı 109', 'Ürün Türü 107', 'Ürün Alt Türü 102', 'Model Adı 412', 'Seri No 500268', '05.10.2026', 'Markası797', 6714, '₺', '47', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19338, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 997', 'Ürün Alt Adı 596', 'Ürün Türü 728', 'Ürün Alt Türü 326', 'Model Adı 460', 'Seri No 291908', '05.10.2026', 'Markası487', 1040, '₺', '5', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19339, 101, '2026-10-05', '2026-10-05', 'Ürün Adı 809', 'Ürün Alt Adı 797', 'Ürün Türü 633', 'Ürün Alt Türü 709', 'Model Adı 851', 'Seri No 238903', '05.10.2026', 'Markası735', 8726, '₺', '1', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19340, 101, '2026-10-08', '2026-10-08', 'Ürün Adı 587', 'Ürün Alt Adı 181', 'Ürün Türü 410', 'Ürün Alt Türü 409', 'Model Adı 996', 'Seri No 223737', '08.10.2026', 'Markası283', 7262, '₺', '38', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19342, 222, '2026-10-11', '2026-10-11', 'Ürün Adı 272', 'Ürün Alt Adı 179', 'Ürün Türü 761', 'Ürün Alt Türü 555', 'Model Adı 655', 'Seri No 275377', '11.10.2026', 'Markası464', 1303, '₺', '26', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19343, 222, '2026-10-11', '2026-10-11', 'Ürün Adı 323', 'Ürün Alt Adı 522', 'Ürün Türü 444', 'Ürün Alt Türü 539', 'Model Adı 800', 'Seri No 540789', '11.10.2026', 'Markası656', 9720, '₺', '23', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19344, 222, '2026-10-11', '2026-10-11', 'Ürün Adı 399', 'Ürün Alt Adı 294', 'Ürün Türü 444', 'Ürün Alt Türü 973', 'Model Adı 422', 'Seri No 232258', '11.10.2026', 'Markası849', 7688, '₺', '42', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19345, 140, '2026-10-11', '2026-10-11', 'Ürün Adı 191', 'Ürün Alt Adı 206', 'Ürün Türü 216', 'Ürün Alt Türü 532', 'Model Adı 775', 'Seri No 559574', '11.10.2026', 'Markası296', 1999, '₺', '45', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. '),
(19346, 67, '2026-10-11', '2026-10-11', 'Ürün Adı 861', 'Ürün Alt Adı 613', 'Ürün Türü 417', 'Ürün Alt Türü 168', 'Model Adı 531', 'Seri No 967748', '11.10.2026', 'Markası630', 3656, '₺', '45', '', '', '', '', 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. ');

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
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=482;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19352;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
