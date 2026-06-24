-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2023 at 01:52 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `psg4`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `serviceType` text NOT NULL,
  `serviceDate` date NOT NULL,
  `serviceTime` varchar(20) NOT NULL,
  `notes` text NOT NULL,
  `name` varchar(110) NOT NULL,
  `phone` bigint(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `payment` int(11) NOT NULL,
  `razorpay_payment_id` text NOT NULL,
  `venderId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `serviceType`, `serviceDate`, `serviceTime`, `notes`, `name`, `phone`, `userId`, `payment`, `razorpay_payment_id`, `venderId`) VALUES
(11, 'Electrician', '2023-10-21', '18:18', 'test', 'user', 1234567899, 25, 5270, 'pay_MmsfmhtkJh6C9T', 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`) VALUES
(2, 'plumbing', 'img-651bb4197b74f9.78923745.plumbing.jpg'),
(3, 'carpenter', 'img-651bb50bf2a386.37120459.carpenter.jpg'),
(4, 'Electrician', 'img-651bb523e2be17.11215350.Electrician.jpg'),
(5, 'sofa repair', 'img-651bb541391630.31081648.sofa repair.jpg'),
(6, 'Mosquito Net', 'img-651bb55919a7e2.10131775.Mosquito Net.jpg'),
(7, 'wood polishing', 'img-651bb56f142d99.28927556.wood polishing.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` text NOT NULL,
  `role` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `email`, `password`, `role`) VALUES
(1, 'vender@gmail.com', '123', 'vender'),
(3, 'admin@gmail.com', '123', 'admin'),
(5, 'user@gmail.com', '123', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `userlocation`
--

CREATE TABLE `userlocation` (
  `id` int(11) NOT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL,
  `userId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(11) NOT NULL,
  `userName` varchar(150) NOT NULL,
  `userEmail` varchar(200) NOT NULL,
  `userPhoneNumber` varchar(13) NOT NULL,
  `userAddress` text NOT NULL,
  `latitude` decimal(18,14) NOT NULL,
  `longitude` decimal(18,14) NOT NULL,
  `password` text NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `userName`, `userEmail`, `userPhoneNumber`, `userAddress`, `latitude`, `longitude`, `password`, `role`) VALUES
(25, 'user', 'user@gmail.com', '1234567899', 'userAddress', 11.02565811720847, 77.00281617348708, '123', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `venderincome`
--

CREATE TABLE `venderincome` (
  `id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `venderId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venderincome`
--

INSERT INTO `venderincome` (`id`, `amount`, `venderId`) VALUES
(1, 5000, 3);

-- --------------------------------------------------------

--
-- Table structure for table `vendorprofile`
--

CREATE TABLE `vendorprofile` (
  `profileId` int(11) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `location` text NOT NULL,
  `workingSpecfication` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `venderId` int(11) NOT NULL,
  `image` text NOT NULL,
  `categorie` varchar(200) NOT NULL,
  `workingcharges` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendorprofile`
--

INSERT INTO `vendorprofile` (`profileId`, `name`, `description`, `location`, `workingSpecfication`, `phone`, `venderId`, `image`, `categorie`, `workingcharges`) VALUES
(1, 'vender business name', 'vender business description', 'vender business location', 'vender business working specfication', '9080068446', 3, 'img-651bfbb680fde8.02626175.boxer prkash.jpg', 'Electrician', 5000);

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `venderId` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(250) NOT NULL,
  `phone` varchar(13) NOT NULL,
  `aadharnumber` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `businessname` varchar(200) NOT NULL,
  `businesslocation` text NOT NULL,
  `password` text NOT NULL,
  `latitude` decimal(18,14) NOT NULL,
  `longitude` decimal(18,14) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'vender',
  `Verification status` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`venderId`, `name`, `email`, `phone`, `aadharnumber`, `address`, `businessname`, `businesslocation`, `password`, `latitude`, `longitude`, `role`, `Verification status`) VALUES
(3, 'vender name', 'vender@gmail.com', '1234567899', '12345645612', 'vender address', 'vender business name', 'vender business location', '123', 12.74347520000000, 77.82727680000000, 'vender', 0);

-- --------------------------------------------------------

--
-- Table structure for table `vendorslocation`
--

CREATE TABLE `vendorslocation` (
  `id` int(11) NOT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL,
  `venderId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `website`
--

CREATE TABLE `website` (
  `id` int(11) NOT NULL,
  `website-charge` int(11) NOT NULL,
  `tax-present` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `website`
--

INSERT INTO `website` (`id`, `website-charge`, `tax-present`) VALUES
(1, 20, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `u link` (`userId`),
  ADD KEY `v link` (`venderId`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `userlocation`
--
ALTER TABLE `userlocation`
  ADD KEY `u link 1` (`userId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`),
  ADD UNIQUE KEY `userEmail` (`userEmail`),
  ADD UNIQUE KEY `userPhoneNumber` (`userPhoneNumber`);

--
-- Indexes for table `venderincome`
--
ALTER TABLE `venderincome`
  ADD PRIMARY KEY (`id`),
  ADD KEY `link 1` (`venderId`);

--
-- Indexes for table `vendorprofile`
--
ALTER TABLE `vendorprofile`
  ADD PRIMARY KEY (`profileId`),
  ADD KEY `link` (`venderId`),
  ADD KEY `categories` (`categorie`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`venderId`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `aadharnumber` (`aadharnumber`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `vendorslocation`
--
ALTER TABLE `vendorslocation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `link 2` (`venderId`);

--
-- Indexes for table `website`
--
ALTER TABLE `website`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `venderincome`
--
ALTER TABLE `venderincome`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendorprofile`
--
ALTER TABLE `vendorprofile`
  MODIFY `profileId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `venderId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendorslocation`
--
ALTER TABLE `vendorslocation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `website`
--
ALTER TABLE `website`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `u link` FOREIGN KEY (`userId`) REFERENCES `users` (`userId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `v link` FOREIGN KEY (`venderId`) REFERENCES `vendorprofile` (`profileId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `userlocation`
--
ALTER TABLE `userlocation`
  ADD CONSTRAINT `u link 1` FOREIGN KEY (`userId`) REFERENCES `users` (`userId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `venderincome`
--
ALTER TABLE `venderincome`
  ADD CONSTRAINT `link 1` FOREIGN KEY (`venderId`) REFERENCES `vendors` (`venderId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `vendorprofile`
--
ALTER TABLE `vendorprofile`
  ADD CONSTRAINT `categories` FOREIGN KEY (`categorie`) REFERENCES `categories` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `link` FOREIGN KEY (`venderId`) REFERENCES `vendors` (`venderId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `vendorslocation`
--
ALTER TABLE `vendorslocation`
  ADD CONSTRAINT `link 2` FOREIGN KEY (`venderId`) REFERENCES `vendors` (`venderId`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
