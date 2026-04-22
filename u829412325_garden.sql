-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 25, 2026 at 04:19 AM
-- Server version: 11.8.6-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u829412325_wonderpacindia`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `pwd` varchar(200) NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `username`, `pwd`, `updated_at`, `created_at`) VALUES
(1, 'Admin', 'Rishabh@wonderpacindia.com', 'wonderpacindia#508', '895f332c53e4b6af0c7a3b5c6721a5e5', '2022-01-07 05:26:19', '2021-10-19 11:28:12');

-- --------------------------------------------------------

--
-- Table structure for table `all_purpose`
--

CREATE TABLE `all_purpose` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL COMMENT '1 = Gallery,\r\n2 = Clients,\r\n3 = certificates',
  `alt` varchar(255) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `thumbnail_alt` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `all_purpose`
--

INSERT INTO `all_purpose` (`id`, `image`, `category_id`, `alt`, `thumbnail`, `thumbnail_alt`, `link`, `status`, `created_at`) VALUES
(1, '17738298239025.jpg', 3, '1', '', '', '', 1, '2026-03-18 10:30:23'),
(2, '17738298302359.jpg', 3, '2', '', '', '', 1, '2026-03-18 10:30:30'),
(3, '17738298364582.jpg', 3, '3', '', '', '', 1, '2026-03-18 10:30:36'),
(4, '17743519356232.jpg', 3, '', '', '', '', 1, '2026-03-24 11:28:40'),
(5, '17743517564944.webp', 3, '', '', '', '', 1, '2026-03-24 11:29:16');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `sort_sr` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `sort_sr`, `image`, `category_id`, `alt`, `content`, `status`, `created_at`) VALUES
(2, 2, '17743302496165.webp', 0, 'Home Page banner', '', 1, '2026-03-24 04:13:03'),
(3, 1, '17743321736768.webp', 0, 'banner', '', 1, '2026-03-24 06:02:53');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `sr` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `tag_line` mediumtext DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `image` varchar(90) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `bc_alt` varchar(255) DEFAULT NULL,
  `bc_image` varchar(255) DEFAULT NULL,
  `meta_title` text DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_desc` mediumtext DEFAULT NULL,
  `head_codes` text DEFAULT NULL,
  `body_codes` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `common_status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `sr`, `name`, `slug`, `parent_id`, `tag_line`, `content`, `image`, `alt`, `bc_alt`, `bc_image`, `meta_title`, `meta_keyword`, `meta_desc`, `head_codes`, `body_codes`, `status`, `common_status`, `created_at`) VALUES
(1, 0, 'Labels', 'labels', 0, '', '', '17742569489922.webp', 'Labels', '', '17743425327584.webp', 'Labels', '', '', '', '', 1, 0, '2026-03-18 15:14:29'),
(2, 0, 'Holograms', 'holograms', 0, '', '<p><br></p>', '17742569763956.webp', 'Holograms', '', '17743425522420.webp', '', '', '', '', '', 1, 0, '2026-03-18 15:15:02'),
(3, 0, 'Flexibles', 'flexibles', 0, '', '', '17742570016117.webp', 'Flexibles', '', '17743425674533.webp', '', '', '', '', '', 1, 0, '2026-03-18 15:15:30'),
(4, 0, 'More Products', 'more-products', 0, '', '', '17742570861544.webp', 'More Products', '', '17743425885240.webp', '', '', '', '', '', 1, 0, '2026-03-18 15:16:01'),
(5, 0, '3 - Side Seal Pouches', '3-side-seal-pouches', 3, '', '', '17738274199565.webp', '3 - Side Seal Pouches', NULL, NULL, '3 - Side Seal Pouches', '', '', '', '', 1, 0, '2026-03-18 15:20:19'),
(6, 0, 'Food product', 'food-product', 1, '', '', '', '', NULL, NULL, 'Food product', 'Food product', 'Food product', '', '', 1, 0, '2026-03-18 10:25:01'),
(7, 0, 'Beverage', 'beverage', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Beverage', 'Beverage', 'Beverage', '', '', 1, 0, '2026-03-18 10:25:43'),
(8, 0, 'Cosmetic', 'cosmetic', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Cosmetic', 'Cosmetic', 'Cosmetic', '', '', 1, 0, '2026-03-18 10:26:17'),
(9, 0, 'Agriculture', 'agriculture', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Agriculture', 'Agriculture', 'Agriculture', '', '', 1, 0, '2026-03-18 10:26:48'),
(10, 0, 'Liquor', 'liquor', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Liquor', 'Liquor', 'Liquor', '', '', 1, 0, '2026-03-18 10:27:18'),
(11, 0, 'Nutrition and Supplements', 'nutrition-and-supplements', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Nutrition and Supplements', 'Nutrition and Supplements', 'Nutrition and Supplements', '', '', 1, 0, '2026-03-18 10:27:44'),
(12, 0, 'Consumer durable labels', 'consumer-durable-labels', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Consumer durable labels', 'Consumer durable labels', 'Consumer durable labels', '', '', 1, 0, '2026-03-18 10:28:15'),
(13, 0, 'Battery ', 'battery', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Battery ', 'Battery ', 'Battery ', '', '', 1, 0, '2026-03-18 10:28:45'),
(14, 0, 'Automotive', 'automotive', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Automotive', 'Automotive', 'Automotive', '', '', 1, 0, '2026-03-18 10:29:11'),
(15, 0, 'Airlines Boarding pass', 'airlines-boarding-pass', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Airlines Boarding pass', 'Airlines Boarding pass', 'Airlines Boarding pass', '', '', 1, 0, '2026-03-18 10:29:36'),
(16, 0, 'Luggage tag ', 'luggage-tag', 1, '', '<p><br></p>', '', '', NULL, NULL, 'Luggage tag ', 'Luggage tag ', 'Luggage tag ', '', '', 1, 0, '2026-03-18 10:30:02'),
(17, 0, 'Scratch Off ', 'scratch-off', 2, '', '', '', '', NULL, NULL, '', '', '', '', '', 1, 0, '2026-03-18 11:45:31'),
(18, 0, 'Silver', 'silver', 2, '', '<p><br></p>', '', '', NULL, NULL, '', '', '', '', '', 1, 0, '2026-03-18 11:45:54'),
(19, 0, 'Varibale ', 'varibale', 2, '', '<p><br></p>', '', '', NULL, NULL, 'Varibale ', 'Varibale ', 'Varibale ', '', '', 1, 0, '2026-03-18 11:46:23'),
(20, 0, '2D/3D', '2d3d', 2, '', '<p><br></p>', '', '', NULL, NULL, '2D/3D', '2D/3D', '2D/3D', '', '', 1, 0, '2026-03-18 11:47:35'),
(21, 0, 'Dot Matrix', 'dot-matrix', 2, '', '<p><br></p>', '', '', NULL, NULL, 'Dot Matrix', 'Dot Matrix', 'Dot Matrix', '', '', 1, 0, '2026-03-18 11:48:13'),
(22, 0, 'Tamper Evident', 'tamper-evident', 2, '', '<p><br></p>', '', '', NULL, NULL, 'Tamper Evident', 'Tamper Evident', 'Tamper Evident', '', '', 1, 0, '2026-03-18 11:48:38'),
(23, 0, 'Security Hologram', 'security-hologram', 2, '', '<p><br></p>', '', '', NULL, NULL, 'Security hologram', 'Security hologram', 'Security hologram', '', '', 1, 0, '2026-03-18 11:49:28'),
(24, 0, '3D pouches', '3d-pouches', 3, '', '', '', '', NULL, NULL, '3D pouches', '3D pouches', '3D pouches', '', '', 1, 0, '2026-03-18 11:53:57'),
(25, 0, 'Standee Pouches', 'standee-pouches', 3, '', '<p><br></p>', '', '', NULL, NULL, 'Standee Pouches', 'Standee Pouches', 'Standee Pouches', '', '', 1, 0, '2026-03-18 11:54:53'),
(26, 0, 'Zipper Pouches ', 'zipper-pouches', 3, '', '<p><br></p>', '', '', NULL, NULL, 'Zipper Pouches ', 'Zipper Pouches ', 'Zipper Pouches ', '', '', 1, 0, '2026-03-18 11:55:27'),
(27, 0, 'Digitally Printed Laminate Rolls', 'digitally-printed-laminate-rolls', 3, '', '<p><br></p>', '', '', NULL, NULL, 'Digitally Printed Laminate Rolls', 'Digitally Printed Laminate Rolls', 'Digitally Printed Laminate Rolls', '', '', 1, 0, '2026-03-18 11:56:12'),
(28, 0, 'Shrink Sleevs', 'shrink-sleevs', 3, '', '<p><br></p>', '', '', NULL, NULL, 'Shrink Sleevs', 'Shrink Sleevs', 'Shrink Sleevs', '', '', 1, 0, '2026-03-18 11:56:54'),
(29, 0, 'Thermal Paper Roll (Pos Roll)', 'thermal-paper-roll-pos-roll', 4, '', '', '', '', NULL, NULL, 'Thermal Paper Roll (Pos Roll)', 'Thermal Paper Roll (Pos Roll)', 'Thermal Paper Roll (Pos Roll)', '', '', 1, 0, '2026-03-19 05:04:53'),
(30, 0, 'Wax Ribbons', 'wax-ribbons', 4, '', '<p><br></p>', '', '', NULL, NULL, 'Wax Ribbons', 'Wax Ribbons', 'Wax Ribbons', '', '', 1, 0, '2026-03-19 05:06:30'),
(31, 0, 'Pure Resin Ribbon', 'pure-resin-ribbon', 4, '', '<p><br></p>', '', '', NULL, NULL, 'Pure Resin Ribbon', 'Pure Resin Ribbon', 'Pure Resin Ribbon', '', '', 1, 0, '2026-03-19 05:07:18'),
(32, 0, 'Wax Resin Ribbon', 'wax-resin-ribbon', 4, '', '<p><br></p>', '', '', NULL, NULL, 'Wax Resin Ribbon', 'Wax Resin Ribbon', 'Wax Resin Ribbon', '', '', 1, 0, '2026-03-19 05:08:26'),
(33, 0, 'Multilayer Labels', 'multilayer-labels', 4, '', '<p><br></p>', '', '', NULL, NULL, 'Multilayer Labels', 'Multilayer Labels', 'Multilayer Labels', '', '', 1, 0, '2026-03-19 05:09:23'),
(34, 0, 'Resealable Labels', 'resealable-labels', 4, '', '<p><br></p>', '', '', NULL, NULL, 'Resealable Labels', 'Resealable Labels', 'Resealable Labels', '', '', 1, 0, '2026-03-19 05:10:29'),
(35, 0, 'Void Security Labels', 'void-security-labels', 4, '', '<p><br></p>', '', '', NULL, NULL, 'Void Security Labels', 'Void Security Labels', 'Void Security Labels', '', '', 1, 0, '2026-03-19 05:11:18'),
(36, 0, 'Blank Labels (Direct Thermal, Chromo)', 'blank-labels-direct-thermal-chromo', 4, '', '<p><br></p>', '', '', NULL, NULL, 'Blank Labels (Direct Thermal, Chromo)', 'Blank Labels (Direct Thermal, Chromo)', 'Blank Labels (Direct Thermal, Chromo)', '', '', 1, 0, '2026-03-19 05:12:02');

-- --------------------------------------------------------

--
-- Table structure for table `category_catalog`
--

CREATE TABLE `category_catalog` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `mobiles` varchar(255) DEFAULT NULL,
  `emails` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `iframe_link` varchar(255) DEFAULT NULL,
  `map_link` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `logo_alt` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `favicon_alt` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `pinterest` varchar(255) DEFAULT NULL,
  `to_mail` varchar(255) DEFAULT NULL,
  `cc_mail` varchar(255) DEFAULT NULL,
  `bcc_mail` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meta_tags`
--

CREATE TABLE `meta_tags` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_desc` text DEFAULT NULL,
  `head_codes` text DEFAULT NULL,
  `body_codes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meta_tags`
--

INSERT INTO `meta_tags` (`id`, `name`, `slug`, `meta_title`, `meta_keyword`, `meta_desc`, `head_codes`, `body_codes`, `created_at`) VALUES
(1, 'Blog', 'blog', 'Blog - Wonderpac India', '', '', '', '', '2024-09-09 16:28:25'),
(2, 'Contact Us', 'contact-us', 'Contact Us - Wonderpac India', '', '', '', '', '2024-09-09 16:35:57'),
(3, 'About Us', 'about-us', 'About Us - Wonderpac India', '', '', '', '', '2024-09-09 16:37:33'),
(4, 'Home', '/', 'Wonderpac India', 'Wonderpac India', 'Wonderpac India', '', '', '2024-09-09 16:41:41'),
(5, 'Products', 'products', 'Products - Wonderpac India', '', '', '', '', '2024-09-09 17:23:51'),
(6, 'Pages', 'pages', 'Pages - Wonderpac India', '', '', '', '', '2024-09-09 17:45:44'),
(7, 'Thankyou', 'thankyou', 'Thankyou - Wonderpac India', '', '', '', '', '2024-09-12 12:28:14'),
(10, 'Certificates', 'certificates', 'Certificates - Wonderpac India', '', '', '', '', '2025-01-04 17:16:21'),
(16, 'Infrastructure', 'infrastructure', 'Infrastructure - Wonderpac India', '', '', '', '', '2025-11-19 11:00:38');

-- --------------------------------------------------------

--
-- Table structure for table `page`
--

CREATE TABLE `page` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `tag_line` varchar(255) DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `image` varchar(90) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `bc_img` varchar(255) DEFAULT NULL,
  `bc_alt` varchar(255) DEFAULT NULL,
  `meta_title` text DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_desc` mediumtext DEFAULT NULL,
  `head_codes` text DEFAULT NULL,
  `body_codes` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `author` varchar(90) DEFAULT NULL,
  `tag_line` text DEFAULT NULL,
  `cat_ids` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `bc_img` varchar(255) DEFAULT NULL,
  `bc_alt` varchar(255) DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `date` varchar(90) DEFAULT NULL,
  `time` varchar(90) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_desc` text DEFAULT NULL,
  `head_codes` text DEFAULT NULL,
  `body_codes` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post_categories`
--

CREATE TABLE `post_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `tag_line` varchar(255) DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `image` varchar(90) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `meta_title` text DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_desc` mediumtext DEFAULT NULL,
  `head_codes` text DEFAULT NULL,
  `body_codes` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `packing` varchar(90) DEFAULT NULL,
  `type` varchar(90) DEFAULT NULL,
  `tag_line` text DEFAULT NULL,
  `cat_ids` varchar(255) DEFAULT NULL,
  `display_img` varchar(255) DEFAULT NULL,
  `display_img_alt` varchar(255) DEFAULT NULL,
  `back_img` varchar(255) DEFAULT NULL,
  `back_img_alt` varchar(255) DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `regular_price` varchar(90) DEFAULT NULL,
  `sale_price` varchar(90) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `stock_status` int(11) DEFAULT NULL COMMENT '1 status is in stock |\r\n0 status is out of stock',
  `seriesnum` int(11) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_desc` text DEFAULT NULL,
  `head_codes` text DEFAULT NULL,
  `body_codes` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `featured_status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `packing`, `type`, `tag_line`, `cat_ids`, `display_img`, `display_img_alt`, `back_img`, `back_img_alt`, `content`, `regular_price`, `sale_price`, `qty`, `stock_status`, `seriesnum`, `meta_title`, `meta_keyword`, `meta_desc`, `head_codes`, `body_codes`, `status`, `featured_status`, `created_at`) VALUES
(1, '3 Side Seal Pouches', '3-side-seal-pouches', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:1:\"5\";}', '17738274954071.webp', '3 Side Seal Pouches', '', '', '', '', '', 0, 0, 0, '', '', '', '', '', 1, NULL, '2026-03-18 15:21:35'),
(2, 'Agro Pesticide Labels', 'agro-pesticide-labels', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"9\";}', '17738300618685.webp', '', '', '', '', '', '', 0, 0, 0, 'Agro Pesticide Labels', 'Agro Pesticide Labels', 'Agro Pesticide Labels', '', '', 1, NULL, '2026-03-18 10:34:21'),
(3, 'Tarimsal Ilac Etiketleri', 'tarimsal-ilac-etiketleri', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"9\";}', '17738301576968.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Tarimsal Ilac Etiketleri', 'Tarimsal Ilac Etiketleri', 'Tarimsal Ilac Etiketleri', '', '', 1, NULL, '2026-03-18 10:35:57'),
(4, 'Mahan Air', 'mahan-air', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"15\";}', '17738303118643.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Mahan Air', 'Mahan Air', 'Mahan Air', '', '', 1, NULL, '2026-03-18 10:38:31'),
(5, 'Mahan Air', 'mahan-air1', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"15\";}', '17738303652818.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Mahan Air', 'Mahan Air', 'Mahan Air', '', '', 1, NULL, '2026-03-18 10:39:25'),
(6, 'WP13073', 'wp13073', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"14\";}', '17738304558038.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'WP13073', 'WP13073', 'WP13073', '', '', 1, NULL, '2026-03-18 10:40:55'),
(7, 'Battery Label Printing', 'battery-label-printing', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"13\";}', '17738305486753.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Battery Label Printing', 'Battery Label Printing', 'Battery Label Printing', '', '', 1, NULL, '2026-03-18 10:42:28'),
(8, 'Battery Label Printing', 'battery-label-printing1', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"13\";}', '17738306164420.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Battery Label Printing', 'Battery Label Printing', 'Battery Label Printing', '', '', 1, NULL, '2026-03-18 10:43:36'),
(9, 'Beverage Label King Cane', 'beverage-label-king-cane', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"7\";}', '17738306887362.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Beverage Label King Cane', 'Beverage Label King Cane', 'Beverage Label King Cane', '', '', 1, NULL, '2026-03-18 10:44:48'),
(10, 'Beverage Labels Carousel', 'beverage-labels-carousel', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"7\";}', '17738307543461.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Beverage Labels Carousel', 'Beverage Labels Carousel', 'Beverage Labels Carousel', '', '', 1, NULL, '2026-03-18 10:45:54'),
(11, 'Consumer Goods Labels', 'consumer-goods-labels', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"12\";}', '17738308271584.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Consumer Goods Labels', 'Consumer Goods Labels', 'Consumer Goods Labels', '', '', 1, NULL, '2026-03-18 10:47:07'),
(12, 'Blog Hero Image Durable Labels TC', 'blog-hero-image-durable-labels-tc', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"12\";}', '17738308859452.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Blog Hero Image Durable Labels TC', 'Blog Hero Image Durable Labels TC', 'Blog Hero Image Durable Labels TC', '', '', 1, NULL, '2026-03-18 10:48:05'),
(13, 'Vanga Lama Shea Supreme', 'vanga-lama-shea-supreme', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"8\";}', '17738310073858.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Vanga Lama Shea Supreme', 'Vanga Lama Shea Supreme', 'Vanga Lama Shea Supreme', '', '', 1, NULL, '2026-03-18 10:50:07'),
(14, 'Cosmetics labels blog featured', 'cosmetics-labels-blog-featured', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"8\";}', '17738311217617.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Cosmetics labels blog featured', 'Cosmetics labels blog featured', 'Cosmetics labels blog featured', '', '', 1, NULL, '2026-03-18 10:52:01'),
(15, 'Lavender Blossom Collection', 'lavender-blossom-collection', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"8\";}', '17738311856466.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Lavender Blossom Collection', 'Lavender Blossom Collection', 'Lavender Blossom Collection', '', '', 1, NULL, '2026-03-18 10:53:05'),
(16, 'Food Product Labels', 'food-product-labels', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"6\";}', '17738312688344.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Food Product Labels', 'Food Product Labels', 'Food Product Labels', '', '', 1, NULL, '2026-03-18 10:54:28'),
(17, 'Products Labels', 'products-labels', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"6\";}', '17738313061547.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Products Labels', 'Products Labels', 'Products Labels', '', '', 1, NULL, '2026-03-18 10:55:06'),
(18, 'Kesar Shrink', 'kesar-shrink', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:1:\"6\";}', '17738313503597.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Kesar Shrink', 'Kesar Shrink', 'Kesar Shrink', '', '', 1, NULL, '2026-03-18 10:55:50'),
(19, 'Bottle Labels', 'bottle-labels', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"10\";}', '17738314816494.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Bottle Labels', 'Bottle Labels', 'Bottle Labels', '', '', 1, NULL, '2026-03-18 10:58:01'),
(20, 'Understanding Liquor Labeling Requirements', 'understanding-liquor-labeling-requirements', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"10\";}', '17738315507861.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Understanding Liquor Labeling Requirements', 'Understanding Liquor Labeling Requirements', 'Understanding Liquor Labeling Requirements', '', '', 1, NULL, '2026-03-18 10:59:10'),
(21, 'Vintage Liquor Label Packaging', 'vintage-liquor-label-packaging', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"10\";}', '17738316066709.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Vintage Liquor Label Packaging', 'Vintage Liquor Label Packaging', 'Vintage Liquor Label Packaging', '', '', 1, NULL, '2026-03-18 11:00:06'),
(22, 'Personalized Bag Or Luggage Tags', 'personalized-bag-or-luggage-tags', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"16\";}', '17738317489088.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Personalized Bag Or Luggage Tags', 'Personalized Bag Or Luggage Tags', 'Personalized Bag Or Luggage Tags', '', '', 1, NULL, '2026-03-18 11:02:28'),
(23, 'Storite Luggage Bag Travel Id Label Tags Multicolour', 'storite-luggage-bag-travel-id-label-tags-multicolour', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"16\";}', '17738318266016.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Storite Luggage Bag Travel Id Label Tags Multicolour', 'Storite Luggage Bag Travel Id Label Tags Multicolour', 'Storite Luggage Bag Travel Id Label Tags Multicolour', '', '', 1, NULL, '2026-03-18 11:03:46'),
(24, 'Whey Protein', 'whey-protein', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"11\";}', '17738319326361.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Whey Protein', 'Whey Protein', 'Whey Protein', '', '', 1, NULL, '2026-03-18 11:05:32'),
(25, 'L-carnitine', 'l-carnitine', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"11\";}', '17738319977179.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'L-carnitine', 'L-carnitine', 'L-carnitine', '', '', 1, NULL, '2026-03-18 11:06:37'),
(26, 'Performance Protein', 'performance-protein', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"11\";}', '17738320906574.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Performance Protein', 'Performance Protein', 'Performance Protein', '', '', 1, NULL, '2026-03-18 11:08:10'),
(27, 'Splash Gainer Choco 1kg', 'splash-gainer-choco-1kg', '', '', '', 'a:2:{i:0;s:1:\"1\";i:1;s:2:\"11\";}', '17738321495210.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Splash Gainer Choco 1kg', 'Splash Gainer Choco 1kg', 'Splash Gainer Choco 1kg', '', '', 1, NULL, '2026-03-18 11:09:09'),
(28, '2D/3D', '2d3d', '', '', '', 'a:2:{i:0;s:1:\"2\";i:1;s:2:\"20\";}', '17738940877630.webp', '', '', '', '', '', '', 0, 0, 0, '2D/3D', '2D/3D', '2D/3D', '', '', 1, NULL, '2026-03-19 04:21:27'),
(29, 'Dot Matrix Hologram Lable', 'dot-matrix-hologram-lable', '', '', '', 'a:2:{i:0;s:1:\"2\";i:1;s:2:\"21\";}', '17738942245970.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Dot Matrix Hologram Lable', 'Dot Matrix Hologram Lable', 'Dot Matrix Hologram Lable', '', '', 1, NULL, '2026-03-19 04:23:44'),
(30, 'Custom Hologram Scratch Sticker', 'custom-hologram-scratch-sticker', '', '', '', 'a:2:{i:0;s:1:\"2\";i:1;s:2:\"17\";}', '17738944604140.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Custom Hologram Scratch Sticker', 'Custom Hologram Scratch Sticker', 'Custom Hologram Scratch Sticker', '', '', 1, NULL, '2026-03-19 04:27:40'),
(31, 'Square Scratch Off Labels', 'square-scratch-off-labels', '', '', '', 'a:2:{i:0;s:1:\"2\";i:1;s:2:\"17\";}', '17738945616579.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Square Scratch Off Labels', 'Square Scratch Off Labels', 'Square Scratch Off Labels', '', '', 1, NULL, '2026-03-19 04:29:21'),
(32, 'Unnamed', 'unnamed', '', '', '', 'a:2:{i:0;s:1:\"2\";i:1;s:2:\"23\";}', '17738947033782.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Unnamed', 'Unnamed', 'Unnamed', '', '', 1, NULL, '2026-03-19 04:31:43'),
(33, 'Silver Hologram', 'silver-hologram', '', '', '', 'a:2:{i:0;s:1:\"2\";i:1;s:2:\"18\";}', '17738947911809.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Silver Hologram', 'Silver Hologram', 'Silver Hologram', '', '', 1, NULL, '2026-03-19 04:33:11'),
(34, 'Temper Evident', 'temper-evident', '', '', '', 'a:2:{i:0;s:1:\"2\";i:1;s:2:\"22\";}', '17738949033672.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Temper Evident', 'Temper Evident', 'Temper Evident', '', '', 1, NULL, '2026-03-19 04:35:03'),
(35, 'Traditional Security Feature', 'traditional-security-feature', '', '', '', 'a:2:{i:0;s:1:\"2\";i:1;s:2:\"19\";}', '17738950519832.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Traditional Security Feature', 'Traditional Security Feature', 'Traditional Security Feature', '', '', 1, NULL, '2026-03-19 04:37:31'),
(36, '3D Pouches ', '3d-pouches', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"24\";}', '17738952187305.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, '3D Pouches ', '3D Pouches ', '3D Pouches ', '', '', 1, NULL, '2026-03-19 04:40:18'),
(37, 'Water Bottle Shrink Label', 'water-bottle-shrink-label', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"28\";}', '17738953344859.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Water Bottle Shrink Label', 'Water Bottle Shrink Label', 'Water Bottle Shrink Label', '', '', 1, NULL, '2026-03-19 04:42:14'),
(38, 'Water Bottle Shrink Label', 'water-bottle-shrink-label-1', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"28\";}', '17738953872467.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Water Bottle Shrink Label', 'Water Bottle Shrink Label', 'Water Bottle Shrink Label', '', '', 1, NULL, '2026-03-19 04:43:07'),
(39, 'Zipper Pouches -1', 'zipper-pouches-1', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738958784024.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -1', 'Zipper Pouches -1', 'Zipper Pouches -1', '', '', 1, NULL, '2026-03-19 04:51:18'),
(40, 'Zipper Pouches -2', 'zipper-pouches-2', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738959522481.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -2', 'Zipper Pouches -2', 'Zipper Pouches -2', '', '', 1, NULL, '2026-03-19 04:52:32'),
(41, 'Zipper Pouches -3', 'zipper-pouches-3', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738960393982.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -3', 'Zipper Pouches -3', 'Zipper Pouches -3', '', '', 1, NULL, '2026-03-19 04:53:59'),
(42, 'Zipper Pouches -4', 'zipper-pouches-4', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738961259260.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -4', 'Zipper Pouches -4', 'Zipper Pouches -4', '', '', 1, NULL, '2026-03-19 04:55:25'),
(43, 'Zipper Pouches -5', 'zipper-pouches-5', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738961684431.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -5', 'Zipper Pouches -5', 'Zipper Pouches -5', '', '', 1, NULL, '2026-03-19 04:56:08'),
(44, 'Zipper Pouches -6', 'zipper-pouches-6', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738962215840.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -6', 'Zipper Pouches -6', 'Zipper Pouches -6', '', '', 1, NULL, '2026-03-19 04:57:01'),
(45, 'Zipper Pouches -7', 'zipper-pouches-7', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738962736416.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -7', 'Zipper Pouches -7', 'Zipper Pouches -7', '', '', 1, NULL, '2026-03-19 04:57:53'),
(46, 'Zipper Pouches -8', 'zipper-pouches-8', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738963764155.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -8', 'Zipper Pouches -8', 'Zipper Pouches -8', '', '', 1, NULL, '2026-03-19 04:59:36'),
(47, 'Zipper Pouches -9', 'zipper-pouches-9', '', '', '', 'a:2:{i:0;s:1:\"3\";i:1;s:2:\"26\";}', '17738964279364.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Zipper Pouches -9', 'Zipper Pouches -9', 'Zipper Pouches -9', '', '', 1, NULL, '2026-03-19 05:00:27'),
(48, 'Printed Rolls', 'printed-rolls', '', '', '', 'a:1:{i:0;s:1:\"3\";}', '17738965567175.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Printed Rolls', 'Printed Rolls', 'Printed Rolls', '', '', 1, NULL, '2026-03-19 05:02:36'),
(49, 'Shrink Sleeves', 'shrink-sleeves', '', '', '', 'a:1:{i:0;s:1:\"3\";}', '17738965925529.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Shrink Sleeves', 'Shrink Sleeves', 'Shrink Sleeves', '', '', 1, NULL, '2026-03-19 05:03:12'),
(50, 'Direct Thermal Labels', 'direct-thermal-labels', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"29\";}', '17738973971889.webp', '', '', '', '', '', '', 0, 0, 0, 'Direct Thermal Labels', 'Direct Thermal Labels', 'Direct Thermal Labels', '', '', 1, NULL, '2026-03-19 05:16:37'),
(51, 'Thermal Paper', 'thermal-paper', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"29\";}', '17738975232175.webp', '', '', '', '', '', '', 0, 0, 0, 'Thermal Paper', 'Thermal Paper', 'Thermal Paper', '', '', 1, NULL, '2026-03-19 05:18:43'),
(52, 'Wax Resin Ribbon-1', 'wax-resin-ribbon-1', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"32\";}', '17738976141705.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Wax Resin Ribbon-1', 'Wax Resin Ribbon-1', 'Wax Resin Ribbon-1', '', '', 1, NULL, '2026-03-19 05:20:14'),
(53, 'Wax Resin Ribbon-2', 'wax-resin-ribbon-2', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"32\";}', '17738977148244.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Wax Resin Ribbon-2', 'Wax Resin Ribbon-2', 'Wax Resin Ribbon-2', '', '', 1, NULL, '2026-03-19 05:21:54'),
(54, 'Wax Resin Ribbon-3', 'wax-resin-ribbon-3', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"32\";}', '17738977651438.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Wax Resin Ribbon-3', 'Wax Resin Ribbon-3', 'Wax Resin Ribbon-3', '', '', 1, NULL, '2026-03-19 05:22:45'),
(55, 'Blank Labels Direct & Thermal', 'blank-labels-direct-thermal', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"36\";}', '17738980618598.webp', '', '', '', '', '', '', 0, 0, 0, 'Blank Labels Direct & Thermal', 'Blank Labels Direct & Thermal', 'Blank Labels Direct & Thermal', '', '', 1, NULL, '2026-03-19 05:27:41'),
(56, 'Multilayer Litograf Scaled 2', 'multilayer-litograf-scaled-2', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"33\";}', '17738981607380.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Multilayer Litograf Scaled 2', 'Multilayer Litograf Scaled 2', 'Multilayer Litograf Scaled 2', '', '', 1, NULL, '2026-03-19 05:29:20'),
(57, 'Multilayer Label', 'multilayer-label', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"33\";}', '17738982426333.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Multilayer Label', 'Multilayer Label', 'Multilayer Label', '', '', 1, NULL, '2026-03-19 05:30:42'),
(58, 'Pure Resin Ribbon', 'pure-resin-ribbon', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"31\";}', '17738983081751.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Pure Resin Ribbon', 'Pure Resin Ribbon', 'Pure Resin Ribbon', '', '', 1, NULL, '2026-03-19 05:31:48'),
(59, 'Thermal Paper Roll', 'thermal-paper-roll', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"29\";}', '17738983715874.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Thermal Paper Roll', 'Thermal Paper Roll', 'Thermal Paper Roll', '', '', 1, NULL, '2026-03-19 05:32:51'),
(60, 'Void Security Labels', 'void-security-labels', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"35\";}', '17738984344248.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Void Security Labels', 'Void Security Labels', 'Void Security Labels', '', '', 1, NULL, '2026-03-19 05:33:54'),
(61, 'Wax Ribbon', 'wax-ribbon', '', '', '', 'a:2:{i:0;s:1:\"4\";i:1;s:2:\"30\";}', '17738984935192.webp', '', '', '', '<p><br></p>', '', '', 0, 0, 0, 'Wax Ribbon', 'Wax Ribbon', 'Wax Ribbon', '', '', 1, NULL, '2026-03-19 05:34:53');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `p_id` int(11) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `mobiles` varchar(255) DEFAULT NULL,
  `emails` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `office_time` varchar(255) DEFAULT NULL,
  `footer_tag_line` varchar(255) DEFAULT NULL,
  `iframe_link` text DEFAULT NULL,
  `map_link` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `logo_alt` varchar(255) DEFAULT NULL,
  `logo2` varchar(255) DEFAULT NULL,
  `logo2_alt` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `favicon_alt` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `pinterest` varchar(255) DEFAULT NULL,
  `to_mail` varchar(255) DEFAULT NULL,
  `fromname` varchar(255) DEFAULT NULL,
  `cc_mail` varchar(255) DEFAULT NULL,
  `bcc_mail` varchar(255) DEFAULT NULL,
  `head_codes` text DEFAULT NULL,
  `body_codes` text DEFAULT NULL,
  `copyright` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `mobiles`, `emails`, `address`, `office_time`, `footer_tag_line`, `iframe_link`, `map_link`, `logo`, `logo_alt`, `logo2`, `logo2_alt`, `favicon`, `favicon_alt`, `facebook`, `instagram`, `twitter`, `youtube`, `linkedin`, `pinterest`, `to_mail`, `fromname`, `cc_mail`, `bcc_mail`, `head_codes`, `body_codes`, `copyright`, `created_at`) VALUES
(1, 's:30:\"+91-9910309508,+91-9996509508 \";', 's:53:\"Rishabh@wonderpacindia.com,Shitika@wonderpacindia.com\";', 'Wonder PAC,234, phase Iv hsiidc Kundli district Sonipat haryana-131028', 'Mon - Sat 9.00AM - 6.00PM Sun Closed', 'Wonderpac India is an ISO 9001:2015 certified leading provider of high quality printing solutions with 26yrs of experience serving hundreds of brands', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3493.648670639964!2d77.12582457615039!3d28.879066272841357!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390dabc438faea53%3A0x49437d6a7e10d86b!2sWonderpac!5e0!3m2!1sen!2sin!4v1773644919713!5m2!1sen!2sin', 'https://maps.app.goo.gl/TSmQfyyLJa2NLirX8', '17736480006015.png', 'Wonderpac india', '17743340165781.png', 'Wonderpac india logo', '17736480003346.png', 'Wonderpac india favicon', 'https://www.facebook.com/', 'https://www.instagram.com/', 'https://twitter.com', 'https://youtube.com', 'https://linkedin.com', '', 'Rishabh@wonderpacindia.com', 'Wonderpacindia', 's:26:\"Shitika@wonderpacindia.com\";', 's:59:\"enquire.intellistall@gmail.com,arjun.intellistall@gmail.com\";', '', '', 'Wonderpac india All Rights Reserved | Developed By: <a href=\"https://www.intellistall.com/\" class=\"text-white\" target=\"blank\">Intellistall Pvt. Ltd.</a>', '2024-09-09 11:57:13');

-- --------------------------------------------------------

--
-- Table structure for table `testimonial`
--

CREATE TABLE `testimonial` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `designation` varchar(90) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonial`
--

INSERT INTO `testimonial` (`id`, `name`, `designation`, `rating`, `image`, `category_id`, `alt`, `content`, `status`, `created_at`) VALUES
(1, 'Amit Sharma', 'Exceptional quality every time.', 5, '', NULL, '', 'I just sent my logo and Wonderpac handled the rest. Our juice labels are excellent and\r\ncolorful. Best decision for our brand.', 1, '2026-03-18 11:19:31'),
(2, 'Surbhi Goel', 'Reliable and incredibly fast.', 5, '', NULL, '', 'We ordered 50,000 bottle stickers and they came before the expected time. The adhesive\r\nis strong and the finish is premium. Truly impressed.', 1, '2026-03-18 11:20:07'),
(3, 'Rajesh Khanna', 'They are true industry experts.', 5, '', NULL, '', 'Been working with them for 3 years Simple tags to security holograms, they never skip a\r\ndetail. They really know their printing.', 1, '2026-03-18 11:20:37'),
(4, 'Vikram Mehra', 'Premium look, fair pricing.', 5, '', NULL, '', 'I was concerned about luxury label prices, but they offered us much without\r\ncompromising. Our packaging looks high-end now.', 1, '2026-03-18 11:21:05'),
(5, 'Pooja Iyer', 'Smoothest process in India.', 5, '', NULL, '', 'The \'design to delivery\' flow is so easy. I didn\'t have to chase them once. In case you are interested in peace of mind with your labels, go with Wonderpac.', 1, '2026-03-18 11:26:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `all_purpose`
--
ALTER TABLE `all_purpose`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_catalog`
--
ALTER TABLE `category_catalog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meta_tags`
--
ALTER TABLE `meta_tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page`
--
ALTER TABLE `page`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post_categories`
--
ALTER TABLE `post_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `all_purpose`
--
ALTER TABLE `all_purpose`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `category_catalog`
--
ALTER TABLE `category_catalog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meta_tags`
--
ALTER TABLE `meta_tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `page`
--
ALTER TABLE `page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post_categories`
--
ALTER TABLE `post_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
