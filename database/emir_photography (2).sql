-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 02:33 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;
--
-- Database: `emir_photography`
--
DROP DATABASE IF EXISTS `emir_photography`;
CREATE DATABASE IF NOT EXISTS `emir_photography` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `emir_photography`;
-- --------------------------------------------------------
--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `bio` text DEFAULT NULL,
  `years_experience` int(11) NOT NULL DEFAULT 0,
  `photo_path` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `about`
--

INSERT INTO `about` (
    `id`,
    `bio`,
    `years_experience`,
    `photo_path`,
    `updated_at`
  )
VALUES (
    1,
    'Student International University of Sarajevo, 2. godina Visual Arts and Design studija. Od opreme imam....',
    3,
    'assets/uploads/5f7330622c0e1d61a1da1b6d7453fd46.png',
    '2026-12-11 23:27:07'
  );
-- --------------------------------------------------------
--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (
    `id`,
    `author_id`,
    `title`,
    `content`,
    `is_active`,
    `created_at`
  )
VALUES (
    1,
    3,
    'Slikanje na ferhadiji',
    'Dodjite na grupni termin, 13.12.2026. u 13:00',
    1,
    '2026-12-12 14:29:20'
  );
-- --------------------------------------------------------
--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pricing_id` int(11) DEFAULT NULL,
  `location` varchar(150) NOT NULL,
  `event_datetime` datetime NOT NULL,
  `budget` decimal(8, 2) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (
    `id`,
    `user_id`,
    `pricing_id`,
    `location`,
    `event_datetime`,
    `budget`,
    `requirements`,
    `status`,
    `created_at`
  )
VALUES (
    1,
    1,
    NULL,
    'Ilidža, Sarajevo',
    '2026-12-18 18:00:00',
    333.00,
    'Porodično okupljanje, oko 2 sata slikanja u zatvorenom.',
    'pending',
    '2026-12-11 23:11:45'
  ),
  (
    2,
    1,
    1,
    'Sarajevo',
    '2026-12-25 13:52:00',
    90.00,
    NULL,
    'accepted',
    '2026-12-12 13:48:50'
  ),
  (
    3,
    4,
    NULL,
    'Sarajevo',
    '2026-12-15 17:00:00',
    20.00,
    'Jednu sliku za story',
    'pending',
    '2026-12-12 13:49:49'
  );
-- --------------------------------------------------------
--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `attempted_at` datetime NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `photos`
--

CREATE TABLE `photos` (
  `id` int(11) NOT NULL,
  `theme_id` int(11) NOT NULL,
  `path` varchar(255) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `upload_date` datetime DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `photos`
--

INSERT INTO `photos` (
    `id`,
    `theme_id`,
    `path`,
    `title`,
    `description`,
    `is_featured`,
    `upload_date`
  )
VALUES (
    1,
    1,
    'assets/img/koncerti-1-l.jpg',
    'Koncert 1',
    'Nastup uživo',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    2,
    1,
    'assets/img/koncerti-2-l.jpg',
    'Koncert 2',
    'Nastup uživo',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    3,
    1,
    'assets/img/koncerti-3-l.jpg',
    'Koncert 3',
    'Nastup uživo',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    4,
    1,
    'assets/img/koncerti-4-l.jpg',
    'Koncert 4',
    'Nastup uživo',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    5,
    1,
    'assets/img/koncerti-5-l.jpg',
    'Koncert 5',
    'Nastup uživo',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    6,
    1,
    'assets/img/koncerti-6-l.jpg',
    'Koncert 6',
    'Nastup uživo',
    1,
    '2026-10-29 14:28:04'
  ),
  (
    7,
    2,
    'assets/img/sport-1-l.jpg',
    'Sport 1',
    'Sportski događaj',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    8,
    2,
    'assets/img/sport-2-l.jpg',
    'Sport 2',
    'Sportski događaj',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    9,
    2,
    'assets/img/sport-3-l.jpg',
    'Sport 3',
    'Sportski događaj',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    10,
    2,
    'assets/img/sport-4-l.jpg',
    'Sport 4',
    'Sportski događaj',
    1,
    '2026-10-29 14:28:04'
  ),
  (
    11,
    3,
    'assets/img/portreti-1-l.jpg',
    'Portret 1',
    'Portret',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    12,
    3,
    'assets/img/portreti-2-l.jpg',
    'Portret 2',
    'Portret',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    13,
    3,
    'assets/img/portreti-3-l.jpg',
    'Portret 3',
    'Portret',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    14,
    3,
    'assets/img/portreti-4-l.jpg',
    'Portret 4',
    'Portret',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    15,
    3,
    'assets/img/portreti-5-l.jpg',
    'Portret 5',
    'Portret',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    16,
    3,
    'assets/img/portreti-6-l.jpg',
    'Portret 6',
    'Portret',
    1,
    '2026-10-29 14:28:04'
  ),
  (
    17,
    4,
    'assets/img/dogadjaji-1-l.jpg',
    'Događaj 1',
    'Proslava',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    18,
    4,
    'assets/img/dogadjaji-2-l.jpg',
    'Događaj 2',
    'Proslava',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    19,
    4,
    'assets/img/dogadjaji-3-l.jpg',
    'Događaj 3',
    'Proslava',
    0,
    '2026-10-29 14:28:04'
  ),
  (
    20,
    4,
    'assets/img/dogadjaji-4-l.jpg',
    'Događaj 4',
    'Proslava',
    1,
    '2026-10-29 14:28:04'
  );
-- --------------------------------------------------------
--
-- Table structure for table `pricing_list`
--

CREATE TABLE `pricing_list` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `price` decimal(8, 2) NOT NULL,
  `description` text DEFAULT NULL,
  `included_features` text DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `pricing_list`
--

INSERT INTO `pricing_list` (
    `id`,
    `service_name`,
    `price`,
    `description`,
    `included_features`
  )
VALUES (
    1,
    'Portret paket',
    90.00,
    'Portretno fotografisanje na lokaciji po izboru.',
    '1 sat snimanja, 20 obrađenih fotografija'
  ),
  (
    2,
    'Rođendan',
    250.00,
    'Fotografisanje rođendana i proslava.',
    '3 sata snimanja, 80 obrađenih fotografija'
  ),
  (
    3,
    'Koncert',
    300.00,
    'Fotografisanje koncerta ili nastupa.',
    'cijeli nastup, 100 obrađenih fotografija'
  ),
  (
    4,
    'Vjenčanje',
    900.00,
    'Fotografisanje vjenčanja od pripreme do zabave.',
    'cijeli dan, 400 obrađenih fotografija, online galerija'
  );
-- --------------------------------------------------------
--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  CONSTRAINT `rating_1_to_5` CHECK (
    `rating` BETWEEN 1 AND 5
  )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (
    `id`,
    `user_id`,
    `rating`,
    `comment`,
    `created_at`
  )
VALUES (
    1,
    1,
    5,
    'Prijatan, profesionalan i saradljiv.',
    '2026-12-11 23:56:48'
  ),
  (
    2,
    4,
    5,
    'slike su fenomenalne',
    '2026-12-12 13:31:32'
  );
-- --------------------------------------------------------
--
-- Table structure for table `themes`
--

CREATE TABLE `themes` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(7) NOT NULL DEFAULT '#efe9dc'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `themes`
--

INSERT INTO `themes` (
    `id`,
    `category_name`,
    `slug`,
    `description`,
    `color`
  )
VALUES (
    1,
    'Koncerti',
    'koncerti',
    'Koncerti i nastupi uživo u Sarajevu i regiji.',
    '#a78bfa'
  ),
  (
    2,
    'Sport',
    'sport',
    'Sportski događaji, utakmice i treninzi.',
    '#7ddb5a'
  ),
  (
    3,
    'Portreti',
    'portreti',
    'Portreti pojedinaca, parova i porodica.',
    '#ffb454'
  ),
  (
    4,
    'Događaji',
    'dogadjaji',
    'Rođendani, proslave i poslovni događaji.',
    '#44d3d0'
  );
-- --------------------------------------------------------
--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'client',
  `phone` varchar(30) DEFAULT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `users`
--

INSERT INTO `users` (
    `id`,
    `name`,
    `email`,
    `password_hash`,
    `role`,
    `phone`,
    `avatar_path`,
    `status`,
    `created_at`
  )
VALUES (
    1,
    'Hana Bešlija',
    'beslijahana@gmail.com',
    '$2y$10$/Y44x5XRGjP/jYERFswv9e18AZPaqbqHsaQCCmC4aZXTsILc9Cqpe',
    'admin',
    '061 807 454',
    'assets/uploads/bff03ffd54ed7be47faa2c3faa8d2ffa.png',
    'active',
    '2026-10-29 14:28:04'
  ),
  (
    3,
    'Emir',
    'emirsijercic88@gmail.com',
    '$2y$10$jQI/apKGPkUQUkGJWbP6R.Fl1JcHtUT5rIK8r9Tpyl0esdRpgiy7G',
    'photographer',
    '061 000 000',
    NULL,
    'active',
    '2026-12-12 13:25:03'
  ),
  (
    4,
    'Ilan Beslija',
    'ilanbeslija@stu.ibu.edu.ba',
    '$2y$10$Gb9935RB6Qq9vcYawjZYhu1dStV953VAUlX5YI/2Vhg0wfm56E8KS',
    'client',
    '062 366 165',
    NULL,
    'active',
    '2026-12-12 13:31:13'
  );
--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
ADD PRIMARY KEY (`id`);
--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);
--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pricing_id` (`pricing_id`);
--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
ADD PRIMARY KEY (`id`),
  ADD KEY `email_time` (`email`, `attempted_at`);
--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `user_id` (`user_id`);
--
-- Indexes for table `photos`
--
ALTER TABLE `photos`
ADD PRIMARY KEY (`id`),
  ADD KEY `theme_id` (`theme_id`);
--
-- Indexes for table `pricing_list`
--
ALTER TABLE `pricing_list`
ADD PRIMARY KEY (`id`);
--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `one_review_per_user` (`user_id`),
  ADD KEY `user_id` (`user_id`);
--
-- Indexes for table `themes`
--
ALTER TABLE `themes`
ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`),
  ADD UNIQUE KEY `slug` (`slug`);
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
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 2;
--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 2;
--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 4;
--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `photos`
--
ALTER TABLE `photos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 33;
--
-- AUTO_INCREMENT for table `pricing_list`
--
ALTER TABLE `pricing_list`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 5;
--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 3;
--
-- AUTO_INCREMENT for table `themes`
--
ALTER TABLE `themes`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 5;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 5;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`pricing_id`) REFERENCES `pricing_list` (`id`) ON DELETE
SET NULL;
--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `photos`
--
ALTER TABLE `photos`
ADD CONSTRAINT `photos_ibfk_1` FOREIGN KEY (`theme_id`) REFERENCES `themes` (`id`);
--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;