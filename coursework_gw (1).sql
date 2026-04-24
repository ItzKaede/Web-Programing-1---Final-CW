-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Apr 24, 2026 at 09:35 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coursework_gw`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminmessage`
--

CREATE TABLE `adminmessage` (
  `id` int(11) NOT NULL,
  `sendername` varchar(255) NOT NULL,
  `senderemail` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `messagebody` text NOT NULL,
  `createdat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminmessage`
--

INSERT INTO `adminmessage` (`id`, `sendername`, `senderemail`, `subject`, `messagebody`, `createdat`) VALUES
(1, 'Sirius BLACK', 'siriusblack@gmail.com', 'add more film', 'more BLACK PEOPLE', '2026-03-27 09:04:01');

-- --------------------------------------------------------

--
-- Table structure for table `adminuser`
--

CREATE TABLE `adminuser` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `passwordhash` varchar(255) NOT NULL,
  `displayname` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminuser`
--

INSERT INTO `adminuser` (`id`, `email`, `passwordhash`, `displayname`) VALUES
(1, 'admin@coursework.local', '$2y$10$DnjRCgRkJesqCFoC9/DksOW30znPXKKbjNeDyJfXLu4TWyv80oqki', 'Coursework Admin');

-- --------------------------------------------------------

--
-- Table structure for table `film`
--

CREATE TABLE `film` (
  `id` int(11) NOT NULL,
  `filmname` varchar(255) DEFAULT NULL,
  `filmtype` varchar(20) NOT NULL DEFAULT 'movie',
  `synopsis` text DEFAULT NULL,
  `runtime` varchar(50) DEFAULT NULL,
  `awardwins` varchar(255) DEFAULT NULL,
  `top10history` varchar(255) DEFAULT NULL,
  `keycast` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `film`
--

INSERT INTO `film` (`id`, `filmname`, `filmtype`, `synopsis`, `runtime`, `awardwins`, `top10history`, `keycast`) VALUES
(1, 'Inception', 'movie', NULL, NULL, NULL, NULL, NULL),
(2, 'Interstellar', 'movie', NULL, NULL, NULL, NULL, NULL),
(3, 'Parasite', 'movie', NULL, NULL, NULL, NULL, NULL),
(4, 'The Dark Knight', 'movie', NULL, NULL, NULL, NULL, NULL),
(5, 'Dune: Part Two', 'movie', NULL, NULL, NULL, NULL, NULL),
(6, 'nigga', 'movie', 'nigga on the fild', 'abc', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `moderationnotice`
--

CREATE TABLE `moderationnotice` (
  `id` int(11) NOT NULL,
  `reviewerid` int(11) NOT NULL,
  `filmid` int(11) DEFAULT NULL,
  `reason` text NOT NULL,
  `adminemail` varchar(255) NOT NULL,
  `createdat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

CREATE TABLE `permission` (
  `id` int(11) NOT NULL,
  `permissioncode` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`id`, `permissioncode`, `description`) VALUES
(1, 'manage_reviews', 'test stuff'),
(2, 'manage_permissions', 'Can assign permissions to other users.'),
(70, 'add_review', 'Can add film reviews.'),
(71, 'edit_review', 'Can edit film reviews.'),
(72, 'delete_review', 'Can delete film reviews.'),
(73, 'add_image', 'Can upload images for reviews.'),
(74, 'rate_review', 'Can give a rating from 1 to 5.');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `reviewtext` text DEFAULT NULL,
  `reviewdate` date NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `reviewerid` int(11) DEFAULT NULL,
  `filmid` int(11) DEFAULT NULL,
  `isadminreview` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id`, `reviewtext`, `reviewdate`, `rating`, `image`, `reviewerid`, `filmid`, `isadminreview`) VALUES
(1, 'Mind-bending plot and excellent pacing. Great soundtrack.', '2026-03-06', 5, NULL, 1, 1, 0),
(2, 'Beautiful cinematography and emotional story. A bit long but worth it.', '2026-03-06', 4, NULL, 2, 2, 0),
(3, 'Sharp social commentary with strong performances.', '2026-03-06', 5, NULL, 3, 3, 0),
(4, 'Smart plot twists and dream world visuals were excellent.', '2026-03-06', 5, NULL, 1, 1, 0),
(5, 'Strong emotional ending and amazing soundtrack.', '2026-03-06', 4, NULL, 2, 2, 0),
(6, 'Brilliant pacing and social commentary.', '2026-03-06', 5, NULL, 3, 3, 0),
(7, 'Great action scenes with high replay value.', '2026-03-06', 4, NULL, 4, 4, 0),
(8, 'Film was good =))))', '2026-03-06', 5, NULL, 2, 4, 0),
(11, 'verry johnny sin movie', '2026-03-20', 5, 'fd387e3d1549249ab1812caf266a3dea.jpg', 1, 5, 0);

-- --------------------------------------------------------

--
-- Table structure for table `reviewer`
--

CREATE TABLE `reviewer` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `passwordhash` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviewer`
--

INSERT INTO `reviewer` (`id`, `name`, `email`, `passwordhash`) VALUES
(1, 'Alice Tran', 'alice.tran@example.com', '$2y$10$7m/FpqbFEm.UFGbAhft.KuaPLGSDY1SvPR9HOFWmK.fRTfEJA6rGC'),
(2, 'Ben Nguyen', 'ben.nguyen@example.com', '$2y$10$7m/FpqbFEm.UFGbAhft.KuaPLGSDY1SvPR9HOFWmK.fRTfEJA6rGC'),
(3, 'Chloe Pham', 'chloe.pham@example.com', '$2y$10$7m/FpqbFEm.UFGbAhft.KuaPLGSDY1SvPR9HOFWmK.fRTfEJA6rGC'),
(4, 'Daniel Vo', 'daniel.vo@example.com', '$2y$10$7m/FpqbFEm.UFGbAhft.KuaPLGSDY1SvPR9HOFWmK.fRTfEJA6rGC'),
(5, 'Coursework Admin', 'admin@coursework.local', '$2y$10$iLuRbEz4Av/yAgTXyxjWu.V40I2FG7svLixdErnAOgmEH.GanA5EO');

-- --------------------------------------------------------

--
-- Table structure for table `reviewerpermission`
--

CREATE TABLE `reviewerpermission` (
  `reviewerid` int(11) NOT NULL,
  `permissionid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviewerpermission`
--

INSERT INTO `reviewerpermission` (`reviewerid`, `permissionid`) VALUES
(1, 70),
(1, 71),
(1, 72),
(1, 73),
(1, 74),
(2, 70),
(2, 71),
(2, 72),
(2, 73),
(2, 74),
(3, 70),
(3, 71),
(3, 72),
(3, 73),
(3, 74),
(4, 70),
(4, 71),
(4, 72),
(4, 73),
(4, 74);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminmessage`
--
ALTER TABLE `adminmessage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `adminuser`
--
ALTER TABLE `adminuser`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `moderationnotice`
--
ALTER TABLE `moderationnotice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviewerid` (`reviewerid`),
  ADD KEY `filmid` (`filmid`);

--
-- Indexes for table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissioncode` (`permissioncode`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviewerid` (`reviewerid`),
  ADD KEY `filmid` (`filmid`);

--
-- Indexes for table `reviewer`
--
ALTER TABLE `reviewer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviewerpermission`
--
ALTER TABLE `reviewerpermission`
  ADD PRIMARY KEY (`reviewerid`,`permissionid`),
  ADD KEY `permissionid` (`permissionid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminmessage`
--
ALTER TABLE `adminmessage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `adminuser`
--
ALTER TABLE `adminuser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=300;

--
-- AUTO_INCREMENT for table `film`
--
ALTER TABLE `film`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `moderationnotice`
--
ALTER TABLE `moderationnotice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permission`
--
ALTER TABLE `permission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1974;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `reviewer`
--
ALTER TABLE `reviewer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `moderationnotice`
--
ALTER TABLE `moderationnotice`
  ADD CONSTRAINT `moderationnotice_ibfk_1` FOREIGN KEY (`reviewerid`) REFERENCES `reviewer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `moderationnotice_ibfk_2` FOREIGN KEY (`filmid`) REFERENCES `film` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`reviewerid`) REFERENCES `reviewer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`filmid`) REFERENCES `film` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviewerpermission`
--
ALTER TABLE `reviewerpermission`
  ADD CONSTRAINT `reviewerpermission_ibfk_1` FOREIGN KEY (`reviewerid`) REFERENCES `reviewer` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviewerpermission_ibfk_2` FOREIGN KEY (`permissionid`) REFERENCES `permission` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
