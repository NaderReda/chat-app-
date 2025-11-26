-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 06:41 PM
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
-- Database: `chat_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `incoming_msg_id` varchar(255) DEFAULT NULL,
  `outgoing_msg_id` varchar(255) DEFAULT NULL,
  `msg` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`msg_id`, `incoming_msg_id`, `outgoing_msg_id`, `msg`) VALUES
(1, '175358077', '1483479427', 'hello'),
(3, '175358077', '1663669958', 'hi'),
(10, '175358077', '1663669958', 'hello'),
(12, '1370012862', '175358077', 'hi khaled'),
(21, '1370012862', '1663669958', 'hello'),
(22, '175358077', '1663669958', 'naser'),
(23, '1663669958', '175358077', 'hi nader'),
(24, '652709330', '1016626271', 'hi'),
(25, '1016626271', '1663669958', 'hi naser'),
(26, '1663669958', '1016626271', 'high adel');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `unique_id` varchar(255) DEFAULT NULL,
  `fname` varchar(255) DEFAULT NULL,
  `lname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL COMMENT 'offline now,online'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `unique_id`, `fname`, `lname`, `email`, `password`, `img`, `status`) VALUES
(11, '175358077', 'nader', 'shalaby', 'nader@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1762594022ali (2).png', 'offline now'),
(12, '1663669958', 'naser', 'ali', 'naser@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1762594057ebrahim.png', 'Online'),
(13, '1370012862', 'khaled', 'ali', 'ali@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1762594643osama.png', 'offline now'),
(14, '652709330', 'leen', 'ahmed', 'leen@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1762594677ola.png', 'offline now'),
(16, '1110673941', 'hoda', 'allam', 'hoda@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1762709952Ali.png', 'offline now'),
(17, '1016626271', 'adel', 'hany', 'hany@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '1762714185ali (2).png', 'Online');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
