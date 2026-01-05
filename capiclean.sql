-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 11, 2024 at 09:35 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `capiclean`
--

-- --------------------------------------------------------

--
-- Table structure for table `choose_factors`
--

CREATE TABLE `choose_factors` (
  `value` varchar(5) NOT NULL,
  `name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `choose_factors`
--

INSERT INTO `choose_factors` (`value`, `name`) VALUES
('905', 'Awards'),
('10006', 'Happy Clients'),
('12004', 'Our Clients'),
('804', 'Supports');

-- --------------------------------------------------------

--
-- Table structure for table `contact_quories`
--

CREATE TABLE `contact_quories` (
  `name` varchar(50) NOT NULL,
  `email` varchar(70) NOT NULL,
  `subject` varchar(1000) NOT NULL,
  `message` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_quories`
--

INSERT INTO `contact_quories` (`name`, `email`, `subject`, `message`) VALUES
('Purva Shimpi', 'purvashimpi2006@gmail.com', 'Subject 2', 'Message 2');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `url` varchar(70) NOT NULL,
  `alt` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`url`, `alt`) VALUES
('about-img.png', 'about image'),
('banner-img.png', 'banner image'),
('logo.png', 'logo'),
('quote-img.png', 'quote image');

-- --------------------------------------------------------

--
-- Table structure for table `quote_quories`
--

CREATE TABLE `quote_quories` (
  `name` varchar(50) NOT NULL,
  `email` varchar(70) NOT NULL,
  `subject` varchar(300) NOT NULL,
  `message` varchar(700) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quote_quories`
--

INSERT INTO `quote_quories` (`name`, `email`, `subject`, `message`) VALUES
('Purva Shimpi', 'purvashimpi2006@gmail.com', 'sub', 'msg');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` varchar(3) NOT NULL,
  `url` varchar(70) NOT NULL,
  `alt` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(700) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `url`, `alt`, `title`, `description`) VALUES
('2', 'service-carpet.png', 'Carpet Cleaning 1', 'Carpet Cleaning 1', 'Your carpets deserve the best care to maintain their beauty and longevity. Our\r\n                        professional carpet cleaning services ensure that your carpets look and feel like new, providing a\r\n                        cleaner and healthier home environment.'),
('4', 'service-c.png', 'Carpet Cleaning 2', 'Carpet Cleaning 2', 'Your carpets deserve the best care to maintain their beauty and longevity. Our\r\n                        professional carpet cleaning services ensure that your carpets look and feel like new, providing a\r\n                        cleaner and healthier home environment.'),
('1', 'service-t.png', 'Tile & Grout 1', 'Tile & Grout 1', 'Over time, tile and grout can accumulate dirt, grime, and stains,                        making your floors look dull and dirty. Our specialized tile and grout cleaning services restore                        the original beauty of your tiles, leaving them spotless and gleaming.'),
('3', 'service-tiles.png', 'Tile & Grout 2', 'Tile & Grout 2', 'Over time, tile and grout can accumulate dirt, grime, and stains,\r\n                        making your floors look dull and dirty. Our specialized tile and grout cleaning services restore\r\n                        the original beauty of your tiles, leaving them spotless and gleaming.');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` varchar(3) NOT NULL,
  `url` varchar(70) NOT NULL,
  `alt` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` varchar(700) NOT NULL,
  `facebook_link` varchar(500) NOT NULL,
  `twitter_link` varchar(500) NOT NULL,
  `linkedin_link` varchar(500) NOT NULL,
  `instagram_link` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `url`, `alt`, `title`, `description`, `facebook_link`, `twitter_link`, `linkedin_link`, `instagram_link`) VALUES
('4', 'team-4.png', 'EcoHome Cleaning Solutions', 'EcoHome Cleaning Solutions', 'EcoHome Cleaning Solutions is committed to providing environmentally friendly\r\n                  cleaning services that prioritize the health and well-being of your home and family. Our dedicated\r\n                  team utilizes eco-friendly cleaning products and sustainable practices to deliver thorough and\r\n                  effective cleaning solutions.', '', '', '', ''),
('1', 'team-1.png', 'EverClean Home Services', 'EverClean Home Services', 'At EverClean Home Services, we are committed to providing thorough and reliable                  cleaning solutions to keep your home pristine and comfortable. Our experienced team utilizes                  high-quality cleaning products and meticulous techniques to ensure every corner of your home is                  spotless.', '', '', '', ''),
('3', 'team-3.png', 'ShineBright Home Care', 'ShineBright Home Care', 'At ShineBright Home Care, we specialize in delivering exceptional cleaning and\r\n                  care services to ensure your home shines with cleanliness and comfort. Our dedicated team uses\r\n                  advanced cleaning techniques and eco-friendly products to provide a thorough and effective clean,\r\n                  tailored to meet your specific needs.', '', '', '', ''),
('2', 'team-2.png', 'Sparkling Homes Services', 'Sparkling Homes Services', 'ling Homes Services is dedicated to providing exceptional cleaning services\r\n                  that leave your home sparkling clean and refreshed. Our professional team uses effective cleaning\r\n                  techniques and eco-friendly products to ensure a healthy and pristine living environment for you and\r\n                  your family.', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `name` varchar(50) NOT NULL,
  `email` varchar(70) NOT NULL,
  `password` varchar(100) NOT NULL,
  `recovery` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`name`, `email`, `password`, `recovery`) VALUES
('Purva Shimpi', 'purvashimpi2006@gmail.com', 'purva', 'Purva');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `choose_factors`
--
ALTER TABLE `choose_factors`
  ADD PRIMARY KEY (`name`);

--
-- Indexes for table `contact_quories`
--
ALTER TABLE `contact_quories`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`alt`);

--
-- Indexes for table `quote_quories`
--
ALTER TABLE `quote_quories`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`title`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`title`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
