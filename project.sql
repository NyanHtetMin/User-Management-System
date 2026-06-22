-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2026 at 07:27 AM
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
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `value`) VALUES
(1, 'User', 1),
(2, 'Manager', 2),
(3, 'Admin', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 1,
  `photo` varchar(255) DEFAULT NULL,
  `suspended` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `password`, `role_id`, `photo`, `suspended`, `created_at`, `updated_at`) VALUES
(1, 'Alice', 'alice@gmail.com', '123456', 'Yangon', 'password', 3, NULL, 0, '2026-02-13 18:59:22', NULL),
(2, 'Hudson Yost I', 'dennis.konopelski@gmail.com', '+1-443-492-4876', '2468 Vivian Manors\nEast Davinhaven, ME 80533-9103', '5f4dcc3b5aa765d61d8327deb882cf99', 2, NULL, 0, '2026-02-17 22:29:20', NULL),
(3, 'Bessie Corwin', 'antonina20@breitenberg.com', '318.833.7672', '3008 Bettie Ford\nEast Hermanstad, MD 53107-7817', '5f4dcc3b5aa765d61d8327deb882cf99', 3, NULL, 0, '2026-02-17 22:29:20', NULL),
(4, 'Prof. Reinhold Balistreri Sr.', 'grant.batz@gmail.com', '(380) 710-6217', '66596 Hobart Divide Suite 764\nEast Mathew, WI 27691', '5f4dcc3b5aa765d61d8327deb882cf99', 3, NULL, 0, '2026-02-17 22:29:20', NULL),
(5, 'Durward Pouros', 'nathanial.eichmann@king.biz', '405.594.0446', '366 Hartmann Hill\nEbertbury, MO 39902-7882', '5f4dcc3b5aa765d61d8327deb882cf99', 3, NULL, 0, '2026-02-17 22:29:20', NULL),
(6, 'Quinten Romaguera', 'felicity06@goodwin.org', '1-254-841-5461', '698 Waelchi Lakes\nHendersonmouth, ND 31670-8295', '5f4dcc3b5aa765d61d8327deb882cf99', 2, NULL, 0, '2026-02-17 22:29:20', NULL),
(7, 'Dr. Marjolaine Bauch', 'fritz35@ullrich.com', '940.771.1359', '45380 Nicolas Junction Apt. 998\nNicolebury, TX 74744-7126', '5f4dcc3b5aa765d61d8327deb882cf99', 1, NULL, 0, '2026-02-17 22:29:20', NULL),
(8, 'Tanner Johnston DDS', 'jammie84@kuhic.org', '1-520-521-8126', '97437 Amie Dale\nLebsackshire, MI 64226-6722', '5f4dcc3b5aa765d61d8327deb882cf99', 1, NULL, 0, '2026-02-17 22:29:20', NULL),
(9, 'Friedrich Pollich', 'cronin.karlie@yahoo.com', '+1.484.470.6764', '331 Angela Tunnel Suite 994\nElmoside, KY 32600', '5f4dcc3b5aa765d61d8327deb882cf99', 1, NULL, 0, '2026-02-17 22:29:20', NULL),
(10, 'Meda Padberg', 'ibaumbach@hotmail.com', '469-880-0807', '94790 Marley Glens\nJulieton, NC 99558', '5f4dcc3b5aa765d61d8327deb882cf99', 1, NULL, 0, '2026-02-17 22:29:20', NULL),
(11, 'Rita Stracke', 'evalyn.haag@zulauf.com', '(256) 340-7947', '9800 Brady Oval Apt. 829\nNew Ebbaton, OK 78529-9831', '5f4dcc3b5aa765d61d8327deb882cf99', 1, NULL, 0, '2026-02-17 22:29:20', NULL),
(12, 'Nyan Htet Min', 'nyanhtetmin3@gmail.com', '09447490586', 'South Okkalapa , Yangon', '2dba1a3e9ba184abb891b645c9319f40', 1, 'download.jpg', 0, '2026-02-18 13:18:46', NULL),
(13, 'Min Win Mhan Hein', 'minwin@gmail.com', '0973146487', 'Anigar,Yankin', '3b51c79a7f111d2be9d347ac9bfe3abd', 1, 'images (2).jpg', 0, '2026-02-18 13:26:33', NULL),
(14, 'Bob', 'bob@gmail.com', '09762417658', 'Yangon', '60f9241d46d3ed6b018da9c854615959', 3, NULL, 0, '2026-02-20 02:02:02', NULL),
(15, 'Nyan htet Min', 'nyanhtetmin3@gmail.com', '09447490586', 'Yangon', 'ea18c18691ed877962441124307d0835', 3, 'download.jpg', 0, '2026-06-22 10:10:22', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
