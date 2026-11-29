-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 29, 2026 at 10:08 AM
-- Server version: 8.4.3
-- PHP Version: 8.5.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tastify_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `badges`
--

CREATE TABLE `badges` (
  `id` int NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `badges`
--

INSERT INTO `badges` (`id`, `name`, `description`, `icon_code`) VALUES
(1, 'Food Explorer', 'Menjelajahi berbagai kuliner lokal', 'explorer'),
(2, 'Ramen Lover', 'Mencoba minimal 3 restoran ramen', 'ramen'),
(3, 'Burger Hunter', 'Menyelesaikan tantangan burger', 'burger'),
(4, 'Spicy Master', 'Menaklukkan 5 menu pedas', 'spicy_master'),
(5, 'Spicy Lover', 'Pecinta makanan pedas sejati', 'spicy_lover');

-- --------------------------------------------------------

--
-- Table structure for table `challenges`
--

CREATE TABLE `challenges` (
  `id` int NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_count` int NOT NULL DEFAULT '3',
  `reward_points` int NOT NULL DEFAULT '50',
  `icon_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'medal',
  `is_featured` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `challenges`
--

INSERT INTO `challenges` (`id`, `title`, `description`, `target_count`, `reward_points`, `icon_name`, `is_featured`, `created_at`) VALUES
(1, 'Noodle Explorer', 'Try Noodles from 3 Restaurants', 3, 50, 'medal', 1, '2026-11-29 02:48:20'),
(2, 'Pizza Hunter', 'Try 5 different pizza places', 5, 80, 'pizza', 0, '2026-11-29 02:48:20'),
(3, 'Spicy Food', 'Try 5 spicy food items', 5, 75, 'chili', 0, '2026-11-29 02:48:20'),
(4, 'Coffee Lover', 'Visit 5 coffee shops', 5, 60, 'coffee', 0, '2026-11-29 02:48:20');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `restaurant_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int NOT NULL,
  `restaurant_id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_type` enum('Heavy Food','Drinks','Dessert') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Heavy Food',
  `menu_tab` enum('Utama','Minuman','Dessert','Cemilan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Utama',
  `price` int NOT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT '4.5',
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_trending` tinyint(1) DEFAULT '0',
  `is_halal` tinyint(1) DEFAULT '1',
  `is_vegan` tinyint(1) DEFAULT '0',
  `is_vegetarian` tinyint(1) DEFAULT '0',
  `is_gluten_free` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `restaurant_id`, `name`, `description`, `category_type`, `menu_tab`, `price`, `rating`, `image_url`, `is_trending`, `is_halal`, `is_vegan`, `is_vegetarian`, `is_gluten_free`, `created_at`) VALUES
(1, 1, 'Spicy Ramen', 'Mie ramen kuah pedas gurih dengan topping ayam katsu dan telur', 'Heavy Food', 'Utama', 45000, 4.6, '/assets/images/spicy-ramen.jpg', 1, 1, 0, 0, 0, '2026-11-29 02:48:20'),
(2, 2, 'Beef Burger', 'Burger daging sapi panggang tebal dengan keju dan sayuran segar', 'Heavy Food', 'Utama', 38000, 3.3, '/assets/images/beef-burger.jpg', 1, 1, 0, 0, 0, '2026-11-29 02:48:20'),
(3, 5, 'Sushi Roll', 'Sushi gulung segar dengan isian salmon dan alpukat', 'Heavy Food', 'Utama', 52000, 4.2, '/assets/images/sushi-roll.jpg', 1, 1, 0, 0, 1, '2026-11-29 02:48:20'),
(4, 7, 'Brownies', 'Brownies cokelat panggang lembut dengan topping biskuit', 'Dessert', 'Dessert', 28000, 4.5, '/assets/images/brownies.jpg', 1, 1, 0, 1, 0, '2026-11-29 02:48:20'),
(5, 3, 'Spaghetti Carbonara', 'Pasta spaghetti dengan saus krim keju dan daging asap', 'Heavy Food', 'Utama', 48000, 3.4, '/assets/images/spaghetti-carbonara.jpg', 1, 1, 0, 0, 0, '2026-11-29 02:48:20'),
(6, 3, 'Tuna Melt Pizza', 'Pizza renyah dengan topping ikan tuna dan lelehan keju mozzarella', 'Heavy Food', 'Utama', 75000, 4.4, '/assets/images/tuna-melt-pizza.jpg', 1, 1, 0, 0, 0, '2026-11-29 02:48:20'),
(7, 4, 'Fresh Tropical Juice', 'Jus buah tropis segar tanpa pemanis buatan', 'Drinks', 'Minuman', 22000, 4.5, '/assets/images/jus-corner.jpg', 0, 1, 1, 1, 1, '2026-11-29 02:48:20'),
(8, 8, 'Garden Green Salad', 'Salad sayuran organik segar dengan dressing wijen sangrai', 'Heavy Food', 'Utama', 30000, 4.7, '/assets/images/salad.jpg', 0, 1, 1, 1, 1, '2026-11-29 02:48:20');

-- --------------------------------------------------------

--
-- Table structure for table `point_activities`
--

CREATE TABLE `point_activities` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `activity_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `points_earned` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `point_activities`
--

INSERT INTO `point_activities` (`id`, `user_id`, `activity_name`, `points_earned`, `created_at`) VALUES
(1, 2, 'Review a restaurant', 10, '2026-11-29 02:48:21'),
(2, 2, 'Upload food photo', 15, '2026-11-29 02:48:21'),
(3, 2, 'Try new restaurant', 20, '2026-11-29 02:48:21'),
(4, 2, 'Complete challenge', 50, '2026-11-29 02:48:21');

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_type` enum('Heavy Food','Drinks','Dessert') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Heavy Food',
  `cuisine_tag` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT 'Indonesian Food',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Jl. Sungai Raya Dalam, Sungai Raya',
  `open_hours` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '16.00-00.00',
  `is_halal` tinyint(1) DEFAULT '1',
  `price_min` int NOT NULL DEFAULT '20000',
  `price_max` int NOT NULL DEFAULT '70000',
  `rating` decimal(2,1) NOT NULL DEFAULT '4.5',
  `popularity_score` int DEFAULT '100',
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id`, `name`, `category_type`, `cuisine_tag`, `address`, `open_hours`, `is_halal`, `price_min`, `price_max`, `rating`, `popularity_score`, `image_url`, `created_at`) VALUES
(1, 'Ramen House', 'Heavy Food', 'Japanese Ramen', 'Jl. Ayani Mega Mall, Pontianak', '10.00-22.00', 1, 20000, 70000, 4.6, 98, '/assets/images/spicy-ramen.jpg', '2026-11-29 02:48:20'),
(2, 'Burger Spot', 'Heavy Food', 'Fast Food', 'Jl. Gajah Mada No. 12', '10.00-22.00', 1, 20000, 50000, 4.8, 95, '/assets/images/beef-burger.jpg', '2026-11-29 02:48:20'),
(3, 'Pizza Place', 'Heavy Food', 'Italian Pizza', 'Jl. Ahmad Yani No. 45', '10.00-23.00', 1, 50000, 200000, 4.8, 94, '/assets/images/pizza-place.jpg', '2026-11-29 02:48:20'),
(4, 'Jus Corner', 'Drinks', 'Fresh Juice', 'Jl. Sungai Raya Dalam', '09.00-21.00', 1, 20000, 50000, 3.3, 88, '/assets/images/jus-corner.jpg', '2026-11-29 02:48:20'),
(5, 'Sushi Party', 'Heavy Food', 'Japanese Sushi', 'Jl. Gajah Mada No. 88', '11.00-22.00', 1, 20000, 70000, 4.6, 92, '/assets/images/sushi.jpg', '2026-11-29 02:48:20'),
(6, 'Seafood King\'s', 'Heavy Food', 'Seafood', 'Jl. Arteri Supadio', '11.00-22.00', 1, 20000, 70000, 4.6, 90, '/assets/images/seafood.jpg', '2026-11-29 02:48:20'),
(7, 'Bread House', 'Dessert', 'Bakery & Cake', 'Jl. Tanjungpura No. 10', '08.00-21.00', 1, 20000, 70000, 4.6, 89, '/assets/images/bread-house.jpg', '2026-11-29 02:48:20'),
(8, 'Dapur Noesantara', 'Heavy Food', 'Indonesian Food', 'Jl. Sungai Raya Dalam', '10.00-22.00', 1, 20000, 70000, 4.6, 91, '/assets/images/dapoer-nusantara.jpg', '2026-11-29 02:48:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','member') COLLATE utf8mb4_unicode_ci DEFAULT 'member',
  `food_points` int DEFAULT '118',
  `level_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Level 4 - Food Explorer',
  `next_level_points` int DEFAULT '300',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `food_points`, `level_name`, `next_level_points`, `created_at`) VALUES
(1, 'Admin Tastify', 'admin@tastify.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 500, 'Level 6 - Culinary Master', 1000, '2026-11-29 02:48:20'),
(2, 'Member Tastify', 'member@tastify.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 118, 'Level 4 - Food Explorer', 300, '2026-11-29 02:48:20');

-- --------------------------------------------------------

--
-- Table structure for table `user_badges`
--

CREATE TABLE `user_badges` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `badge_id` int NOT NULL,
  `earned_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_badges`
--

INSERT INTO `user_badges` (`id`, `user_id`, `badge_id`, `earned_at`) VALUES
(1, 2, 1, '2026-11-29 02:48:21'),
(2, 2, 2, '2026-11-29 02:48:21'),
(3, 2, 3, '2026-11-29 02:48:21'),
(4, 2, 4, '2026-11-29 02:48:21'),
(5, 2, 5, '2026-11-29 02:48:21');

-- --------------------------------------------------------

--
-- Table structure for table `user_challenges`
--

CREATE TABLE `user_challenges` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `challenge_id` int NOT NULL,
  `current_progress` int NOT NULL DEFAULT '0',
  `status` enum('active','completed') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_challenges`
--

INSERT INTO `user_challenges` (`id`, `user_id`, `challenge_id`, `current_progress`, `status`, `updated_at`) VALUES
(1, 2, 1, 2, 'active', '2026-11-29 02:48:20'),
(2, 2, 2, 1, 'active', '2026-11-29 02:48:20'),
(3, 2, 3, 5, 'completed', '2026-11-29 02:48:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `badges`
--
ALTER TABLE `badges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `challenges`
--
ALTER TABLE `challenges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_resto` (`user_id`,`restaurant_id`),
  ADD KEY `fk_fav_resto` (`restaurant_id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_menus_restaurant` (`restaurant_id`);

--
-- Indexes for table `point_activities`
--
ALTER TABLE `point_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pa_user` (`user_id`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_badge` (`user_id`,`badge_id`),
  ADD KEY `fk_ub_badge` (`badge_id`);

--
-- Indexes for table `user_challenges`
--
ALTER TABLE `user_challenges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_challenge` (`user_id`,`challenge_id`),
  ADD KEY `fk_uc_challenge` (`challenge_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `badges`
--
ALTER TABLE `badges`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `challenges`
--
ALTER TABLE `challenges`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `point_activities`
--
ALTER TABLE `point_activities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_badges`
--
ALTER TABLE `user_badges`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_challenges`
--
ALTER TABLE `user_challenges`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `fk_fav_resto` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fav_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `fk_menus_restaurant` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `point_activities`
--
ALTER TABLE `point_activities`
  ADD CONSTRAINT `fk_pa_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD CONSTRAINT `fk_ub_badge` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_challenges`
--
ALTER TABLE `user_challenges`
  ADD CONSTRAINT `fk_uc_challenge` FOREIGN KEY (`challenge_id`) REFERENCES `challenges` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_uc_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
