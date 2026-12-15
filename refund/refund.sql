-- phpMyAdmin SQL Dump
-- version 3.4.11.1deb2+deb7u1
-- http://www.phpmyadmin.net
--
-- Anamakine: localhost
-- Üretim Zamanı: 24 Mar 2015, 01:28:30
-- Sunucu sürümü: 5.5.41
-- PHP Sürümü: 5.4.39-0+deb7u1

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Veritabanı: `refund`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_ACE`
--

CREATE TABLE IF NOT EXISTS `Refund_ACE` (
  `ACEID` bigint(20) NOT NULL AUTO_INCREMENT,
  `ACEUID` bigint(20) NOT NULL,
  `ACEORGID` bigint(20) NOT NULL,
  `ACEUID2` bigint(20) NOT NULL,
  `ACEORGID2` bigint(20) NOT NULL,
  `ACEAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `ACEAdresi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `ACETelefon1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ACETelefon2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ACEFax` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ACEEPosta` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `ACEEPosta2` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `ACEYetkili` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ACEAcentaTipi` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`ACEID`),
  KEY `ACEUID` (`ACEUID`),
  KEY `ACEORGID` (`ACEORGID`),
  KEY `ACEAdi` (`ACEAdi`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo döküm verisi `Refund_ACE`
--

INSERT INTO `Refund_ACE` (`ACEID`, `ACEUID`, `ACEORGID`, `ACEUID2`, `ACEORGID2`, `ACEAdi`, `ACEAdresi`, `ACETelefon1`, `ACETelefon2`, `ACEFax`, `ACEEPosta`, `ACEEPosta2`, `ACEYetkili`, `ACEAcentaTipi`) VALUES
(1, 5, 5, 5, 0, 'Ali ÃœPÄ°ÅžÃ‡Ã–', 'x', 'x', 'x', 'x', 'x', 'x', 'x', 'TURÄ°ZM'),
(18, 1, 1, 1, 0, 'ZÃœMRÃœTÃœ ANKA', 'ANKA CAD', '111 11 11', '111 11 12', '111 11 13', ' ', ' ', ' ', ' ');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_ACR`
--

CREATE TABLE IF NOT EXISTS `Refund_ACR` (
  `ACRID` bigint(20) NOT NULL AUTO_INCREMENT,
  `ACRUID` bigint(20) NOT NULL,
  `ACRORGID` bigint(20) NOT NULL,
  `ACRUID2` bigint(20) NOT NULL,
  `ACRORGID2` bigint(20) NOT NULL,
  `ACRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `ACRAdresi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `ACRTelefon1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ACRTelefon2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ACRFax` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ACREPosta` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `ACREPosta2` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `ACRYetkili` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ACRAcentaAdi` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`ACRID`),
  KEY `ACRUID` (`ACRUID`),
  KEY `ACRORGID` (`ACRORGID`),
  KEY `ACRAdi` (`ACRAdi`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo döküm verisi `Refund_ACR`
--

INSERT INTO `Refund_ACR` (`ACRID`, `ACRUID`, `ACRORGID`, `ACRUID2`, `ACRORGID2`, `ACRAdi`, `ACRAdresi`, `ACRTelefon1`, `ACRTelefon2`, `ACRFax`, `ACREPosta`, `ACREPosta2`, `ACRYetkili`, `ACRAcentaAdi`) VALUES
(1, 5, 5, 0, 0, 'Veli Test', 'x', 'x', 'x', 'x', 'x', 'x', 'x', 'ACENTA');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_ALR`
--

CREATE TABLE IF NOT EXISTS `Refund_ALR` (
  `ALRID` bigint(20) NOT NULL AUTO_INCREMENT,
  `ALRUID` bigint(20) NOT NULL,
  `ALRORGID` bigint(20) NOT NULL,
  `ALRUID2` bigint(20) NOT NULL,
  `ALRORGID2` bigint(20) NOT NULL,
  `ALRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `ALRAdresi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `ALRTelefon1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ALRTelefon2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ALRFax` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ALREPosta` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `ALREPosta2` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `ALRYetkili` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `ALRMagazaAdi` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`ALRID`),
  KEY `ALRUID` (`ALRUID`),
  KEY `ALRORGID` (`ALRORGID`),
  KEY `ALRAdi` (`ALRAdi`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo döküm verisi `Refund_ALR`
--

INSERT INTO `Refund_ALR` (`ALRID`, `ALRUID`, `ALRORGID`, `ALRUID2`, `ALRORGID2`, `ALRAdi`, `ALRAdresi`, `ALRTelefon1`, `ALRTelefon2`, `ALRFax`, `ALREPosta`, `ALREPosta2`, `ALRYetkili`, `ALRMagazaAdi`) VALUES
(1, 5, 5, 0, 0, 'Mehmet Test', 'x', 'x', 'x', 'x', 'x', 'x', 'x', 'ALIÅžVERÄ°Åž');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_HAK`
--

CREATE TABLE IF NOT EXISTS `Refund_HAK` (
  `HAKID` bigint(20) NOT NULL AUTO_INCREMENT,
  `HAKUID` bigint(20) NOT NULL,
  `HAKORGID` bigint(20) NOT NULL,
  `HAKUID2` bigint(20) NOT NULL,
  `HAKORGID2` bigint(20) NOT NULL,
  `HAKKodu` bigint(20) NOT NULL,
  `HAKRenk` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `HAKDepartman` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `HAKAdi` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `HAKYazi1` text COLLATE utf8_unicode_ci NOT NULL,
  `HAKYazi2` text COLLATE utf8_unicode_ci NOT NULL,
  `HAKYazi3` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`HAKID`),
  KEY `HAKUID` (`HAKUID`),
  KEY `HAKORGID` (`HAKORGID`),
  KEY `HAKKodu` (`HAKKodu`),
  KEY `HAKRenk` (`HAKRenk`),
  KEY `HAKAdi` (`HAKAdi`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo döküm verisi `Refund_HAK`
--

INSERT INTO `Refund_HAK` (`HAKID`, `HAKUID`, `HAKORGID`, `HAKUID2`, `HAKORGID2`, `HAKKodu`, `HAKRenk`, `HAKDepartman`, `HAKAdi`, `HAKYazi1`, `HAKYazi2`, `HAKYazi3`) VALUES
(1, 5, 5, 5, 0, 1, '#FF0000', '', 'Fatura No', 'Fatura nosunu yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'Fatura nosunu yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'Fatura nosunu yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.'),
(2, 5, 5, 5, 0, 2, '#FF9900', '', 'Musteri Adi', 'MÃ¼ÅŸteri adÄ±nÄ± yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'MÃ¼ÅŸteri adÄ±nÄ± yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'MÃ¼ÅŸteri adÄ±nÄ± yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.'),
(3, 5, 5, 0, 0, 23, '#550011', '', 'Test Hata', 'Test Hata', 'Test Hata', 'Test Hata'),
(4, 5, 5, 0, 0, 34, '#552299', '', 'MaviÅŸÃ¼ÄŸÃ§Ã¶', 'c', 'c', 'c'),
(5, 5, 5, 0, 0, 35, '#554400', '', 'viÅŸÃ¼ÄŸÃ§Ã¶', 'c', 'c', 'c'),
(6, 1, 1, 1, 0, 3, '#FF9900', '', 'Fatura Tarihi', 'Fatura tarihi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Kendinizde kalan surete bakarak fatura tarihini beldirmenizi bekliyoruz.', 'Fatura tarihi alanÄ± eksik, bilgi bekleniyor.'),
(7, 1, 1, 1, 0, 11, '#FF9900', '', 'Pasaport No', 'Pasaport No alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Pasaport No alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Pasaport No alanÄ± eksik, bilgi bekleniyor.'),
(8, 1, 1, 1, 0, 13, '#FF9900', '', 'Acenta Rehberi', 'Acenta Rehberi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Acenta Rehberi alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Acenta Rehberi alanÄ± eksik, bilgi bekleniyor.'),
(9, 1, 1, 1, 0, 14, '#FF9900', '', 'Shop Rehberi', 'Shop Rehberi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Shop Rehberi alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Shop Rehberi alanÄ± eksik, bilgi bekleniyor.'),
(10, 1, 1, 1, 0, 15, '#FF9900', '', 'Otel Rehberi', 'Otel Rehberi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Otel Rehberi alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Otel Rehberi alanÄ± eksik, bilgi bekleniyor.'),
(11, 1, 1, 1, 0, 16, '#FF9900', '', 'MÃ¼ÅŸteri oteli', 'MÃ¼ÅŸteri oteli alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'MÃ¼ÅŸteri oteli alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'MÃ¼ÅŸteri oteli alanÄ± eksik, bilgi bekleniyor.'),
(12, 1, 1, 1, 0, 17, '#FF9900', '', 'Kdv MatrahÄ±', 'Kdv MatrahÄ± alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Kdv MatrahÄ± alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Kdv MatrahÄ± alanÄ± eksik, bilgi bekleniyor.'),
(13, 1, 1, 1, 0, 18, '#FF9900', '', 'Kdv TutarÄ±', 'Kdv TutarÄ± alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Kdv TutarÄ± alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Kdv TutarÄ± alanÄ± eksik, bilgi bekleniyor.'),
(14, 1, 1, 1, 0, 19, '#FF9900', '', 'Genel Toplam', 'Genel Toplam alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Genel Toplam alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Genel Toplam alanÄ± eksik, bilgi bekleniyor.'),
(16, 1, 1, 1, 0, 1, '#FF4400', '', 'Fatura NumarasÄ±', 'Fatura numarasÄ± alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'Kendinizde kalan fatura suretine bakarak bilgi gÃ¶ndermenizi bekliyoruz.', 'Fatura numarasÄ± alanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(17, 1, 1, 1, 0, 5, '#FF4400', '', 'UÃ§ak Åžirketi', 'UÃ§ak Åžirketi alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'UÃ§ak ÅžirketialanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(18, 1, 1, 1, 0, 9, '#FF4400', '', 'GideceÄŸi Ãœlke', 'GideceÄŸi Ãœlke alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'GideceÄŸi Ãœlke alanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(19, 1, 1, 1, 0, 10, '#FF4400', '', 'GideceÄŸi Åžehir', 'GideceÄŸi Åžehir alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'GideceÄŸi Åžehir alanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(20, 1, 1, 1, 0, 12, '#FF4400', '', 'Acenta Ä°smi', 'Acenta Ä°smi alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'Acenta Ä°smi alanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(21, 1, 1, 1, 0, 2, '#FF0000', '', 'MÃ¼ÅŸteri AdÄ± SoyadÄ±', 'MÃ¼ÅŸteri AdÄ± SoyadÄ± alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'MÃ¼ÅŸteri AdÄ± SoyadÄ± alanÄ± eksik veya yanlÄ±ÅŸ, lÃ¼tfen dÃ¼zeltiniz. Fatura bu ÅŸekilde onaylanamaz.', 'MÃ¼ÅŸteri AdÄ± SoyadÄ± alanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(22, 1, 1, 1, 0, 4, '#FF0000', '', 'MÃ¼ÅŸteri Ã‡Ä±kÄ±ÅŸ Tarihi', 'MÃ¼ÅŸteri Ã‡Ä±kÄ±ÅŸ Tarihi alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'MÃ¼ÅŸteri Ã‡Ä±kÄ±ÅŸ Tarihi alanÄ± eksik veya yanlÄ±ÅŸ, lÃ¼tfen dÃ¼zeltiniz. Fatura bu ÅŸekilde onaylanamaz.', 'MÃ¼ÅŸteri Ã‡Ä±kÄ±ÅŸ Tarihi alanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(23, 1, 1, 1, 0, 6, '#FF0000', '', 'UÃ§uÅŸ Kodu', 'UÃ§uÅŸ Kodu alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'UÃ§uÅŸ Kodu alanÄ± eksik veya yanlÄ±ÅŸ, lÃ¼tfen dÃ¼zeltiniz. Fatura bu ÅŸekilde onaylanamaz.', 'UÃ§uÅŸ Kodu alanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(24, 1, 1, 1, 0, 7, '#FF0000', '', 'UÃ§uÅŸ Saati', 'UÃ§uÅŸ Saati alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'UÃ§uÅŸ Saati alanÄ± eksik veya yanlÄ±ÅŸ, lÃ¼tfen dÃ¼zeltiniz. Fatura bu ÅŸekilde onaylanamaz.', 'UÃ§uÅŸ Saati alanÄ±da eksik bilgi, fatura onaylanamaz!.'),
(25, 50, 29, 0, 0, 3, '#999911', '', 'Fatura Tarihi', 'Fatura Tarihi AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'Kendinizde kalan fatura suretine bakarak fatura numarasÄ±nÄ± bildirmenizi bekliyoruz', ' '),
(26, 50, 29, 0, 0, 11, '#999911', '', 'Pasaport No', 'Pasaport No AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'Pasaport No AlanÄ± ile ilgili bilgi varsa e-mail ile bilgilendirmenizi bekliyoruz.', ' '),
(27, 50, 29, 0, 0, 13, '#999911', '', 'Acenta Rehberi', 'Acenta Rehberi AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'Acenta Rehberi AlanÄ± ile ilgili bilgi varsa e-mail ile bilgilendirmenizi bekliyoruz.', ' '),
(28, 50, 29, 0, 0, 14, '#999911', '', 'Shop Rehberi', 'Shop Rehberi AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'Shop Rehberi AlanÄ± ile ilgili bilgi varsa e-mail ile bilgilendirmenizi bekliyoruz.', ' '),
(29, 50, 29, 0, 0, 15, '#999911', '', 'Otel Rehberi', 'Otel Rehberi AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'Otel Rehberi AlanÄ± ile ilgili bilgi varsa e-mail ile bilgilendirmenizi bekliyoruz.', ' '),
(30, 50, 29, 0, 0, 16, '#999911', '', 'MÃ¼ÅŸteri Oteli', 'MÃ¼ÅŸteri Oteli AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'MÃ¼ÅŸteri Oteli AlanÄ± ile ilgili bilgi varsa e-mail ile bilgilendirmenizi bekliyoruz.', ' '),
(31, 50, 29, 0, 0, 17, '#999911', '', 'KDV MatrahÄ±', 'KDV MatrahÄ± AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'KDV MatrahÄ± AlanÄ± ile ilgili bilgi varsa e-mail ile bilgilendirmenizi bekliyoruz.', ' '),
(32, 50, 29, 0, 0, 18, '#999911', '', 'KDV TutarÄ±', 'KDV TutarÄ± AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'KDV TutarÄ± AlanÄ± ile ilgili bilgi varsa e-mail ile bilgilendirmenizi bekliyoruz.', ' '),
(33, 50, 29, 0, 0, 19, '#999911', '', 'Genel Toplam', 'Genel Toplam AlanÄ± Eksik veya YanlÄ±ÅŸ bilgi iÃ§ermekte.\r\nLÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m', 'Genel Toplam AlanÄ± ile ilgili bilgi varsa e-mail ile bilgilendirmenizi bekliyoruz.', ' '),
(34, 50, 29, 0, 0, 1, '#BB3311', '', 'Fatura NumarasÄ±', 'Fatura numarasÄ± alan bilgisi eksik veya yanlÄ±ÅŸ. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Kendinizde kalan surete bakarak fatura numarasÄ± bilgisini gÃ¶ndermenizi bekliyoruz.', ' '),
(35, 50, 29, 0, 0, 5, '#BB3311', '', 'UÃ§ak Åžirketi', 'UÃ§ak Åžirketi alan bilgisi eksik veya yanlÄ±ÅŸ. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek gerekli bilgileri gÃ¶ndermenizi bekliyoruz.', ' '),
(36, 50, 29, 0, 0, 9, '#BB3311', '', 'GideceÄŸi Ãœlke', 'GideceÄŸi Ãœlke alan bilgisi eksik veya yanlÄ±ÅŸ. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek gerekli bilgileri gÃ¶ndermenizi bekliyoruz.', ' '),
(37, 50, 29, 0, 0, 10, '#BB3311', '', 'GideceÄŸi Åžehir', 'GideceÄŸi Åžehir alan bilgisi eksik veya yanlÄ±ÅŸ. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek gerekli bilgileri gÃ¶ndermenizi bekliyoruz.', ' '),
(38, 50, 29, 0, 0, 12, '#BB3311', '', 'Acenta Ä°smi', 'Acenta Ä°smi alan bilgisi eksik veya yanlÄ±ÅŸ. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek gerekli bilgileri gÃ¶ndermenizi bekliyoruz.', ' '),
(39, 50, 29, 28, 0, 2, '#AA0000', '', 'MÃ¼ÅŸteri AdÄ± SoyadÄ±', 'MÃ¼ÅŸteri AdÄ± SoyadÄ± alan bilgisi eksik veya yanlÄ±ÅŸ. Fatura Onaylanamaz! LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'MÃ¼ÅŸteri AdÄ± SoyadÄ± bilgisi bekleniyor. Fatura Onaylanamaz!', ' '),
(40, 50, 29, 28, 0, 4, '#AA0000', '', 'MÃ¼ÅŸteri Ã‡Ä±kÄ±ÅŸ Tarihi', 'MÃ¼ÅŸteri Ã‡Ä±kÄ±ÅŸ Tarihi alan bilgisi eksik veya yanlÄ±ÅŸ. Fatura Onaylanamaz! LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'MÃ¼ÅŸteri Ã‡Ä±kÄ±ÅŸ Tarihi bilgisi bekleniyor. Fatura Onaylanamaz!', ' '),
(41, 50, 29, 28, 0, 6, '#AA0000', '', 'UÃ§uÅŸ Kodu', 'UÃ§uÅŸ Kodu alan bilgisi eksik veya yanlÄ±ÅŸ. Fatura Onaylanamaz! LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'UÃ§uÅŸ Kodu bilgisi bekleniyor. Fatura Onaylanamaz!', ' '),
(42, 50, 29, 28, 0, 7, '#AA0000', '', 'UÃ§uÅŸ Saati', 'UÃ§uÅŸ Saati alan bilgisi eksik veya yanlÄ±ÅŸ. Fatura Onaylanamaz! LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'UÃ§uÅŸ Saati bilgisi bekleniyor. Fatura Onaylanamaz!', ' '),
(43, 50, 29, 0, 0, 20, '#BB8899', '', 'Durumu Belirsiz', 'Durumu Belli Olmayan Faturalar (MÃ¼ÅŸterisi kayÄ±p vs.)', ' ', ' '),
(44, 50, 29, 28, 0, 0, '#00FF00', '', 'Problemsiz hale getirilmiÅŸ kayÄ±t', '..', '..', '..');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_HAT`
--

CREATE TABLE IF NOT EXISTS `Refund_HAT` (
  `HATID` bigint(20) NOT NULL AUTO_INCREMENT,
  `HATUID` bigint(20) NOT NULL,
  `HATORGID` bigint(20) NOT NULL,
  `HATUID2` bigint(20) NOT NULL,
  `HATORGID2` bigint(20) NOT NULL,
  `HATINVID` bigint(20) NOT NULL DEFAULT '0',
  `HATOUVID` bigint(20) NOT NULL DEFAULT '0',
  `HATKodu` bigint(20) NOT NULL DEFAULT '0',
  `HATRenk` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `HATDepartman` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `HATAdi` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `HATYazi1` text COLLATE utf8_unicode_ci NOT NULL,
  `HATYazi2` text COLLATE utf8_unicode_ci NOT NULL,
  `HATYazi3` text COLLATE utf8_unicode_ci NOT NULL,
  `HATYazi4` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`HATID`),
  KEY `HATUID` (`HATUID`),
  KEY `HATORGID` (`HATORGID`),
  KEY `HATKodu` (`HATKodu`),
  KEY `HATRenk` (`HATRenk`),
  KEY `HATAdi` (`HATAdi`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo döküm verisi `Refund_HAT`
--

INSERT INTO `Refund_HAT` (`HATID`, `HATUID`, `HATORGID`, `HATUID2`, `HATORGID2`, `HATINVID`, `HATOUVID`, `HATKodu`, `HATRenk`, `HATDepartman`, `HATAdi`, `HATYazi1`, `HATYazi2`, `HATYazi3`, `HATYazi4`) VALUES
(8, 5, 5, 8, 5, 4, 0, 2, '#FF9900', '', 'Musteri Adi', 'MÃ¼ÅŸteri adÄ±nÄ± yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'MÃ¼ÅŸteri adÄ±nÄ± yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'MÃ¼ÅŸteri adÄ±nÄ± yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'DENEME'),
(9, 5, 5, 8, 5, 4, 0, 1, '#FF0000', '', 'Fatura No', 'Fatura nosunu yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'Fatura nosunu yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'Fatura nosunu yanlÄ±ÅŸ girdiniz. En kÄ±sa sÃ¼rede hatanÄ±zÄ± dÃ¼zeltiniz.', 'X 44444'),
(10, 8, 5, 8, 5, 4, 0, 10, '#550099', '', 'Fatura AdÄ±', 'Burada yanlÄ±ÅŸ yok.', 'Burada yanlÄ±ÅŸ yok.', 'Burada yanlÄ±ÅŸ yok.', ''),
(7, 5, 5, 5, 5, 1, 0, 34, '#552299', '', 'MaviÅŸÃ¼ÄŸÃ§Ã¶', 'c', 'c', 'c', ''),
(12, 1, 1, 1, 1, 7191, 0, 3, '#999933', '', 'Fatura Tarihi', 'Fatura tarihi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Kendinizde kalan surete bakarak fatura tarihini beldirmenizi bekliyoruz.', 'Fatura tarihi alanÄ± eksik, bilgi bekleniyor.', ''),
(13, 1, 1, 1, 1, 7191, 0, 3, '#999933', '', 'Fatura Tarihi', 'Fatura tarihi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Kendinizde kalan surete bakarak fatura tarihini beldirmenizi bekliyoruz.', 'Fatura tarihi alanÄ± eksik, bilgi bekleniyor.', ''),
(14, 1, 1, 1, 1, 7191, 0, 12, '#BB6622', '', 'Acenta Ä°smi', 'Acenta Ä°smi alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'Acenta Ä°smi alanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(16, 1, 1, 1, 1, 25015, 0, 1, '#BB6622', '', 'Fatura NumarasÄ±', 'Fatura numarasÄ± alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'Kendinizde kalan fatura suretine bakarak bilgi gÃ¶ndermenizi bekliyoruz.', 'Fatura numarasÄ± alanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(17, 1, 1, 1, 1, 25015, 0, 5, '#BB6622', '', 'UÃ§ak Åžirketi', 'UÃ§ak Åžirketi alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'UÃ§ak ÅžirketialanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(18, 1, 1, 1, 1, 25015, 0, 13, '#999933', '', 'Acenta Rehberi', 'Acenta Rehberi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Acenta Rehberi alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Acenta Rehberi alanÄ± eksik, bilgi bekleniyor.', ''),
(19, 1, 1, 1, 1, 25015, 0, 18, '#999933', '', 'Kdv TutarÄ±', 'Kdv TutarÄ± alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Kdv TutarÄ± alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Kdv TutarÄ± alanÄ± eksik, bilgi bekleniyor.', ''),
(20, 1, 1, 1, 1, 25014, 0, 13, '#999933', '', 'Acenta Rehberi', 'Acenta Rehberi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Acenta Rehberi alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Acenta Rehberi alanÄ± eksik, bilgi bekleniyor.', ''),
(21, 1, 1, 1, 1, 24997, 0, 7, '#CC2200', '', 'UÃ§uÅŸ Saati', 'UÃ§uÅŸ Saati alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'UÃ§uÅŸ Saati alanÄ± eksik veya yanlÄ±ÅŸ, lÃ¼tfen dÃ¼zeltiniz. Fatura bu ÅŸekilde onaylanamaz.', 'UÃ§uÅŸ Saati alanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(22, 1, 1, 1, 1, 24997, 0, 11, '#999933', '', 'Pasaport No', 'Pasaport No alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Pasaport No alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Pasaport No alanÄ± eksik, bilgi bekleniyor.', ''),
(23, 4, 1, 4, 1, 24997, 0, 12, '#BB6622', '', 'Acenta Ä°smi', 'Acenta Ä°smi alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'Acenta Ä°smi alanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(24, 4, 1, 4, 1, 24997, 0, 15, '#999933', '', 'Otel Rehberi', 'Otel Rehberi alanÄ± eksik, lÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Otel Rehberi alanÄ±na ait bilgi var ise dÃ¼zeltmenizi bekliyoruz.', 'Otel Rehberi alanÄ± eksik, bilgi bekleniyor.', ''),
(25, 4, 1, 4, 1, 24997, 0, 10, '#BB6622', '', 'GideceÄŸi Åžehir', 'GideceÄŸi Åžehir alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'GideceÄŸi Åžehir alanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(26, 4, 1, 4, 1, 24997, 0, 1, '#BB6622', '', 'Fatura NumarasÄ±', 'Fatura numarasÄ± alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'Kendinizde kalan fatura suretine bakarak bilgi gÃ¶ndermenizi bekliyoruz.', 'Fatura numarasÄ± alanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(27, 4, 1, 4, 1, 24997, 0, 1, '#BB6622', '', 'Fatura NumarasÄ±', 'Fatura numarasÄ± alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'Kendinizde kalan fatura suretine bakarak bilgi gÃ¶ndermenizi bekliyoruz.', 'Fatura numarasÄ± alanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(256, 1, 1, 1, 1, 7194, 0, 12, '#FF4400', '', 'Acenta Ä°smi', 'Acenta Ä°smi alanÄ± eksik, fatura onaylanamaz!. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayalÄ±m.', 'SatÄ±cÄ± R.A ve Rehber ile gÃ¶rÃ¼ÅŸerek bilgi gÃ¶ndermenizi bekliyoruz.', 'Acenta Ä°smi alanÄ±da eksik bilgi, fatura onaylanamaz!.', ''),
(319, 70, 29, 70, 29, 57321, 0, 1, '#553388', '', 'MÃ¼kerrer kayÄ±t', 'AynÄ± fatura numarasÄ±na ve bilgilerine sahip sadece isim ile soyisim yerleri farklÄ± girilmiÅŸ.Fazladan birkez daha girilmiÅŸ.', 'AynÄ± fatura numarasÄ±na ve bilgilerine sahip sadece isim ile soyisim yerleri farklÄ± girilmiÅŸ.Fazladan birkez daha girilmiÅŸ.', 'AynÄ± fatura numarasÄ±na ve bilgilerine sahip sadece isim ile soyisim yerleri farklÄ± girilmiÅŸ.Fazladan birkez daha girilmiÅŸ.', ''),
(317, 70, 29, 70, 29, 46480, 0, 1, '#BB3311', '', 'Fatura NumarasÄ±', 'Fatura numarasÄ± alan bilgisi eksik veya yanlÄ±ÅŸ. LÃ¼tfen Ã§Ä±kÄ±ÅŸ tarihinden Ã¶nce eksikliÄŸi tamamlayÄ±nÄ±z.', 'Kendinizde kalan surete bakarak fatura numarasÄ± bilgisini gÃ¶ndermenizi bekliyoruz.', ' ', ''),
(318, 70, 29, 70, 29, 49019, 0, 0, '#550099', '', 'GÃœMRÃœK ONAY NO', 'GÃœMRÃœK ONAY NUMARASI HATALI', 'GÃœMRÃœK ONAY NUMARASI HATALI', 'GÃœMRÃœK ONAY NUMARASI HATALI', '');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_INV`
--

CREATE TABLE IF NOT EXISTS `Refund_INV` (
  `INVID` bigint(20) NOT NULL AUTO_INCREMENT,
  `INVUID` bigint(20) NOT NULL,
  `INVORGID` bigint(20) NOT NULL,
  `INVUID2` bigint(20) NOT NULL,
  `INVORGID2` bigint(20) NOT NULL,
  `INVFaturaTipi` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `INVNo` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `INVMusteriAdi` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `INVFaturaTarihi` date NOT NULL,
  `INVFaturaSaati` time NOT NULL,
  `INVFaturaOnayNo` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `INVFaturaOnayTarihi` date NOT NULL,
  `INVFaturaOnaySaati` time NOT NULL,
  `INVFaturaOnayYeri` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `INVFaturaBirimi` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'TRL',
  `INVMusteriCikisTarihi` date NOT NULL,
  `INVMusteriCikisSaati` time NOT NULL,
  `INVMusteriEPosta` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `INVUcusKodu` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `INVUcusTarihi` date NOT NULL,
  `INVUcusSaati` time NOT NULL,
  `INVUcusTerminali` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `INVUcusUlke` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `INVUcusSehir` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `INVPasaportNo` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `INVACEID` bigint(20) NOT NULL,
  `INVACEAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVACRID` bigint(20) NOT NULL,
  `INVACRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVALRID` bigint(20) NOT NULL,
  `INVALRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVMUOID` bigint(20) NOT NULL,
  `INVMUOAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVOTRID` bigint(20) NOT NULL,
  `INVOTRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVUCSID` bigint(20) NOT NULL,
  `INVUCSAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVKdvOrani` double NOT NULL,
  `INVKdvMatrahi` double NOT NULL,
  `INVKdvTutari` double NOT NULL,
  `INVGenelToplam` double NOT NULL,
  `INVURCSID` bigint(20) NOT NULL,
  `INVURCAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVAciklama` text COLLATE utf8_unicode_ci NOT NULL,
  `INVBayiAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVBayiSube` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `INVHATKodu` bigint(20) NOT NULL,
  `INVHATRenk` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `INVHATSayac` bigint(20) NOT NULL DEFAULT '0',
  `INVCTRL1` bigint(20) NOT NULL,
  `INVCTRL2` bigint(20) NOT NULL,
  `INVCTRL3` bigint(20) NOT NULL,
  `INVCTRL4` bigint(20) NOT NULL,
  `INVCTRL5` bigint(20) NOT NULL,
  `INVCTRL6` bigint(20) NOT NULL,
  `INVCTRL7` bigint(20) NOT NULL,
  `INVCTRL8` bigint(20) NOT NULL,
  `INVCTRL9` bigint(20) NOT NULL,
  `INVCTRL10` bigint(20) NOT NULL,
  `INVCTRL11` bigint(20) NOT NULL,
  `INVCTRLT2` date NOT NULL,
  `INVCTRLT4` date NOT NULL,
  `INVCTRLT6` date NOT NULL,
  `INVCTRLT7` date NOT NULL,
  `INVCTRLT8` date NOT NULL,
  `INVCTRLT9` date NOT NULL,
  `INVCTRLT10` date NOT NULL,
  PRIMARY KEY (`INVID`),
  KEY `INVNo` (`INVNo`),
  KEY `INVMusteriAdi` (`INVMusteriAdi`),
  KEY `INVUID` (`INVUID`),
  KEY `INVORGID` (`INVORGID`),
  KEY `INVFaturaTarihi` (`INVFaturaTarihi`),
  KEY `INVFaturaOnayTarihi` (`INVFaturaOnayTarihi`),
  KEY `INVMusteriCikisTarihi` (`INVMusteriCikisTarihi`),
  KEY `INVUcusTarihi` (`INVUcusTarihi`),
  KEY `INVCTRL1` (`INVCTRL1`),
  KEY `INVCTRL2` (`INVCTRL2`),
  KEY `INVCTRL3` (`INVCTRL3`),
  KEY `INVCTRL4` (`INVCTRL4`),
  KEY `INVCTRL5` (`INVCTRL5`),
  KEY `INVCTRL6` (`INVCTRL6`),
  KEY `INVCTRL7` (`INVCTRL7`),
  KEY `INVCTRL8` (`INVCTRL8`),
  KEY `INVCTRL9` (`INVCTRL9`),
  KEY `INVCTRL10` (`INVCTRL10`),
  KEY `INVCTRL11` (`INVCTRL11`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;


--
-- Tablo için tablo yapısı `Refund_Message`
--

CREATE TABLE IF NOT EXISTS `Refund_Message` (
  `ID` bigint(20) NOT NULL AUTO_INCREMENT,
  `RID` bigint(20) NOT NULL DEFAULT '0',
  `UID` bigint(20) NOT NULL DEFAULT '0',
  `MTo` bigint(20) NOT NULL DEFAULT '0',
  `MFrom` bigint(20) NOT NULL DEFAULT '0',
  `MDate` date NOT NULL DEFAULT '0000-00-00',
  `MTime` time NOT NULL DEFAULT '00:00:00',
  `Subject` varchar(250) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `Message` text COLLATE utf8_unicode_ci NOT NULL,
  `Box` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `Type` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `Readed` int(11) NOT NULL DEFAULT '0',
  `Deleted` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`ID`),
  KEY `RID` (`RID`),
  KEY `UID` (`UID`),
  KEY `MTo` (`MTo`),
  KEY `MFrom` (`MFrom`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo döküm verisi `Refund_Message`
--

INSERT INTO `Refund_Message` (`ID`, `RID`, `UID`, `MTo`, `MFrom`, `MDate`, `MTime`, `Subject`, `Message`, `Box`, `Type`, `Readed`, `Deleted`) VALUES
(21, 0, 29, 28, 29, '2010-04-20', '09:04:54', 'Selam', 'Firma ÃœyeliÄŸi testi sÃ¼resinde Ã–cal Tekin hesabÄ±nÄ± simlik ben kontrol edeceÄŸim. Gerekli Ã¶zel raporlar bu mail adresinde yÃ¶nlendirilecek.', 'Send', '', 1, 0),
(22, 0, 28, 28, 29, '2010-04-20', '09:04:54', 'Selam', 'Firma ÃœyeliÄŸi testi sÃ¼resinde Ã–cal Tekin hesabÄ±nÄ± simlik ben kontrol edeceÄŸim. Gerekli Ã¶zel raporlar bu mail adresinde yÃ¶nlendirilecek.', 'Receive', '', 1, 0),
(23, 0, 29, 28, 29, '2010-04-20', '09:04:34', 'Firma Yetkilisi Atama', 'Sana ait olan mail personel hesabini geÃ§ici olarak firma yetkilisi olarak tanÄ±mladÄ±m. YalnÄ±z firma yetkilisi olarak firma Ã¼yelik hesabÄ±nÄ± gÃ¶remeyeceksin.', 'Send', '', 1, 0),
(24, 0, 28, 28, 29, '2010-04-20', '09:04:34', 'Firma Yetkilisi Atama', 'Sana ait olan mail personel hesabini geÃ§ici olarak firma yetkilisi olarak tanÄ±mladÄ±m. YalnÄ±z firma yetkilisi olarak firma Ã¼yelik hesabÄ±nÄ± gÃ¶remeyeceksin.', 'Receive', '', 1, 0),
(25, 0, 29, 28, 29, '2010-04-20', '09:04:43', 'DiÄŸer Ã‡alÄ±ÅŸanlar', 'DiÄŸer Ã§alÄ±ÅŸanlarÄ±n lÃ¼tfen sisteme senin gibi Ã¼ye olup Bilgi DeÄŸiÅŸikliÄŸi bÃ¶lÃ¼mÃ¼nden kendinize ait olan firmayÄ± seÃ§melerini saÄŸlayabilirmisin.', 'Send', '', 1, 0),
(26, 0, 28, 28, 29, '2010-04-20', '09:04:43', 'DiÄŸer Ã‡alÄ±ÅŸanlar', 'DiÄŸer Ã§alÄ±ÅŸanlarÄ±n lÃ¼tfen sisteme senin gibi Ã¼ye olup Bilgi DeÄŸiÅŸikliÄŸi bÃ¶lÃ¼mÃ¼nden kendinize ait olan firmayÄ± seÃ§melerini saÄŸlayabilirmisin.', 'Receive', '', 1, 0),
(27, 0, 29, 28, 29, '2010-04-20', '09:04:15', 'Firma Ã‡alÄ±ÅŸanÄ± Kabul', 'Firma yetkilisi olarak personellerden gelen personel kabul taleplerini artÄ±k deÄŸerlendirebilirsin. Yani personelleriniz bireysel Ã¼yelikten sonra listeden kendi firmasÄ±nÄ± seÃ§erse gerekli yetkilendirme iÅŸlemlerini yapabilirsin.', 'Send', '', 1, 0),
(28, 0, 28, 28, 29, '2010-04-20', '09:04:15', 'Firma Ã‡alÄ±ÅŸanÄ± Kabul', 'Firma yetkilisi olarak personellerden gelen personel kabul taleplerini artÄ±k deÄŸerlendirebilirsin. Yani personelleriniz bireysel Ã¼yelikten sonra listeden kendi firmasÄ±nÄ± seÃ§erse gerekli yetkilendirme iÅŸlemlerini yapabilirsin.', 'Receive', '', 1, 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_MUO`
--

CREATE TABLE IF NOT EXISTS `Refund_MUO` (
  `MUOID` bigint(20) NOT NULL AUTO_INCREMENT,
  `MUOUID` bigint(20) NOT NULL,
  `MUOORGID` bigint(20) NOT NULL,
  `MUOUID2` bigint(20) NOT NULL,
  `MUOORGID2` bigint(20) NOT NULL,
  `MUOAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `MUOAdresi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `MUOTelefon1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `MUOTelefon2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `MUOFax` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `MUOEPosta` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `MUOEPosta2` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `MUOYetkili` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`MUOID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=2 ;

--
-- Tablo döküm verisi `Refund_MUO`
--

INSERT INTO `Refund_MUO` (`MUOID`, `MUOUID`, `MUOORGID`, `MUOUID2`, `MUOORGID2`, `MUOAdi`, `MUOAdresi`, `MUOTelefon1`, `MUOTelefon2`, `MUOFax`, `MUOEPosta`, `MUOEPosta2`, `MUOYetkili`) VALUES
(1, 5, 5, 0, 0, 'Polimore Otel', 'x', 'x', 'x', 'x', 'x', 'x', 'Polimore');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_OTR`
--

CREATE TABLE IF NOT EXISTS `Refund_OTR` (
  `OTRID` bigint(20) NOT NULL AUTO_INCREMENT,
  `OTRUID` bigint(20) NOT NULL,
  `OTRORGID` bigint(20) NOT NULL,
  `OTRUID2` bigint(20) NOT NULL,
  `OTRORGID2` bigint(20) NOT NULL,
  `OTRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OTRAdresi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OTRTelefon1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `OTRTelefon2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `OTRFax` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `OTREPosta` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `OTREPosta2` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `OTRYetkili` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `OTROtelAdi` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`OTRID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=4 ;

--
-- Tablo döküm verisi `Refund_OTR`
--

INSERT INTO `Refund_OTR` (`OTRID`, `OTRUID`, `OTRORGID`, `OTRUID2`, `OTRORGID2`, `OTRAdi`, `OTRAdresi`, `OTRTelefon1`, `OTRTelefon2`, `OTRFax`, `OTREPosta`, `OTREPosta2`, `OTRYetkili`, `OTROtelAdi`) VALUES
(3, 5, 5, 0, 0, 'Åžahin Test', 'x', 'x', 'x', 'x', 'x', 'x', 'x', 'MAGAZA');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_OUV`
--

CREATE TABLE IF NOT EXISTS `Refund_OUV` (
  `OUVXID` bigint(20) NOT NULL AUTO_INCREMENT,
  `OUVID` bigint(20) NOT NULL,
  `OUVUID` bigint(20) NOT NULL,
  `OUVORGID` bigint(20) NOT NULL,
  `OUVUID2` bigint(20) NOT NULL,
  `OUVORGID2` bigint(20) NOT NULL,
  `OUVFaturaTipi` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `OUVNo` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `OUVMusteriAdi` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `OUVFaturaTarihi` date NOT NULL,
  `OUVFaturaSaati` time NOT NULL,
  `OUVFaturaOnayNo` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `OUVFaturaOnayTarihi` date NOT NULL,
  `OUVFaturaOnaySaati` time NOT NULL,
  `OUVFaturaOnayYeri` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `OUVFaturaBirimi` varchar(10) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'TRL',
  `OUVMusteriCikisTarihi` date NOT NULL,
  `OUVMusteriCikisSaati` time NOT NULL,
  `OUVMusteriEPosta` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `OUVUcusKodu` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `OUVUcusTarihi` date NOT NULL,
  `OUVUcusSaati` time NOT NULL,
  `OUVUcusTerminali` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `OUVUcusUlke` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `OUVUcusSehir` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `OUVPasaportNo` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `OUVACEID` bigint(20) NOT NULL,
  `OUVACEAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVACRID` bigint(20) NOT NULL,
  `OUVACRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVALRID` bigint(20) NOT NULL,
  `OUVALRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVMUOID` bigint(20) NOT NULL,
  `OUVMUOAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVOTRID` bigint(20) NOT NULL,
  `OUVOTRAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVUCSID` bigint(20) NOT NULL,
  `OUVUCSAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVKdvOrani` double NOT NULL,
  `OUVKdvMatrahi` double NOT NULL,
  `OUVKdvTutari` double NOT NULL,
  `OUVGenelToplam` double NOT NULL,
  `OUVURCSID` bigint(20) NOT NULL,
  `OUVURCAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVAciklama` text COLLATE utf8_unicode_ci NOT NULL,
  `OUVBayiAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVBayiSube` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `OUVHATKodu` bigint(20) NOT NULL,
  `OUVHATRenk` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `OUVHATSayac` bigint(20) NOT NULL DEFAULT '0',
  `OUVCTRL1` bigint(20) NOT NULL,
  `OUVCTRL2` bigint(20) NOT NULL,
  `OUVCTRL3` bigint(20) NOT NULL,
  `OUVCTRL4` bigint(20) NOT NULL,
  `OUVCTRL5` bigint(20) NOT NULL,
  `OUVCTRL6` bigint(20) NOT NULL,
  `OUVCTRL7` bigint(20) NOT NULL,
  `OUVCTRL8` bigint(20) NOT NULL,
  `OUVCTRL9` bigint(20) NOT NULL,
  `OUVCTRL10` bigint(20) NOT NULL,
  `OUVCTRL11` bigint(20) NOT NULL,
  `OUVCTRLT2` int(11) NOT NULL,
  `OUVCTRLT4` int(11) NOT NULL,
  `OUVCTRLT6` int(11) NOT NULL,
  `OUVCTRLT7` int(11) NOT NULL,
  `OUVCTRLT8` int(11) NOT NULL,
  `OUVCTRLT9` int(11) NOT NULL,
  `OUVCTRLT10` int(11) NOT NULL,
  PRIMARY KEY (`OUVXID`),
  UNIQUE KEY `OUVID` (`OUVID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo için tablo yapısı `Refund_SavedData`
--

CREATE TABLE IF NOT EXISTS `Refund_SavedData` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `ORGID` int(11) NOT NULL DEFAULT '0',
  `USERID` int(11) NOT NULL DEFAULT '0',
  `Tree` int(11) NOT NULL DEFAULT '0',
  `Node` int(11) NOT NULL DEFAULT '0',
  `Date` date NOT NULL DEFAULT '0000-00-00',
  `Time` time NOT NULL DEFAULT '00:00:00',
  `Type` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `Name` varchar(150) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `Data` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `ORGID` (`ORGID`),
  KEY `USERID` (`USERID`),
  KEY `Tree` (`Tree`),
  KEY `Node` (`Node`),
  KEY `Name` (`Name`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=38 ;

--
-- Tablo döküm verisi `Refund_SavedData`
--

INSERT INTO `Refund_SavedData` (`ID`, `ORGID`, `USERID`, `Tree`, `Node`, `Date`, `Time`, `Type`, `Name`, `Data`) VALUES
(2, 29, 28, 8, 802, '2010-04-20', '11:04:16', 'Report', 'Fatura Raporu', 'a:117:{s:5:"Shema";a:1:{i:0;s:2:"28";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:13:"Fatura Raporu";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(4, 29, 28, 8, 802, '2010-04-30', '15:04:57', 'Report', 'Antalya Center-Marttan Devreden', 'a:117:{s:5:"Shema";a:1:{i:0;s:2:"31";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:31:"Antalya Center-Marttan Devreden";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:7:"Smaller";s:15:"INVFaturaTarihi";s:10:"01.04.2010";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:6:"Bigger";s:19:"INVFaturaOnayTarihi";s:10:"31.03.2010";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:1:"1";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(5, 29, 28, 8, 802, '2010-05-03', '09:05:48', 'Report', 'genel icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:11:"genel icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:1:"0";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:1:"0";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:1:"0";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:6:"Bigger";s:8:"INVCTRL9";s:1:"0";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:6:"Bigger";s:9:"INVCTRL10";s:1:"0";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(12, 29, 28, 8, 802, '2010-05-06', '08:05:39', 'Report', 'genel icmal-son2', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"30";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:16:"genel icmal-son2";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:1:"0";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:1:"0";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:1:"0";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:1:"1";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:11:"BiggerEqual";s:9:"INVCTRL10";s:1:"0";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(11, 29, 28, 8, 802, '2010-05-05', '15:05:42', 'Report', 'genel icmal-son', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:15:"genel icmal-son";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:1:"1";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:6:"Bigger";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(10, 29, 28, 8, 802, '2010-05-05', '05:05:31', 'Report', 'MayÄ±sa Kalan Faturalar_son', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:11:{i:0;s:1:"1";i:1;s:1:"2";i:2;s:1:"3";i:3;s:1:"5";i:4;s:1:"6";i:5;s:2:"12";i:6;s:2:"13";i:7;s:2:"20";i:8;s:2:"22";i:9;s:2:"23";i:10;s:2:"29";}s:11:"QueryHeader";s:27:"MayÄ±sa Kalan Faturalar_son";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:11:"BiggerEqual";s:15:"INVFaturaTarihi";s:10:"01.04.2010";s:16:"YINVFaturaTarihi";s:12:"SmallerEqual";s:17:"YYINVFaturaTarihi";s:10:"31.04.2010";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:6:"Bigger";s:21:"INVMusteriCikisTarihi";s:10:"30.04.2010";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:11:"BiggerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:12:"SmallerEqual";s:8:"INVCTRL9";s:1:"0";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:12:"SmallerEqual";s:9:"INVCTRL10";s:1:"0";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(9, 29, 28, 8, 802, '2010-05-05', '03:05:19', 'Report', 'MayÄ±sa Kalan Faturalar', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:23:"MayÄ±sa Kalan Faturalar";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:6:"Bigger";s:21:"INVMusteriCikisTarihi";s:10:"30.04.2010";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:11:"BiggerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:6:"Bigger";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:6:"Bigger";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(13, 29, 28, 8, 802, '2010-05-06', '08:05:16', 'Report', 'genel icmal-son2', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"30";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:16:"genel icmal-son2";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:1:"0";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:1:"0";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:1:"0";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:1:"1";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:11:"BiggerEqual";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(14, 29, 28, 8, 802, '2010-05-06', '17:05:28', 'Report', 'Ä°CMAL RAPORU..', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:15:"Ä°CMAL RAPORU..";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:1:"0";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:1:"1";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:11:"BiggerEqual";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(15, 29, 28, 8, 802, '2010-05-09', '16:05:12', 'Report', 'MayÄ±sa Devreden Faturalar', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:26:"MayÄ±sa Devreden Faturalar";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:6:"Bigger";s:21:"INVMusteriCikisTarihi";s:10:"31.04.2010";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:1:"1";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:1:"1";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:1:"1";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:1:"1";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:1:"0";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:1:"1";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:11:"BiggerEqual";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(16, 29, 28, 8, 802, '2010-05-09', '16:05:33', 'Report', 'MayÄ±sa Devreden Faturalar', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:26:"MayÄ±sa Devreden Faturalar";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:6:"Bigger";s:21:"INVMusteriCikisTarihi";s:10:"31.04.2010";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:1:"1";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:1:"1";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:1:"1";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:1:"1";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:11:"BiggerEqual";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(17, 29, 28, 8, 802, '2010-05-09', '16:05:35', 'Report', 'MayÄ±sa Devreden Faturalar', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:26:"MayÄ±sa Devreden Faturalar";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:5:"94944";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:6:"Bigger";s:21:"INVMusteriCikisTarihi";s:10:"31.04.2010";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:11:"BiggerEqual";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}');
INSERT INTO `Refund_SavedData` (`ID`, `ORGID`, `USERID`, `Tree`, `Node`, `Date`, `Time`, `Type`, `Name`, `Data`) VALUES
(18, 29, 28, 8, 802, '2010-05-09', '16:05:03', 'Report', 'MayÄ±sa Devreden Faturalar', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:26:"MayÄ±sa Devreden Faturalar";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:6:"Bigger";s:21:"INVMusteriCikisTarihi";s:10:"31.04.2010";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:1:"1";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:1:"1";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:1:"1";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:1:"1";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:1:"1";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:1:"1";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:1:"1";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:1:"1";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:11:"BiggerEqual";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(19, 29, 28, 8, 802, '2010-05-09', '16:05:34', 'Report', 'MayÄ±sa Devreden Faturalar', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:1:{i:0;s:1:"0";}s:11:"QueryHeader";s:26:"MayÄ±sa Devreden Faturalar";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:6:"Bigger";s:21:"INVMusteriCikisTarihi";s:10:"31.04.2010";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:12:"SmallerEqual";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:12:"SmallerEqual";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:12:"SmallerEqual";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:11:"BiggerEqual";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:11:"BiggerEqual";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"EXCELREPORT";s:21:"Excel (XML) DosyasÄ± ";}'),
(28, 29, 70, 8, 802, '2010-07-27', '01:07:01', 'Report', 'Genel icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:1:"0";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:11:"Genel icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(22, 29, 70, 8, 802, '2010-07-27', '01:07:49', 'Report', 'Alice icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"62";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:11:"Alice icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(23, 29, 70, 8, 802, '2010-07-27', '01:07:37', 'Report', 'GÃ¼lgen icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"56";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:13:"GÃ¼lgen icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(24, 29, 70, 8, 802, '2010-07-27', '01:07:50', 'Report', 'Arya icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"57";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:10:"Arya icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(25, 29, 70, 8, 802, '2010-07-27', '01:07:06', 'Report', 'Denver icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"67";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:12:"Denver icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(26, 29, 70, 8, 802, '2010-07-27', '01:07:22', 'Report', 'Doruk icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"59";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:11:"Doruk icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(29, 29, 70, 8, 802, '2010-07-27', '01:07:19', 'Report', 'Enver icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"53";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:11:"Enver icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(30, 29, 70, 8, 802, '2010-07-27', '01:07:33', 'Report', 'HÃ¼ner icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"60";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:12:"HÃ¼ner icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(31, 29, 70, 8, 802, '2010-07-27', '01:07:45', 'Report', 'Hadrian icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"61";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:13:"Hadrian icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(32, 29, 70, 8, 802, '2010-07-27', '01:07:54', 'Report', 'Leyani icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"68";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:12:"Leyani icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}');
INSERT INTO `Refund_SavedData` (`ID`, `ORGID`, `USERID`, `Tree`, `Node`, `Date`, `Time`, `Type`, `Name`, `Data`) VALUES
(33, 29, 70, 8, 802, '2010-07-27', '01:07:09', 'Report', 'Lydion icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"63";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:12:"Lydion icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(34, 29, 70, 8, 802, '2010-07-27', '01:07:20', 'Report', 'PÄ±rlanta icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"69";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:15:"PÄ±rlanta icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(35, 29, 70, 8, 802, '2010-07-27', '01:07:29', 'Report', 'Paragon icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"64";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:13:"Paragon icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(36, 29, 70, 8, 802, '2010-07-27', '01:07:41', 'Report', 'Punt icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"55";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:10:"Punt icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}'),
(37, 29, 70, 8, 802, '2010-07-27', '01:07:58', 'Report', 'Viking icmal', 'a:127:{s:5:"Shema";a:1:{i:0;s:2:"65";}s:5:"Field";a:6:{i:0;s:1:"1";i:1;s:1:"3";i:2;s:2:"22";i:3;s:2:"25";i:4;s:2:"26";i:5;s:2:"28";}s:11:"QueryHeader";s:12:"Viking icmal";s:9:"QuerySave";s:1:"1";s:6:"XINVNo";s:5:"Equal";s:5:"INVNo";s:0:"";s:6:"YINVNo";s:5:"Equal";s:7:"YYINVNo";s:0:"";s:14:"XINVMusteriAdi";s:5:"Equal";s:13:"INVMusteriAdi";s:0:"";s:16:"XINVFaturaTarihi";s:5:"Equal";s:15:"INVFaturaTarihi";s:0:"";s:16:"YINVFaturaTarihi";s:5:"Equal";s:17:"YYINVFaturaTarihi";s:0:"";s:15:"XINVFaturaSaati";s:5:"Equal";s:14:"INVFaturaSaati";s:0:"";s:22:"XINVMusteriCikisTarihi";s:5:"Equal";s:21:"INVMusteriCikisTarihi";s:0:"";s:22:"YINVMusteriCikisTarihi";s:5:"Equal";s:23:"YYINVMusteriCikisTarihi";s:0:"";s:21:"XINVMusteriCikisSaati";s:5:"Equal";s:20:"INVMusteriCikisSaati";s:0:"";s:10:"XINVUCSAdi";s:5:"Equal";s:9:"INVUCSAdi";s:0:"";s:12:"XINVUcusKodu";s:5:"Equal";s:11:"INVUcusKodu";s:0:"";s:14:"XINVUcusTarihi";s:5:"Equal";s:13:"INVUcusTarihi";s:0:"";s:14:"YINVUcusTarihi";s:5:"Equal";s:15:"YYINVUcusTarihi";s:0:"";s:13:"XINVUcusSaati";s:5:"Equal";s:12:"INVUcusSaati";s:0:"";s:17:"XINVUcusTerminali";s:5:"Equal";s:16:"INVUcusTerminali";s:0:"";s:12:"XINVUcusUlke";s:5:"Equal";s:11:"INVUcusUlke";s:0:"";s:13:"XINVUcusSehir";s:5:"Equal";s:12:"INVUcusSehir";s:0:"";s:14:"XINVPasaportNo";s:5:"Equal";s:13:"INVPasaportNo";s:0:"";s:14:"YINVPasaportNo";s:5:"Equal";s:15:"YYINVPasaportNo";s:0:"";s:10:"XINVACEAdi";s:5:"Equal";s:9:"INVACEAdi";s:0:"";s:10:"XINVACRAdi";s:5:"Equal";s:9:"INVACRAdi";s:0:"";s:10:"XINVALRAdi";s:5:"Equal";s:9:"INVALRAdi";s:0:"";s:10:"XINVMUOAdi";s:5:"Equal";s:9:"INVMUOAdi";s:0:"";s:10:"XINVOTRAdi";s:5:"Equal";s:9:"INVOTRAdi";s:0:"";s:14:"XINVKdvMatrahi";s:5:"Equal";s:13:"INVKdvMatrahi";s:0:"";s:14:"YINVKdvMatrahi";s:5:"Equal";s:15:"YYINVKdvMatrahi";s:0:"";s:12:"XINVKdvOrani";s:5:"Equal";s:11:"INVKdvOrani";s:0:"";s:12:"YINVKdvOrani";s:5:"Equal";s:13:"YYINVKdvOrani";s:0:"";s:13:"XINVKdvTutari";s:5:"Equal";s:12:"INVKdvTutari";s:0:"";s:13:"YINVKdvTutari";s:5:"Equal";s:14:"YYINVKdvTutari";s:0:"";s:15:"XINVGenelToplam";s:5:"Equal";s:14:"INVGenelToplam";s:0:"";s:15:"YINVGenelToplam";s:5:"Equal";s:16:"YYINVGenelToplam";s:0:"";s:10:"XINVURCAdi";s:5:"Equal";s:9:"INVURCAdi";s:0:"";s:16:"XINVFaturaOnayNo";s:5:"Equal";s:15:"INVFaturaOnayNo";s:0:"";s:20:"XINVFaturaOnayTarihi";s:5:"Equal";s:19:"INVFaturaOnayTarihi";s:0:"";s:20:"YINVFaturaOnayTarihi";s:5:"Equal";s:21:"YYINVFaturaOnayTarihi";s:0:"";s:19:"XINVFaturaOnaySaati";s:5:"Equal";s:18:"INVFaturaOnaySaati";s:0:"";s:18:"XINVFaturaOnayYeri";s:5:"Equal";s:17:"INVFaturaOnayYeri";s:0:"";s:11:"XINVBayiAdi";s:5:"Equal";s:10:"INVBayiAdi";s:0:"";s:12:"XINVBayiSube";s:5:"Equal";s:11:"INVBayiSube";s:0:"";s:12:"XINVHATSayac";s:5:"Equal";s:11:"INVHATSayac";s:0:"";s:12:"YINVHATSayac";s:5:"Equal";s:13:"YYINVHATSayac";s:0:"";s:9:"XINVCTRL1";s:5:"Equal";s:8:"INVCTRL1";s:0:"";s:9:"YINVCTRL1";s:5:"Equal";s:10:"YYINVCTRL1";s:0:"";s:9:"XINVCTRL2";s:5:"Equal";s:8:"INVCTRL2";s:0:"";s:9:"YINVCTRL2";s:5:"Equal";s:10:"YYINVCTRL2";s:0:"";s:9:"XINVCTRL3";s:5:"Equal";s:8:"INVCTRL3";s:0:"";s:9:"YINVCTRL3";s:5:"Equal";s:10:"YYINVCTRL3";s:0:"";s:9:"XINVCTRL4";s:5:"Equal";s:8:"INVCTRL4";s:0:"";s:9:"YINVCTRL4";s:5:"Equal";s:10:"YYINVCTRL4";s:0:"";s:9:"XINVCTRL6";s:5:"Equal";s:8:"INVCTRL6";s:0:"";s:9:"YINVCTRL6";s:5:"Equal";s:10:"YYINVCTRL6";s:0:"";s:9:"XINVCTRL7";s:5:"Equal";s:8:"INVCTRL7";s:0:"";s:9:"YINVCTRL7";s:5:"Equal";s:10:"YYINVCTRL7";s:0:"";s:9:"XINVCTRL8";s:5:"Equal";s:8:"INVCTRL8";s:0:"";s:9:"YINVCTRL8";s:5:"Equal";s:10:"YYINVCTRL8";s:0:"";s:9:"XINVCTRL9";s:5:"Equal";s:8:"INVCTRL9";s:0:"";s:9:"YINVCTRL9";s:5:"Equal";s:10:"YYINVCTRL9";s:0:"";s:10:"XINVCTRL10";s:5:"Equal";s:9:"INVCTRL10";s:0:"";s:10:"YINVCTRL10";s:5:"Equal";s:11:"YYINVCTRL10";s:0:"";s:12:"XINVAciklama";s:5:"Equal";s:11:"INVAciklama";s:0:"";s:11:"PRINTREPORT";s:14:"Ekrana Listele";}');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_Support`
--

CREATE TABLE IF NOT EXISTS `Refund_Support` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `SupportKey` int(30) NOT NULL,
  `ORGID` int(11) NOT NULL,
  `UID` int(11) NOT NULL,
  `IP` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `Date` date NOT NULL,
  `Time` time NOT NULL,
  `Company` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `Name` varchar(51) COLLATE utf8_unicode_ci NOT NULL,
  `Sirname` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `Email` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `Telephone` varchar(35) COLLATE utf8_unicode_ci NOT NULL,
  `Text` text COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `SupportKey` (`SupportKey`),
  KEY `ORGID` (`ORGID`),
  KEY `UID` (`UID`),
  KEY `Date` (`Date`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=2 ;

--
-- Tablo döküm verisi `Refund_Support`
--

INSERT INTO `Refund_Support` (`ID`, `SupportKey`, `ORGID`, `UID`, `IP`, `Date`, `Time`, `Company`, `Name`, `Sirname`, `Email`, `Telephone`, `Text`) VALUES
(1, 1120020022, 5, 8, '81.213.64.204', '2010-04-15', '15:04:18', 'Polimore', 'test', 'test', 'ferditekin@gmail.com', '', 'Deneme destek merkezi mesaji.\r\n\r\nHello Space!!!');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_UCS`
--

CREATE TABLE IF NOT EXISTS `Refund_UCS` (
  `UCSID` bigint(20) NOT NULL AUTO_INCREMENT,
  `UCSUID` bigint(20) NOT NULL,
  `UCSORGID` bigint(20) NOT NULL,
  `UCSUID2` bigint(20) NOT NULL,
  `UCSORGID2` bigint(20) NOT NULL,
  `UCSAdi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `UCSAdresi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `UCSTelefon1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `UCSTelefon2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `UCSFax` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `UCSEPosta` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `UCSEPosta2` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `UCSYetkili` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`UCSID`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=16 ;

--
-- Tablo döküm verisi `Refund_UCS`
--

INSERT INTO `Refund_UCS` (`UCSID`, `UCSUID`, `UCSORGID`, `UCSUID2`, `UCSORGID2`, `UCSAdi`, `UCSAdresi`, `UCSTelefon1`, `UCSTelefon2`, `UCSFax`, `UCSEPosta`, `UCSEPosta2`, `UCSYetkili`) VALUES
(4, 5, 5, 0, 0, 'Polimore Air', 'x', 'x', 'x', 'x', 'x', 'x', 'Polimore'),
(5, 1, 1, 0, 0, 'SunExpress', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(6, 1, 1, 0, 0, 'THY', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(7, 1, 1, 0, 0, 'Pegasus', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(8, 1, 1, 0, 0, 'Anadolu Jet', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(9, 1, 1, 0, 0, 'Onur Air', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(10, 1, 1, 0, 0, 'Atlas Jet', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(11, 1, 1, 0, 0, 'Condor', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(12, 1, 1, 0, 0, 'Corendon', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(13, 1, 1, 0, 0, 'SkyAirlines', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(14, 1, 1, 0, 0, 'Firebird', ' ', ' ', ' ', ' ', ' ', ' ', ' '),
(15, 1, 1, 0, 0, 'Bonair', ' ', ' ', ' ', ' ', ' ', ' ', ' ');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_User`
--

CREATE TABLE IF NOT EXISTS `Refund_User` (
  `UID` int(11) NOT NULL AUTO_INCREMENT,
  `UIN` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `UIP` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `ADMIN` tinyint(4) DEFAULT '0',
  `UIL` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `UIS` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `UIA` bigint(20) NOT NULL DEFAULT '0',
  `UILA` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `UIIP` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `UII` tinytext COLLATE utf8_unicode_ci,
  `UNAME` varchar(51) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `USIRNAME` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `UCOMPANY` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `UCOMPANYSITE` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `UDATE` date NOT NULL DEFAULT '0000-00-00',
  `ORGID` int(11) NOT NULL DEFAULT '0',
  `CompanyAddress` varchar(200) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `CompanyTelephone` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `CompanyFaxs` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `CompanyBankName` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `CompanyBankNo` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `CompanyTaxsPlace` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `CompanyTaxsNo` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `CompanyBillSerial` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `CompanyBillNo` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `OrgLastTime` date NOT NULL,
  `ORGNAME` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `Lock` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`UID`,`UIN`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo döküm verisi `Refund_User`
--

INSERT INTO `Refund_User` (`UID`, `UIN`, `UIP`, `ADMIN`, `UIL`, `UIS`, `UIA`, `UILA`, `UIIP`, `UII`, `UNAME`, `USIRNAME`, `UCOMPANY`, `UCOMPANYSITE`, `UDATE`, `ORGID`, `CompanyAddress`, `CompanyTelephone`, `CompanyFaxs`, `CompanyBankName`, `CompanyBankNo`, `CompanyTaxsPlace`, `CompanyTaxsNo`, `CompanyBillSerial`, `CompanyBillNo`, `OrgLastTime`, `ORGNAME`, `Lock`) VALUES
(1, 'refund@refund.polimore.com', '*7E9E415B2D1396D030849B4DC2D470C5B686CCE3', 0, '', 'z96m', 1, '2014-07-31 09:07:18', '78.167.45.49', NULL, 'Demo MARS', 'Refund', 'Demo MARS Refund Company', 'www.spacerefund.com', '2010-05-19', 1, '', '', '', '', '', '', '', '', '', '2019-04-01', '', 0),
(5, 'ferditekin@polimore.com', '1970269e3bb4d708', 0, '', '7cnc', 1, '2010-05-04 07:05:28', '85.96.66.93', NULL, 'Ferdi', 'Tekin', 'Polimore', '', '0000-00-00', 5, '', '', '', '', '', '', '', '', '', '2013-04-01', '', 0),
(3, 'seller1@refund.polimore.com', '*2BBE53779D5871F8BA97826C9298873823FD53EE', 0, 'Own+Personnel', 'w4xr', 1, '2010-08-16 14:08:33', '85.96.66.34', NULL, 'Sel', 'Ler1', 'SELLER 1', '', '0000-00-00', 1, '', '', '', '', '', '', '', '', '', '2019-04-01', '', 0),
(4, 'seller2@refund.polimore.com', '*CC1354CC99AC72265700E348F536D06AA865F283', 0, 'Own+Management', 'gcvw', 1, '2010-05-06 10:05:23', '85.99.70.129', NULL, 'Sel', 'Ler2', 'SELLER 2', '', '0000-00-00', 1, '', '', '', '', '', '', '', '', '', '2019-04-01', '', 0),
(27, 'ferditekin@gmail.com', '*FB5439E8FAAB1DAF99853286A6436C53B46B28B2', 0, 'Own+Management', 'p68b', 1, '2010-04-15 15:04:07', '81.213.64.204', NULL, 'test', 'test', 'Deneme A.Åž.', '', '2010-04-15', 5, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(28, 'kaank@tacrefund.com', '3df6e1061ea9d710', 0, 'Single', '', 1, '2010-05-18 03:05:09', '88.252.171.217', NULL, 'Kaan ', 'KARATAÃ‡', '', '', '2010-04-19', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(29, 'ocaltekin@tacrefund.com', '28cf54776734cd70', 0, 'Guest', 'fn5m', 1, '2010-08-04 02:08:06', '88.231.76.253', NULL, 'Ã–cal', 'Tekin', 'TAÃ‡ YATIRIM DANIÅžMANLIK', 'www.tacrefund.com', '0000-00-00', 29, '', '', '', '', '', '', '', '', '', '2011-08-01', '', 0),
(36, 'ayt@tac-ayt.com', '7f0d8f642c57f04e', 0, 'Single', '', 1, '2010-07-03 12:07:20', '78.163.188.255', NULL, 'Arya', ' ', '', '', '2010-04-30', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(30, 'kaank@tac-ayt.com', '59f2b32660395a52', 0, 'Single', '', 1, '2010-05-18 02:05:39', '88.252.171.217', NULL, 'Denver', 'Deri', '', '', '2010-04-21', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(31, 'hilals@tac-ayt.com', '47781f8f37f05c26', 0, 'Single', '', 1, '2010-07-03 12:07:59', '78.163.188.255', NULL, 'Antalya', 'Center', '', '', '2010-04-21', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(32, 'ayt@tacrefund.com', '683f6cad5b174b53', 0, 'Guest', '18ac9a58faf6cc776c380a6fdb38f00a', 1, '2010-04-22 13:04:18', '88.231.72.215', NULL, 'KÄ±rcÄ±lar ', 'Mondial', '', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(33, 'kaank@etsyazilim.com', '3df6e1061ea9d710', 0, 'Single', '', 1, '2010-04-23 01:04:13', '88.252.171.177', NULL, 'KÄ±rcÄ±lar', 'Mondial', '', '', '2010-04-22', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(34, 'kizilmeydan_@hotmail.com', '3df6e1061ea9d710', 0, 'Guest', '7vyr', 1, '2010-04-22 14:04:43', '88.231.72.215', NULL, ' KÄ±rcÄ±lar', 'Mondial', '', '', '2010-04-22', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(35, 'remzi.ozsoy@tacrefund.com', '06a51d8b2b2552cc', 0, 'Single', '', 1, '2010-06-29 07:06:37', '88.231.92.225', NULL, 'DoÄŸuÅŸ', 'Jewel', '', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(37, 'ayt-info@tacrefund.com', '5f3eb1007c70a340', 0, 'Guest', 'd25941751d74f48166ae68c1059d062d', 1, '2010-04-30 16:04:17', '88.231.72.215', NULL, 'OTTIMO', ' ', '', '', '2010-04-30', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(38, 'tetra@odtu.com', '702649505d5c6bf9', 0, 'Single', '', 1, '2010-05-18 02:05:02', '88.252.171.217', NULL, 'Hadrian', ' ', '', '', '2010-05-03', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(39, 'test_ant1@hotmail.com', '70304d922c550cb9', 0, 'Single', '', 1, '2010-06-29 08:06:47', '88.231.92.225', NULL, 'Yasacan', 'Lederland', '', '', '2010-05-03', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(45, 'test_ant5@mynet.com', '0ddff4f307c69839', 0, 'Single', '', 1, '2010-06-11 03:06:19', '88.231.78.240', NULL, 'Alice', 'KÄ±rcÄ±lar', '', '', '2010-05-06', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(40, 'turkcesiir@mynet.com', '3abcc6f634f7af22', 0, 'Single', '', 1, '2010-05-06 09:05:43', '88.231.53.131', NULL, 'Lydion', 'Mucevherat', '', '', '2010-05-03', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(41, 'test_ant1@mynet.com', '42bd036440970955', 0, 'Single', '', 1, '2010-05-03 05:05:13', '88.231.53.131', NULL, 'HÃ¼ner', 'Deri', '', '', '2010-05-03', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(42, 'test_ant2@mynet.com', '06a51d8b2b2552cc', 0, 'Single', '', 1, '2010-06-11 03:06:46', '88.231.78.240', NULL, 'Doruk', 'Deri', '', '', '2010-05-03', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(43, 'test_ant3@mynet.com', '42bd036440970955', 0, 'Single', '', 1, '2010-05-03 06:05:02', '88.231.53.131', NULL, 'Paragon', ' ', '', '', '2010-05-03', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(44, 'test_ant4@mynet.com', '54d0b8332b80f98c', 0, 'Single', '', 1, '2010-06-29 06:06:09', '88.231.92.225', NULL, 'Viking', ' ', '', '', '2010-05-03', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(46, 'tacoto1@mynet.com', '06a51d8b2b2552cc', 0, 'Single', '', 1, '2010-06-29 08:06:37', '88.231.92.225', NULL, 'Hadrian', ' ', '', '', '2010-05-18', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(47, 'tacoto2@mynet.com', '54d0b8332b80f98c', 0, 'Single', '', 1, '2010-06-14 09:06:52', '88.252.161.162', NULL, 'Lydion', 'Muc.', '', '', '2010-05-18', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(48, 'tacoto3@mynet.com', '4260a1f645ca415b', 0, 'Guest', '85555328b6f79df3a85c19f3ef8764e2', 0, '2010-05-18 03:05:40', '88.252.171.217', NULL, 'Denver', 'Deri', '', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(49, 'tacoto4@mynet.com', '54d0b8332b80f98c', 0, 'Single', '', 1, '2010-06-11 04:06:24', '88.231.78.240', NULL, 'Denver ', 'Deri ', '', '', '2010-05-18', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(50, 'tacyonetici@mynet.com', '76c0834b03ac8b0e', 0, 'Single', 'zt6d', 1, '2010-05-18 03:05:55', '88.252.171.217', NULL, 'TAÃ‡ ', 'YATIRIM', 'TAÃ‡ YATIRIM DANIÅžMANLIK', '', '2010-05-18', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(51, 'yonetici@tacrefund.com', '3acba36f05eae868', 0, 'All+Management', 'b4rn', 1, '2010-08-04 08:08:20', '85.106.192.147', NULL, 'Tac', 'YÃ¶netim', 'TAÃ‡ YATIRIM DANIÅžMANLIK', '', '2010-07-02', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(52, 'ponto@tacrefund.com', '0c95234760ae5a28', 0, 'Guest', 'e630ff4617c1ea8da994d4a28c33f60c', 0, '2010-07-03 02:07:03', '88.231.50.175', NULL, 'ponto', 'ponto', '', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(53, 'enver.bayi@tacrefund.com', '0c93b3f360b67f49', 0, 'Own+One', 'Own+One', 1, '2010-07-05 02:07:05', '88.231.50.175', NULL, 'enver', 'bayi', 'Enver', '', '2010-07-03', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(54, 'leyani@tacrefund.com', '0c95234760ae5a28', 0, 'Guest', '', 1, '2010-07-03 08:07:13', '88.231.50.175', NULL, 'leyani', 'bayi', '', '', '2010-07-03', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(55, 'punt.bayi@tacrefund.com', '0c93b1b860b6810e', 0, 'Own+One', 'Own+One', 1, '2010-07-05 02:07:58', '88.231.50.175', NULL, 'punt', 'bayi', 'Punt', '', '2010-07-03', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(56, 'gulgen.bayi@tacrefund.com', '0c952d2f60ae6410', 0, 'Own+One', '2y8n', 1, '2010-10-16 07:10:28', '88.252.172.181', NULL, 'Antalya center', ' bayi', 'Antalya center(GÃ¼lgen)', '', '2010-07-05', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(57, 'arya.bayi@tacrefund.com', '0c952fe060ae66c1', 0, 'Own+One', 'Own+One', 1, '2010-07-05 02:07:09', '88.231.50.175', NULL, 'Arya', 'bayi', 'Arya', '', '2010-07-05', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(58, 'pilanta.bayi@tacrefund.com', '0c95234760ae5a28', 0, 'Guest', 'e432dadd742a58b860457ac72592ec25', 0, '2010-07-05 01:07:34', '88.231.50.175', NULL, 'PÄ±rlanta', 'bayi', '', '', '0000-00-00', 0, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(59, 'doruk.bayi@tacrefund.com', '0c952b9e60ae627f', 0, 'Own+One', 'Own+One', 1, '2010-07-08 01:07:05', '88.231.84.89', NULL, 'Doruk', 'bayi', 'Doruk', '', '2010-07-07', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(60, 'huner.bayi@tacrefund.com', '0c952a5360ae6334', 0, 'Own+One', 'Own+One', 1, '2010-07-08 01:07:09', '88.231.84.89', NULL, 'HÃ¼ner', 'bayi', 'HÃ¼ner', '', '2010-07-08', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(61, 'hadrian.bayi@tacrefund.com', '0c95241460ae5cf5', 0, 'Own+One', 'Own+One', 1, '2010-07-08 01:07:33', '88.231.84.89', NULL, 'Hadrian(Lara kuyum)', 'bayi', 'Hadrian(Lara kuyum)', '', '2010-07-08', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(62, 'alice.bayi@tacrefund.com', '0c9526c960ae5faa', 0, 'Own+One', 'psvg', 1, '2010-07-22 12:07:31', '78.162.4.66', NULL, 'Alice(KÄ±rcÄ±lar-mondial)', 'bayi', 'Alice (KÄ±rcÄ±lar-mondial)', '', '2010-07-06', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(63, 'lydion.bayi@tacrefund.com', '0c95208260ae5963', 0, 'Own+One', 'Own+One', 1, '2010-07-06 06:07:47', '88.231.50.175', NULL, 'Lydion', 'bayi', 'Lydion', '', '2010-07-06', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(64, 'paragon.bayi@tacrefund.com', '0c95234760ae5a28', 0, 'Own+One', 'Own+One', 1, '2010-07-06 06:07:30', '88.231.50.175', NULL, 'Paragon', 'bayi', 'Paragon', '', '2010-07-06', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(65, 'viking.bayi@tacrefund.com', '0c93b91f60b68875', 0, 'Own+One', 'Own+One', 1, '2010-07-06 06:07:22', '88.231.50.175', NULL, 'Viking', 'bayi', 'Viking', '', '2010-07-06', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(66, 'aktiva.bayi@tacrefund.com', '0c93b8c460b6881a', 0, 'Own+One', 'Own+One', 1, '2010-07-06 06:07:46', '88.231.50.175', NULL, 'Aktiva (YaÅŸacan)', 'bayi', 'Aktiva (YaÅŸacan)', '', '2010-07-06', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(67, 'denver.bayi@tacrefund.com', '0c93be8960b681df', 0, 'Own+One', 'Own+One', 1, '2010-07-08 01:07:05', '88.231.84.89', NULL, 'Denver', 'bayi', 'Denver', '', '2010-07-08', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(68, 'leyani.bayi@tacrefund.com', '0c93bc4e60b683a4', 0, 'Own+One', 'Own+One', 1, '2010-07-05 02:07:20', '88.231.50.175', NULL, 'Leyani', 'bayi', 'Leyani', '', '2010-07-05', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(69, 'pirlanta.bayi@tacrefund.com', '0c9529a560ae6086', 0, 'Own+One', 'y86k', 1, '2010-07-19 03:07:16', '88.231.75.54', NULL, 'PÄ±rlanta', 'bayi', 'PÄ±rlanta', '', '2010-07-05', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(70, 'yoneticiofis@tacrefund.com', '725f677336b6fefb', 0, 'All+Management', '4pz7', 1, '2010-08-12 07:08:35', '78.162.24.65', NULL, 'Tac', 'YÃ¶netim Ofis', 'TAÃ‡ YATIRIM DANIÅžMANLIK', '', '2010-07-26', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(71, 'ertekin.bayi@tacrefund.com', '0c93b77d60b67ad3', 0, 'Own+One', 'Own+One', 1, '2010-07-30 09:07:44', '88.231.54.122', NULL, 'Ertekin', 'bayi', 'Ertekin', '', '2010-07-30', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0),
(72, 'ozherek.bayi@tacrefund.com', '0c93b52260b67c78', 0, 'Own+One', 'Own+One', 1, '2010-07-31 09:07:30', '85.110.225.3', NULL, 'Ã–zherek', 'bayi', 'Ã–zherek', '', '2010-07-31', 29, '', '', '', '', '', '', '', '', '', '0000-00-00', '', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `Refund_Values`
--

CREATE TABLE IF NOT EXISTS `Refund_Values` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Label` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `Name` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `Value` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `Label` (`Label`),
  KEY `Name` (`Name`),
  KEY `Value` (`Value`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1 ;

--
-- Tablo döküm verisi `Refund_Values`
--

INSERT INTO `Refund_Values` (`id`, `Label`, `Name`, `Value`) VALUES
(1, 'USERLEVEL', 'All+Management', 'All+Management'),
(2, 'USERLEVEL', 'Single', 'Single'),
(3, 'USERLEVEL', 'All+Personnel', 'All+Personnel'),
(4, 'USERLEVEL', 'All+One', 'All+One'),
(5, 'USERLEVEL', 'Own+Management', 'Own+Management'),
(6, 'USERLEVEL', 'Own+One', 'Own+One'),
(7, 'USERLEVEL', 'Own+Personnel', 'Own+Personnel'),
(16, 'MONEYTYPE', 'AED', 'AED'),
(15, 'MONEYTYPE', 'ADP', 'ADP'),
(14, 'MONEYTYPE', 'AFN', 'AFN'),
(17, 'MONEYTYPE', 'ALL', 'ALL'),
(18, 'MONEYTYPE', 'AMD', 'AMD'),
(19, 'MONEYTYPE', 'ANG', 'ANG'),
(20, 'MONEYTYPE', 'AOA', 'AOA'),
(21, 'MONEYTYPE', 'ARS', 'ARS'),
(22, 'MONEYTYPE', 'ATS', 'ATS'),
(23, 'MONEYTYPE', 'AUD', 'AUD'),
(24, 'MONEYTYPE', 'AWG', 'AWG'),
(25, 'MONEYTYPE', 'AZM', 'AZM'),
(26, 'MONEYTYPE', 'BAM', 'BAM'),
(27, 'MONEYTYPE', 'BBD', 'BBD'),
(28, 'MONEYTYPE', 'BDT', 'BDT'),
(29, 'MONEYTYPE', 'BEF', 'BEF'),
(30, 'MONEYTYPE', 'BGL', 'BGL'),
(31, 'MONEYTYPE', 'BGN', 'BGN'),
(32, 'MONEYTYPE', 'BHD', 'BHD'),
(33, 'MONEYTYPE', 'BIF', 'BIF'),
(34, 'MONEYTYPE', 'BMD', 'BMD'),
(35, 'MONEYTYPE', 'BND', 'BND'),
(36, 'MONEYTYPE', 'BOB', 'BOB'),
(37, 'MONEYTYPE', 'BOV', 'BOV'),
(38, 'MONEYTYPE', 'BRL', 'BRL'),
(39, 'MONEYTYPE', 'BSD', 'BSD'),
(40, 'MONEYTYPE', 'BTN', 'BTN'),
(41, 'MONEYTYPE', 'BWP', 'BWP'),
(42, 'MONEYTYPE', 'BYR', 'BYR'),
(43, 'MONEYTYPE', 'BZD', 'BZD'),
(44, 'MONEYTYPE', 'CAD', 'CAD'),
(45, 'MONEYTYPE', 'CDF', 'CDF'),
(46, 'MONEYTYPE', 'CHF', 'CHF'),
(47, 'MONEYTYPE', 'CLF', 'CLF'),
(48, 'MONEYTYPE', 'CLP', 'CLP'),
(49, 'MONEYTYPE', 'CNY', 'CNY'),
(50, 'MONEYTYPE', 'COP', 'COP'),
(51, 'MONEYTYPE', 'CRC', 'CRC'),
(52, 'MONEYTYPE', 'CSD', 'CSD'),
(53, 'MONEYTYPE', 'CUP', 'CUP'),
(54, 'MONEYTYPE', 'CVE', 'CVE'),
(55, 'MONEYTYPE', 'CYP', 'CYP'),
(56, 'MONEYTYPE', 'CZK', 'CZK'),
(57, 'MONEYTYPE', 'DEM', 'DEM'),
(58, 'MONEYTYPE', 'DJF', 'DJF'),
(59, 'MONEYTYPE', 'DKK', 'DKK'),
(60, 'MONEYTYPE', 'DOP', 'DOP'),
(61, 'MONEYTYPE', 'DZD', 'DZD'),
(62, 'MONEYTYPE', 'EEK', 'EEK'),
(63, 'MONEYTYPE', 'EGP', 'EGP'),
(64, 'MONEYTYPE', 'ERN', 'ERN'),
(65, 'MONEYTYPE', 'ESP', 'ESP'),
(66, 'MONEYTYPE', 'ETB', 'ETB'),
(67, 'MONEYTYPE', 'EUR', 'EUR'),
(68, 'MONEYTYPE', 'FIM', 'FIM'),
(69, 'MONEYTYPE', 'FJD', 'FJD'),
(70, 'MONEYTYPE', 'FKP', 'FKP'),
(71, 'MONEYTYPE', 'FRF', 'FRF'),
(72, 'MONEYTYPE', 'GBP', 'GBP'),
(73, 'MONEYTYPE', 'GEL', 'GEL'),
(74, 'MONEYTYPE', 'GHC', 'GHC'),
(75, 'MONEYTYPE', 'GIP', 'GIP'),
(76, 'MONEYTYPE', 'GMD', 'GMD'),
(77, 'MONEYTYPE', 'GNF', 'GNF'),
(78, 'MONEYTYPE', 'GRD', 'GRD'),
(79, 'MONEYTYPE', 'GTQ', 'GTQ'),
(80, 'MONEYTYPE', 'GWP', 'GWP'),
(81, 'MONEYTYPE', 'GYD', 'GYD'),
(82, 'MONEYTYPE', 'HKD', 'HKD'),
(83, 'MONEYTYPE', 'HNL', 'HNL'),
(84, 'MONEYTYPE', 'HRK', 'HRK'),
(85, 'MONEYTYPE', 'HTG', 'HTG'),
(86, 'MONEYTYPE', 'HUF', 'HUF'),
(87, 'MONEYTYPE', 'IDR', 'IDR'),
(88, 'MONEYTYPE', 'IEP', 'IEP'),
(89, 'MONEYTYPE', 'ILS', 'ILS'),
(90, 'MONEYTYPE', 'INR', 'INR'),
(91, 'MONEYTYPE', 'IQD', 'IQD'),
(92, 'MONEYTYPE', 'IRR', 'IRR'),
(93, 'MONEYTYPE', 'ISK', 'ISK'),
(94, 'MONEYTYPE', 'ITL', 'ITL'),
(95, 'MONEYTYPE', 'JMD', 'JMD'),
(96, 'MONEYTYPE', 'JOD', 'JOD'),
(97, 'MONEYTYPE', 'JPY', 'JPY'),
(98, 'MONEYTYPE', 'KES', 'KES'),
(99, 'MONEYTYPE', 'KGS', 'KGS'),
(100, 'MONEYTYPE', 'KHR', 'KHR'),
(101, 'MONEYTYPE', 'KMF', 'KMF'),
(102, 'MONEYTYPE', 'KPW', 'KPW'),
(103, 'MONEYTYPE', 'KRW', 'KRW'),
(104, 'MONEYTYPE', 'KWD', 'KWD'),
(105, 'MONEYTYPE', 'KYD', 'KYD'),
(106, 'MONEYTYPE', 'KZT', 'KZT'),
(107, 'MONEYTYPE', 'LAK', 'LAK'),
(108, 'MONEYTYPE', 'LBP', 'LBP'),
(109, 'MONEYTYPE', 'LKR', 'LKR'),
(110, 'MONEYTYPE', 'LRD', 'LRD'),
(111, 'MONEYTYPE', 'LTL', 'LTL'),
(112, 'MONEYTYPE', 'LUF', 'LUF'),
(113, 'MONEYTYPE', 'LVL', 'LVL'),
(114, 'MONEYTYPE', 'LYD', 'LYD'),
(115, 'MONEYTYPE', 'MAD', 'MAD'),
(116, 'MONEYTYPE', 'MDL', 'MDL'),
(117, 'MONEYTYPE', 'MGF', 'MGF'),
(118, 'MONEYTYPE', 'MKD', 'MKD'),
(119, 'MONEYTYPE', 'MMK', 'MMK'),
(120, 'MONEYTYPE', 'MNT', 'MNT'),
(121, 'MONEYTYPE', 'MOP', 'MOP'),
(122, 'MONEYTYPE', 'MRO', 'MRO'),
(123, 'MONEYTYPE', 'MTL', 'MTL'),
(124, 'MONEYTYPE', 'MUR', 'MUR'),
(125, 'MONEYTYPE', 'MVR', 'MVR'),
(126, 'MONEYTYPE', 'MWK', 'MWK'),
(127, 'MONEYTYPE', 'MXN', 'MXN'),
(128, 'MONEYTYPE', 'MXP', 'MXP'),
(129, 'MONEYTYPE', 'MYR', 'MYR'),
(130, 'MONEYTYPE', 'MZM', 'MZM'),
(131, 'MONEYTYPE', 'NAD', 'NAD'),
(132, 'MONEYTYPE', 'NGN', 'NGN'),
(133, 'MONEYTYPE', 'NIO', 'NIO'),
(134, 'MONEYTYPE', 'NLG', 'NLG'),
(135, 'MONEYTYPE', 'NOK', 'NOK'),
(136, 'MONEYTYPE', 'NPR', 'NPR'),
(137, 'MONEYTYPE', 'NZD', 'NZD'),
(138, 'MONEYTYPE', 'OMR', 'OMR'),
(139, 'MONEYTYPE', 'PAB', 'PAB'),
(140, 'MONEYTYPE', 'PEN', 'PEN'),
(141, 'MONEYTYPE', 'PGK', 'PGK'),
(142, 'MONEYTYPE', 'PHP', 'PHP'),
(143, 'MONEYTYPE', 'PKR', 'PKR'),
(144, 'MONEYTYPE', 'PLN', 'PLN'),
(145, 'MONEYTYPE', 'PTE', 'PTE'),
(146, 'MONEYTYPE', 'PYG', 'PYG'),
(147, 'MONEYTYPE', 'QAR', 'QAR'),
(148, 'MONEYTYPE', 'ROL', 'ROL'),
(149, 'MONEYTYPE', 'RUB', 'RUB'),
(150, 'MONEYTYPE', 'RUR', 'RUR'),
(151, 'MONEYTYPE', 'RWF', 'RWF'),
(152, 'MONEYTYPE', 'SAR', 'SAR'),
(153, 'MONEYTYPE', 'SBD', 'SBD'),
(154, 'MONEYTYPE', 'SCR', 'SCR'),
(155, 'MONEYTYPE', 'SDD', 'SDD'),
(156, 'MONEYTYPE', 'SEK', 'SEK'),
(157, 'MONEYTYPE', 'SGD', 'SGD'),
(158, 'MONEYTYPE', 'SHP', 'SHP'),
(159, 'MONEYTYPE', 'SIT', 'SIT'),
(160, 'MONEYTYPE', 'SKK', 'SKK'),
(161, 'MONEYTYPE', 'SLL', 'SLL'),
(162, 'MONEYTYPE', 'SOS', 'SOS'),
(163, 'MONEYTYPE', 'SRG', 'SRG'),
(164, 'MONEYTYPE', 'STD', 'STD'),
(165, 'MONEYTYPE', 'SVC', 'SVC'),
(166, 'MONEYTYPE', 'SYP', 'SYP'),
(167, 'MONEYTYPE', 'SZL', 'SZL'),
(168, 'MONEYTYPE', 'THB', 'THB'),
(169, 'MONEYTYPE', 'TJS', 'TJS'),
(170, 'MONEYTYPE', 'TMM', 'TMM'),
(171, 'MONEYTYPE', 'TND', 'TND'),
(172, 'MONEYTYPE', 'TOP', 'TOP'),
(173, 'MONEYTYPE', 'TRL', 'TRL'),
(174, 'MONEYTYPE', 'TTD', 'TTD'),
(175, 'MONEYTYPE', 'TWD', 'TWD'),
(176, 'MONEYTYPE', 'TZS', 'TZS'),
(177, 'MONEYTYPE', 'UAH', 'UAH'),
(178, 'MONEYTYPE', 'UGX', 'UGX'),
(179, 'MONEYTYPE', 'USD', 'USD'),
(180, 'MONEYTYPE', 'USN', 'USN'),
(181, 'MONEYTYPE', 'USS', 'USS'),
(182, 'MONEYTYPE', 'UYU', 'UYU'),
(183, 'MONEYTYPE', 'UZS', 'UZS'),
(184, 'MONEYTYPE', 'VEB', 'VEB'),
(185, 'MONEYTYPE', 'VND', 'VND'),
(186, 'MONEYTYPE', 'VUV', 'VUV'),
(187, 'MONEYTYPE', 'WST', 'WST'),
(188, 'MONEYTYPE', 'XAF', 'XAF'),
(189, 'MONEYTYPE', 'XCD', 'XCD'),
(190, 'MONEYTYPE', 'XOF', 'XOF'),
(191, 'MONEYTYPE', 'XPF', 'XPF'),
(192, 'MONEYTYPE', 'XPF', 'XPF'),
(193, 'MONEYTYPE', 'YER', 'YER'),
(194, 'MONEYTYPE', 'ZAR', 'ZAR'),
(195, 'MONEYTYPE', 'ZMK', 'ZMK'),
(196, 'MONEYTYPE', 'ZWD', 'ZWD');
