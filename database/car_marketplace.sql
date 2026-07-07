-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 07, 2026 at 05:37 PM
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
-- Database: `car_marketplace`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `make` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `mileage` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `fuel_type` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `featured` tinyint(1) DEFAULT 0,
  `featured_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `user_id`, `make`, `model`, `year`, `price`, `mileage`, `location`, `fuel_type`, `description`, `status`, `created_at`, `featured`, `featured_until`) VALUES
(1, 1, 'toyota', '75', 2026, 65000000.00, '78000', 'mombasa', 'Diesel', '', '', '2026-05-25 12:00:51', 1, '2026-06-24 16:16:45'),
(2, 1, 'Mercedes-BENZ', ' E43 AMG', 2017, 6599999.00, '0', 'Nairobi', 'Petrol', '', '', '2026-05-25 13:52:59', 0, NULL),
(3, 3, 'TOYOTA', 'LC 250 SERIES', 2024, 13500000.00, '10000', 'Mombasa', 'Petrol', 'Boxy, bold, and built for the wild. The all-new Land Cruiser 250. 🏔️🚙 #LC250 #LandCruiser', 'approved', '2026-06-19 08:25:11', 0, NULL),
(4, 2, 'Mercedes-BENZ', 'AMG GLE 63S', 2021, 12500000.00, '43100', 'Nairobi', 'Petrol', 'Mercedes-Benz GLE-Class AMG GLE 63 S 4MATIC 2021 White for sale - AmaanCars Ke ▷ Price: KSh 12,500,000 [Westlands]', 'approved', '2026-06-19 09:06:49', 1, '2026-07-19 12:07:38'),
(5, 4, 'FORD', 'RRAPTOR', 2020, 12500000.00, '57000', 'Mombasa', 'Petrol', '2023 Ford Ranger Raptor Twin-Turbo 3.0L (4X4): The Ultimate Off-Road Performance Truck. 57,000 Km. Petrol. KES12,571,709. 2020 Ford Ranger Raptor. 2020 Ford ...', 'approved', '2026-06-19 10:16:26', 1, '2026-07-19 13:17:31');

-- --------------------------------------------------------

--
-- Table structure for table `car_images`
--

CREATE TABLE `car_images` (
  `id` int(11) NOT NULL,
  `car_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_cover` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_images`
--

INSERT INTO `car_images` (`id`, `car_id`, `image`, `is_cover`) VALUES
(1, 1, '1779710451IMG-20231114-WA0016.jpg', 1),
(2, 2, '1779717179WhatsApp Image 2026-05-25 at 16.51.54.jpeg', 1),
(3, 3, '1781857512LC250.jpeg', 0),
(4, 3, '1781857512ギャラリー：新型ランドクルーザー、驚異のこだわりとは？ 4年待ってでも買うべきオフローダーである！….jpeg', 0),
(5, 3, '1781857513LANDCRUISER 250 PRADO AUSTRALIA _  DAILY LC250….jpeg', 0),
(6, 3, '17818575135488830792595025.jpeg', 1),
(7, 3, '17818575135488830792572201.jpeg', 0),
(8, 3, '178185751338773246789800524.jpeg', 0),
(9, 3, '1781857513Facebook.jpeg', 0),
(10, 4, '1781860010‼️ MERCEDES-AMG GLE63s ___AMG 2021 – King of the….jpeg', 1),
(11, 4, '1781860010‼️FOR SALE_ FOREIGN USED MERCEDES-BENZ GLE63s AMG….jpeg', 0),
(12, 4, '17818600102021 Mercedes-AMG GLE 63s Coupé 🏷 Available  🛳… (1).jpeg', 0),
(13, 4, '17818600102021 Mercedes-AMG GLE 63s Coupé 🏷 Available  🛳….jpeg', 0),
(14, 4, '178186001137999190602235238 (1).jpeg', 0),
(15, 4, '1781860011182958803607533400.jpeg', 0),
(16, 4, '1781860011343118065386436166.jpeg', 0),
(17, 4, '1781860011483011128806375810.jpeg', 0),
(18, 4, '1781860011629589222953899113.jpeg', 0),
(19, 4, '1781860011Dm me for your Xmas gift.jpeg', 0),
(20, 5, '1781864187[FORD F150- RAPTOR BLUE ANTIMATTER]__Calandre F150….jpeg', 0),
(21, 5, '1781864190explorer Magazin – Das Reise- und Automagazin für Overlander.jpeg', 0),
(22, 5, '1781864190Ford Ranger Raptor.jpeg', 0),
(23, 5, '1781864190FORD RAPTOR 2022.jpeg', 0),
(24, 5, '1781864190Ford Raptor.jpeg', 1),
(25, 5, '1781864190Ford Raptor_.jpeg', 0),
(26, 5, '1781864190Interior Nova Ranger Raptor 2025.jpeg', 0),
(27, 5, '1781864190Love my Raptor.jpeg', 0),
(28, 5, '1781864190MagSafe Phone Mount for 2021+ F-150 and Raptor.jpeg', 0),
(29, 5, '1781864191🇸🇦 ₊⊹ᥫ᭡.jpeg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `car_views`
--

CREATE TABLE `car_views` (
  `id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_views`
--

INSERT INTO `car_views` (`id`, `car_id`, `ip_address`, `viewed_at`) VALUES
(1, 2, '::1', '2026-06-16 08:08:07'),
(2, 1, '::1', '2026-06-16 08:31:15'),
(3, 1, '::1', '2026-06-16 09:32:34'),
(4, 2, '::1', '2026-06-17 08:06:43'),
(5, 2, '::1', '2026-06-18 11:13:09'),
(6, 2, '::1', '2026-06-18 11:30:12'),
(7, 2, '::1', '2026-06-18 11:34:14'),
(8, 2, '::1', '2026-06-18 11:35:23'),
(9, 2, '::1', '2026-06-18 11:39:55'),
(10, 1, '::1', '2026-06-19 06:21:23'),
(11, 1, '::1', '2026-06-19 06:21:32'),
(12, 3, '::1', '2026-06-19 08:28:22'),
(13, 4, '::1', '2026-06-19 09:08:16'),
(14, 3, '::1', '2026-06-19 09:11:52'),
(15, 3, '::1', '2026-06-19 09:51:34'),
(16, 5, '::1', '2026-06-19 10:18:36'),
(17, 3, '::1', '2026-06-19 11:38:12'),
(18, 4, '::1', '2026-06-19 11:41:12'),
(19, 4, '::1', '2026-06-19 11:54:31'),
(20, 4, '::1', '2026-06-19 11:54:34'),
(21, 4, '::1', '2026-06-19 11:55:15'),
(22, 4, '::1', '2026-06-19 12:11:26'),
(23, 4, '::1', '2026-06-19 12:29:01'),
(24, 5, '::1', '2026-06-19 12:32:52'),
(25, 4, '::1', '2026-06-19 12:52:34'),
(26, 5, '::1', '2026-06-19 12:54:11'),
(27, 4, '::1', '2026-06-21 11:43:14'),
(28, 5, '::1', '2026-06-22 12:37:28'),
(29, 5, '::1', '2026-06-22 12:39:02'),
(30, 4, '::1', '2026-06-23 05:47:24'),
(31, 4, '::1', '2026-06-23 06:17:40'),
(32, 4, '::1', '2026-06-23 06:18:35'),
(33, 4, '::1', '2026-06-23 06:21:11'),
(34, 4, '::1', '2026-06-23 09:27:12'),
(35, 4, '::1', '2026-06-23 09:33:50'),
(36, 4, '::1', '2026-06-23 09:34:17'),
(37, 4, '::1', '2026-06-23 09:34:43'),
(38, 4, '::1', '2026-06-23 09:37:41'),
(39, 4, '::1', '2026-06-30 09:12:43'),
(40, 4, '::1', '2026-06-30 09:12:53'),
(41, 4, '::1', '2026-06-30 09:18:51'),
(42, 5, '::1', '2026-06-30 09:28:27'),
(43, 4, '::1', '2026-06-30 09:29:55'),
(44, 4, '::1', '2026-07-01 06:25:13'),
(45, 5, '::1', '2026-07-01 06:31:34'),
(46, 4, '::1', '2026-07-01 06:54:36'),
(47, 4, '::1', '2026-07-01 06:56:42'),
(48, 4, '::1', '2026-07-01 07:11:32'),
(49, 4, '::1', '2026-07-01 07:12:15'),
(50, 4, '::1', '2026-07-01 07:21:34'),
(51, 4, '::1', '2026-07-01 07:21:39'),
(52, 3, '::1', '2026-07-01 07:22:24'),
(53, 3, '::1', '2026-07-01 07:22:49'),
(54, 5, '::1', '2026-07-01 07:33:55'),
(55, 5, '::1', '2026-07-01 07:38:12'),
(56, 5, '::1', '2026-07-01 07:38:59'),
(57, 4, '::1', '2026-07-01 07:39:16'),
(58, 5, '::1', '2026-07-01 08:10:59'),
(59, 5, '::1', '2026-07-01 08:16:46'),
(60, 4, '::1', '2026-07-01 08:17:14'),
(61, 4, '::1', '2026-07-01 09:09:48'),
(62, 4, '::1', '2026-07-01 09:11:02'),
(63, 4, '::1', '2026-07-01 10:03:00'),
(64, 4, '::1', '2026-07-01 10:10:28'),
(65, 5, '::1', '2026-07-01 10:11:35'),
(66, 3, '::1', '2026-07-01 10:57:19'),
(67, 5, '::1', '2026-07-01 11:43:50'),
(68, 4, '::1', '2026-07-01 11:45:06'),
(69, 4, '::1', '2026-07-06 17:27:09'),
(70, 5, '::1', '2026-07-06 17:28:30'),
(71, 3, '::1', '2026-07-06 17:29:17'),
(72, 5, '::1', '2026-07-06 17:31:56'),
(73, 3, '::1', '2026-07-06 17:32:12'),
(74, 5, '::1', '2026-07-06 17:32:40'),
(75, 5, '::1', '2026-07-06 17:34:16'),
(76, 3, '::1', '2026-07-06 17:37:32'),
(77, 5, '::1', '2026-07-06 17:39:03'),
(78, 4, '::1', '2026-07-06 17:41:16'),
(79, 3, '::1', '2026-07-06 17:42:39'),
(80, 5, '::1', '2026-07-06 17:43:52'),
(81, 5, '::1', '2026-07-06 19:59:58'),
(82, 5, '::1', '2026-07-06 20:03:30');

-- --------------------------------------------------------

--
-- Table structure for table `dealer_applications`
--

CREATE TABLE `dealer_applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `business_email` varchar(255) DEFAULT NULL,
  `business_phone` varchar(50) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dealer_applications`
--

INSERT INTO `dealer_applications` (`id`, `user_id`, `business_name`, `business_email`, `business_phone`, `location`, `description`, `document`, `status`, `created_at`) VALUES
(1, 2, 'AMANYMOTORS', 'tj_amany67@gmail.com', '0704313250', 'mombasa', 'Amany Motors, alongside our sister company Amany Automobiles Ltd., stands as a beacon of automotive excellence in Kenya. With roots in Mombasa and a thriving presence in Nairobi, we’ve spent years perfecting the art of delivering high-quality vehicles to discerning drivers across the country.', '1781600945_Web_Security_Assignment.docx', 'pending', '2026-06-16 09:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `car_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `car_id`, `created_at`) VALUES
(7, 3, 5, '2026-07-01 10:57:12');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `car_id`, `message`, `is_read`, `created_at`) VALUES
(1, 3, 1, 2, 'Hello', 1, '2026-06-16 08:11:42'),
(2, 3, 1, 2, 'Gari amazing', 1, '2026-06-16 08:12:11'),
(3, 1, 3, 2, 'Shukran,Karibu sana', 1, '2026-06-16 08:23:07'),
(4, 3, 1, 2, 'Asante,Tunaeza piga deal,nimeipenda', 1, '2026-06-16 08:25:04'),
(5, 1, 3, 2, 'Very well,details zote zipo kwa account', 1, '2026-06-16 08:27:45');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `car_id` int(11) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `checkout_request_id` varchar(255) DEFAULT NULL,
  `mpesa_receipt` varchar(255) DEFAULT NULL,
  `status` enum('pending','paid','failed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `car_id`, `phone`, `amount`, `checkout_request_id`, `mpesa_receipt`, `status`, `created_at`) VALUES
(1, NULL, 2, '0795640516', 500.00, '', NULL, 'pending', '2026-06-18 11:50:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','dealer','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','suspended') DEFAULT 'active',
  `is_dealer` tinyint(1) DEFAULT 0,
  `verified_dealer` tinyint(1) DEFAULT 0,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `account_type` enum('individual','dealer') DEFAULT 'individual',
  `profile_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`, `role`, `created_at`, `status`, `is_dealer`, `verified_dealer`, `reset_token`, `reset_expires`, `account_type`, `profile_photo`) VALUES
(1, 'Ariel Mandi Kajambo', 'arielmandi36@gmail.com', '0700599516', '$2y$10$ssP0CuEzbckCTe.LFMURKeCpv7Jb1K719WI7JslP7G4tKIDA59ke6', 'admin', '2026-05-25 11:57:36', 'active', 0, 0, NULL, NULL, 'individual', NULL),
(2, 'TJ Amani', 'tj_amany67@gmail.com', '0795640516', '$2y$10$craymN3gBTkjzcEiLE//Cuj6CI8UpLxoG6bTHUh4PhapUqWZnL41e', 'user', '2026-05-26 10:08:23', 'active', 0, 0, NULL, NULL, 'individual', '1781685653_IMG-20230124-WA0005.jpg'),
(3, 'Ben Teke', 'benteke12@gmail.com', '0735725773', '$2y$10$hhoQyNatFMlvdVu.Gvosz.tFd/uPCqAXk.9RsS5vPJorVbyBVlfHm', 'user', '2026-06-16 08:10:42', 'active', 0, 0, NULL, NULL, 'individual', NULL),
(4, 'Amani Gigi', 'leonardamani2001@gmail.com', '0712000000', '$2y$10$Y4WaOB8TVjyKlQDSavVNquqBGrmnnN0xF1y03EUq2aK6QSCgWSw/m', 'user', '2026-06-19 10:08:42', 'active', 0, 0, NULL, NULL, 'dealer', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `car_images`
--
ALTER TABLE `car_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `car_views`
--
ALTER TABLE `car_views`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dealer_applications`
--
ALTER TABLE `dealer_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`car_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `car_images`
--
ALTER TABLE `car_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `car_views`
--
ALTER TABLE `car_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `dealer_applications`
--
ALTER TABLE `dealer_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `car_images`
--
ALTER TABLE `car_images`
  ADD CONSTRAINT `car_images_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
