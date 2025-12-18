-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 18, 2025 at 02:52 PM
-- Server version: 10.6.23-MariaDB-cll-lve
-- PHP Version: 8.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sfoxnege_glowmatch`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image_url` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image_url`) VALUES
(1, 'Micellar Water / Cleansing Balm', 'https://i.postimg.cc/ZRtM29MD/cleansing.jpg'),
(2, 'Face Wash / Gentle Cleanser', 'https://i.postimg.cc/T3Kgbt30/face-wash.jpg'),
(3, 'Hydrating Toner', 'https://i.postimg.cc/NfzrQRkk/hydrating-toner.jpg'),
(4, 'Soothing Toner', 'https://i.postimg.cc/50nZZ9Wd/Whats-App-Image-2025-10-13-at-12-14-29-373c954b.jpg'),
(5, 'Exfoliating Toner', 'https://i.postimg.cc/4x1ymtzS/exfo-toner.jpg'),
(6, 'Hydrating Serum / Essence', 'https://i.postimg.cc/LXcbdJQT/hydrating-essence.jpg'),
(7, 'Brightening Serum', 'https://i.postimg.cc/jdshD6f4/brightening-serum.jpg'),
(8, 'Soothing / Acne Serum', 'https://i.postimg.cc/qqgMFZSd/soothing.jpg'),
(9, 'Hydrating Moisturizer', 'https://i.postimg.cc/zXF8jNVb/hydrating-moisturizer.jpg'),
(10, 'Face Oil', 'https://i.postimg.cc/Dwrp9f1t/face-oil.jpg'),
(11, 'Sunscreen', 'https://i.postimg.cc/yYSFGf0v/Whats-App-Image-2025-10-13-at-12-14-30-9cd807fd.jpg'),
(12, 'Sheet Mask / Masker Wajah', 'https://i.postimg.cc/XY64KJV8/sheet-mask.jpg'),
(13, 'Exfoliating Mask', 'https://i.postimg.cc/CxJMF0g7/exfo-mask.jpg'),
(14, 'Eye Cream', 'https://i.postimg.cc/x8snyy1d/Whats-App-Image-2025-10-13-at-12-14-29-4c8a4427.jpg'),
(15, 'Spot Treatment / Acne Care', 'https://i.postimg.cc/DwYVjwhM/acne-care.jpg'),
(16, 'Foundation - Cool', 'https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg'),
(17, 'Foundation - Medium', 'https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg'),
(18, 'Foundation - Warm', 'https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg'),
(19, 'Foundation - Olive', 'https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg'),
(20, 'Concealer', 'https://i.pinimg.com/736x/ec/31/57/ec31577162dab4b41408bce3f2374b0d.jpg'),
(21, 'Powder', 'https://i.pinimg.com/736x/b9/c8/2d/b9c82d56bb2117d37a599db54787dd47.jpg'),
(22, 'Blush', 'https://i.pinimg.com/736x/dd/47/bb/dd47bbfc89b325897fae498c8cd40619.jpg'),
(23, 'Highlighter - Strong', 'https://i.pinimg.com/1200x/41/e1/36/41e13650eaa4f3690a4c351e0f1a215c.jpg'),
(24, 'Highlighter - Soft', 'https://i.pinimg.com/1200x/41/e1/36/41e13650eaa4f3690a4c351e0f1a215c.jpg'),
(25, 'Lipstick Matte', 'https://i.pinimg.com/1200x/77/b8/17/77b817abd96598157275604b74156c9c.jpg'),
(26, 'Lip Gloss', 'https://i.pinimg.com/736x/41/05/a1/4105a1e73f9c3c0413958681510e92e8.jpg'),
(27, 'Lip Tint', 'https://i.pinimg.com/736x/36/be/5d/36be5da216c239f42bc3412165d5d067.jpg'),
(28, 'Lip Balm', 'https://i.pinimg.com/736x/af/5e/3a/af5e3a8d08e0084b0a821aa73fd9562f.jpg'),
(29, 'Eyeshadow - Cool', 'https://thebeautylookbook.com/wp-content/uploads/2017/04/Viseart-PetitePro-Eyeshadow-Palette-Review-1440x960.jpg'),
(30, 'Eyeshadow - Natural', 'https://thebeautylookbook.com/wp-content/uploads/2017/04/Viseart-PetitePro-Eyeshadow-Palette-Review-1440x960.jpg'),
(31, 'Mascara', 'https://i.pinimg.com/1200x/7c/14/2f/7c142f86781af3bb64722187fa510a39.jpg'),
(32, 'Eyeliner', 'https://www.herstylecode.com/wp-content/uploads/2016/07/best-Liquid-Eyeliners.jpg'),
(33, 'Setting Spray - Long Lasting', 'https://i.pinimg.com/736x/64/20/ff/6420ffdf36f40e12e020a4e8e20af318.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(16, 5, 1, '2025-12-11 07:57:58'),
(17, 5, 4, '2025-12-11 07:58:01'),
(28, 5, 9, '2025-12-11 08:07:47'),
(39, 4, 6, '2025-12-11 12:02:55'),
(49, 1, 43, '2025-12-12 02:56:28'),
(50, 8, 1, '2025-12-12 07:23:00'),
(52, 3, 6, '2025-12-12 08:59:39'),
(53, 1, 17, '2025-12-12 14:22:51'),
(54, 5, 210, '2025-12-17 11:59:47'),
(55, 3, 144, '2025-12-17 17:52:33'),
(56, 3, 12, '2025-12-17 17:52:58'),
(57, 1, 18, '2025-12-17 21:13:58');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `login_time`) VALUES
(1, 1, '2025-12-06 10:24:24'),
(2, 1, '2025-12-06 10:28:42'),
(3, 1, '2025-12-06 10:29:49'),
(4, 1, '2025-12-06 16:39:18'),
(5, 1, '2025-12-07 13:06:51'),
(6, 1, '2025-12-07 15:41:01'),
(7, 1, '2025-12-07 17:10:22'),
(8, 1, '2025-12-08 14:56:02'),
(9, 1, '2025-12-08 14:57:25'),
(10, 1, '2025-12-08 15:00:34'),
(11, 1, '2025-12-08 15:03:27'),
(12, 1, '2025-12-09 07:45:51'),
(13, 1, '2025-12-09 07:51:59'),
(14, 1, '2025-12-09 08:04:03'),
(15, 1, '2025-12-09 08:05:26'),
(16, 1, '2025-12-09 08:09:01'),
(17, 1, '2025-12-09 08:26:01'),
(18, 1, '2025-12-09 10:46:50'),
(19, 1, '2025-12-09 11:06:46'),
(20, 1, '2025-12-09 11:08:48'),
(21, 1, '2025-12-09 11:16:46'),
(22, 1, '2025-12-09 11:17:27'),
(23, 1, '2025-12-09 13:54:56'),
(24, 1, '2025-12-09 17:55:37'),
(25, 1, '2025-12-10 05:53:37'),
(26, 1, '2025-12-10 08:28:12'),
(27, 2, '2025-12-10 10:39:18'),
(28, 2, '2025-12-10 10:42:11'),
(29, 3, '2025-12-10 12:08:27'),
(30, 3, '2025-12-10 12:13:19'),
(31, 3, '2025-12-10 12:14:05'),
(32, 3, '2025-12-10 12:14:50'),
(33, 1, '2025-12-10 12:15:54'),
(34, 3, '2025-12-10 12:16:05'),
(35, 3, '2025-12-10 12:23:37'),
(36, 4, '2025-12-10 12:25:08'),
(37, 4, '2025-12-10 12:25:38'),
(38, 3, '2025-12-10 12:32:39'),
(39, 1, '2025-12-10 12:34:21'),
(40, 3, '2025-12-10 12:36:11'),
(41, 3, '2025-12-10 12:37:10'),
(42, 1, '2025-12-10 12:44:53'),
(43, 4, '2025-12-10 12:51:42'),
(44, 4, '2025-12-10 12:55:14'),
(45, 4, '2025-12-10 12:56:30'),
(46, 1, '2025-12-10 12:56:54'),
(47, 4, '2025-12-10 12:58:59'),
(48, 1, '2025-12-10 13:09:08'),
(49, 2, '2025-12-10 13:22:54'),
(50, 5, '2025-12-10 13:22:59'),
(51, 4, '2025-12-10 13:26:00'),
(52, 5, '2025-12-10 13:26:29'),
(53, 1, '2025-12-10 13:27:35'),
(54, 5, '2025-12-10 13:32:23'),
(55, 5, '2025-12-10 13:37:10'),
(56, 1, '2025-12-10 14:58:23'),
(57, 4, '2025-12-10 15:02:20'),
(58, 4, '2025-12-10 15:03:49'),
(59, 4, '2025-12-10 15:03:52'),
(60, 6, '2025-12-10 15:05:38'),
(61, 6, '2025-12-10 15:06:23'),
(62, 4, '2025-12-10 15:07:14'),
(63, 7, '2025-12-10 15:07:44'),
(64, 6, '2025-12-10 15:19:17'),
(65, 1, '2025-12-10 15:27:20'),
(66, 3, '2025-12-10 16:06:04'),
(67, 5, '2025-12-10 16:08:09'),
(68, 5, '2025-12-10 16:08:32'),
(69, 4, '2025-12-10 16:33:15'),
(70, 1, '2025-12-10 16:50:50'),
(71, 3, '2025-12-10 16:57:49'),
(72, 5, '2025-12-10 17:00:31'),
(73, 3, '2025-12-10 17:00:35'),
(74, 4, '2025-12-10 17:02:25'),
(75, 3, '2025-12-10 17:03:26'),
(76, 1, '2025-12-10 17:03:51'),
(77, 3, '2025-12-10 17:04:13'),
(78, 5, '2025-12-10 17:04:57'),
(79, 5, '2025-12-10 17:04:57'),
(80, 1, '2025-12-10 17:05:07'),
(81, 5, '2025-12-10 17:06:16'),
(82, 4, '2025-12-10 17:38:09'),
(83, 1, '2025-12-10 18:33:50'),
(84, 5, '2025-12-10 18:35:55'),
(85, 1, '2025-12-11 04:34:32'),
(86, 1, '2025-12-11 04:52:42'),
(87, 1, '2025-12-11 05:01:10'),
(88, 5, '2025-12-11 07:32:25'),
(89, 1, '2025-12-11 07:37:29'),
(90, 3, '2025-12-11 07:41:12'),
(91, 3, '2025-12-11 08:24:20'),
(92, 4, '2025-12-11 08:32:27'),
(93, 1, '2025-12-11 08:56:09'),
(94, 3, '2025-12-11 09:15:27'),
(95, 4, '2025-12-11 09:20:37'),
(96, 3, '2025-12-11 09:28:48'),
(97, 4, '2025-12-11 09:39:27'),
(98, 3, '2025-12-11 09:46:08'),
(99, 1, '2025-12-11 10:55:35'),
(100, 5, '2025-12-11 10:58:01'),
(101, 4, '2025-12-11 11:35:01'),
(102, 1, '2025-12-11 12:35:40'),
(103, 5, '2025-12-11 13:42:19'),
(104, 3, '2025-12-11 14:12:02'),
(105, 1, '2025-12-11 14:20:22'),
(106, 4, '2025-12-11 14:21:53'),
(107, 5, '2025-12-11 15:19:19'),
(108, 5, '2025-12-11 15:19:19'),
(109, 3, '2025-12-11 15:26:30'),
(110, 4, '2025-12-11 16:37:58'),
(111, 1, '2025-12-11 16:47:25'),
(112, 3, '2025-12-11 18:46:35'),
(113, 1, '2025-12-12 01:28:50'),
(114, 8, '2025-12-12 07:21:12'),
(115, 1, '2025-12-12 08:04:24'),
(116, 3, '2025-12-12 08:32:04'),
(117, 3, '2025-12-12 08:56:19'),
(118, 3, '2025-12-12 09:05:55'),
(119, 1, '2025-12-12 14:20:57'),
(120, 1, '2025-12-16 18:34:26'),
(121, 1, '2025-12-16 18:34:33'),
(122, 1, '2025-12-16 18:35:02'),
(123, 3, '2025-12-16 18:54:46'),
(124, 3, '2025-12-16 18:54:49'),
(125, 3, '2025-12-16 18:54:50'),
(126, 3, '2025-12-16 18:54:50'),
(127, 3, '2025-12-16 18:54:50'),
(128, 3, '2025-12-16 18:54:50'),
(129, 3, '2025-12-16 18:54:51'),
(130, 3, '2025-12-16 18:54:51'),
(131, 3, '2025-12-16 18:54:51'),
(132, 3, '2025-12-16 19:34:32'),
(133, 1, '2025-12-16 19:37:57'),
(134, 3, '2025-12-16 19:43:37'),
(135, 3, '2025-12-16 19:43:38'),
(136, 3, '2025-12-16 19:43:38'),
(137, 3, '2025-12-16 19:43:38'),
(138, 3, '2025-12-16 19:43:38'),
(139, 3, '2025-12-16 19:43:38'),
(140, 3, '2025-12-16 19:43:38'),
(141, 3, '2025-12-16 19:43:39'),
(142, 3, '2025-12-16 19:43:39'),
(143, 3, '2025-12-16 19:43:39'),
(144, 3, '2025-12-16 19:46:40'),
(145, 5, '2025-12-17 11:59:23'),
(146, 1, '2025-12-17 12:46:28'),
(147, 5, '2025-12-17 12:46:36'),
(148, 5, '2025-12-17 13:34:07'),
(149, 1, '2025-12-17 13:36:53'),
(150, 5, '2025-12-17 14:47:03'),
(151, 5, '2025-12-17 16:57:01'),
(152, 3, '2025-12-17 17:46:49'),
(153, 3, '2025-12-17 17:46:51'),
(154, 3, '2025-12-17 17:47:12'),
(155, 3, '2025-12-17 17:49:25'),
(156, 4, '2025-12-17 17:59:14'),
(157, 5, '2025-12-17 19:45:50'),
(158, 1, '2025-12-17 21:12:27');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `skin_type` varchar(50) DEFAULT NULL,
  `image_url` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `brand`, `description`, `price`, `skin_type`, `image_url`) VALUES
(1, 1, 'Garnier Micellar Cleansing Water Pink', 'Garnier', 'Membersihkan makeup & kotoran tanpa dibilas, lembut untuk kulit sensitif.', 'Rp 50.000', 'Semua jenis kulit, terutama sensitif', 'https://i5.walmartimages.com/asr/6209d9c9-e349-4bac-9e8f-430a1ba088b3.084e42c589aa26226a704586f41c85d0.png'),
(2, 1, 'Bioderma Sensibio H2O', 'Bioderma', 'Micellar water legendaris yang menenangkan kulit sensitif.', 'Rp 160.000', 'Kering & Sensitif', 'https://tse4.mm.bing.net/th/id/OIP.pwFjSqbF97zs7lQ4LFSH3AHaHa'),
(3, 1, 'L’Oréal Revitalift Crystal Micellar Water', 'L’Oréal Paris', 'Membersihkan mendalam dengan efek mencerahkan tanpa rasa kering.', 'Rp 115.000', 'Normal & Kusam', 'https://tse3.mm.bing.net/th/id/OIP.kICec1YsHkr7tYhhHk7QKgHaHa'),
(4, 1, 'Banila Co Clean It Zero Original', 'Banila Co', 'Cleansing balm yang melebur di kulit dan membersihkan makeup berat.', 'Rp 220.000', 'Normal & Kering', 'https://tse2.mm.bing.net/th/id/OIP.VGUoEhfOor_RJpw47htr_AHaHa'),
(5, 1, 'N\'Pure Cica Cleansing Balm', 'N\'Pure', 'Mengandung Cica untuk menenangkan kulit saat membersihkan makeup.', 'Rp 145.000', 'Sensitif & Berjerawat', 'https://down-id.img.susercontent.com/file/id-11134207-7r98s-lry5ke6zr2ppee'),
(6, 2, 'Cetaphil Gentle Skin Cleanser', 'Cetaphil', 'Pembersih lembut tanpa busa yang tidak mengiritasi kulit.', 'Rp 120.000', 'Kering & Sensitif', 'https://tse2.mm.bing.net/th/id/OIP.X9e1NZd3odv3ARNISIxl6QHaHa'),
(7, 2, 'CeraVe Hydrating Facial Cleanser', 'CeraVe', 'Dengan ceramide dan HA, membersihkan tanpa merusak skin barrier.', 'Rp 150.000', 'Kering & Normal', 'https://i5.walmartimages.com/asr/c65b3996-4b1d-4b7b-aeb8-14d6691c4a41.484e97e2d294f451610c34a2bc7a7f16.jpeg'),
(8, 2, 'Hada Labo Gokujyun Face Wash', 'Hada Labo', 'Mengandung Hyaluronic Acid untuk melembapkan kulit setelah mencuci muka.', 'Rp 55.000', 'Normal & Kering', 'https://cdn1.productnation.co/stg/sites/5/62f4922f74f90.jpg'),
(9, 2, 'COSRX Low pH Good Morning Gel Cleanser', 'COSRX', 'Gel cleanser pH rendah dengan Tea Tree Oil, lembut dan segar.', 'Rp 140.000', 'Berminyak & Berjerawat', 'https://static.insales-cdn.com/images/products/1/5586/502511058/FoSABBzSGnP9AwRt2KvCvQ.jpg'),
(10, 2, 'Senka Perfect Whip Facial Foam', 'Senka', 'Pembersih busa halus dari Jepang, memberikan efek lembut dan bersih.', 'Rp 75.000', 'Normal & Kombinasi', 'https://www.tofusecret.com/wp-content/uploads/2019/06/SENKA-Perfect-Whip_2.png'),
(11, 3, 'Hada Labo Gokujyun Lotion', 'Hada Labo', 'Mengandung 3 jenis Hyaluronic Acid untuk melembapkan kulit secara intensif.', 'Rp 75.000', 'Kering dan sensitif', 'https://ingredio.id/wp-content/uploads/2022/04/Hada-Labo-Gokujyun-Ultimate-Moisturizing-Light-Lotion.png'),
(12, 3, 'Klairs Supple Preparation Unscented Toner', 'Klairs', 'Toner bebas alkohol dan parfum, cocok untuk kulit sensitif.', 'Rp 250.000', 'Sensitif dan kering', 'https://kbeautycafe.com.ph/wp-content/uploads/2019/03/Klairs-Supple-Preparation-Unscented-Toner.jpg'),
(13, 3, 'Pyunkang Yul Essence Toner', 'Pyunkang Yul', 'Essence toner dengan 91% Milk Vetch Root Extract yang menenangkan kulit.', 'Rp 180.000', 'Kering dan kombinasi', 'https://tse4.mm.bing.net/th/id/OIP.ATrfcnfW8E--IEiyewdjpwHaHa'),
(14, 3, 'Somethinc HYALuronic9+ Advanced B5 Toner', 'Somethinc', 'Toner dengan 9 jenis Hyaluronic Acid & Vitamin B5 untuk hidrasi optimal.', 'Rp 110.000', 'Semua jenis kulit', 'https://d2qjkwm11akmwu.cloudfront.net/products/289015_28-5-2021_16-59-55-1665837460.webp'),
(15, 3, 'Laneige Cream Skin Refiner', 'Laneige', 'Gabungan toner dan moisturizer yang melembapkan seperti krim.', 'Rp 450.000', 'Kering dan dehidrasi', 'https://assets.myntassets.com/h_200,w_200,c_fill,g_auto/h_1440,q_100,w_1080/v1/assets/images/14846906/2023/2/27/b76829c1-4787-454c-abb0-0a5940c161b21677485487392-LANEIGE-Cream-Skin-Toner--Moisturiser-50-ml-6441677485487115-1.jpg'),
(16, 4, 'N’Pure Cica Series Toner', 'N’Pure', 'Mengandung Centella Asiatica & Green Tea untuk menenangkan kulit berjerawat.', 'Rp 90.000', 'Berjerawat dan sensitif', 'https://www.beautyhaul.com/assets/uploads/products/thumbs/400x400/WEBSITE-SLIDE_1.-(43).png'),
(17, 4, 'Some By Mi AHA BHA PHA Miracle Toner', 'Some By Mi', 'Toner eksfoliasi ringan dengan efek menenangkan jerawat.', 'Rp 150.000', 'Berminyak dan berjerawat', 'https://tse1.mm.bing.net/th/id/OIP.tz6SdqyCD9z_S6VmxBHPQwHaHa'),
(18, 4, 'Emina Skin Buddy Soothing Toner', 'Emina', 'Formulasi lembut dengan ekstrak Aloe Vera untuk menenangkan kulit.', 'Rp 40.000', 'Semua jenis kulit, terutama sensitif', 'https://tse4.mm.bing.net/th/id/OIP.I-KAA3cU9Fk6dJgkBsNlPBQHaHa'),
(19, 4, 'The Originote Cica & Ceramide Toner', 'The Originote', 'Menjaga kelembapan sekaligus menenangkan iritasi kulit ringan.', 'Rp 75.000', 'Kombinasi dan sensitif', 'https://tse2.mm.bing.net/th/id/OIP.g3QMuHd1uI9FYatRrRw68gHaHa'),
(20, 4, 'Benton Aloe BHA Skin Toner', 'Benton', 'Mengandung Aloe Vera dan BHA alami untuk menenangkan sekaligus membersihkan pori.', 'Rp 180.000', 'Berminyak dan berjerawat', 'https://i0.wp.com/seouloftokyo.co.za/wp-content/uploads/2019/10/Benton-Aloe-BHA-Skin-Toner-1.jpg'),
(21, 7, 'The Ordinary Niacinamide 10% + Zinc 1%', 'The Ordinary', 'Serum untuk mengontrol minyak berlebih dan mengurangi jerawat ringan.', 'Rp 160.000', 'Berminyak dan berjerawat', 'https://cdn.shopify.com/s/files/1/2626/0488/products/Untitled-2.jpg'),
(22, 7, 'Somethinc Niacinamide + Moisture Beet Serum', 'Somethinc', 'Menjaga kelembapan sekaligus bantu mencerahkan kulit kusam.', 'Rp 115.000', 'Kombinasi dan kusam', 'https://image.femaledaily.com/dyn/640/images/prod-pics/product_1611116071_PackShot_N_800x800.jpg'),
(23, 7, 'Skintific 10% Niacinamide Brightening Serum', 'Skintific', 'Mencerahkan kulit dan mengurangi noda hitam dengan tekstur ringan.', 'Rp 120.000', 'Semua jenis kulit', 'https://cdn.shopify.com/s/files/1/0647/7244/0300/products/51P-v-kSeYL._SL1500_5000x.jpg'),
(24, 7, 'Avoskin Your Skin Bae Retinol 0.5%', 'Avoskin', 'Membantu regenerasi kulit dan mengurangi tanda penuaan dini.', 'Rp 135.000', 'Kering dan matang', 'https://www.beautyhaul.com/assets/uploads/products/thumbs/400x400/Flatlay-Beauty-Haul_Retinol-Ampoule_2.jpg'),
(25, 7, 'Wardah Renew You Anti Aging Intensive Serum', 'Wardah', 'Serum dengan ekstrak Peptide untuk menjaga elastisitas kulit.', 'Rp 130.000', 'Matang dan kering', 'https://www.wardahbrunei.com/wp-content/uploads/2023/04/e9ad1d37-5131-4e0d-bd25-cd565e0d94e0-.png'),
(26, 5, 'Avoskin Miraculous Refining Toner', 'Avoskin', 'Toner eksfoliasi dengan AHA BHA dan Niacinamide untuk memperbaiki tekstur kulit.', 'Rp 135.000', 'Kombinasi dan kusam', 'https://www.beautyhaul.com/assets/uploads/products/thumbs/400x400/Flatlay-Beauty-Haul_Refining-Toner_2.jpg'),
(27, 5, 'The Ordinary Glycolic Acid 7% Toning Solution', 'The Ordinary', 'Membantu mengangkat sel kulit mati dan membuat kulit tampak cerah.', 'Rp 160.000', 'Normal dan kusam', 'https://tse2.mm.bing.net/th/id/OIP.Nsx4ikLE6tHoXv5xKGKSPwHaHa'),
(28, 5, 'COSRX AHA/BHA Clarifying Treatment Toner', 'COSRX', 'Membantu eksfoliasi lembut tanpa membuat kulit iritasi.', 'Rp 175.000', 'Berminyak dan berjerawat', 'https://m.media-amazon.com/images/I/618OlEn9xML.SL1500.jpg'),
(29, 5, 'Somethinc Glow Maker AHA BHA PHA Toner', 'Somethinc', 'Toner eksfoliasi lokal dengan hasil halus dan glowing.', 'Rp 120.000', 'Kombinasi dan kusam', 'https://tse1.mm.bing.net/th/id/OIP.cT1qbd6AUbWTBzVT64MDdQHaHa'),
(30, 5, 'Paula’s Choice Skin Perfecting 2% BHA Liquid', 'Paula’s Choice', 'Eksfoliator kultus dengan salicylic acid untuk membersihkan pori.', 'Rp 480.000', 'Berminyak dan berjerawat', 'https://www.spacenk.com/on/demandware.static/-/Sites-spacenkmastercatalog/default/dw79f1addc/products/PAULAS/UK200026809_PAULAS.jpg'),
(31, 9, 'CeraVe Moisturizing Cream', 'CeraVe', 'Pelembap dengan Ceramide dan Hyaluronic Acid menjaga skin barrier.', 'Rp 160.000', 'Kering dan sensitif', 'https://tse2.mm.bing.net/th/id/OIP.e9AGYJMN8CjBeeGovHzgfAHaHa'),
(32, 9, 'Skintific 5X Ceramide Barrier Moisturizer Gel', 'Skintific', 'Membantu memperbaiki skin barrier dan menghidrasi kulit.', 'Rp 130.000', 'Kombinasi dan sensitif', 'https://skintific.com/cdn/shop/files/s-05_226cc4d0-2a88-423f-aaa9-2106da190332.jpg'),
(33, 9, 'Neutrogena Hydro Boost Water Gel', 'Neutrogena', 'Gel pelembap ringan dengan Hyaluronic Acid untuk hidrasi sepanjang hari.', 'Rp 155.000', 'Berminyak dan kombinasi', 'https://m.media-amazon.com/images/I/71ICfUvvEyL.SL1500.jpg'),
(34, 9, 'The Originote Hyalucera Moisturizer', 'The Originote', 'Pelembap lokal dengan Hyaluronic Acid dan Ceramide untuk kulit lembap sehat.', 'Rp 90.000', 'Kering dan kombinasi', 'https://down-id.img.susercontent.com/file/id-11134207-7qul2-lhgc765s5q1q70'),
(35, 9, 'Laneige Water Bank Blue Hyaluronic Cream', 'Laneige', 'Memberikan hidrasi intens dengan tekstur creamy yang cepat menyerap.', 'Rp 480.000', 'Kering dan dehidrasi', 'https://www.kbeautymakeup.com/cdn/shop/products/product_images_1705493358.s2743136-main-zoom1709605942.png'),
(36, 11, 'Biore UV Aqua Rich Watery Essence SPF 50+ PA++++', 'Biore', 'Sunscreen ringan berbasis air yang cepat menyerap tanpa whitecast.', 'Rp 130.000', 'Berminyak dan kombinasi', 'https://tse1.mm.bing.net/th/id/OIP.1Y42PwDQqNlhAmw5h_5kmQHaHa'),
(37, 11, 'Emina Sun Protection SPF 30 PA+++', 'Emina', 'Sunscreen ringan yang cocok untuk penggunaan harian.', 'Rp 40.000', 'Semua jenis kulit', 'https://res-2.cloudinary.com/dk0z4ums3/image/upload/c_scale,h_500,w_500/v1/production/pharmacy/products/1605599573_3000269_1'),
(38, 11, 'Wardah UV Shield SPF 50 Aqua Fresh Essence', 'Wardah', 'Perlindungan tinggi dengan sensasi segar dan lembap.', 'Rp 60.000', 'Kering dan kombinasi', 'https://tse2.mm.bing.net/th/id/OIP.hTNACJtmrzWMwZuFwFSV3gHaHa'),
(39, 11, 'Skin Aqua UV Moisture Milk SPF 50 PA+++', 'Skin Aqua', 'Melembapkan dan melindungi kulit dari sinar UV dengan tekstur ringan.', 'Rp 65.000', 'Kombinasi dan sensitif', 'https://diary.marshabeauty.com/media/article_images/3104/Skin_Aqua_UV_Moisture_Milk_SPF_50_PA_.jpg'),
(40, 11, 'Azarine Hydrasoothe Sunscreen Gel SPF45++', 'Azarine', 'Sunscreen gel lokal tanpa whitecast dan tidak lengket.', 'Rp 65.000', 'Berminyak dan sensitif', 'https://down-id.img.susercontent.com/file/5233fe13c9a18e4875f8d67d751bf1f2'),
(41, 12, 'Mediheal N.M.F Aquaring Ampoule Mask', 'Mediheal', 'Sheet mask dengan Hyaluronic Acid untuk melembapkan intensif.', 'Rp 25000', 'Kering dan dehidrasi', 'https://tse3.mm.bing.net/th/id/OIP.vD-dTBG3womSPy9JFkELfAHaHa?o=7&cb=12rm=3&rs=1&pid=ImgDetMain&o=7&rm=3'),
(42, 12, 'Garnier Serum Mask Sakura White', 'Garnier', 'Memberikan efek cerah alami dan kulit tampak segar.', 'Rp 20000', 'Normal dan kusam', 'https://dhz27qxctdo0r.cloudfront.net/images/scale/4x/b5b02148699196ab37e82993daeda06e.webp'),
(43, 12, 'Some By Mi Real Cica Mask', 'Some By Mi', 'Menenangkan kulit iritasi dan membantu memperbaiki tekstur.', 'Rp 30000', 'Sensitif dan berjerawat', 'https://www.masksheets.com/cdn/shop/files/sbm_real_cica_mask_1024x1024.png?v=1734038969'),
(44, 12, 'Emina Bright Stuff Essence Sheet Mask', 'Emina', 'Mencerahkan kulit wajah kusam dengan Niacinamide.', 'Rp 18000', 'Semua jenis kulit', 'https://www.beautyhaul.com/assets/uploads/products/thumbs/400x400/WEBSITE-SLIDE_1.--_2025-01-16T152544.780_.png'),
(45, 12, 'Innisfree My Real Squeeze Mask – Green Tea', 'Innisfree', 'Memberikan hidrasi alami dan menenangkan kulit.', 'Rp 28000', 'Kombinasi dan sensitif', 'https://koreanmartbd.com/wp-content/uploads/2022/09/21-Innisfree-My-real-squeeze-mask-Green-Tea-20ml.jpg'),
(46, 10, 'The Ordinary 100% Organic Rosehip Seed Oil', 'The Ordinary', 'Minyak alami kaya vitamin A & C untuk regenerasi kulit.', 'Rp 190000', 'Kering dan kusam', 'https://cdn.shopify.com/s/files/1/2626/0488/products/the_ordinary_100_organic_cold-pressed_rosehip_seed_oil_2.jpg?v=1576486656'),
(47, 10, 'Sensatia Botanicals Neroli Blossom Facial Oil', 'Sensatia Botanicals', 'Melembapkan tanpa menyumbat pori dengan aroma alami.', 'Rp 180000', 'Normal dan kering', 'https://tse2.mm.bing.net/th/id/OIP.Mz8V_nE7CoffaGFW_DzvTwHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3'),
(48, 10, 'Bio-Oil Skincare Oil', 'Bio-Oil', 'Membantu menyamarkan bekas luka dan warna kulit tidak merata.', 'Rp 90000', 'Kering dan kombinasi', 'https://tse2.mm.bing.net/th/id/OIP.qp2MtTkDHj3Tco6qPPx9BAHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3'),
(49, 10, 'Wardah Pure Olive Oil', 'Wardah', 'Minyak alami multifungsi untuk melembapkan kulit dan rambut.', 'Rp 45000', 'Kering dan sensitif', 'https://down-id.img.susercontent.com/file/9aa69a60bbb199946de8784b41484bd5'),
(50, 10, 'Sunday Riley Luna Sleeping Night Oil', 'Sunday Riley', 'Mengandung retinol dan blue tansy untuk peremajaan kulit malam hari.', 'Rp 1200000', 'Matang dan kering', 'https://tse4.mm.bing.net/th/id/OIP.Phdp3r1QVVO40ZFtEX61zgHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3'),
(51, 14, 'The Inkey List Caffeine Eye Cream', 'The Inkey List', 'Membantu mengurangi bengkak dan lingkar hitam di bawah mata.', 'Rp 180000', 'Semua jenis kulit', 'https://th.bing.com/th/id/R.45c0d8f916f7f67f39a9d0039f6a6920?rik=czD5Q0Yt3BfpoQ&riu=http%3a%2f%2ffantasticlook.al%2fcdn%2fshop%2ffiles%2fCaffeineEyeCream1.png%3fv%3d1683040635&ehk=P2u1PG9DfvAd3foIeLOfdtNgGZVw4nAfW8PpGYO1AYk%3d&risl=&pid=ImgRaw&r=0'),
(52, 14, 'Avoskin Intensive Nourishing Eye Cream', 'Avoskin', 'Kaya antioksidan untuk melembapkan area bawah mata.', 'Rp 130000', 'Kering dan matang', 'https://diary.marshabeauty.com/media/review_images/Avoskin_Intensive_Nourishing_Eye_Cream.jpg'),
(53, 14, 'L’Oreal Paris Revitalift Eye Cream', 'L’Oreal', 'Mengencangkan kulit area mata dan mengurangi kerutan halus.', 'Rp 250000', 'Matang dan kering', 'https://m.media-amazon.com/images/I/71IGq4v0yHL.jpg'),
(54, 14, 'Skintific Eye Cream with Peptide', 'Skintific', 'Mengurangi tampilan mata lelah dan meningkatkan elastisitas kulit.', 'Rp 145000', 'Kombinasi dan matang', 'https://tse1.mm.bing.net/th/id/OIP.BhMcUBDfNp1QLQspIUFv6QHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3'),
(55, 14, 'Wardah Renew You Eye Cream', 'Wardah', 'Menutrisi kulit halus di sekitar mata agar tampak segar.', 'Rp 95000', 'Normal dan kering', 'https://image.femaledaily.com/dyn/640/images/prod-pics/product_1679476055_PDP_TEMPLA_800x800.jpg'),
(56, 6, 'The Ordinary Hyaluronic Acid 2% + B5', 'The Ordinary', 'Serum ringan dengan hyaluronic acid untuk melembapkan kulit hingga ke lapisan dalam.', 'Rp 180000', 'Semua jenis kulit', 'https://tse4.mm.bing.net/th/id/OIP.2uoRniy368F3IBQSIAY15QAAAA?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3'),
(57, 6, 'Somethinc Hyaluronic B5 Serum', 'Somethinc', 'Serum lokal dengan 3 tipe hyaluronic acid yang melembapkan tanpa rasa lengket.', 'Rp 115000', 'Kering, Sensitif, Normal', 'https://tse3.mm.bing.net/th/id/OIP.IHGQZVmURlbZxv8aZ19-HwHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3'),
(58, 6, 'Hada Labo Gokujyun Premium Lotion', 'Hada Labo', 'Essence super lembap dengan 7 jenis hyaluronic acid untuk menjaga elastisitas kulit.', 'Rp 140000', 'Kering dan sensitif', 'https://cdn.shopify.com/s/files/1/0071/4653/7026/products/buy-rohto-hada-labo-gokujyun-premium-hyaluronic-acid-lotion-170ml-renew-2020-edition-at-lila-beauty-korean-and-japanese-beauty-skin-care-596973.jpg?v=1636559007'),
(59, 6, 'Laneige Water Bank Blue Hyaluronic Serum', 'Laneige', 'Serum bertekstur ringan yang memberi hidrasi intens dan memperkuat skin barrier.', 'Rp 550000', 'Normal, Kering, Kombinasi', 'https://tse3.mm.bing.net/th/id/OIP.CJRueNmAQxrND69aMAUh2AHaHa?cb=12&w=800&h=800&rs=1&pid=ImgDetMain&o=7&rm=3'),
(60, 6, 'Avoskin Your Skin Bae Hyacross + Green Tea', 'Avoskin', 'Kombinasi hyaluronic acid dan green tea untuk hidrasi optimal sekaligus menenangkan kulit.', 'Rp 149000', 'Kering, Sensitif, Kombinasi', 'https://lzd-img-global.slatic.net/g/p/16cab0c895aacc617eb38840fc91f410.png_720x720q80.png'),
(81, 13, 'The Ordinary AHA 30% + BHA 2% Peeling Solution', 'The Ordinary', 'Masker eksfoliasi intensif untuk memperbaiki tekstur dan mencerahkan kulit.', 'Rp 170000', 'Kombinasi dan kusam', 'https://wardobie.com/wp-content/uploads/2024/09/The-ordinary-peeling-solution-1.png'),
(82, 13, 'Skintific Mugwort Anti Pores Clay Mask', 'Skintific', 'Membersihkan pori dan mengontrol minyak tanpa membuat kulit kering.', 'Rp 120000', 'Berminyak dan berjerawat', 'https://th.bing.com/th/id/R.276248a236cfb5387cbd1c283a564909?rik=%2fAuSSqjfhIkwLw&riu=http%3a%2f%2fbinibeauty.com%2fcdn%2fshop%2ffiles%2fskintific-mugwort-acne-claymask-55g-binibeauty-1.jpg%3fv%3d1737693507&ehk=ZjpM80X6oi2rxwBW4OHVj1Pfh5IxLjlqnWIPbrNXt%2bk%3d&risl=&pid=ImgRaw&r=0'),
(83, 13, 'Freeman Charcoal & Black Sugar Mask', 'Freeman', 'Eksfoliasi lembut dengan efek detoks untuk kulit kusam.', 'Rp 90000', 'Normal dan kusam', 'https://tse1.mm.bing.net/th/id/OIP.rnUqMjoTzCP5sVd8wlxpwAHaHa?cb=12&w=1500&h=1500&rs=1&pid=ImgDetMain&o=7&rm=3'),
(84, 13, 'Azarine C White Clay Mask', 'Azarine', 'Membersihkan wajah dan mencerahkan kulit kusam.', 'Rp 60000', 'Kombinasi dan kusam', 'https://lzd-img-global.slatic.net/g/p/2324dab38b802a7a50f058eb62655f5c.jpg_720x720q80.jpg'),
(85, 13, 'Innisfree Super Volcanic Pore Clay Mask', 'Innisfree', 'Menyerap minyak berlebih dan menghaluskan kulit wajah.', 'Rp 180000', 'Berminyak dan kombinasi', 'https://skinsort.com/rails/active_storage/representations/proxy/eyJfcmFpbHMiOnsibWVzc2FnZSI6IkJBaHBBNGdsRFE9PSIsImV4cCI6bnVsbCwicHVyIjoiYmxvYl9pZCJ9fQ==--19eb5a9aa44f2d4dbc3d77bb6984413fca86e24e/eyJfcmFpbHMiOnsibWVzc2FnZSI6IkJBaDdDRG9MWm05eWJXRjBPZ2wzWldKd09oUnlaWE5wZW1WZmRHOWZiR2x0YVhSYkIya0M2QU5wQXVnRE9ncHpZWFpsY25zR09neHhkV0ZzYVhSNWFVcz0iLCJleHAiOm51bGwsInB1ciI6InZhcmlhdGlvbiJ9fQ==--de5ec8f4d87208741dc6d32ada91b5aaba79d3a6/IF_V-CM_PDP_01_Packshot_2024_1080x1080_cbbd6762-1ece-4aaa-a06b-0fb4290b37c8_1080x.jpg'),
(126, 15, 'Mario Badescu Drying Lotion', 'Mario Badescu', 'Mengeringkan jerawat dengan cepat menggunakan sulfur dan calamine.', 'Rp 240000', 'Berjerawat dan berminyak', 'https://i5.walmartimages.com/seo/Mario-Badescu-Skin-Care-Acne-Treatment-Drying-Lotion-3-oz_a9949d7d-5cb6-48d3-8c5b-9b5e3676d1c5.ce48a7c0d670af9165fa90f8c453ed91.jpeg'),
(127, 15, 'Avoskin Your Skin Bae Salicylic Acid 2%', 'Avoskin', 'Meredakan jerawat dan mencegah peradangan baru.', 'Rp 120000', 'Berminyak dan berjerawat', 'https://diary.marshabeauty.com/media/review_images/Avoskin-Your-Skin-Bae-Salicylic-Acid-2--Zinc-Serum_p31yLPg.jpg'),
(128, 15, 'Some By Mi Bye Bye Blemish Spot Cream', 'Some By Mi', 'Mengandung Centella dan Tea Tree untuk meredakan jerawat aktif.', 'Rp 140000', 'Berjerawat', 'https://skincarebd.com/wp-content/uploads/2020/09/some-by-mi-bye-bye-blemish-vita-tox-brightening-bubble-cleanser.jpg'),
(129, 15, 'La Roche-Posay Effaclar Duo+', 'La Roche-Posay', 'Mengurangi noda dan mempercepat pemulihan kulit.', 'Rp 350000', 'Berminyak dan sensitif', 'https://tse1.mm.bing.net/th/id/OIP.Ty2r_Iof3PUMCMvq46sphAHaHa'),
(130, 15, 'Whitelab Acne Spot Treatment Gel', 'Whitelab', 'Gel ringan untuk menenangkan jerawat dan mengurangi kemerahan.', 'Rp 80000', 'Berjerawat dan kombinasi', 'https://images.soco.id/ce6e49b2-f838-483a-8c0c-2863f109c105-.jpg'),
(131, 8, 'N\'Pure Cica Acne Serum', 'N\'Pure', 'Serum dengan Centella Asiatica dan Zinc untuk menenangkan kulit berjerawat.', 'Rp 95000', 'Berjerawat dan sensitif', 'https://images.soco.id/063ffce4-0bad-4471-b8cc-1ff36bd5fe74-.jpg'),
(132, 8, 'Somethinc Calm Down! Pore Clarifying Serum', 'Somethinc', 'Mengandung Niacinamide & Tea Tree untuk meredakan jerawat tanpa membuat kering.', 'Rp 115000', 'Berminyak dan berjerawat', 'https://images.somethinc.com/uploads/products/thumbs/500x500/PS_Calm_Down!Skinpair_Barrier_Serum_1(1)1.png'),
(133, 8, 'Skintific 2% Salicylic Acid Anti Acne Serum', 'Skintific', 'Menekan peradangan jerawat dan membersihkan pori tersumbat.', 'Rp 130000', 'Berminyak dan berjerawat', 'https://www.konvy.com/static/team/2024/0412/17128916103976_600x600.jpg'),
(134, 8, 'Avoskin Your Skin Bae Salicylic Acid 2% + Zinc', 'Avoskin', 'Membantu mengontrol sebum dan mengurangi jerawat aktif.', 'Rp 135000', 'Berminyak dan kombinasi', 'https://diary.marshabeauty.com/media/review_images/Avoskin-Your-Skin-Bae-Salicylic-Acid-2--Zinc-Serum_p31yLPg.jpg'),
(135, 8, 'The Originote Acne Care Serum', 'The Originote', 'Serum lokal dengan Tea Tree dan Zinc untuk kulit berjerawat.', 'Rp 80000', 'Berjerawat dan sensitif', 'https://down-my.img.susercontent.com/file/id-11134207-7r98z-ll6239lkufiq16'),
(136, 16, 'Maybelline Fit Me Matte + Poreless 110', 'Maybelline', 'Foundation dengan tone cool, hasil matte natural.', 'Rp 110000', 'Normal, Berminyak', 'https://image.hsv-tech.io/0x1900/bbx/maybelline_fit_me_matte_poreless_110_6c23dda74fa04e59946f54cea1b2ff37.png'),
(137, 16, 'Revlon ColorStay 150 Buff', 'Revlon', 'Foundation long-wear untuk kulit kombinasi/berminyak.', 'Rp 165000', 'Kombinasi, Berminyak', 'https://i5.walmartimages.com/seo/Revlon-Colorstay-Makeup-Foundation-Combination-Oily-Skin-150-Buff-1-Ounce_2ac6dcd3-0f64-4d97-a2a0-a06cbd29ebc1.ee2374474cac6242da90c47e70cf706b.jpeg'),
(138, 16, 'L\'Oréal Infallible 102', 'L\'Oréal', 'Full coverage dengan hasil matte tahan lama.', 'Rp 145000', 'Normal–Berminyak', 'https://tse1.mm.bing.net/th/id/OIP.5uda03wo6y5q8VDTp3P5fQAAAA'),
(139, 16, 'Wardah Colorfit Matte 11 Cool', 'Wardah', 'Foundation matte ringan untuk sehari-hari.', 'Rp 72000', 'Normal, Berminyak', 'https://www.cekhalal.id/wp-content/uploads/2025/03/CEK-HALAL-Wardah-Colorfit-Matte-Foundation-11C-Pink-Fair-BPOM.jpg'),
(140, 16, 'Make Over Powerstay Liquid 20 Cool', 'Make Over', 'Foundation tahan 12 jam dengan coverage sedang.', 'Rp 175000', 'Semua', 'https://www.wardahbrunei.com/wp-content/uploads/2023/03/6caf4115051dc1995ee6beaea2e6de8615fa0c8b-1000x1000.jpg'),
(141, 17, 'Maybelline Fit Me 220 Natural Beige', 'Maybelline', 'Foundation matte untuk kulit medium tone.', 'Rp 110000', 'Normal, Berminyak', 'https://www.kroger.com/product/images/large/front/0004155443347'),
(142, 17, 'Revlon ColorStay 310 Warm Golden', 'Revlon', 'Foundation longlasting dengan oil-control.', 'Rp 165000', 'Kombinasi', 'https://m.media-amazon.com/images/I/51y0no9dUVL._SL1280_.jpg'),
(143, 17, 'L\'Oréal Infallible 140', 'L\'Oréal', 'Cocok untuk kulit medium dengan warm-neutral.', 'Rp 145000', 'Normal–Kombinasi', 'https://th.bing.com/th/id/R.21703aaaaa3b8cadca7d133b84a79095'),
(144, 17, 'Make Over Powerstay 30 Medium', 'Make Over', 'Foundation tahan lama untuk kulit medium.', 'Rp 175000', 'Normal, Berminyak', 'https://www.hbhoz.id/produk/make_over/144363_make_over_powerstay_weightless_liquid_foundation_n30_natural_beige_33ml.jpg'),
(145, 17, 'Wardah Colorfit Matte 32 Medium', 'Wardah', 'Coverage ringan–sedang dengan hasil matte lembut.', 'Rp 72000', 'Semua', 'https://incidecoder-content.storage.googleapis.com/6a5a1bce-d8f0-480b-818f-c63ddf961e23/products/wardah-colorfit-matte-foundation/wardah-colorfit-matte-foundation_front_photo_original.jpeg'),
(146, 18, 'Maybelline Fit Me 228 Soft Tan', 'Maybelline', 'Shade warm dengan hasil matte natural.', 'Rp 110000', 'Normal–Berminyak', 'https://rukminim2.flixcart.com/image/416/416/xif0q/foundation/x/q/x/30-fit-me-matte-poreless-liquid-foundation-spf-22-228-soft-tan-original-imagwfzyfex6ghbz.jpeg'),
(147, 18, 'Revlon ColorStay 330 Natural Tan', 'Revlon', 'Long-wear foundation untuk warm tone.', 'Rp 165000', 'Kombinasi', 'https://i5.walmartimages.com/seo/Revlon-Liquid-Foundation-ColorStay-Face-Makeup-Normal-Dry-Skin-SPF-20-Longwear-Medium-Full-Coverage-Natural-Finish-330-Natural-Tan-1-Fl-Oz_d6f1262c-1bb7-40bb-be64-5137d8a94aa4.91bde69871c996ed64712ca159e6280f.jpeg'),
(148, 18, 'L\'Oréal Infallible 150 Radiant Beige', 'L\'Oréal', 'Finish matte-luminous dengan coverage medium.', 'Rp 145000', 'Normal', 'https://tse3.mm.bing.net/th/id/OIP.GswIwWyAF36ja0VdeI84AA'),
(149, 18, 'Make Over Powerstay 40 Warm', 'Make Over', 'Hasil tahan lama untuk kulit warm undertone.', 'Rp 175000', 'Normal–Kombinasi', 'https://medias.watsons.co.id/publishing/WTCID-31316-side-zoom.jpg'),
(150, 18, 'Wardah Colorfit Matte 43 Warm', 'Wardah', 'Foundation ringan dengan warm undertone.', 'Rp 72000', 'Semua', 'https://tse1.mm.bing.net/th/id/OIP.1-_KQl1V3P6kadkmj-pwXQHaHa'),
(151, 19, 'Maybelline Fit Me 228 Olive Beige', 'Maybelline', 'Foundation untuk olive undertone dengan hasil matte.', 'Rp 110000', 'Normal–Berminyak', 'https://tse3.mm.bing.net/th/id/OIP.Tn6TmxGzHW4u_dL6bkVyRgHaHa'),
(152, 19, 'Revlon ColorStay 340 Early Tan', 'Revlon', 'Cocok untuk olive warm tone, tahan 12 jam.', 'Rp 165000', 'Kombinasi', 'https://tse1.mm.bing.net/th/id/OIP.H0PSNvMHRq658TwqhicE2gHaHa'),
(153, 19, 'L\'Oréal Infallible 505 Perfect Honey', 'L\'Oréal', 'Foundation breathable dengan undertone olive.', 'Rp 145000', 'Normal', 'https://de2kqc9pq55cj.cloudfront.net/_img_productos/base-loreal-infallible-24h-fresh-wear-foto-honey-bisque1-1658847942.jpg'),
(154, 19, 'Make Over Powerstay 45 Olive', 'Make Over', 'Tahan lama dengan hasil full coverage.', 'Rp 175000', 'Normal–Berminyak', 'https://i.pinimg.com/736x/69/80/86/69808675aa3cc406e0a449466c94e7ed.jpg'),
(155, 19, 'Wardah Colorfit Matte 14 Olive', 'Wardah', 'Ringan dan natural, cocok untuk olive skin.', 'Rp 72000', 'Semua', 'https://medias.watsons.co.id/publishing/WTCID-19564-front-zoom.jpg'),
(156, 20, 'Maybelline Instant Age Rewind Eraser Dark Circles', 'Maybelline', 'Concealer & brightener dalam satu produk — cocok untuk under-eye.', 'Rp 120000', 'Semua jenis kulit', 'https://media.allure.com/photos/57718cbea87d31b25a7e1102/master/pass/beauty-products-readers-choice-2016-Maybelline-New-York-Instant-Age-Rewind-Eraser-Dark-Circles-Treatment-Concealer.jpg?mbid=social_retweet'),
(157, 20, 'LA Girl Pro Conceal HD High-Definition Concealer', 'LA Girl', 'Concealer full-coverage dengan banyak pilihan shade.', 'Rp 110000', 'Semua jenis kulit', 'https://www.arfaana.com/wp-content/uploads/2021/07/la-girl-pro-concealer-creamy-beige-gc973.jpg'),
(158, 20, 'L.A. Colors Pro Conceal & Correct Palette', 'L.A. Colors', 'Palet concealer untuk menutupi noda & mata panda.', 'Rp 90000', 'Semua jenis kulit', 'https://www.lacolors.com/cdn/shop/products/CBCP280_prod_img_1024x1024.jpg?v=1632936541'),
(159, 20, 'Wardah Lightening Liquid Concealer', 'Wardah', 'Concealer ringan & natural untuk sehari-hari.', 'Rp 85000', 'Normal, Kombinasi', 'https://wardah-mainsite.s3-ap-southeast-1.amazonaws.com/medias/products/thumbnail-1648652733.png'),
(160, 20, 'Catrice Liquid Camouflage High Coverage Concealer', 'Catrice', 'Full coverage dengan hasil matte tahan lama.', 'Rp 100000', 'Semua jenis kulit', 'https://static.beautytocare.com/media/catalog/product/cache/global/image/650x650/85e4522595efc69f496374d01ef2bf13/c/a/catrice-liquid-camouflage-high-coverage-concealer-020-light-beige-5ml.jpg'),
(161, 21, 'Maybelline Fit Me Loose Finishing Powder', 'Maybelline', 'Bedak tabur ringan untuk set foundation.', 'Rp 110000', 'Normal, Kombinasi, Berminyak', 'https://th.bing.com/th/id/R.168c07787657e0aecb139911415eda0b'),
(162, 21, 'Wardah Everyday Luminous Face Powder', 'Wardah', 'Bedak padat ringan untuk touch-up.', 'Rp 60000', 'Semua jenis kulit', 'https://cdn11.bigcommerce.com/s-5wf0xbtgyb/products/5059/images/14399/Natural4__45490.1696581478.386.513.jpg'),
(163, 21, 'NYX Stay Matte But Not Flat Powder Foundation', 'NYX', 'Bedak matte dengan coverage medium.', 'Rp 180000', 'Normal, Kombinasi, Berminyak', 'https://cdn1.skinsafeproducts.com/photo/BC90873A921AE4/large_1526316667.jpeg'),
(164, 21, 'Revlon PhotoReady Pressed Powder', 'Revlon', 'Bedak oil-control dengan hasil natural.', 'Rp 195000', 'Normal, Berminyak', 'https://tse2.mm.bing.net/th/id/OIP.B42hcNIHzDnoWdXb8iDQpAHaHa'),
(165, 21, 'Catrice All Matt Plus Silky Finish Powder', 'Catrice', 'Bedak matte ringan untuk kulit berminyak.', 'Rp 95000', 'Berminyak, Kombinasi', 'https://tse4.mm.bing.net/th/id/OIP.jvzmLReWg_iFHAKULjnY8QAAAA'),
(166, 22, 'Rose All Day Cheeky Flush Liquid Blush', 'Rose All Day', 'Liquid blush dengan hasil natural & segar.', 'Rp 75000', 'Semua jenis kulit', 'https://www.beautyhaul.com/assets/uploads/products/thumbs/400x400/BEAUTYBLENDER_Signature_Blend_-_2025-01-30T103345.442_.png'),
(167, 22, 'Maybelline Cheeky Glow Blush', 'Maybelline', 'Blush powder dengan warna lembut.', 'Rp 115000', 'Semua jenis kulit', 'https://media6.ppl-media.com/tr:h-750,w-750,c-at_max,dpr-2/static/img/product/81225/maybelline-cheeky-glow-blush-fresh-coral_5_display_1456470963_b67cf14d.jpg'),
(168, 22, 'Wardah Colorfit Cream Blush', 'Wardah', 'Blush cream matte & tahan lama.', 'Rp 50000', 'Semua jenis kulit', 'https://beautyinsider.my/wp-content/uploads/2023/07/Untitled-design-11-1.png'),
(169, 22, 'NYX Sweet Cheeks Blush Palette', 'NYX', 'Palet blush dengan berbagai warna.', 'Rp 250000', 'Semua jenis kulit', 'https://images-na.ssl-images-amazon.com/images/I/61tdA%2BgMW1L._SL1000_.jpg'),
(170, 22, 'L.A. Girl Soft Matte Blush', 'L.A. Girl', 'Blush matte dengan pigmen tinggi.', 'Rp 90000', 'Semua jenis kulit', 'https://cdn.shopify.com/s/files/1/0664/1962/2112/products/3_a292129b-06bd-4d54-824d-f3757eafd7f8.jpg'),
(171, 23, 'Maybelline Master Chrome Metallic Highlighter', 'Maybelline', 'Highlighter super metallic dengan kilau intens untuk tampilan glam.', 'Rp 140000', NULL, 'https://m.media-amazon.com/images/I/61vBHXzf2GL.jpg'),
(172, 23, 'Wet n Wild MegaGlo Highlighting Powder', 'Wet n Wild', 'Formula buttery dengan hasil glow menyala tanpa patchy.', 'Rp 95000', NULL, 'https://licilasicdn.s3.amazonaws.com/public/product_images/26862/gallery/original/616493507.jpg'),
(173, 23, 'OFRA Highlighter – Rodeo Drive', 'OFRA', 'Glow super terang dengan pigmen lembut berkilau emas.', 'Rp 370000', NULL, 'https://neuebeauteco.com/wp-content/uploads/2020/03/glow-goals-crumble-feature-EAN-693102350021_2.png'),
(174, 23, 'Focallure Beam Highlighter', 'Focallure', 'Tekstur creamy–powder dengan efek beam maksimal.', 'Rp 45000', NULL, 'https://www.focallurearabia.com/cdn/shop/products/2-3c1f971d-7808-4959-8ed3-2613ee64d708.png'),
(175, 23, 'BLP Face Glow – Champagne', 'BLP Beauty', 'Glow intens tone champagne untuk semua kulit.', 'Rp 159000', NULL, 'https://www.beautyhaul.com/assets/uploads/products/thumbs/800x800/BLP_BEAUTY_Face_Glow_Sunnies1.png'),
(176, 24, 'Sephora Collection Golden Hour Highlighter', 'Sephora Collection', 'Highlighter lembut dengan glow natural seperti sunset.', 'Rp 210000', NULL, 'https://cdn1.skinsafeproducts.com/photo/08C41D15F53B06/large_1695398349.jpeg'),
(177, 24, 'E.L.F. Baked Highlighter', 'E.L.F.', 'Glow natural halus untuk no-makeup makeup look.', 'Rp 120000', NULL, 'https://images.gopuff.com/blob/gopuffcatalogstorageprod/catalog-images-container/resize/cf/version=1_0,format=auto,fit=scale-down,width=800,height=800/1e903800-31a2-43ba-9bc0-2ea380c49e24.png'),
(178, 24, 'PINKFLASH Lumi Glow Highlighter', 'Pinkflash', 'Glow tipis dengan efek brightening natural.', 'Rp 29000', NULL, 'https://classydrugs.com/storage/uploads/all/U4rnobEdRal9VRTMYUytPTKVuxfD7boVXddc6mMT.jpg'),
(179, 24, 'Wardah Instaperfect Spotlight Chromatic Highlighter', 'Wardah', 'Cahaya lembut yang menyatu dengan kulit.', 'Rp 115000', NULL, 'https://down-sg.img.susercontent.com/file/442e15ded07bd46e09c614e3a655629b'),
(180, 24, 'ESQA Illuminator Glow', 'ESQA', 'Highlighter sheer dengan soft glow elegan.', 'Rp 130000', NULL, 'https://s3-ap-southeast-1.amazonaws.com/img-sociolla/img/p/2/5/5/4/9/25549-large_default.jpg'),
(181, 25, 'Maybelline SuperStay Matte Ink', 'Maybelline', 'Lip matte tahan hingga 16 jam tanpa crack.', 'Rp 120000', NULL, 'https://i.pinimg.com/1200x/7f/6e/69/7f6e69b337c0eb8ac1ea68ade852d291.jpg'),
(182, 25, 'Wardah Colorfit Ultralight Matte Lipstick', 'Wardah', 'Formula ringan dengan matte halus.', 'Rp 55000', NULL, 'https://i.pinimg.com/1200x/3b/32/b1/3b32b19d73e0d3ee8bc5362ffc96f3e7.jpg'),
(183, 25, 'Rare Beauty Lip Soufflé Matte Cream', 'Rare Beauty', 'Tekstur airy matte lembut dan nyaman.', 'Rp 430000', NULL, 'https://i.pinimg.com/1200x/38/78/38/3878388791b9f79dbb238a361a255be2.jpg'),
(184, 25, 'Make Over Cliqueful Lipstick', 'Make Over', 'Matte lembut dengan warna intens.', 'Rp 112000', NULL, 'https://images.tokopedia.net/img/cache/700/VqbcmM/2022/12/26/acf2ff40-bab2-4dda-99ab-aab2e8b2171e.jpg'),
(185, 25, 'BLP Beauty Bullet Lipstick', 'BLP Beauty', 'Matte natural ringan dan mudah dibaur.', 'Rp 139000', NULL, 'https://down-id.img.susercontent.com/file/2d93388f59fef5267acb55d5518a9df0'),
(186, 26, 'Fenty Beauty Gloss Bomb Universal Lip Luminizer', 'Fenty Beauty', 'Lip gloss berkilau universal untuk semua warna kulit.', 'Rp 310000', 'Semua jenis kulit', 'https://media.gopicky.com/products/images/FentyBeauty-GlossBombUniversalLipLuminizerFentyGlow.png'),
(187, 26, 'NYX Professional Makeup Butter Gloss', 'NYX', 'Lip gloss creamy dengan hasil natural glossy.', 'Rp 110000', 'Semua jenis kulit', 'https://www.byrdie.com/thmb/l-bjnbohSEIYfzA4h5VcFfkAH3k=/450x0/filters:no_upscale():max_bytes(150000):strip_icc()/cdn.cliqueinc.com__cache__posts__260093__long-lasting-lip-gloss-260093-1528476744942-main.700x0c.jpg'),
(188, 26, 'Maybelline Lifter Gloss', 'Maybelline', 'Lip gloss lembut dengan efek basah.', 'Rp 135000', 'Semua jenis kulit', 'https://static.beautytocare.com/media/catalog/product/cache/global/image/1300x1300/85e4522595efc69f496374d01ef2bf13/m/a/maybelline-lifter-gloss-hyaluronic-acid-lip-gloss-006-reef-5-4ml.jpg'),
(189, 26, 'Revlon Super Lustrous Glass Shine Lip Gloss', 'Revlon', 'Lip gloss mengkilap untuk daily look.', 'Rp 150000', 'Semua jenis kulit', 'https://i.pinimg.com/736x/07/c0/5e/07c05ecfeb0d711b226d918087a52dea.jpg'),
(190, 26, 'Wardah Lip Gloss', 'Wardah', 'Lip gloss ringan & nyaman.', 'Rp 65000', 'Semua jenis kulit', 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/medium/1155/wardah_wardah-exclusive-matte-cream-lip-gloss---05-speachless_full02.jpg'),
(191, 27, 'Etude Fixing Tint', 'Etude', 'Liptint transferproof dengan warna natural dan tahan lama.', 'Rp 95000', NULL, 'https://tse2.mm.bing.net/th/id/OIP.nt9_Ud1toSDO3EUFPNOnowHaHa'),
(192, 27, 'Peripera Ink Velvet', 'Peripera', 'Tekstur velvet ringan dengan hasil blur yang smooth.', 'Rp 75000', NULL, 'https://static.wixstatic.com/media/253426_9735f48ae3b34173b7e1b2f7687f34e0~mv2.jpeg'),
(193, 27, 'Romand Juicy Lasting Tint', 'Romand', 'Tint glossy juicy dengan warna fresh dan tahan lama.', 'Rp 105000', NULL, 'https://romandvietnam.com/wp-content/uploads/2024/07/419303987_286992467716785_5908436361456651952_n.jpg'),
(194, 27, 'Emina Magic Potion Lip Tint', 'Emina', 'Liptint ringan dengan warna fresh dan mudah dibaur.', 'Rp 35000', NULL, 'https://down-id.img.susercontent.com/file/9504c15f2bb80a21da8bc240edf01ee1'),
(195, 27, 'Hanasui Tintdorable Lip Stain', 'Hanasui', 'Tint affordable dengan stain kuat dan finish natural.', 'Rp 19000', NULL, 'https://down-id.img.susercontent.com/file/sg-11134201-23010-u2sfufzthwlvb5'),
(196, 28, 'Vaseline Lip Therapy Rosy Lips', 'Vaseline', 'Lip balm melembapkan dengan hint warna natural.', 'Rp 28000', NULL, 'https://www.medoget.com/cdn/shop/files/Vaseline_Lip_Therapy_Rosy_Lips.png'),
(197, 28, 'Nivea Original Care Lip Balm', 'Nivea', 'Perawatan bibir intens hingga 12 jam.', 'Rp 25000', NULL, 'https://tse3.mm.bing.net/th/id/OIP.FId5mIP0KX3LmQBQtHMngwHaHa'),
(198, 28, 'Maybelline Baby Lips', 'Maybelline', 'Lip balm ringan dengan hasil lembut dan sedikit tint.', 'Rp 35000', NULL, 'https://i.pinimg.com/736x/b7/c5/6c/b7c56ce54f7790618c5e838328a5d035.jpg'),
(199, 28, 'Laneige Lip Glowy Balm', 'Laneige', 'Balm glossy yang melembapkan dan juicy.', 'Rp 165000', NULL, 'https://i.pinimg.com/736x/96/d3/72/96d3722a7b337c56fd597e581431b4cf.jpg'),
(200, 28, 'Hanasui Tint Balm', 'Hanasui', 'Lip balm dengan warna ringan dan pelembap tinggi.', 'Rp 15000', NULL, 'https://tse2.mm.bing.net/th/id/OIP.ou83GA8bJHoYb1A32mJmzwHaHa'),
(201, 29, 'Viseart Petite Pro 2 Palette', 'Viseart', 'Palet cool tone pigmented kualitas profesional.', 'Rp 650000', NULL, 'https://www.chicprofile.com/wp-content/uploads/2018/02/Viseart-Petite-PRO-Palette-2-2018-768x720.jpg'),
(202, 29, 'NYX Ultimate Cool Neutrals Palette', 'NYX', 'Pilihan warna cool untuk daily dan glam.', 'Rp 330000', NULL, 'https://tse1.mm.bing.net/th/id/OIP.IaxvvsMsiaY1LnO6gc93yQHaHa'),
(203, 29, 'ESQA Goddess Eyeshadow Palette', 'ESQA', 'Warna soft cool yang mudah dibaur.', 'Rp 185000', NULL, 'https://tse1.mm.bing.net/th/id/OIP.cNDjzAT712O1y0O91PlqTAHaHa'),
(204, 29, 'Luxcrime Eyeshadow Quad – Velvet Edition', 'Luxcrime', 'Quad shimmer & matte cool tone.', 'Rp 129000', NULL, 'https://tse3.mm.bing.net/th/id/OIP.gBJqHpz9MGcmWxwH2HnHTgHaIt'),
(205, 29, 'Somethinc The Marionette Eyeshadow Palette', 'Somethinc', 'Tone dingin wearable dan mudah dibaur.', 'Rp 149000', NULL, 'https://medias.watsons.co.id/publishing/WTCID-38086-front-thumbnail.jpg'),
(206, 30, 'Viseart Petite Pro 1 Palette', 'Viseart', 'Palet natural matte & shimmer pigmented.', 'Rp 650000', NULL, 'https://tse4.mm.bing.net/th/id/OIP.DD7gEs_dN0IFIkTf-bbBWQHaHa'),
(207, 30, 'Huda Beauty Nude Light Palette', 'Huda Beauty', 'Tone nude lembut untuk daily & glam.', 'Rp 620000', NULL, 'https://tse3.mm.bing.net/th/id/OIP.BuRjG-280mXPiM6Jqax2HgHaIa'),
(208, 30, 'Make Over Power Stay Eye Palette Hall Of Stars', 'Make Over', 'Warna nude natural untuk soft glam.', 'Rp 179000', NULL, 'https://medias.watsons.co.id/publishing/WTCID-36026-back-zoom.jpg'),
(209, 30, 'Implora Urban Eyeshadow Palette', 'Implora', 'Eyeshadow natural terjangkau dengan pigmentasi bagus.', 'Rp 35000', NULL, 'https://down-id.img.susercontent.com/file/sg-11134201-7reqp-m8lrnl7x6m8l3a'),
(210, 30, 'Somethinc The Nobles Pro Pocket Eyeshadow Palette', 'Somethinc', 'Palet natural cocok untuk semua skintone.', 'Rp 149000', NULL, 'https://www.beautyhaul.com/assets/uploads/products/thumbs/800x800/Makeup_The_Nobles_Pro_Pocket_Eyeshadow_Pallette_Vol_I.jpg'),
(211, 31, 'Maybelline Lash Sensational', 'Maybelline', 'Mascara memberi efek bulu mata bervolume & lentik sepanjang hari.', 'Rp 95000', NULL, 'https://i.pinimg.com/originals/0a/c2/45/0ac245a722134d95e6bedef3c9854a40.jpg'),
(212, 31, 'L\'Oréal Paris Voluminous Lash Paradise Mascara', 'L\'Oréal', 'Mascara volume-lash dan hasil dramatis tanpa clumps.', 'Rp 220000', NULL, 'https://tse4.mm.bing.net/th/id/OIP.Xlcrs_ar_KG9cr6dVZHAlAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3'),
(213, 31, 'Benefit Cosmetics They\'re Real! Mascara', 'Benefit Cosmetics', 'Mascara premium untuk efek bulu mata panjang & tebal.', 'Rp 420000', NULL, 'https://n.nordstrommedia.com/id/sr3/7c4e6c12-f44e-4dec-8458-1e99febf836a.jpeg?crop=pad&pad_color=FFF&format=jpeg&w=780&h=1196'),
(214, 31, 'Maybelline Hypercurl Volume Express Mascara', 'Maybelline', 'Mascara dengan efek lentik & volume, cocok sehari-hari.', 'Rp 110000', NULL, 'https://thebeautube.com/wp-content/uploads/2020/01/afdaf.jpg'),
(215, 31, 'NYX Professional Makeup Worth The Lashes Mascara', 'NYX', 'Mascara ringan dengan hasil bulu mata lentik alami.', 'Rp 160000', NULL, 'https://cdn.deloox.com/cdn/product/1239550/395845_500.jpg'),
(216, 32, 'Maybelline HyperEasy Brush Tip Liner', 'Maybelline', 'Eyeliner tipe brush, mudah digunakan pemula & hasil presisi.', 'Rp 95000', NULL, 'https://i.pinimg.com/736x/44/73/2f/44732f099ad754b27a051e2be713753b.jpg'),
(217, 32, 'Wardah EyeXpert Optimum Hi-Black Liner', 'Wardah', 'Eyeliner hitam pekat, tahan lama dan cocok untuk daily look.', 'Rp 70000', NULL, 'https://www.florentbeauty.com/wp-content/uploads/2018/09/Untitled-design-31.jpg'),
(218, 32, 'NYX Professional Makeup Epic Ink Liner', 'NYX', 'Liquid eyeliner dengan hasil intens dan tahan lama.', 'Rp 160000', NULL, 'https://media.littlewoods.com/i/littlewoods/MLJ99_SQ1_0000000004_BLACK_SLf?$pdp_300x400_x2$&fmt=jpg'),
(219, 32, 'Judydoll Ultra Fine Liquid Eyeliner', 'Judydoll', 'Eyeliner Korea, hasil lembut & cocok untuk look natural.', 'Rp 95000', NULL, 'https://www.beautyhaul.com/assets/uploads/products/thumbs/800x800/JDD-ELN-00004_(1).jpg'),
(220, 32, 'Catrice Liquid Liner Ultra Slim', 'Catrice', 'Eyeliner pen tip tipis, cocok untuk wing tip kecil dan halus.', 'Rp 90000', NULL, 'https://image-api.kremmania.hu/images/products/Om/wk/catrice-liquid-liner-waterproofs'),
(221, 33, 'Urban Decay All Nighter Setting Spray', 'Urban Decay', 'Setting spray legendaris yang membuat makeup tahan hingga 16 jam.', 'Rp 620000', NULL, 'https://tse2.mm.bing.net/th/id/OIP.5X9PrgALec5WpbzZSaoQhwHaHa?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3'),
(222, 33, 'NYX Matte Finish Setting Spray', 'NYX', 'Memberikan hasil matte dan menjaga makeup tetap on sepanjang hari.', 'Rp 190000', NULL, 'https://licilasicdn.s3.amazonaws.com/public/product_images/22340/gallery/original/696225680.jpg'),
(223, 33, 'Maybelline Fit Me Matte + Poreless Setting Spray', 'Maybelline', 'Membantu makeup tetap tahan lama sambil mengontrol minyak.', 'Rp 145000', NULL, 'https://api.watsons.com.my/medias/prdthumb-side-53965.jpg'),
(224, 33, 'Luxcrime Stay Last Setting Spray', 'Luxcrime', 'Lebih tahan lama dengan efek menyegarkan dan ringan.', 'Rp 99000', NULL, 'https://s3-ap-southeast-1.amazonaws.com/img-sociolla/img/p/3/2/9/4/4/32944-large_default.jpg'),
(225, 33, 'Somethinc Breathable Setting Spray', 'Somethinc', 'Mengunci makeup hingga 12 jam dengan rasa ringan di kulit.', 'Rp 115000', NULL, 'https://d1t5vruya68pwb.cloudfront.net/uploads/products/thumbs/800x800/0AFF235D-983C-4592-A8BF-3A92DE040421.png');

-- --------------------------------------------------------

--
-- Table structure for table `progress`
--

CREATE TABLE `progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `note` text DEFAULT NULL,
  `progress_date` date DEFAULT NULL,
  `skin_condition` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress`
--

INSERT INTO `progress` (`id`, `user_id`, `note`, `progress_date`, `skin_condition`) VALUES
(2, 1, 'kering ', '2025-12-09', 6),
(3, 5, 'jerawat di dagu', '2025-12-10', 7),
(7, 3, 'jerawat di dagu', '2025-12-13', 5),
(8, 3, 'berminyak', '2025-12-14', 6),
(9, 3, 'normal ', '2025-12-18', 8),
(10, 5, '', '2025-12-18', 7);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_answers`
--

CREATE TABLE `quiz_answers` (
  `id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer_text` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_answers`
--

INSERT INTO `quiz_answers` (`id`, `question_id`, `answer_text`) VALUES
(1, 1, 'Kering'),
(2, 1, 'Berminyak'),
(3, 1, 'Normal'),
(4, 1, 'Sensitif'),
(5, 2, 'Ya'),
(6, 2, 'Tidak'),
(7, 3, 'Ya'),
(8, 3, 'Tidak'),
(9, 4, 'Sering'),
(10, 4, 'Kadang'),
(11, 4, 'Jarang'),
(12, 5, 'Ya'),
(13, 5, 'Tidak'),
(14, 6, 'Sering'),
(15, 6, 'Kadang'),
(16, 6, 'Jarang'),
(17, 7, 'Cerah'),
(18, 7, 'Medium'),
(19, 7, 'Gelap'),
(20, 7, 'Olive'),
(21, 8, 'Natural'),
(22, 8, 'Bold'),
(23, 9, 'Matte'),
(24, 9, 'Glossy'),
(25, 9, 'Tint'),
(26, 9, 'None'),
(27, 10, 'Ya'),
(28, 10, 'Tidak'),
(29, 11, 'Sering'),
(30, 11, 'Kadang'),
(31, 11, 'Jarang'),
(32, 12, 'Ya'),
(33, 12, 'Tidak');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` int(11) NOT NULL,
  `quiz_type_id` int(11) NOT NULL,
  `question` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `quiz_type_id`, `question`) VALUES
(1, 1, 'Bagaimana kondisi kulitmu saat ini?'),
(2, 1, 'Apakah kulitmu mudah iritasi?'),
(3, 1, 'Apakah kulitmu mudah kusam?'),
(4, 1, 'Seberapa sering kulitmu mengelupas?'),
(5, 1, 'Apakah kulitmu cenderung berjerawat?'),
(6, 1, 'Seberapa sering kulitmu terasa berminyak?'),
(7, 2, 'Warna foundation favoritmu?'),
(8, 2, 'Lebih suka makeup natural atau bold?'),
(9, 2, 'Jenis lipstik favorit?'),
(10, 2, 'Suka eyeshadow warna terang?'),
(11, 2, 'Seberapa sering highlighter?'),
(12, 2, 'Suka makeup tahan lama?');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_results`
--

CREATE TABLE `quiz_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quiz_type_id` int(11) NOT NULL,
  `result_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_results`
--

INSERT INTO `quiz_results` (`id`, `user_id`, `quiz_type_id`, `result_text`, `created_at`) VALUES
(1, 1, 2, '[\"Olive\",\"Bold\",\"Tint\",\"Tidak\",\"Kadang\",\"Tidak\"]', '2025-12-07 17:43:14'),
(2, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-07 17:43:52'),
(3, 1, 1, '[\"Kering\",\"Ya\",\"Ya\",\"Kadang\",\"Tidak\",\"Jarang\"]', '2025-12-09 10:47:14'),
(4, 3, 1, '[\"Kering\",\"Ya\",\"Ya\",\"Sering\",\"Tidak\",\"Kadang\"]', '2025-12-10 16:06:23'),
(5, 5, 1, '[\"Berminyak\",\"Ya\",\"Ya\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-10 16:10:07'),
(6, 5, 1, '[\"Berminyak\",\"Ya\",\"Ya\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-10 16:11:24'),
(7, 5, 1, '[\"Berminyak\",\"Ya\",\"Ya\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-10 16:11:43'),
(8, 5, 2, '[\"Medium\",\"Natural\",\"Glossy\",\"Ya\",\"Jarang\",\"Ya\"]', '2025-12-10 16:12:34'),
(9, 5, 1, '[\"Berminyak\",\"Ya\",\"Ya\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-10 16:21:33'),
(10, 4, 1, '[\"Berminyak\",\"Tidak\",\"Tidak\",\"Kadang\",\"Tidak\",\"Sering\"]', '2025-12-10 16:33:50'),
(11, 1, 2, '[\"Cerah\",\"Natural\",\"Glossy\",\"Ya\",\"Sering\",\"Ya\"]', '2025-12-10 18:40:08'),
(12, 3, 1, '[\"Berminyak\",\"Ya\",\"Ya\",\"Jarang\",\"Tidak\",\"Sering\"]', '2025-12-11 08:25:02'),
(13, 4, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Ya\",\"Kadang\"]', '2025-12-11 08:34:07'),
(14, 3, 2, '[\"Medium\",\"Bold\",\"Glossy\",\"Tidak\",\"Sering\",\"Ya\"]', '2025-12-11 11:03:06'),
(15, 3, 1, '[\"Kering\",\"Ya\",\"Tidak\",\"Sering\",\"Tidak\",\"Sering\"]', '2025-12-11 15:26:54'),
(16, 3, 1, '[\"Kering\",\"Ya\",\"Ya\",\"Sering\",\"Ya\",\"Kadang\"]', '2025-12-11 15:32:56'),
(17, 4, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-11 16:39:30'),
(18, 1, 1, '[\"Kering\",\"Tidak\",\"Ya\",\"Sering\",\"Ya\",\"Jarang\"]', '2025-12-11 16:47:52'),
(19, 3, 1, '[\"Kering\",\"Ya\",\"Tidak\",\"Kadang\",\"Tidak\",\"Kadang\"]', '2025-12-11 18:46:54'),
(20, 1, 1, '[\"Kering\",\"Ya\",\"Ya\",\"Sering\",\"Ya\",\"Jarang\"]', '2025-12-12 01:29:17'),
(21, 1, 1, '[\"Kering\",\"Ya\",\"Ya\",\"Sering\",\"Tidak\",\"Sering\"]', '2025-12-12 01:32:37'),
(22, 1, 1, '[\"Kering\",\"Tidak\",\"Ya\",\"Sering\",\"Ya\",\"Jarang\"]', '2025-12-12 01:36:55'),
(23, 1, 1, '[\"Berminyak\",\"Ya\",\"Tidak\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-12 01:50:42'),
(24, 1, 1, '[\"Berminyak\",\"Tidak\",\"Tidak\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-12 01:51:28'),
(25, 1, 1, '[\"Berminyak\",\"Tidak\",\"Tidak\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-12 02:17:20'),
(26, 1, 1, '[\"Sensitif\",\"Ya\",\"Tidak\",\"Kadang\",\"Ya\",\"Jarang\"]', '2025-12-12 02:24:26'),
(27, 1, 1, '[\"Berminyak\",\"Ya\",\"Tidak\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-12 02:25:13'),
(28, 1, 1, '[\"Sensitif\",\"Ya\",\"Ya\",\"Kadang\",\"Ya\",\"Jarang\"]', '2025-12-12 02:26:48'),
(29, 1, 1, '[\"Berminyak\",\"Ya\",\"Tidak\",\"Jarang\",\"Ya\",\"Sering\"]', '2025-12-12 02:32:03'),
(30, 1, 1, '[\"Kering\",\"Tidak\",\"Ya\",\"Sering\",\"Tidak\",\"Jarang\"]', '2025-12-12 02:34:08'),
(31, 1, 1, '[\"Sensitif\",\"Ya\",\"Ya\",\"Kadang\",\"Ya\",\"Jarang\"]', '2025-12-12 02:55:49'),
(32, 1, 1, '[\"Sensitif\",\"Ya\",\"Ya\",\"Kadang\",\"Ya\",\"Jarang\"]', '2025-12-12 02:56:21'),
(33, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:05'),
(34, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:06'),
(35, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:07'),
(36, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:07'),
(37, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:07'),
(38, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:07'),
(39, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:08'),
(40, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:08'),
(41, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:08'),
(42, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:08'),
(43, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:08'),
(44, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:08'),
(45, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:10'),
(46, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:43'),
(47, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:44'),
(48, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:44'),
(49, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:44'),
(50, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:45'),
(51, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:45'),
(52, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:45'),
(53, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:45'),
(54, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:45'),
(55, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:45'),
(56, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:46'),
(57, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:46'),
(58, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:46'),
(59, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:46'),
(60, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:48'),
(61, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:12:55'),
(62, 1, 1, '[\"Normal\",\"Tidak\",\"Ya\",\"Jarang\",\"Tidak\",\"Jarang\"]', '2025-12-12 03:16:53'),
(63, 1, 1, '[\"Normal\",\"Ya\",\"Ya\",\"Kadang\",\"Ya\",\"Jarang\"]', '2025-12-12 03:25:53'),
(64, 1, 1, '[\"Normal\",\"Tidak\",\"Tidak\",\"Kadang\",\"Tidak\",\"Kadang\"]', '2025-12-12 03:41:24'),
(65, 1, 1, '[\"Berminyak\",\"Ya\",\"Ya\",\"Jarang\",\"Tidak\",\"Sering\"]', '2025-12-12 03:53:44'),
(66, 1, 1, '[\"Kering\",\"Tidak\",\"Tidak\",\"Kadang\",\"Tidak\",\"Kadang\"]', '2025-12-12 04:03:20'),
(67, 1, 2, '\"Bold\"', '2025-12-12 04:18:40'),
(68, 8, 1, '\"Oily Skin\"', '2025-12-12 07:22:09'),
(69, 8, 1, '\"Normal Skin\"', '2025-12-12 07:22:41'),
(70, 8, 2, '\"Bold\"', '2025-12-12 07:26:08'),
(71, 1, 1, '\"Sensitive Skin\"', '2025-12-12 08:05:42'),
(72, 1, 2, '\"Bold\"', '2025-12-12 08:06:18'),
(73, 3, 1, '\"Sensitive Skin\"', '2025-12-12 08:33:05'),
(74, 3, 1, '\"Sensitive Skin\"', '2025-12-12 08:34:02'),
(75, 3, 1, '\"Sensitive Skin\"', '2025-12-12 08:35:06'),
(76, 3, 1, '\"Sensitive Skin\"', '2025-12-12 08:36:09'),
(77, 1, 1, '\"Sensitive Skin\"', '2025-12-12 08:36:12'),
(78, 3, 1, '\"Sensitive Skin\"', '2025-12-12 08:58:11'),
(79, 1, 1, '\"Sensitive Skin\"', '2025-12-12 14:22:26'),
(80, 5, 1, '\"Sensitive Skin\"', '2025-12-17 12:00:33'),
(81, 5, 1, '\"Sensitive Skin\"', '2025-12-17 16:58:22'),
(82, 3, 1, '\"Sensitive Skin\"', '2025-12-17 17:50:13'),
(83, 5, 1, '\"Sensitive Skin\"', '2025-12-17 19:48:37'),
(84, 1, 1, '\"Sensitive Skin\"', '2025-12-17 21:13:10');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_types`
--

CREATE TABLE `quiz_types` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_types`
--

INSERT INTO `quiz_types` (`id`, `name`) VALUES
(1, 'skin'),
(2, 'makeup');

-- --------------------------------------------------------

--
-- Table structure for table `register_logs`
--

CREATE TABLE `register_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `register_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register_logs`
--

INSERT INTO `register_logs` (`id`, `user_id`, `register_time`) VALUES
(1, 1, '2025-12-06 09:17:14'),
(2, 2, '2025-12-10 10:39:08'),
(3, 3, '2025-12-10 12:07:32'),
(4, 4, '2025-12-10 12:24:57'),
(5, 5, '2025-12-10 13:22:46'),
(6, 6, '2025-12-10 15:05:30'),
(7, 7, '2025-12-10 15:07:36'),
(8, 8, '2025-12-12 07:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `routine_time` varchar(50) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `user_id`, `routine_time`, `note`, `created_at`) VALUES
(1, 1, '2025-12-1', '', '2025-12-08 15:13:44'),
(2, 1, '2025-12-12', '', '2025-12-08 15:14:19'),
(4, 1, '2026-01-15', 'peeling', '2025-12-08 15:26:42'),
(5, 1, '2025-12-01', 'peeling', '2025-12-09 15:47:26'),
(8, 5, '2025-12-11', 'peeling serum', '2025-12-11 10:58:28'),
(10, 5, '2025-12-17', 'peeling serum', '2025-12-17 13:45:44'),
(12, 3, '2025-12-09', 'peeling', '2025-12-17 17:51:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'nayyarashrr', '$2y$10$cUcxzKgmrG8BOny9CW9jTOIpOrVgBNDC0lHp6bMSJ/nJrWX8z8gBu', '2025-12-06 09:17:14'),
(2, 'elisa', '$2y$10$TIkNdL1awB23v4iktOYyduaV8yEjILjh5xEpADgU6lCED3a9b2Qrm', '2025-12-10 10:39:08'),
(3, 'erikalutfia', '$2y$10$DkwLD9A9m7WA2n.yNKp0a.VyUsDpbNj6Air5gdRLgt7pMjq0q8qKu', '2025-12-10 12:07:32'),
(4, 'puty', '$2y$10$sj7HCz.tJhJpiwh/BH1jRO.x8VUHRtNBZfELkZ.NMJB1UdGJROssm', '2025-12-10 12:24:57'),
(5, 'elisad', '$2y$10$oCCWcUYZN6s.8cVhOzA9/.yUp52W9a2CSogMSYNr15Iqq5a2NPK2a', '2025-12-10 13:22:46'),
(6, 'fattan', '$2y$10$RbUCSAP58wnhIMRyrefO0evEXRSUAXV84dQH0fsNnqDCkMf81DAx.', '2025-12-10 15:05:30'),
(7, 'gyuwkaku', '$2y$10$6oIhd32wSs8LhHS3XaV8He60nUeSaeVv0kyrglA6VYqxFLnoM01x2', '2025-12-10 15:07:36'),
(8, 'sabeenapnd', '$2y$10$YymgSUxOMAKKAm8AOAU5WuV3UBIVpAn8bO0jtK6GjUNJ0j/Zpsm3u', '2025-12-12 07:21:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `progress`
--
ALTER TABLE `progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_type_id` (`quiz_type_id`);

--
-- Indexes for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `quiz_type_id` (`quiz_type_id`);

--
-- Indexes for table `quiz_types`
--
ALTER TABLE `quiz_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register_logs`
--
ALTER TABLE `register_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;

--
-- AUTO_INCREMENT for table `progress`
--
ALTER TABLE `progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `quiz_results`
--
ALTER TABLE `quiz_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `quiz_types`
--
ALTER TABLE `quiz_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `register_logs`
--
ALTER TABLE `register_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `progress`
--
ALTER TABLE `progress`
  ADD CONSTRAINT `progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD CONSTRAINT `quiz_answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`quiz_type_id`) REFERENCES `quiz_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD CONSTRAINT `quiz_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_results_ibfk_2` FOREIGN KEY (`quiz_type_id`) REFERENCES `quiz_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `register_logs`
--
ALTER TABLE `register_logs`
  ADD CONSTRAINT `register_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
