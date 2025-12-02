-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2025 at 05:34 PM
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
-- Database: `studentforum`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminid` int(11) NOT NULL,
  `adminname` varchar(255) NOT NULL,
  `adminpassword` varchar(255) NOT NULL,
  `adminemail` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminid`, `adminname`, `adminpassword`, `adminemail`) VALUES
(8, 'admin 1', '$2y$10$fvcAmCKTPviAMk9w.77skeNvgec3r6T7eC5qLZxI2.0cr.aeFvHMq', 'admin1@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `email`
--

CREATE TABLE `email` (
  `emailid` int(11) NOT NULL,
  `emailtitle` varchar(255) NOT NULL,
  `emailcontent` text NOT NULL,
  `emaildate` date NOT NULL,
  `userid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `email`
--

INSERT INTO `email` (`emailid`, `emailtitle`, `emailcontent`, `emaildate`, `userid`) VALUES
(15, 'System unusual! ', 'Recently, when I visited this web forum, the system was lagging. I had to spend about 4 minutes to post my question successfully!', '2025-11-28', 12),
(17, 'System unusual! ', 'Recently, we found out that the system needs to load for 3 minutes to upload our post successfully!', '2025-11-29', 12);

-- --------------------------------------------------------

--
-- Table structure for table `module`
--

CREATE TABLE `module` (
  `moduleid` int(11) NOT NULL,
  `modulecode` varchar(255) NOT NULL,
  `modulename` varchar(255) NOT NULL,
  `adminid` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `module`
--

INSERT INTO `module` (`moduleid`, `modulecode`, `modulename`, `adminid`) VALUES
(14, 'COMP1990', 'Object Oriented Programming', 8),
(15, 'DES1330', 'Design Architecture', 8),
(16, 'COMP1345', 'Project Management', 8),
(17, 'COMP1234', 'DSA', 8);

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `postid` int(11) NOT NULL,
  `postquestion` text NOT NULL,
  `postcontent` text DEFAULT NULL,
  `postdate` date NOT NULL,
  `postimage` varchar(255) DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `moduleid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`postid`, `postquestion`, `postcontent`, `postdate`, `postimage`, `userid`, `moduleid`) VALUES
(14, 'How can I get better at creating a WBS for a project?', 'I\'m currently struggling with this, and the deadline of this Project Management course is near!', '2025-11-28', '97194867d7ba3239.png', 12, 16),
(15, 'How can I get into this course faster?', 'Since I enrolled in this Architecture design, I am very overwhelmed', '2025-11-28', '710c5fb19def2275.jpg', 13, 15),
(17, 'Can I take books from the library for 3 days?', '', '2025-11-29', 'be7b5514133830c7.jpg', 12, 14),
(18, 'Does anyone know how to use GitHub', 'This is the first time I\'m trying to use Git as a place to store all my code files', '2025-11-29', '1de1f4f5683c6d7c.png', 12, 14);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userid` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `useremail` varchar(255) NOT NULL,
  `userpassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userid`, `username`, `useremail`, `userpassword`) VALUES
(12, 'Nguyen Anh', 'anh321@example.com', '$2y$10$cWYabSWtLKYdIWRvS5D/cuo185vhYkeWVgyrLRbxYLnH6RUlzdZdu'),
(13, 'Nguyen Luong Gia Bao', 'bao123@gmail.com', '$2y$10$1ah0cWq52nGi5j8mI45Q1.wBAgUg4IwtlPHuBiNbkqSO5oYPGQ8jy'),
(19, 'Thai Duong', 'td123@example.com', '$2y$10$IMZKiDg/X77CWWH0agnMMuDnXouJWxDzvOk.SYHYGf26.ZdEp5Wky');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminid`);

--
-- Indexes for table `email`
--
ALTER TABLE `email`
  ADD PRIMARY KEY (`emailid`),
  ADD KEY `userid` (`userid`);

--
-- Indexes for table `module`
--
ALTER TABLE `module`
  ADD PRIMARY KEY (`moduleid`),
  ADD KEY `admin_id` (`adminid`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`postid`),
  ADD KEY `userid` (`userid`),
  ADD KEY `moduleid` (`moduleid`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `email`
--
ALTER TABLE `email`
  MODIFY `emailid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `module`
--
ALTER TABLE `module`
  MODIFY `moduleid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `postid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `email`
--
ALTER TABLE `email`
  ADD CONSTRAINT `email_ibfk_2` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`);

--
-- Constraints for table `module`
--
ALTER TABLE `module`
  ADD CONSTRAINT `module_ibfk_1` FOREIGN KEY (`adminid`) REFERENCES `admin` (`adminid`) ON DELETE SET NULL;

--
-- Constraints for table `post`
--
ALTER TABLE `post`
  ADD CONSTRAINT `post_ibfk_1` FOREIGN KEY (`moduleid`) REFERENCES `module` (`moduleid`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_ibfk_2` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
