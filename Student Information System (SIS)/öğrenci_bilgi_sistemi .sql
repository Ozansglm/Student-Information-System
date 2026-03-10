-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 11 Ara 2024, 07:23:54
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `öğrenci_bilgi_sistemi`
--
CREATE DATABASE IF NOT EXISTS `öğrenci_bilgi_sistemi` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `öğrenci_bilgi_sistemi`;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin_giriş`
--

DROP TABLE IF EXISTS `admin_giriş`;
CREATE TABLE `admin_giriş` (
  `kullanıcı_adı` varchar(50) NOT NULL,
  `şifre` varchar(255) NOT NULL,
  `isim` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `rol` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `admin_giriş`
--

INSERT INTO `admin_giriş` (`kullanıcı_adı`, `şifre`, `isim`, `email`, `rol`) VALUES
('admin', '0192023a7bbd73250516f069df18b500', 'Admin', 'admin@admin.com', 'admin'),
('admin123', '0192023a7bbd73250516f069df18b500', 'mehmet', NULL, 'ogretmen'),
('fdsfds', '0fbe1ddfbc52dffd9e79649d4e3c0b29', 'fdsf', 'fewfdds@gmail.com', 'ogretmen');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `dersler`
--

DROP TABLE IF EXISTS `dersler`;
CREATE TABLE `dersler` (
  `ders_no` int(11) NOT NULL,
  `ders_adı` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `dersler`
--

INSERT INTO `dersler` (`ders_no`, `ders_adı`) VALUES
(5, 'Türkçe'),
(6, 'Matematik'),
(7, 'Beden Eğitimi'),
(8, 'Tarih'),
(9, 'Coğrafya'),
(10, 'Biyoloji'),
(11, 'Kimya'),
(12, 'Fizik');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `devamsizlik`
--

DROP TABLE IF EXISTS `devamsizlik`;
CREATE TABLE `devamsizlik` (
  `ogrenci_no` int(11) NOT NULL,
  `ad` varchar(50) NOT NULL,
  `soyad` varchar(50) NOT NULL,
  `sinif` int(11) NOT NULL,
  `tarih` date NOT NULL,
  `gun` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `devamsizlik`
--

INSERT INTO `devamsizlik` (`ogrenci_no`, `ad`, `soyad`, `sinif`, `tarih`, `gun`) VALUES
(2000016, 'Merve', 'Genel', 11, '2024-11-01', '2'),
(2000073, 'Zeynep', 'Çelik', 9, '2024-12-11', '9'),
(2000127, 'Selin', 'Öztürk', 10, '2024-12-06', '8'),
(2000149, 'Ali', 'Kara', 11, '2024-12-02', '2'),
(2000149, 'Ali', 'Kara', 11, '2024-12-03', '5');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `dınav_takvimi`
--

DROP TABLE IF EXISTS `dınav_takvimi`;
CREATE TABLE `dınav_takvimi` (
  `id` int(11) NOT NULL,
  `yuklenecek_fotograf` longblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `dınav_takvimi`
--

INSERT INTO `dınav_takvimi` (`id`, `yuklenecek_fotograf`) VALUES
(3, 0x75706c6f6164732f416b6164656d696b5f54616b76696d2e706e67);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kayitli_ogrenciler`
--

DROP TABLE IF EXISTS `kayitli_ogrenciler`;
CREATE TABLE `kayitli_ogrenciler` (
  `id` int(11) NOT NULL,
  `ogrenci_no` int(10) NOT NULL,
  `ad` varchar(50) DEFAULT NULL,
  `soyad` varchar(50) DEFAULT NULL,
  `sifre` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `kayitli_ogrenciler`
--

INSERT INTO `kayitli_ogrenciler` (`id`, `ogrenci_no`, `ad`, `soyad`, `sifre`) VALUES
(26, 2000149, 'dfds', 'fdf', '$2y$10$XxQt4GQSxbtknDInY6ifOuGi29.CGR9azfI7Gu68ajgd3gYS8vgxu');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kayıt_öğretmen`
--

DROP TABLE IF EXISTS `kayıt_öğretmen`;
CREATE TABLE `kayıt_öğretmen` (
  `kayıt_id` int(11) NOT NULL,
  `ogretmen_no` int(11) NOT NULL,
  `ad` varchar(255) NOT NULL,
  `soyad` varchar(255) NOT NULL,
  `sifre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `kayıt_öğretmen`
--

INSERT INTO `kayıt_öğretmen` (`kayıt_id`, `ogretmen_no`, `ad`, `soyad`, `sifre`) VALUES
(3, 5000010, 'ali', 'yılmaz', '$2y$10$uV5aANGkCndDo1WMNAhbteWKbftFvL4XnuzrJtIyI9PM1GhM5z.3G');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `not_giris`
--

DROP TABLE IF EXISTS `not_giris`;
CREATE TABLE `not_giris` (
  `id` int(11) NOT NULL,
  `ogrenci_no` varchar(20) NOT NULL,
  `sinif` varchar(20) NOT NULL,
  `not1` float DEFAULT NULL,
  `not2` float DEFAULT NULL,
  `sozlu1` float DEFAULT NULL,
  `sozlu2` float DEFAULT NULL,
  `tarih` timestamp NOT NULL DEFAULT current_timestamp(),
  `ad` varchar(50) NOT NULL,
  `soyad` varchar(50) NOT NULL,
  `ders` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `not_giris`
--

INSERT INTO `not_giris` (`id`, `ogrenci_no`, `sinif`, `not1`, `not2`, `sozlu1`, `sozlu2`, `tarih`, `ad`, `soyad`, `ders`) VALUES
(26, '2000153', '11B', 20, 60, 40, 80, '2024-12-01 01:44:30', 'Murat', 'Çelik', 'Beden Eğitimi'),
(27, '2000149', '11B', 20, 60, 40, 80, '2024-12-01 01:45:14', 'Ali', 'Kara', 'Beden Eğitimi'),
(28, '2000151', '11B', 56, 78, 32, 89, '2024-12-03 11:25:28', 'Mehmet', 'Şahin', 'Beden Eğitimi');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ogrenciler`
--

DROP TABLE IF EXISTS `ogrenciler`;
CREATE TABLE `ogrenciler` (
  `ogrenci_no` int(11) NOT NULL,
  `ad` varchar(50) DEFAULT NULL,
  `soyad` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `adres` text DEFAULT NULL,
  `sinif` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `ogrenciler`
--

INSERT INTO `ogrenciler` (`ogrenci_no`, `ad`, `soyad`, `email`, `adres`, `sinif`) VALUES
(2000016, 'Merve', 'Genel', 'dsfdsfd', 'dsfdsfnoıdsf', '11B'),
(2000017, 'Ali', 'Yılmaz', 'ali@yilmaz.com', 'Defne Cad. No:8, Kocaeli', '9A'),
(2000018, 'Ayşe', 'Kara', 'ayse@kara.com', 'İstanbul, Kadıköy, Bağdat Caddesi No: 123', '9A'),
(2000019, 'Fatma', 'Demir', 'fatma@demir.com', 'Atatürk Bulvarı, No: 45, İzmir', '9A'),
(2000020, 'Mehmet', 'Çelik', 'mehmet@celik.com', 'Sakarya Mah. 3. Sokak No: 9, Ankara', '9A'),
(2000021, 'Veli', 'Şahin', 'veli@sahin.com', 'Cevizli Mah. No:12, Kartal, İstanbul', '9A'),
(2000022, 'Emine', 'Kurt', 'emine@kurt.com', 'Ege Mah. 5. Sokak, No: 34, İzmir', '9A'),
(2000023, 'Ahmet', 'Öztürk', 'ahmet@ozturk.com', 'Beylikdüzü, 3. Cadde, No: 67, İstanbul', '9A'),
(2000024, 'Murat', 'Güler', 'murat@guler.com', 'Çınar Sok. No: 55, Bursa', '9A'),
(2000025, 'Zeynep', 'Aksoy', 'zeynep@aksoy.com', 'Huzur Mah. No:22, Antalya', '9A'),
(2000026, 'Burak', 'Kılıç', 'burak@kilic.com', 'Sarıyer, Gökkuşağı Sokak, İstanbul', '9A'),
(2000027, 'Selin', 'Turan', 'selin@turan.com', 'Sancaktepe Mah., Küçükçekmece, İstanbul', '9A'),
(2000028, 'Baran', 'Demirtaş', 'baran@demirtas.com', 'İstiklal Caddesi, No:10, İstanbul', '9A'),
(2000029, 'Hüseyin', 'Polat', 'huseyin@polat.com', 'Akdeniz Mah. No:18, Mersin', '9A'),
(2000030, 'Leyla', 'Yalçın', 'leyla@yalcin.com', 'Bozkurt Mah. 7. Sokak, Trabzon', '9A'),
(2000031, 'Kaan', 'Karaoğlu', 'kaan@karaoglu.com', 'Kocatepe Mah. No:11, Konya', '9A'),
(2000032, 'İsmail', 'Arslan', 'ismail@arslan.com', 'Sakarya Mah. 2. Sokak No: 8, Eskişehir', '9A'),
(2000033, 'Melis', 'Gök', 'melis@gok.com', 'Harmantepe Mah. No: 54, Kayseri', '9A'),
(2000034, 'Yusuf', 'Balkan', 'yusuf@balkan.com', 'Güzelhisar, Orta Sokak No:3, Kocaeli', '9A'),
(2000035, 'Cem', 'Savaş', 'cem@svs.com', 'Büyükçekmece, Beylikdüzü, İstanbul', '9A'),
(2000036, 'Nazan', 'Ünlü', 'naz@unlu.com', 'Gazi Mah. No: 25, Adana', '9A'),
(2000037, 'Tuncer', 'Büyük', 'tuncer@buyuk.com', 'Çakmak Mah. No: 14, Eskişehir', '9A'),
(2000038, 'Serkan', 'Yıldırım', 'serkan@yalidirim.com', 'Nevşehir, Kapalı Çarşı, No: 2', '9A'),
(2000039, 'Murat', 'Kara', 'murat@kara.com', 'Bahçelievler Mah. No:12, İstanbul', '9B'),
(2000040, 'Elif', 'Güzel', 'elif@guzel.com', 'Çamlık Mah. No: 3, İzmir', '9B'),
(2000041, 'Ahmet', 'Büyük', 'ahmet@buyuk.com', 'Yıldız Sok. No: 56, Ankara', '9B'),
(2000042, 'Zeynep', 'Çelik', 'zeynep@celik.com', 'Göl Mah. No: 9, Bursa', '9B'),
(2000043, 'Kemal', 'Yıldız', 'kemal@yildiz.com', 'Şahin Sokak, Konya', '9B'),
(2000044, 'Emine', 'Gök', 'emine@gok.com', 'Ege Mah. 10. Sokak, İzmir', '9B'),
(2000045, 'Veli', 'Kılıç', 'veli@kilic.com', 'Süleyman Demirel Cad. No: 15, Trabzon', '9B'),
(2000046, 'Derya', 'Şahin', 'derya@sahin.com', 'Davutpaşa Mah. No: 29, İstanbul', '9B'),
(2000047, 'Hüseyin', 'Güner', 'huseyin@guner.com', 'Çekmeköy, İstanbul', '9B'),
(2000048, 'Leyla', 'Demir', 'leyla@demir.com', 'Kocatepe Mah. No: 19, Eskişehir', '9B'),
(2000049, 'Ali', 'Öztürk', 'ali@ozturk.com', 'Akdeniz Mah. No: 5, Mersin', '9B'),
(2000050, 'Berfin', 'Karaoğlu', 'berfin@karaoglu.com', 'Gülbahar Sokak, Antalya', '9B'),
(2000051, 'Onur', 'Savaş', 'onur@savas.com', 'Cevizli Mah. No: 22, Adana', '9B'),
(2000052, 'Melis', 'Polat', 'melis@polat.com', 'Beylikdüzü, İstanbul', '9B'),
(2000053, 'Mert', 'Kılıç', 'mert@kilic.com', 'İstiklal Cad. No: 34, Kocaeli', '9B'),
(2000054, 'Büşra', 'Turan', 'busra@turan.com', 'Küçükçekmece, İstanbul', '9B'),
(2000055, 'Süleyman', 'Yalçın', 'suleyman@yalcin.com', 'Bozkurt Mah. No: 8, Trabzon', '9B'),
(2000056, 'Can', 'Arslan', 'can@arslan.com', 'Akdeniz Mah. No: 21, İzmir', '9B'),
(2000057, 'Fatma', 'Kara', 'fatma@kara.com', 'Sakarya, Atatürk Cad., No: 45', '9B'),
(2000058, 'Hasan', 'Çolak', 'hasan@colak.com', 'Büyükçekmece, İstanbul', '9B'),
(2000059, 'Mehmet', 'Yılmaz', 'mehmet@yilmaz.com', 'Süleymanpaşa Mah. No: 7, Tekirdağ', '9C'),
(2000060, 'Aliye', 'Çakır', 'aliye@cakir.com', 'Öğretmen Sok. No: 3, Samsun', '9C'),
(2000061, 'Emre', 'Güzel', 'emre@guzel.com', 'Saray Mah. No: 10, Çorum', '9C'),
(2000062, 'Zeynep', 'Yıldırım', 'zeynep@yalidirim.com', 'Zeytinlik Mah. No: 22, Muğla', '9C'),
(2000063, 'Berke', 'Demir', 'berke@demir.com', 'Çorum Cad. No: 25, Ankara', '9C'),
(2000064, 'Gizem', 'Şahin', 'gizem@sahin.com', 'Bağcılar Mah. No: 18, İstanbul', '9C'),
(2000065, 'Sibel', 'Aydın', 'sibel@aydin.com', 'Huzur Mah. No: 7, Kocaeli', '9C'),
(2000066, 'Cem', 'Öztürk', 'cem@ozturk.com', 'Yıldızlar Cad. No: 16, Eskişehir', '9C'),
(2000067, 'Büşra', 'Kılıç', 'busra@kilic.com', 'Kemalpaşa Mah. No: 5, İzmir', '9C'),
(2000068, 'Ahmet', 'Gök', 'ahmet@gok.com', 'Bozkurt Mah. No: 3, Trabzon', '9C'),
(2000069, 'Murat', 'Aksoy', 'murat@aksoy.com', 'Edebali Mah. No: 14, Konya', '9C'),
(2000070, 'Fatma', 'Polat', 'fatma@polat.com', 'Saray Mah. No: 20, Adana', '9C'),
(2000071, 'İsmail', 'Turan', 'ismail@turan.com', 'Fenerbahçe, İstanbul', '9C'),
(2000072, 'Eda', 'Savaş', 'eda@svs.com', 'İstanbul, Kadıköy, Bağdat Caddesi', '9C'),
(2000073, 'Zeynep', 'Çelik', 'zeynep@celik.com', 'Güllük Mah. No: 12, Kayseri', '9C'),
(2000074, 'Emine', 'Arslan', 'emine@arslan.com', 'Büyükçekmece, İstanbul', '9C'),
(2000075, 'Burak', 'Balkan', 'burak@balkan.com', 'Beylikdüzü, İstanbul', '9C'),
(2000076, 'Ayşe', 'Karaoğlu', 'ayse@karaoglu.com', 'Beylikdüzü Mah. No: 7, Kocaeli', '9C'),
(2000077, 'Hüseyin', 'Çolak', 'huseyin@colak.com', 'Yalova, Merkez Mah. No: 16', '9C'),
(2000078, 'Murat', 'Yılmaz', 'murat@yilmaz.com', 'Cumhuriyet Mah. No: 5, Ankara', '10A'),
(2000079, 'Elif', 'Kara', 'elif@kara.com', 'Yıldız Mah. No: 3, İstanbul', '10A'),
(2000080, 'Ali', 'Demir', 'ali@demir.com', 'Osmangazi Mah. No: 10, Bursa', '10A'),
(2000081, 'Zeynep', 'Çelik', 'zeynep@celik.com', 'Bozkurt Mah. No: 12, Trabzon', '10A'),
(2000082, 'Berat', 'Şahin', 'berat@sahin.com', 'Başakşehir Mah. No: 7, İstanbul', '10A'),
(2000083, 'Gizem', 'Kurt', 'gizem@kurt.com', 'Çakmak Mah. No: 14, Eskişehir', '10A'),
(2000084, 'Emre', 'Aksoy', 'emre@aksoy.com', 'Konak Mah. No: 5, İzmir', '10A'),
(2000085, 'Meryem', 'Aydın', 'meryem@aydin.com', 'Kadıköy Mah. No: 9, İstanbul', '10A'),
(2000086, 'Fatma', 'Öztürk', 'fatma@ozturk.com', 'İskenderun Mah. No: 22, Hatay', '10A'),
(2000087, 'Yusuf', 'Turan', 'yusuf@turan.com', 'Sarıyer Mah. No: 18, İstanbul', '10A'),
(2000088, 'Mustafa', 'Gök', 'mustafa@gok.com', 'Avcılar Mah. No: 3, İstanbul', '10A'),
(2000089, 'Ayşe', 'Polat', 'ayse@polat.com', 'Bağcılar Mah. No: 10, İstanbul', '10A'),
(2000090, 'Mehmet', 'Balkan', 'mehmet@balkan.com', 'Kocaeli, Derince', '10A'),
(2000091, 'Seda', 'Yıldırım', 'seda@yalidirim.com', 'Nevşehir, Merkez Mah. No: 17', '10A'),
(2000092, 'Emine', 'Güler', 'emine@guler.com', 'Gölcük Mah. No: 25, Kocaeli', '10A'),
(2000093, 'Zeynep', 'Aydın', 'zeynep@aydin.com', 'Düzce, Merkez Mah. No: 3', '10A'),
(2000094, 'Ömer', 'Kılıç', 'omer@kilic.com', 'Sancaktepe, İstanbul', '10A'),
(2000095, 'Elif', 'Akbulut', 'elif@akbulut.com', 'Karaköy Mah. No: 15, Trabzon', '10A'),
(2000096, 'Mehmet', 'Kara', 'mehmet@kara.com', 'Yenimahalle, Ankara No: 11', '10B'),
(2000097, 'Ayşe', 'Yılmaz', 'ayse@yilmaz.com', 'Fatih, İstanbul, No: 7', '10B'),
(2000098, 'Ali', 'Şahin', 'ali@sahin.com', 'Antalya, Lara No: 5', '10B'),
(2000099, 'Emre', 'Demir', 'emre@demir.com', 'Çankaya, Ankara, No: 4', '10B'),
(2000100, 'Gizem', 'Çelik', 'gizem@celik.com', 'İzmir, Karşıyaka No: 10', '10B'),
(2000101, 'Ahmet', 'Kurt', 'ahmet@kurt.com', 'Diyarbakır, Bağlar, No: 22', '10B'),
(2000102, 'Seda', 'Aksoy', 'seda@aksoy.com', 'Samsun, Atakum No: 9', '10B'),
(2000103, 'Baran', 'Yalçın', 'baran@yalcin.com', 'Bursa, Osmangazi No: 13', '10B'),
(2000104, 'Yusuf', 'Gök', 'yusuf@gok.com', 'Kocaeli, Başiskele No: 14', '10B'),
(2000105, 'Zeynep', 'Turan', 'zeynep@turan.com', 'Bolu, Merkez No: 16', '10B'),
(2000106, 'Mustafa', 'Polat', 'mustafa@polat.com', 'Konya, Selçuklu No: 7', '10B'),
(2000107, 'Meryem', 'Aydın', 'meryem@aydin.com', 'Nevşehir, Merkez No: 3', '10B'),
(2000108, 'Fatma', 'Öztürk', 'fatma@ozturk.com', 'Kayseri, Melikgazi No: 2', '10B'),
(2000109, 'Mehmet', 'Balkan', 'mehmet@balkan.com', 'Aksaray, Merkez No: 8', '10B'),
(2000110, 'Hüseyin', 'Kılıç', 'huseyin@kilic.com', 'Adana, Seyhan No: 12', '10B'),
(2000111, 'Ali', 'Güler', 'ali@guler.com', 'Ordu, Merkez No: 17', '10B'),
(2000112, 'Selin', 'Karaoğlu', 'selin@karaoglu.com', 'Trabzon, Ortahisar No: 5', '10B'),
(2000113, 'Emine', 'Turan', 'emine@turan.com', 'Mersin, Toroslar No: 21', '10B'),
(2000114, 'Murat', 'Kara', 'murat@kara.com', 'Şişli, İstanbul No: 2', '10C'),
(2000115, 'Fatma', 'Yılmaz', 'fatma@yilmaz.com', 'Mardin, Artuklu No: 15', '10C'),
(2000116, 'Veli', 'Demir', 'veli@demir.com', 'Kocaeli, İzmit No: 3', '10C'),
(2000117, 'Ayşe', 'Güler', 'ayse@guler.com', 'Bursa, Yıldırım No: 6', '10C'),
(2000118, 'Kemal', 'Polat', 'kemal@polat.com', 'Samsun, Canik No: 1', '10C'),
(2000119, 'İsmail', 'Çelik', 'ismail@celik.com', 'İzmir, Gaziemir No: 4', '10C'),
(2000120, 'Gizem', 'Yalçın', 'gizem@yalcin.com', 'Konya, Meram No: 9', '10C'),
(2000121, 'Mehmet', 'Turan', 'mehmet@turan.com', 'Çorum, Merkez No: 12', '10C'),
(2000122, 'Baran', 'Şahin', 'baran@sahin.com', 'Nevşehir, Avanos No: 8', '10C'),
(2000123, 'Hüseyin', 'Aksoy', 'huseyin@aksoy.com', 'Sakarya, Adapazarı No: 5', '10C'),
(2000124, 'Zeynep', 'Balkan', 'zeynep@balkan.com', 'Hatay, Antakya No: 7', '10C'),
(2000125, 'Yusuf', 'Arslan', 'yusuf@arslan.com', 'Diyarbakır, Kayapınar No: 9', '10C'),
(2000126, 'Ahmet', 'Büyük', 'ahmet@buyuk.com', 'Bolu, Gerede No: 10', '10C'),
(2000127, 'Selin', 'Öztürk', 'selin@ozturk.com', 'Kayseri, Kocasinan No: 11', '10C'),
(2000128, 'Meryem', 'Turan', 'meryem@turan.com', 'Manisa, Şehzadeler No: 14', '10C'),
(2000129, 'Mehmet', 'Kılıç', 'mehmet@kilic.com', 'Eskişehir, Odunpazarı No: 6', '10C'),
(2000130, 'Gökhan', 'Demirtaş', 'gokhan@demirtas.com', 'Aydın, Efeler No: 5', '10C'),
(2000131, 'Cem', 'Karaoğlu', 'cem@karaoglu.com', 'Ankara, Mamak No: 13', '10C'),
(2000132, 'Ahmet', 'Kara', 'ahmet@kara.com', 'Kadıköy, İstanbul No: 7', '11A'),
(2000133, 'Büşra', 'Çelik', 'busra@celik.com', 'Adana, Seyhan No: 11', '11A'),
(2000134, 'Deniz', 'Yılmaz', 'deniz@yilmaz.com', 'Gaziantep, Şahinbey No: 6', '11A'),
(2000135, 'Kemal', 'Şahin', 'kemal@sahin.com', 'Konya, Selçuklu No: 5', '11A'),
(2000136, 'Nisan', 'Polat', 'nisan@polat.com', 'Sivas, Merkez No: 9', '11A'),
(2000137, 'Ömer', 'Gök', 'omer@gok.com', 'Muğla, Marmaris No: 4', '11A'),
(2000138, 'Ayşe', 'Turan', 'ayse@turan.com', 'Bolu, Merkez No: 8', '11A'),
(2000139, 'Mustafa', 'Demirtaş', 'mustafa@demirtas.com', 'Düzce, Merkez No: 2', '11A'),
(2000140, 'Merve', 'Aksoy', 'merve@aksoy.com', 'Eskişehir, Tepebaşı No: 13', '11A'),
(2000141, 'Emine', 'Öztürk', 'emine@ozturk.com', 'Kayseri, Kocasinan No: 10', '11A'),
(2000142, 'Mehmet', 'Yalçın', 'mehmet@yalcin.com', 'Aksaray, Merkez No: 14', '11A'),
(2000143, 'İbrahim', 'Büyük', 'ibrahim@buyuk.com', 'Tekirdağ, Süleymanpaşa No: 15', '11A'),
(2000144, 'Serkan', 'Kılıç', 'serkan@kilic.com', 'Çorum, Merkez No: 5', '11A'),
(2000145, 'Fatma', 'Arslan', 'fatma@arslan.com', 'Sakarya, Serdivan No: 6', '11A'),
(2000146, 'Veli', 'Karaoğlu', 'veli@karaoglu.com', 'Antalya, Kepez No: 3', '11A'),
(2000147, 'Zeynep', 'Demir', 'zeynep@demir.com', 'Rize, Merkez No: 7', '11A'),
(2000148, 'Baran', 'Güler', 'baran@guler.com', 'Çorum, Merkez No: 2', '11A'),
(2000149, 'Ali', 'Kara', 'ali@kara.com', 'Mersin, Toroslar No: 5', '11B'),
(2000150, 'Fatma', 'Gök', 'fatma@gok.com', 'Aydın, Efeler No: 3', '11B'),
(2000151, 'Mehmet', 'Şahin', 'mehmet@sahin.com', 'Isparta, Merkez No: 10', '11B'),
(2000152, 'Selin', 'Aksoy', 'selin@aksoy.com', 'Balıkesir, Altıeylül No: 12', '11B'),
(2000153, 'Murat', 'Çelik', 'murat@celik.com', 'Tekirdağ, Ergene No: 6', '11B'),
(2000154, 'Zeynep', 'Kılıç', 'zeynep@kilic.com', 'Sakarya, Arifiye No: 4', '11B'),
(2000155, 'Emine', 'Demir', 'emine@demir.com', 'Bursa, Nilüfer No: 7', '11B'),
(2000156, 'Burak', 'Yalçın', 'burak@yalcin.com', 'Eskişehir, Odunpazarı No: 5', '11B'),
(2000157, 'Büşra', 'Polat', 'busra@polat.com', 'Bolu, Gerede No: 8', '11B'),
(2000158, 'İsmail', 'Turan', 'ismail@turan.com', 'Manisa, Şehzadeler No: 3', '11B'),
(2000159, 'Leyla', 'Büyük', 'leyla@buyuk.com', 'Diyarbakır, Yenişehir No: 2', '11B'),
(2000160, 'Kaan', 'Yılmaz', 'kaan@yilmaz.com', 'Giresun, Merkez No: 11', '11B'),
(2000161, 'Serkan', 'Güler', 'serkan@guler.com', 'Çorum, Alaca No: 6', '11B'),
(2000162, 'Ahmet', 'Arslan', 'ahmet@arslan.com', 'Rize, Çayeli No: 7', '11B'),
(2000163, 'Mustafa', 'Demirtaş', 'mustafa@demirtas.com', 'Bolu, Mudurnu No: 5', '11B'),
(2000164, 'Seda', 'Çelik', 'seda@celik.com', 'Kayseri, Melikgazi No: 9', '11B'),
(2000165, 'Yusuf', 'Şahin', 'yusuf@sahin.com', 'Konya, Selçuklu No: 4', '11B'),
(2000166, 'Ali', 'Çelik', 'ali@celik.com', 'Samsun, İlkadım No: 3', '11C'),
(2000167, 'Fatma', 'Yılmaz', 'fatma@yilmaz.com', 'Çankırı, Merkez No: 5', '11C'),
(2000168, 'Mehmet', 'Büyük', 'mehmet@buyuk.com', 'Mardin, Artuklu No: 7', '11C'),
(2000169, 'Selin', 'Kara', 'selin@kara.com', 'Kocaeli, Gebze No: 9', '11C'),
(2000170, 'Murat', 'Demir', 'murat@demir.com', 'Bolu, Dörtdivan No: 6', '11C'),
(2000171, 'Zeynep', 'Turan', 'zeynep@turan.com', 'Burdur, Merkez No: 4', '11C'),
(2000172, 'Emine', 'Şahin', 'emine@sahin.com', 'Kırklareli, Lüleburgaz No: 8', '11C'),
(2000173, 'Burak', 'Polat', 'burak@polat.com', 'Çorum, Osmangazi No: 10', '11C'),
(2000174, 'Büşra', 'Yalçın', 'busra@yalcin.com', 'Isparta, Atabey No: 12', '11C'),
(2000175, 'İsmail', 'Aksoy', 'ismail@aksoy.com', 'Aksaray, Merkez No: 6', '11C'),
(2000176, 'Leyla', 'Kılıç', 'leyla@kilic.com', 'Karaman, Ermenek No: 3', '11C'),
(2000177, 'Kaan', 'Gök', 'kaan@gok.com', 'Niğde, Merkez No: 5', '11C'),
(2000178, 'Serkan', 'Çelik', 'serkan@celik.com', 'Bursa, Osmangazi No: 7', '11C'),
(2000179, 'Ahmet', 'Arslan', 'ahmet@arslan.com', 'Afyonkarahisar, Sandıklı No: 2', '11C'),
(2000180, 'Mustafa', 'Yalçın', 'mustafa@yalcin.com', 'Nevşehir, Avanos No: 8', '11C'),
(2000181, 'Seda', 'Büyük', 'seda@buyuk.com', 'Aksaray, Kızılkaya No: 9', '11C'),
(2000182, 'Yusuf', 'Demirtaş', 'yusuf@demirtas.com', 'Düzce, Merkez No: 4', '11C'),
(2000183, 'Ahmet', 'Yıldız', 'ahmet@yalcin.com', 'Tekirdağ, Ergene No: 5', '12A'),
(2000184, 'Seda', 'Turan', 'seda@turan.com', 'Balıkesir, Bandırma No: 7', '12A'),
(2000185, 'Emre', 'Kara', 'emre@kara.com', 'Denizli, Pamukkale No: 4', '12A'),
(2000186, 'Gökhan', 'Büyük', 'gokhan@buyuk.com', 'Hatay, Antakya No: 3', '12A'),
(2000187, 'Leyla', 'Demir', 'leyla@demir.com', 'Çorum, Alaca No: 6', '12A'),
(2000188, 'Hakan', 'Polat', 'hakan@polat.com', 'Bolu, Merkez No: 8', '12A'),
(2000189, 'Zeynep', 'Şahin', 'zeynep@sahin.com', 'Eskişehir, Odunpazarı No: 5', '12A'),
(2000190, 'Melis', 'Çelik', 'melis@celik.com', 'Kocaeli, İzmit No: 2', '12A'),
(2000191, 'Yusuf', 'Yılmaz', 'yusuf@yilmaz.com', 'Nevşehir, Avanos No: 4', '12A'),
(2000192, 'Furkan', 'Kılıç', 'furkan@kilic.com', 'Isparta, Eğirdir No: 1', '12A'),
(2000193, 'Ali', 'Demirtaş', 'ali@demirtas.com', 'Çanakkale, Kepez No: 7', '12A'),
(2000194, 'Serkan', 'Yalçın', 'serkan@yalcin.com', 'Kırıkkale, Merkez No: 3', '12A'),
(2000195, 'Murat', 'Aksoy', 'murat@aksoy.com', 'Kocaeli, Gebze No: 9', '12A'),
(2000196, 'Mehmet', 'Arslan', 'mehmet@arslan.com', 'Aksaray, Merkez No: 2', '12A'),
(2000197, 'Selin', 'Büyük', 'selin@buyuk.com', 'Rize, Merkez No: 6', '12A'),
(2000198, 'Ahmet', 'Gök', 'ahmet@gok.com', 'Bursa, Osmangazi No: 5', '12A'),
(2000199, 'Kübra', 'Arslan', 'kubra@arslan.com', 'Ankara, Çankaya No: 1', '12B'),
(2000200, 'Okan', 'Karaoğlu', 'okan@karaoglu.com', 'Konya, Meram No: 2', '12B'),
(2000201, 'Meltem', 'Öztürk', 'meltem@ozturk.com', 'Antalya, Muratpaşa No: 3', '12B'),
(2000202, 'Can', 'Kılıç', 'can@kilic.com', 'Kayseri, Talas No: 4', '12B'),
(2000203, 'Cem', 'Yılmaz', 'cem@yilmaz.com', 'Bolu, Gerede No: 5', '12B'),
(2000204, 'Serap', 'Gök', 'serap@gok.com', 'Sakarya, Serdivan No: 6', '12B'),
(2000205, 'Murat', 'Kurt', 'murat@kurt.com', 'Samsun, İlkadım No: 7', '12B'),
(2000206, 'Fatma', 'Demir', 'fatma@demir.com', 'Mersin, Toroslar No: 8', '12B'),
(2000207, 'Sibel', 'Şahin', 'sibel@sahin.com', 'Nevşehir, Avanos No: 9', '12B'),
(2000208, 'Veli', 'Yıldız', 'veli@yalcin.com', 'Sakarya, Erenler No: 10', '12B'),
(2000209, 'Aylin', 'Güler', 'aylin@guler.com', 'Bursa, Nilüfer No: 11', '12B'),
(2000210, 'Burak', 'Öztürk', 'burak@ozturk.com', 'Çorum, Merkez No: 12', '12B'),
(2000211, 'Okan', 'Polat', 'okan@polat.com', 'Eskişehir, Tepebaşı No: 13', '12B'),
(2000212, 'Büşra', 'Büyük', 'busra@buyuk.com', 'Mardin, Artuklu No: 14', '12B'),
(2000213, 'Furkan', 'Aksoy', 'furkan@aksoy.com', 'Trabzon, Ortahisar No: 15', '12B'),
(2000214, 'Alper', 'Demirtaş', 'alper@demirtas.com', 'Adana, Seyhan No: 1', '12C'),
(2000215, 'Aysel', 'Yalçın', 'aysel@yalcin.com', 'İzmir, Konak No: 2', '12C'),
(2000216, 'Berk', 'Gökçeoğlu', 'berk@gokceoglu.com', 'Bolu, Merkez No: 3', '12C'),
(2000217, 'Emine', 'Yılmaz', 'emine@yilmaz.com', 'Samsun, Atakum No: 4', '12C'),
(2000218, 'Ozan', 'Çelik', 'ozan@celik.com', 'Hatay, Antakya No: 5', '12C'),
(2000219, 'Seda', 'Arslan', 'seda@arslan.com', 'Kocaeli, İzmit No: 6', '12C'),
(2000220, 'Mustafa', 'Güler', 'mustafa@guler.com', 'Aydın, Nazilli No: 7', '12C'),
(2000221, 'Cemre', 'Öztürk', 'cemre@ozturk.com', 'Eskişehir, Odunpazarı No: 8', '12C'),
(2000222, 'Tuna', 'Şahin', 'tuna@sahin.com', 'Bursa, Yıldırım No: 9', '12C'),
(2000223, 'Merve', 'Kara', 'merve@kara.com', 'Denizli, Pamukkale No: 10', '12C'),
(2000224, 'Sinem', 'Polat', 'sinem@polat.com', 'Sakarya, Adapazarı No: 11', '12C'),
(2000225, 'Emre', 'Aksoy', 'emre@aksoy.com', 'Ankara, Etimesgut No: 12', '12C'),
(2000226, 'Hakan', 'Yıldız', 'hakan@yalcin.com', 'Konya, Selçuklu No: 13', '12C'),
(2000227, 'İsmail', 'Balkan', 'ismail@balkan.com', 'Antalya, Kepez No: 14', '12C');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ogretmen`
--

DROP TABLE IF EXISTS `ogretmen`;
CREATE TABLE `ogretmen` (
  `ogretmen_no` int(11) NOT NULL,
  `ad` varchar(50) DEFAULT NULL,
  `soyad` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `adres` text DEFAULT NULL,
  `ders` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `ogretmen`
--

INSERT INTO `ogretmen` (`ogretmen_no`, `ad`, `soyad`, `email`, `adres`, `ders`) VALUES
(5000010, 'Ali', 'Yılmaz', 'ali@kara.com', 'Mersin, Toroslar No: 5', 'Beden Eğitimi'),
(5000011, 'Ayşe', 'Kaya', 'ayse@kaya.com', 'Atatürk Cad. No:10, Ankara', 'Beden Eğitimi'),
(5000012, 'Mehmet', 'Demir', 'mehmet@demir.com', 'Gazi Mah. No:15, İzmir', 'Beden Eğitimi'),
(5000013, 'Fatma', 'Çelik', 'fatma@celik.com', 'Çınar Sok. No:3, Bursa', 'Biyoloji'),
(5000014, 'Hasan', 'Şahin', 'hasan@sahin.com', 'Gül Sk. No:22, Antalya', 'Biyoloji'),
(5000016, 'Ahmet', 'Özkan', 'ahmet@ozkan.com', 'Deniz Cad. No:9, Mersin', 'Coğrafya'),
(5000017, 'Elif', 'Turan', 'elif@turan.com', 'Park Sok. No:5, Trabzon', 'Coğrafya'),
(5000018, 'Zeynep', 'Karaca', 'zeynep@karaca.com', 'Bahar Mah. No:8, Adana', 'Biyoloji'),
(5000019, 'Murat', 'Taş', 'murat@tas.com', 'Gülistan Mah. No:7, Gaziantep', 'Coğrafya'),
(5000020, 'Emine', 'Güneş', 'emine@gunes.com', 'Barış Cad. No:11, Eskişehir', 'Fizik'),
(5000021, 'Mustafa', 'Doğan', 'mustafa@dogan.com', 'Dereboyu Sok. No:1, Kayseri', 'Fizik'),
(5000022, 'Sevgi', 'Aslan', 'sevgi@aslan.com', 'Zümrüt Mah. No:16, Konya', 'Fizik'),
(5000023, 'Cengiz', 'Aksoy', 'cengiz@aksoy.com', 'Papatya Cad. No:6, Denizli', 'Kimya'),
(5000024, 'Yasemin', 'Bulut', 'yasemin@bulut.com', 'Şelale Mah. No:2, Samsun', 'Kimya'),
(5000025, 'Ömer', 'Aydın', 'omer@aydin.com', 'Yeşil Cad. No:14, Hatay', 'Kimya'),
(5000026, 'Esra', 'Eren', 'esra@eren.com', 'Çiçek Sok. No:3, Şanlıurfa', 'Matematik'),
(5000027, 'Halil', 'Kurt', 'halil@kurt.com', 'Akasya Mah. No:7, Malatya', 'Matematik'),
(5000028, 'Sibel', 'Güler', ' sibel@guler.com', 'Orkide Sok. No:19, Manisa', 'Matematik'),
(5000029, 'Kerem', 'Keskin', 'erem@keskin.com', 'Meşe Mah. No:12, Balıkesir', 'Tarih'),
(5000030, 'Nazlı', 'Çoban', 'nazli@coban.com', 'Defne Cad. No:8, Kocaeli', 'Tarih'),
(5000031, 'Selim', 'Arslan', 'selim@arslan.com', 'Kardelen Sok. No:4, Sakarya', 'Tarih'),
(5000032, 'Betül', 'Ak', ' betul@ak.com', 'Bahar Mah. No:13, Aydın', 'Türkçe'),
(5000033, 'Yusuf', 'Ekici', 'yusuf@ekinci.com', 'Çınar Cad. No:10, Erzurum', 'Türkçe'),
(5000035, 'Derya', 'Yıldırım	', 'derya@yildirim.com', 'Yenişehir Mah. No:5, Diyarbakır', 'Türkçe');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ogretmen_ders_program`
--

DROP TABLE IF EXISTS `ogretmen_ders_program`;
CREATE TABLE `ogretmen_ders_program` (
  `id` int(11) NOT NULL,
  `dosya_yolu` varchar(255) NOT NULL,
  `ogretmen_no` int(11) NOT NULL,
  `yuklenme_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `ogretmen_ders_program`
--

INSERT INTO `ogretmen_ders_program` (`id`, `dosya_yolu`, `ogretmen_no`, `yuklenme_tarihi`) VALUES
(4, 'uploads/6744ded7c0502_5000010_Ders_Program.png', 5000010, '2024-11-25 20:32:23'),
(5, 'uploads/6744e550e8e4c_Ekran görüntüsü 2023-09-18 170237.png', 5000012, '2024-11-25 21:00:00');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ogretmen_sınıf_atama`
--

DROP TABLE IF EXISTS `ogretmen_sınıf_atama`;
CREATE TABLE `ogretmen_sınıf_atama` (
  `id` int(11) NOT NULL,
  `sınıf` varchar(50) NOT NULL,
  `ders` varchar(100) NOT NULL,
  `ad` varchar(50) DEFAULT NULL,
  `soyad` varchar(50) DEFAULT NULL,
  `ogretmen_no` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `ogretmen_sınıf_atama`
--

INSERT INTO `ogretmen_sınıf_atama` (`id`, `sınıf`, `ders`, `ad`, `soyad`, `ogretmen_no`) VALUES
(15, '10A', 'Beden Eğitimi', 'Ali', 'Yılmaz', 5000010),
(16, '11B', 'Beden Eğitimi', 'Ali', 'Yılmaz', 5000010),
(18, '10C', 'Beden Eğitimi', 'Ali', 'Yılmaz', 5000010),
(19, '9A', 'Beden Eğitimi', 'Ali', 'Yılmaz', 5000010),
(20, '11B', 'Biyoloji', 'Fatma', 'Çelik', 5000013);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sınıflar`
--

DROP TABLE IF EXISTS `sınıflar`;
CREATE TABLE `sınıflar` (
  `sınıf_no` int(11) NOT NULL,
  `sınıf_adı` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `sınıflar`
--

INSERT INTO `sınıflar` (`sınıf_no`, `sınıf_adı`) VALUES
(11, '9A'),
(12, '9B'),
(13, '9C'),
(14, '9D'),
(15, '10A'),
(16, '10B'),
(17, '10C'),
(18, '10D'),
(19, '11A'),
(20, '11B'),
(21, '11C'),
(22, '11D');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sınıf_ders_program`
--

DROP TABLE IF EXISTS `sınıf_ders_program`;
CREATE TABLE `sınıf_ders_program` (
  `id` int(11) NOT NULL,
  `dosya_yolu` varchar(255) NOT NULL,
  `sinif` varchar(100) NOT NULL,
  `yuklenme_tarihi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `sınıf_ders_program`
--

INSERT INTO `sınıf_ders_program` (`id`, `dosya_yolu`, `sinif`, `yuklenme_tarihi`) VALUES
(15, 'uploads/9A.png', '11B', '2024-11-29 22:38:10');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admin_giriş`
--
ALTER TABLE `admin_giriş`
  ADD PRIMARY KEY (`kullanıcı_adı`);

--
-- Tablo için indeksler `dersler`
--
ALTER TABLE `dersler`
  ADD PRIMARY KEY (`ders_no`);

--
-- Tablo için indeksler `devamsizlik`
--
ALTER TABLE `devamsizlik`
  ADD PRIMARY KEY (`ogrenci_no`,`tarih`);

--
-- Tablo için indeksler `dınav_takvimi`
--
ALTER TABLE `dınav_takvimi`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kayitli_ogrenciler`
--
ALTER TABLE `kayitli_ogrenciler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ogrenci_no` (`ogrenci_no`);

--
-- Tablo için indeksler `kayıt_öğretmen`
--
ALTER TABLE `kayıt_öğretmen`
  ADD PRIMARY KEY (`kayıt_id`),
  ADD KEY `kayıt_öğretmen_ibfk_1` (`ogretmen_no`);

--
-- Tablo için indeksler `not_giris`
--
ALTER TABLE `not_giris`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ogrenciler`
--
ALTER TABLE `ogrenciler`
  ADD PRIMARY KEY (`ogrenci_no`);

--
-- Tablo için indeksler `ogretmen`
--
ALTER TABLE `ogretmen`
  ADD PRIMARY KEY (`ogretmen_no`);

--
-- Tablo için indeksler `ogretmen_ders_program`
--
ALTER TABLE `ogretmen_ders_program`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ogretmen_sınıf_atama`
--
ALTER TABLE `ogretmen_sınıf_atama`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `sınıflar`
--
ALTER TABLE `sınıflar`
  ADD PRIMARY KEY (`sınıf_no`);

--
-- Tablo için indeksler `sınıf_ders_program`
--
ALTER TABLE `sınıf_ders_program`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `dersler`
--
ALTER TABLE `dersler`
  MODIFY `ders_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Tablo için AUTO_INCREMENT değeri `dınav_takvimi`
--
ALTER TABLE `dınav_takvimi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `kayitli_ogrenciler`
--
ALTER TABLE `kayitli_ogrenciler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Tablo için AUTO_INCREMENT değeri `kayıt_öğretmen`
--
ALTER TABLE `kayıt_öğretmen`
  MODIFY `kayıt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `not_giris`
--
ALTER TABLE `not_giris`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Tablo için AUTO_INCREMENT değeri `ogrenciler`
--
ALTER TABLE `ogrenciler`
  MODIFY `ogrenci_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2000228;

--
-- Tablo için AUTO_INCREMENT değeri `ogretmen`
--
ALTER TABLE `ogretmen`
  MODIFY `ogretmen_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5000036;

--
-- Tablo için AUTO_INCREMENT değeri `ogretmen_ders_program`
--
ALTER TABLE `ogretmen_ders_program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `ogretmen_sınıf_atama`
--
ALTER TABLE `ogretmen_sınıf_atama`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Tablo için AUTO_INCREMENT değeri `sınıflar`
--
ALTER TABLE `sınıflar`
  MODIFY `sınıf_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Tablo için AUTO_INCREMENT değeri `sınıf_ders_program`
--
ALTER TABLE `sınıf_ders_program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `kayitli_ogrenciler`
--
ALTER TABLE `kayitli_ogrenciler`
  ADD CONSTRAINT `kayitli_ogrenciler_ibfk_1` FOREIGN KEY (`ogrenci_no`) REFERENCES `ogrenciler` (`ogrenci_no`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `kayıt_öğretmen`
--
ALTER TABLE `kayıt_öğretmen`
  ADD CONSTRAINT `kayıt_öğretmen_ibfk_1` FOREIGN KEY (`ogretmen_no`) REFERENCES `ogretmen` (`ogretmen_no`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
