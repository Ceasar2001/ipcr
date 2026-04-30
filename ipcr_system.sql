-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 08, 2026 at 10:03 AM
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
-- Database: `ipcr_system`
--
CREATE DATABASE IF NOT EXISTS `ipcr_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ipcr_system`;

-- --------------------------------------------------------

--
-- Table structure for table `login_periods`
--

CREATE TABLE `login_periods` (
  `id` int(11) NOT NULL,
  `month` varchar(20) NOT NULL,
  `year` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_periods`
--

INSERT INTO `login_periods` (`id`, `month`, `year`) VALUES
(1, 'January', 2025),
(2, 'February', 2025),
(3, 'March', 2025),
(4, 'April', 2025),
(5, 'May', 2025),
(6, 'June', 2025),
(7, 'December', 2026),
(8, 'January', 2026),
(9, 'February', 2026),
(10, 'November', 2025),
(11, 'April', 2026),
(12, 'August', 2026),
(13, 'September', 2026),
(14, 'November', 2026),
(15, 'February', 2027),
(16, 'March', 2026),
(17, 'August', 2025),
(18, 'December', 2025);

-- --------------------------------------------------------

--
-- Table structure for table `rating_matrix`
--

CREATE TABLE `rating_matrix` (
  `id` int(11) NOT NULL,
  `success_indicator` varchar(10) NOT NULL,
  `category` enum('Q','E','T') NOT NULL,
  `input_value` varchar(100) NOT NULL,
  `rating` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rating_matrix`
--

INSERT INTO `rating_matrix` (`id`, `success_indicator`, `category`, `input_value`, `rating`) VALUES
(1, '1.1', 'E', '100%', 5),
(2, '1.1', 'E', '90-99.99%', 4),
(3, '1.1', 'E', '80-89.99%', 3),
(4, '1.1', 'E', '70-79.99%', 2),
(5, '1.1', 'E', 'below 70%', 1),
(6, '1.1', 'T', 'more than once a day', 5),
(7, '1.1', 'T', 'once a day', 3),
(8, '1.1', 'T', 'not checked', 1),
(9, '1.2', 'E', '100%', 5),
(10, '1.2', 'E', '90-99.99%', 4),
(11, '1.2', 'E', '80-89.99%', 3),
(12, '1.2', 'E', '70-79.99%', 2),
(13, '1.2', 'E', 'below 70%', 1),
(14, '1.2', 'T', 'less than 1 hour', 5),
(15, '1.2', 'T', '1 hour', 4),
(16, '1.2', 'T', '2 hours', 3),
(17, '1.2', 'T', '3 hours', 2),
(18, '1.2', 'T', 'beyond 3 hours', 1),
(19, '1.3', 'E', '100%', 5),
(20, '1.3', 'E', '90-99.99%', 4),
(21, '1.3', 'E', '80-89.99%', 3),
(22, '1.3', 'E', '70-79.99%', 2),
(23, '1.3', 'E', 'below 70%', 1),
(24, '1.3', 'T', '30 minutes', 5),
(25, '1.3', 'T', '45 minutes', 4),
(26, '1.3', 'T', '1 hour', 3),
(27, '1.3', 'T', '1 hour and 15 minutes', 2),
(28, '1.3', 'T', '1 hour and 30 minutes', 1),
(29, '2.1', 'E', '100%', 5),
(30, '2.1', 'E', '90-99.99%', 4),
(31, '2.1', 'E', '80-89.99%', 3),
(32, '2.1', 'E', '70-79.99%', 2),
(33, '2.1', 'E', 'below 70%', 1),
(34, '2.1', 'T', 'more than 4 working days', 5),
(35, '2.1', 'T', '4 working days', 4),
(36, '2.1', 'T', '3 working days', 3),
(37, '2.1', 'T', '2 working days', 2),
(38, '2.1', 'T', 'less than 2 working days', 1),
(39, '2.2', 'Q', 'with no error', 5),
(40, '2.2', 'Q', 'with minor error', 3),
(41, '2.2', 'Q', 'with major error', 1),
(42, '2.2', 'E', '100%', 5),
(43, '2.2', 'E', '90-99.99%', 4),
(44, '2.2', 'E', '80-89.99%', 3),
(45, '2.2', 'E', '70-79.99%', 2),
(46, '2.2', 'E', 'below 70%', 1),
(47, '2.2', 'T', 'more than 4 working days', 5),
(48, '2.2', 'T', '4 working days', 4),
(49, '2.2', 'T', '3 working days', 3),
(50, '2.2', 'T', '2 working days', 2),
(51, '2.2', 'T', 'less than 2 working days', 1),
(52, '2.3', 'E', '100%', 5),
(53, '2.3', 'E', '90-99.99%', 4),
(54, '2.3', 'E', '80-89.99%', 3),
(55, '2.3', 'E', '70-79.99%', 2),
(56, '2.3', 'E', 'below 70%', 1),
(57, '2.3', 'T', '30 minutes', 5),
(58, '2.3', 'T', '45 minutes', 4),
(59, '2.3', 'T', '1 hour', 3),
(60, '2.3', 'T', '2 hours', 2),
(61, '2.3', 'T', '3 hours', 1),
(62, '2.4', 'E', '100%', 5),
(63, '2.4', 'E', '90-99.99%', 4),
(64, '2.4', 'E', '80-89.99%', 3),
(65, '2.4', 'E', '70-79.99%', 2),
(66, '2.4', 'E', 'below 70%', 1),
(67, '2.4', 'T', '4 hours', 5),
(68, '2.4', 'T', '6 hours', 4),
(69, '2.4', 'T', '1 working day', 3),
(70, '2.4', 'T', '2 working days', 2),
(71, '2.4', 'T', 'more than 2 working days', 1),
(72, '3.1', 'E', '100%', 5),
(73, '3.1', 'E', '90-99.99%', 4),
(74, '3.1', 'E', '80-89.99%', 3),
(75, '3.1', 'E', '70-79.99%', 2),
(76, '3.1', 'E', 'below 70%', 1),
(77, '3.1', 'T', '30 minutes', 5),
(78, '3.1', 'T', '45 minutes', 4),
(79, '3.1', 'T', '1 hour', 3),
(80, '3.1', 'T', '1 hour and 15 minutes', 2),
(81, '3.1', 'T', 'more than 1 hour and 15 minutes', 1),
(82, '3.2', 'Q', 'with no error', 5),
(83, '3.2', 'Q', 'with minor error', 3),
(84, '3.2', 'Q', 'with major error', 1),
(85, '3.2', 'E', '100%', 5),
(86, '3.2', 'E', '90-99.99%', 4),
(87, '3.2', 'E', '80-89.99%', 3),
(88, '3.2', 'E', '70-79.99%', 2),
(89, '3.2', 'E', 'below 70%', 1),
(90, '3.2', 'T', '1 hour', 5),
(91, '3.2', 'T', '2 hours', 4),
(92, '3.2', 'T', '3 hours', 3),
(93, '3.2', 'T', '4 hours', 2),
(94, '3.2', 'T', 'more than 4 hours', 1),
(95, '3.3', 'E', '100%', 5),
(96, '3.3', 'E', '90-99.99%', 4),
(97, '3.3', 'E', '80-89.99%', 3),
(98, '3.3', 'E', '70-79.99%', 2),
(99, '3.3', 'E', 'below 70%', 1),
(100, '3.3', 'T', '30 minutes', 5),
(101, '3.3', 'T', '45 minutes', 4),
(102, '3.3', 'T', '1 hour', 3),
(103, '3.3', 'T', '1 hour and 15 minutes', 2),
(104, '3.3', 'T', 'more than 1 hour and 15 minutes', 1),
(105, '3.4', 'E', '100%', 5),
(106, '3.4', 'E', '90-99.99%', 4),
(107, '3.4', 'E', '80-89.99%', 3),
(108, '3.4', 'E', '70-79.99%', 2),
(109, '3.4', 'E', 'below 70%', 1),
(110, '3.4', 'T', '4 hours', 5),
(111, '3.4', 'T', '6 hours', 4),
(112, '3.4', 'T', '1 working day', 3),
(113, '3.4', 'T', '2 working days', 2),
(114, '3.4', 'T', 'more than 2 working days', 1),
(115, '4.1', 'T', '30 minutes', 5),
(116, '4.1', 'T', '45 minutes', 4),
(117, '4.1', 'T', '1 hour', 3),
(118, '4.1', 'T', '1 hour and 15 minutes', 2),
(119, '4.1', 'T', 'more than 1 hour and 15 minutes', 1),
(120, '4.2', 'E', '100%', 5),
(121, '4.2', 'E', '90-99.99%', 4),
(122, '4.2', 'E', '80-89.99%', 3),
(123, '4.2', 'E', '70-79.99%', 2),
(124, '4.2', 'E', 'below 70%', 1),
(125, '4.2', 'T', '1 hour', 5),
(126, '4.2', 'T', '2 hours', 4),
(127, '4.2', 'T', '3 hours', 3),
(128, '4.2', 'T', '4 hours', 2),
(129, '4.2', 'T', 'more than 4 hours', 1),
(130, '4.3', 'Q', 'with no error', 5),
(131, '4.3', 'Q', 'with minor error', 3),
(132, '4.3', 'Q', 'with major error', 1),
(133, '4.3', 'E', '100%', 5),
(134, '4.3', 'E', '90-99.99%', 4),
(135, '4.3', 'E', '80-89.99%', 3),
(136, '4.3', 'E', '70-79.99%', 2),
(137, '4.3', 'E', 'below 70%', 1),
(138, '4.3', 'T', '30 minutes', 5),
(139, '4.3', 'T', '45 minutes', 4),
(140, '4.3', 'T', '1 hour', 3),
(141, '4.3', 'T', '1 hour and 15 minutes', 2),
(142, '4.3', 'T', 'more than 1 hour and 15 minutes', 1),
(143, '5.1', 'E', '100%', 5),
(144, '5.1', 'E', '90-99.99%', 4),
(145, '5.1', 'E', '80-89.99%', 3),
(146, '5.1', 'E', '70-79.99%', 2),
(147, '5.1', 'E', 'below 70%', 1),
(148, '5.1', 'T', '30 minutes', 5),
(149, '5.1', 'T', '45 minutes', 4),
(150, '5.1', 'T', '1 hour', 3),
(151, '5.1', 'T', '1 hour and 15 minutes', 2),
(152, '5.1', 'T', 'more than 1 hour and 15 minutes', 1),
(153, '5.2', 'E', '100%', 5),
(154, '5.2', 'E', '90-99.99%', 4),
(155, '5.2', 'E', '80-89.99%', 3),
(156, '5.2', 'E', '70-79.99%', 2),
(157, '5.2', 'E', 'below 70%', 1),
(158, '5.2', 'T', '30 minutes', 5),
(159, '5.2', 'T', '45 minutes', 4),
(160, '5.2', 'T', '1 hour', 3),
(161, '5.2', 'T', '1 hour and 15 minutes', 2),
(162, '5.2', 'T', '1 hour and 30 minutes', 1),
(163, '5.3', 'E', '100%', 5),
(164, '5.3', 'E', '90-99.99%', 4),
(165, '5.3', 'E', '80-89.99%', 3),
(166, '5.3', 'E', '70-79.99%', 2),
(167, '5.3', 'E', 'below 70%', 1),
(168, '5.3', 'T', 'prior to the schedule', 5),
(169, '5.3', 'T', 'as scheduled', 3),
(170, '5.3', 'T', 'beyond the schedule', 1),
(171, '6.1', 'E', '100%', 5),
(172, '6.1', 'E', '90-99.99%', 4),
(173, '6.1', 'E', '80-89.99%', 3),
(174, '6.1', 'E', '70-79.99%', 2),
(175, '6.1', 'E', 'below 70%', 1),
(176, '6.1', 'T', 'daily as scheduled', 5),
(177, '6.1', 'T', 'beyond schedule', 1),
(178, '6.2', 'E', '100%', 5),
(179, '6.2', 'E', '90-99.99%', 4),
(180, '6.2', 'E', '80-89.99%', 3),
(181, '6.2', 'E', '70-79.99%', 2),
(182, '6.2', 'E', 'below 70%', 1),
(183, '6.2', 'T', 'daily as scheduled', 5),
(184, '6.2', 'T', 'beyond schedule', 1),
(185, '6.3', 'E', '100%', 5),
(186, '6.3', 'E', '90-99.99%', 4),
(187, '6.3', 'E', '80-89.99%', 3),
(188, '6.3', 'E', '70-79.99%', 2),
(189, '6.3', 'E', 'below 70%', 1),
(190, '6.3', 'T', 'daily as scheduled', 5),
(191, '6.3', 'T', 'beyond schedule', 1),
(192, '6.4', 'E', '100%', 5),
(193, '6.4', 'E', '90-99.99%', 4),
(194, '6.4', 'E', '80-89.99%', 3),
(195, '6.4', 'E', '70-79.99%', 2),
(196, '6.4', 'E', 'below 70%', 1),
(197, '6.4', 'T', 'daily as scheduled', 5),
(198, '6.4', 'T', 'beyond schedule', 1),
(199, '7.1', 'E', '100%', 5),
(200, '7.1', 'E', '90-99.99%', 4),
(201, '7.1', 'E', '80-89.99%', 3),
(202, '7.1', 'E', '70-79.99%', 2),
(203, '7.1', 'E', 'below 70%', 1),
(204, '7.1', 'T', '30 minutes', 5),
(205, '7.1', 'T', '45 minutes', 4),
(206, '7.1', 'T', '1 hour', 3),
(207, '7.1', 'T', '1 hour and 15 minutes', 2),
(208, '7.1', 'T', 'more than 1 hour and 30 minutes', 1),
(209, '7.2', 'E', '100%', 5),
(210, '7.2', 'E', '90-99.99%', 4),
(211, '7.2', 'E', '80-89.99%', 3),
(212, '7.2', 'E', '70-79.99%', 2),
(213, '7.2', 'E', 'below 70%', 1),
(214, '7.2', 'T', '30 minutes', 5),
(215, '7.2', 'T', '45 minutes', 4),
(216, '7.2', 'T', '1 hour', 3),
(217, '7.2', 'T', '1 hour and 15 minutes', 2),
(218, '7.2', 'T', 'more than 1 hour and 30 minutes', 1),
(219, '7.3', 'E', '100%', 5),
(220, '7.3', 'E', '90-99.99%', 4),
(221, '7.3', 'E', '80-89.99%', 3),
(222, '7.3', 'E', '70-79.99%', 2),
(223, '7.3', 'E', 'below 70%', 1),
(224, '7.3', 'T', '30 minutes', 5),
(225, '7.3', 'T', '45 minutes', 4),
(226, '7.3', 'T', '1 hour', 3),
(227, '7.3', 'T', '1 hour and 15 minutes', 2),
(228, '7.3', 'T', 'more than 1 hour and 30 minutes', 1),
(229, '8.1', 'Q', 'with no error', 5),
(230, '8.1', 'Q', 'with minor error', 3),
(231, '8.1', 'Q', 'with major error', 1),
(232, '8.1', 'E', '100%', 5),
(233, '8.1', 'E', '90-99.99%', 4),
(234, '8.1', 'E', '80-89.99%', 3),
(235, '8.1', 'E', '70-79.99%', 2),
(236, '8.1', 'E', 'below 70%', 1),
(237, '8.1', 'T', 'more than 2 days before the deadline', 5),
(238, '8.1', 'T', '1-2 days before the deadline', 4),
(239, '8.1', 'T', 'on the deadline', 3),
(240, '8.1', 'T', '1-2 days beyond the deadline', 2),
(241, '8.1', 'T', 'more than 2 days beyond the deadline', 1),
(242, '8.2', 'Q', 'with no error', 5),
(243, '8.2', 'Q', 'with minor error', 3),
(244, '8.2', 'Q', 'with major error', 1),
(245, '8.2', 'E', '100%', 5),
(246, '8.2', 'E', '90-99.99%', 4),
(247, '8.2', 'E', '80-89.99%', 3),
(248, '8.2', 'E', '70-79.99%', 2),
(249, '8.2', 'E', 'below 70%', 1),
(250, '8.2', 'T', 'more than 2 days before the deadline', 5),
(251, '8.2', 'T', '1-2 days before the deadline', 4),
(252, '8.2', 'T', 'on the deadline', 3),
(253, '8.2', 'T', '1-2 days beyond the deadline', 2),
(254, '8.2', 'T', 'more than 2 days beyond the deadline', 1),
(255, '8.3', 'Q', 'with no error', 5),
(256, '8.3', 'Q', 'with minor error', 3),
(257, '8.3', 'Q', 'with major error', 1),
(258, '8.3', 'E', '100%', 5),
(259, '8.3', 'E', '90-99.99%', 4),
(260, '8.3', 'E', '80-89.99%', 3),
(261, '8.3', 'E', '70-79.99%', 2),
(262, '8.3', 'E', 'below 70%', 1),
(263, '8.3', 'T', 'more than 2 days before the deadline', 5),
(264, '8.3', 'T', '1-2 days before the deadline', 4),
(265, '8.3', 'T', 'on the deadline', 3),
(266, '8.3', 'T', '1-2 days beyond the deadline', 2),
(267, '8.3', 'T', 'more than 2 days beyond the deadline', 1),
(268, '8.4', 'Q', 'with no error', 5),
(269, '8.4', 'Q', 'with minor error', 3),
(270, '8.4', 'Q', 'with major error', 1),
(271, '8.4', 'E', '100%', 5),
(272, '8.4', 'E', '90-99.99%', 4),
(273, '8.4', 'E', '80-89.99%', 3),
(274, '8.4', 'E', '70-79.99%', 2),
(275, '8.4', 'E', 'below 70%', 1),
(276, '8.4', 'T', 'more than 2 days before the deadline', 5),
(277, '8.4', 'T', '1-2 days before the deadline', 4),
(278, '8.4', 'T', 'on the deadline', 3),
(279, '8.4', 'T', '1-2 days beyond the deadline', 2),
(280, '8.4', 'T', 'more than 2 days beyond the deadline', 1),
(281, '8.5', 'Q', 'with no error', 5),
(282, '8.5', 'Q', 'with minor error', 3),
(283, '8.5', 'Q', 'with major error', 1),
(284, '8.5', 'E', '100%', 5),
(285, '8.5', 'E', '90-99.99%', 4),
(286, '8.5', 'E', '80-89.99%', 3),
(287, '8.5', 'E', '70-79.99%', 2),
(288, '8.5', 'E', 'below 70%', 1),
(289, '8.5', 'T', 'more than 2 days before the deadline', 5),
(290, '8.5', 'T', '1-2 days before the deadline', 4),
(291, '8.5', 'T', 'on the deadline', 3),
(292, '8.5', 'T', '1-2 days beyond the deadline', 2),
(293, '8.5', 'T', 'more than 2 days beyond the deadline', 1),
(294, '8.6', 'Q', 'with no error', 5),
(295, '8.6', 'Q', 'with minor error', 3),
(296, '8.6', 'Q', 'with major error', 1),
(297, '8.6', 'E', '100%', 5),
(298, '8.6', 'E', '90-99.99%', 4),
(299, '8.6', 'E', '80-89.99%', 3),
(300, '8.6', 'E', '70-79.99%', 2),
(301, '8.6', 'E', 'below 70%', 1),
(302, '8.6', 'T', 'more than 2 days before the deadline', 5),
(303, '8.6', 'T', '1-2 days before the deadline', 4),
(304, '8.6', 'T', 'on the deadline', 3),
(305, '8.6', 'T', '1-2 days beyond the deadline', 2),
(306, '8.6', 'T', 'more than 2 days beyond the deadline', 1),
(307, '8.7', 'Q', 'with no error', 5),
(308, '8.7', 'Q', 'with minor error', 3),
(309, '8.7', 'Q', 'with major error', 1),
(310, '8.7', 'E', '100%', 5),
(311, '8.7', 'E', '90-99.99%', 4),
(312, '8.7', 'E', '80-89.99%', 3),
(313, '8.7', 'E', '70-79.99%', 2),
(314, '8.7', 'E', 'below 70%', 1),
(315, '8.7', 'T', 'more than 2 days before the deadline', 5),
(316, '8.7', 'T', '1-2 days before the deadline', 4),
(317, '8.7', 'T', 'on the deadline', 3),
(318, '8.7', 'T', '1-2 days beyond the deadline', 2),
(319, '8.7', 'T', 'more than 2 days beyond the deadline', 1),
(320, '8.8', 'Q', 'with no error', 5),
(321, '8.8', 'Q', 'with minor error', 3),
(322, '8.8', 'Q', 'with major error', 1),
(323, '8.8', 'E', '100%', 5),
(324, '8.8', 'E', '90-99.99%', 4),
(325, '8.8', 'E', '80-89.99%', 3),
(326, '8.8', 'E', '70-79.99%', 2),
(327, '8.8', 'E', 'below 70%', 1),
(328, '8.8', 'T', 'more than 2 days before the deadline', 5),
(329, '8.8', 'T', '1-2 days before the deadline', 4),
(330, '8.8', 'T', 'on the deadline', 3),
(331, '8.8', 'T', '1-2 days beyond the deadline', 2),
(332, '8.8', 'T', 'more than 2 days beyond the deadline', 1),
(333, '9.1', 'Q', 'with no error', 5),
(334, '9.1', 'Q', 'with minor error', 3),
(335, '9.1', 'Q', 'with major error', 1),
(336, '9.1', 'E', '100%', 5),
(337, '9.1', 'E', '90-99.99%', 4),
(338, '9.1', 'E', '80-89.99%', 3),
(339, '9.1', 'E', '70-79.99%', 2),
(340, '9.1', 'E', 'below 70%', 1),
(341, '9.1', 'T', '30 minutes', 5),
(342, '9.1', 'T', '45 minutes', 4),
(343, '9.1', 'T', '1 hour', 3),
(344, '9.1', 'T', '1 hour and 15 minutes', 2),
(345, '9.1', 'T', '1 hour and 30 minutes', 1),
(346, '9.2', 'Q', 'with no error', 5),
(347, '9.2', 'Q', 'with minor error', 3),
(348, '9.2', 'Q', 'with major error', 1),
(349, '9.2', 'E', '100%', 5),
(350, '9.2', 'E', '90-99.99%', 4),
(351, '9.2', 'E', '80-89.99%', 3),
(352, '9.2', 'E', '70-79.99%', 2),
(353, '9.2', 'E', 'below 70%', 1),
(354, '9.2', 'T', '30 minutes', 5),
(355, '9.2', 'T', '45 minutes', 4),
(356, '9.2', 'T', '1 hour', 3),
(357, '9.2', 'T', '1 hour and 15 minutes', 2),
(358, '9.2', 'T', '1 hour and 30 minutes', 1),
(359, '9.3', 'Q', 'with no error', 5),
(360, '9.3', 'Q', 'with minor error', 3),
(361, '9.3', 'Q', 'with major error', 1),
(362, '9.3', 'E', '100%', 5),
(363, '9.3', 'E', '90-99.99%', 4),
(364, '9.3', 'E', '80-89.99%', 3),
(365, '9.3', 'E', '70-79.99%', 2),
(366, '9.3', 'E', 'below 70%', 1),
(367, '9.3', 'T', '30 minutes', 5),
(368, '9.3', 'T', '45 minutes', 4),
(369, '9.3', 'T', '1 hour', 3),
(370, '9.3', 'T', '1 hour and 15 minutes', 2),
(371, '9.3', 'T', '1 hour and 30 minutes', 1),
(372, '9.4', 'Q', 'with no error', 5),
(373, '9.4', 'Q', 'with minor error', 3),
(374, '9.4', 'Q', 'with major error', 1),
(375, '9.4', 'E', '100%', 5),
(376, '9.4', 'E', '90-99.99%', 4),
(377, '9.4', 'E', '80-89.99%', 3),
(378, '9.4', 'E', '70-79.99%', 2),
(379, '9.4', 'E', 'below 70%', 1),
(380, '9.4', 'T', '30 minutes', 5),
(381, '9.4', 'T', '45 minutes', 4),
(382, '9.4', 'T', '1 hour', 3),
(383, '9.4', 'T', '1 hour and 15 minutes', 2),
(384, '9.4', 'T', '1 hour and 30 minutes', 1),
(385, '9.5', 'Q', 'with no error', 5),
(386, '9.5', 'Q', 'with minor error', 3),
(387, '9.5', 'Q', 'with major error', 1),
(388, '9.5', 'E', '100%', 5),
(389, '9.5', 'E', '90-99.99%', 4),
(390, '9.5', 'E', '80-89.99%', 3),
(391, '9.5', 'E', '70-79.99%', 2),
(392, '9.5', 'E', 'below 70%', 1),
(393, '9.5', 'T', '30 minutes', 5),
(394, '9.5', 'T', '45 minutes', 4),
(395, '9.5', 'T', '1 hour', 3),
(396, '9.5', 'T', '1 hour and 15 minutes', 2),
(397, '9.5', 'T', '1 hour and 30 minutes', 1),
(398, '9.6', 'E', '100%', 5),
(399, '9.6', 'E', '90-99.99%', 4),
(400, '9.6', 'E', '80-89.99%', 3),
(401, '9.6', 'E', '70-79.99%', 2),
(402, '9.6', 'E', 'below 70%', 1),
(403, '9.6', 'T', '30 minutes', 5),
(404, '9.6', 'T', '45 minutes', 4),
(405, '9.6', 'T', '1 hour', 3),
(406, '9.6', 'T', '1 hour and 15 minutes', 2),
(407, '9.6', 'T', '1 hour and 30 minutes', 1),
(408, '9.7', 'Q', 'with no error', 5),
(409, '9.7', 'Q', 'with minor error', 3),
(410, '9.7', 'Q', 'with major error', 1),
(411, '9.7', 'E', '100%', 5),
(412, '9.7', 'E', '90-99.99%', 4),
(413, '9.7', 'E', '80-89.99%', 3),
(414, '9.7', 'E', '70-79.99%', 2),
(415, '9.7', 'E', 'below 70%', 1),
(416, '9.7', 'T', '30 minutes', 5),
(417, '9.7', 'T', '45 minutes', 4),
(418, '9.7', 'T', '1 hour', 3),
(419, '9.7', 'T', '1 hour and 15 minutes', 2),
(420, '9.7', 'T', '1 hour and 30 minutes', 1),
(421, '9.8', 'Q', 'with no error', 5),
(422, '9.8', 'Q', 'with minor error', 3),
(423, '9.8', 'Q', 'with major error', 1),
(424, '9.8', 'E', '100%', 5),
(425, '9.8', 'E', '90-99.99%', 4),
(426, '9.8', 'E', '80-89.99%', 3),
(427, '9.8', 'E', '70-79.99%', 2),
(428, '9.8', 'E', 'below 70%', 1),
(429, '9.8', 'T', 'more than 2 days before the deadline', 5),
(430, '9.8', 'T', '1-2 days before the deadline', 4),
(431, '9.8', 'T', 'on the deadline', 3),
(432, '9.8', 'T', '1-2 days beyond the deadline', 2),
(433, '9.8', 'T', 'more than 2 days beyond the deadline', 1),
(434, '9.9', 'Q', 'with no error', 5),
(435, '9.9', 'Q', 'with minor error', 3),
(436, '9.9', 'Q', 'with major error', 1),
(437, '9.9', 'E', '100%', 5),
(438, '9.9', 'E', '90-99.99%', 4),
(439, '9.9', 'E', '80-89.99%', 3),
(440, '9.9', 'E', '70-79.99%', 2),
(441, '9.9', 'E', 'below 70%', 1),
(442, '9.9', 'T', 'more than 2 days before the deadline', 5),
(443, '9.9', 'T', '1-2 days before the deadline', 4),
(444, '9.9', 'T', 'on the deadline', 3),
(445, '9.9', 'T', '1-2 days beyond the deadline', 2),
(446, '9.9', 'T', 'more than 2 days beyond the deadline', 1),
(447, '10.1', 'E', '100%', 5),
(448, '10.1', 'E', '90-99.99%', 4),
(449, '10.1', 'E', '80-89.99%', 3),
(450, '10.1', 'E', '70-79.99%', 2),
(451, '10.1', 'E', 'below 70%', 1),
(452, '10.1', 'T', 'weekly', 5),
(453, '10.1', 'T', 'twice a month', 4),
(454, '10.1', 'T', 'monthly', 3),
(455, '10.1', 'T', 'quarterly', 2),
(456, '10.1', 'T', 'semi-annually', 1),
(457, '10.2', 'E', '100%', 5),
(458, '10.2', 'E', '90-99.99%', 4),
(459, '10.2', 'E', '80-89.99%', 3),
(460, '10.2', 'E', '70-79.99%', 2),
(461, '10.2', 'E', 'below 70%', 1),
(462, '10.2', 'T', 'weekly', 5),
(463, '10.2', 'T', 'twice a month', 4),
(464, '10.2', 'T', 'monthly', 3),
(465, '10.2', 'T', 'quarterly', 2),
(466, '10.2', 'T', 'semi-annually', 1),
(467, '10.3', 'E', '100%', 5),
(468, '10.3', 'E', '90-99.99%', 4),
(469, '10.3', 'E', '80-89.99%', 3),
(470, '10.3', 'E', '70-79.99%', 2),
(471, '10.3', 'E', 'below 70%', 1),
(473, '10.3', 'T', 'quarterly', 5),
(474, '10.3', 'T', 'semi-annually', 1),
(475, '10.4', 'E', '100%', 5),
(476, '10.4', 'E', '90-99.99%', 4),
(477, '10.4', 'E', '80-89.99%', 3),
(478, '10.4', 'E', '70-79.99%', 2),
(479, '10.4', 'E', 'below 70%', 1),
(480, '10.4', 'T', 'weekly', 5),
(481, '10.4', 'T', 'twice a month', 4),
(482, '10.4', 'T', 'monthly', 3),
(483, '10.4', 'T', 'quarterly', 2),
(484, '10.4', 'T', 'semi-annually', 1),
(485, '10.5', 'E', '100%', 5),
(486, '10.5', 'E', '90-99.99%', 4),
(487, '10.5', 'E', '80-89.99%', 3),
(488, '10.5', 'E', '70-79.99%', 2),
(489, '10.5', 'E', 'below 70%', 1),
(490, '10.5', 'T', '30 minutes', 5),
(491, '10.5', 'T', '45 minutes', 4),
(492, '10.5', 'T', '1 hour', 3),
(493, '10.5', 'T', '1 hour and 15 minutes', 2),
(494, '10.5', 'T', 'more than 1 hour and 15 minutes', 1),
(495, '10.6', 'E', '100%', 5),
(496, '10.6', 'E', '90-99.99%', 4),
(497, '10.6', 'E', '80-89.99%', 3),
(498, '10.6', 'E', '70-79.99%', 2),
(499, '10.6', 'E', 'below 70%', 1),
(500, '10.6', 'T', 'daily', 5),
(501, '10.6', 'T', 'weekly', 4),
(502, '10.6', 'T', 'monthly', 3),
(503, '10.6', 'T', 'quarterly', 2),
(504, '10.6', 'T', 'semi-annually', 1),
(505, '10.7', 'Q', 'best quality', 5),
(506, '10.7', 'Q', 'good quality', 3),
(507, '10.7', 'Q', 'poor quality', 1),
(508, '10.7', 'E', '100%', 5),
(509, '10.7', 'E', '90-99.99%', 4),
(510, '10.7', 'E', '80-89.99%', 3),
(511, '10.7', 'E', '70-79.99%', 2),
(512, '10.7', 'E', 'below 70%', 1),
(513, '10.7', 'T', 'weekly', 5),
(514, '10.7', 'T', 'twice a month', 4),
(515, '10.7', 'T', 'monthly', 3),
(516, '10.7', 'T', 'quarterly', 2),
(517, '10.7', 'T', 'semi-annually', 1),
(518, '10.8', 'E', '100%', 5),
(519, '10.8', 'E', '90-99.99%', 4),
(520, '10.8', 'E', '80-89.99%', 3),
(521, '10.8', 'E', '70-79.99%', 2),
(522, '10.8', 'E', 'below 70%', 1),
(523, '10.8', 'T', 'weekly', 5),
(524, '10.8', 'T', 'twice a month', 4),
(525, '10.8', 'T', 'monthly', 3),
(526, '10.8', 'T', 'quarterly', 2),
(527, '10.8', 'T', 'semi-annually', 1),
(528, '10.9', 'E', '100%', 5),
(529, '10.9', 'E', '90-99.99%', 4),
(530, '10.9', 'E', '80-89.99%', 3),
(531, '10.9', 'E', '70-79.99%', 2),
(532, '10.9', 'E', 'below 70%', 1),
(533, '10.9', 'T', 'weekly', 5),
(534, '10.9', 'T', 'twice a month', 4),
(535, '10.9', 'T', 'monthly', 3),
(536, '10.9', 'T', 'quarterly', 2),
(537, '10.9', 'T', 'semi-annually', 1),
(538, '11.1', 'E', '100%', 5),
(539, '11.1', 'E', '90-99.99%', 4),
(540, '11.1', 'E', '80-89.99%', 3),
(541, '11.1', 'E', '70-79.99%', 2),
(542, '11.1', 'E', 'below 70%', 1),
(543, '11.1', 'T', '30 minutes', 5),
(544, '11.1', 'T', '45 minutes', 4),
(545, '11.1', 'T', '1 hour', 3),
(546, '11.1', 'T', '1 hour and 15 minutes', 2),
(547, '11.1', 'T', '1 hour and 30 minutes', 1),
(548, '12.1', 'Q', 'with no error', 5),
(549, '12.1', 'Q', 'with minor error', 3),
(550, '12.1', 'Q', 'with major error', 1),
(551, '12.1', 'E', '100%', 5),
(552, '12.1', 'E', '90-99.99%', 4),
(553, '12.1', 'E', '80-89.99%', 3),
(554, '12.1', 'E', '70-79.99%', 2),
(555, '12.1', 'E', 'below 70%', 1),
(556, '12.1', 'T', '30 minutes', 5),
(557, '12.1', 'T', '45 minutes', 4),
(558, '12.1', 'T', '1 hour', 3),
(559, '12.1', 'T', '1 hour and 15 minutes', 2),
(560, '12.1', 'T', '1 hour and 30 minutes', 1),
(561, '13.1', 'E', '100%', 5),
(562, '13.1', 'E', '90-99.99%', 4),
(563, '13.1', 'E', '80-89.99%', 3),
(564, '13.1', 'E', '70-79.99%', 2),
(565, '13.1', 'E', 'below 70%', 1),
(566, '13.1', 'T', '30 minutes', 5),
(567, '13.1', 'T', '45 minutes', 4),
(568, '13.1', 'T', '1 hour', 3),
(569, '13.1', 'T', '1 hour and 15 minutes', 2),
(570, '13.1', 'T', '1 hour and 30 minutes', 1),
(571, '13.2', 'Q', 'with no error', 5),
(572, '13.2', 'Q', 'with minor error', 3),
(573, '13.2', 'Q', 'with major error', 1),
(574, '13.2', 'E', '100%', 5),
(575, '13.2', 'E', '90-99.99%', 4),
(576, '13.2', 'E', '80-89.99%', 3),
(577, '13.2', 'E', '70-79.99%', 2),
(578, '13.2', 'E', 'below 70%', 1),
(579, '13.2', 'T', '30 minutes', 5),
(580, '13.2', 'T', '45 minutes', 4),
(581, '13.2', 'T', '1 hour', 3),
(582, '13.2', 'T', '1 hour and 15 minutes', 2),
(583, '13.2', 'T', '1 hour and 30 minutes', 1),
(584, '14.1', 'E', '100%', 5),
(585, '14.1', 'E', '90-99.99%', 4),
(586, '14.1', 'E', '80-89.99%', 3),
(587, '14.1', 'E', '70-79.99%', 2),
(588, '14.1', 'E', 'below 70%', 1),
(589, '14.1', 'T', '30 minutes', 5),
(590, '14.1', 'T', '45 minutes', 4),
(591, '14.1', 'T', '1 hour', 3),
(592, '14.1', 'T', '1 hour and 15 minutes', 2),
(593, '14.1', 'T', 'more than 1 hour and 30 minutes', 1),
(594, '14.2', 'E', '100%', 5),
(595, '14.2', 'E', '90-99.99%', 4),
(596, '14.2', 'E', '80-89.99%', 3),
(597, '14.2', 'E', '70-79.99%', 2),
(598, '14.2', 'E', 'below 70%', 1),
(599, '14.2', 'T', '30 minutes', 5),
(600, '14.2', 'T', '45 minutes', 4),
(601, '14.2', 'T', '1 hour', 3),
(602, '14.2', 'T', '1 hour and 15 minutes', 2),
(603, '14.2', 'T', 'more than 1 hour and 30 minutes', 1),
(604, '14.3', 'E', '100%', 5),
(605, '14.3', 'E', '90-99.99%', 4),
(606, '14.3', 'E', '80-89.99%', 3),
(607, '14.3', 'E', '70-79.99%', 2),
(608, '14.3', 'E', 'below 70%', 1),
(609, '14.3', 'T', '30 minutes', 5),
(610, '14.3', 'T', '45 minutes', 4),
(611, '14.3', 'T', '1 hour', 3),
(612, '14.3', 'T', '1 hour and 15 minutes', 2),
(613, '14.3', 'T', 'more than 1 hour and 30 minutes', 1),
(614, '4.1', 'E', '100%', 5),
(615, '4.1', 'E', '90-99.99%', 4),
(616, '4.1', 'E', '80-89.99%', 3),
(617, '4.1', 'E', '70-79.99%', 2),
(618, '4.1', 'E', 'below 70%', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `task_code` varchar(10) NOT NULL,
  `task_title` text NOT NULL,
  `output_category` varchar(255) DEFAULT NULL,
  `success_indicator` text DEFAULT NULL,
  `qet_quality` varchar(100) DEFAULT NULL,
  `qet_efficiency` varchar(100) DEFAULT NULL,
  `qet_timeliness` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `task_code`, `task_title`, `output_category`, `success_indicator`, `qet_quality`, `qet_efficiency`, `qet_timeliness`) VALUES
(1, '1.1', 'Wide Area Network (WAN), Local Area Network (LAN) and Telephone System Uptime a. Server and Network Monitoring Report b. ITSD Ticket c. Preventive Maintenance Checklist', 'Network Uptime', '100% of the WAN, LAN and telephone system connectivity were checked once a day.', '100%', 'once a day', 'N/A'),
(2, '1.2', 'Wide Area Network (WAN), Local Area Network (LAN) and Telephone System Uptime a. Server and Network Monitoring Report b. ITSD Ticket c. Preventive Maintenance Checklist', 'Network Uptime', '100% of the encountered WAN, LAN and telephone system connectivity error/s were resolved in 2 hours upon discovery.', '100%', '2 hours', 'N/A'),
(3, '1.3', 'Wide Area Network (WAN), Local Area Network (LAN) and Telephone System Uptime a. Server and Network Monitoring Report b. ITSD Ticket c. Preventive Maintenance Checklist', 'Network Uptime', '100% of the WAN, LAN and telephone system connectivity error/s that cannot be resolved were escalated to DITSO in 1 hour after initial check.', '100%', '1 hour', 'N/A'),
(4, '2.1', 'ICT Equipment Preventive Maintenance Plan Preventive Maintenance Schedule a. Preventive Maintenance Schedule b. Preventive Maintenance Report', 'Preventive Maintenance', '100% of the Computer Preventive Maintenance (PM) Notifications for both Hardware and Software were submitted to concerned Offices/Sections/Units for approval in 3 working days before the start of schedule.', '100%', '3 working days', 'N/A'),
(5, '2.2', 'ICT Equipment Preventive Maintenance Plan Preventive Maintenance Schedule a. Preventive Maintenance Schedule b. Preventive Maintenance Report', 'Preventive Maintenance', '100% of the Computer Preventive Maintenance (PM) Checklists were duly filled up and submitted to DITSO with minor error in 3 working days before the end of schedule.', '100%', '3 working days', 'minor error'),
(6, '2.3', 'ICT Equipment Preventive Maintenance Plan Preventive Maintenance Schedule a. Preventive Maintenance Schedule b. Preventive Maintenance Report', 'Preventive Maintenance', '100% of the issues encountered on Preventive Maintenance (PM) of ICT Equipment were reported/referred to DITSO for further assessment in 1 hour upon initial check.', '100%', '1 hour', 'N/A'),
(7, '2.4', 'ICT Equipment Preventive Maintenance Plan Preventive Maintenance Schedule a. Preventive Maintenance Schedule b. Preventive Maintenance Report', 'Preventive Maintenance', '100% of the problems encountered during PM were isolated and/or resolved in 1 working day upon initial check.', '100%', '1 working day', 'N/A'),
(8, '3.1', 'Resolved ICT Problems a. Job Sheet b. Help Desk Report c. ITSD Ticket', 'Resolved ICT Problems', '100% of the reported incidents were logged in the IT Help Desk and/or Job Sheet Logbook in 1 hour upon notification.', '100%', '1 hour', 'N/A'),
(9, '3.2', 'Resolved ICT Problems a. Job Sheet b. Help Desk Report c. ITSD Ticket', 'Resolved ICT Problems', '100% of the logged incidents and issues were investigated, troubleshot and/or referred to DITSO for review with minor error in 3 hours upon assignment of reference number/s.', '100%', '3 hours', 'minor error'),
(10, '3.3', 'Resolved ICT Problems a. Job Sheet b. Help Desk Report c. ITSD Ticket', 'Resolved ICT Problems', '100% of the reported problems that cannot be resolved were escalated to DITSO in 1 hour after initial check.', '100%', '1 hour', 'N/A'),
(11, '3.4', 'Resolved ICT Problems a. Job Sheet b. Help Desk Report c. ITSD Ticket', 'Resolved ICT Problems', '100% of the logged incidents were resolved in 1 working day after initial check.', '100%', '1 working day', 'N/A'),
(12, '4.1', 'Processed Application Systems and Software Installation/Update Requests a. Job Sheet b. Help Desk Report c. Application Systems Implementation Report', 'Application Systems', '100% of the requests for application systems and software installation/update were logged to IICN Logbook and forwarded to DITSO for review/approval in 1 hour upon receipt.', '100%', '1 hour', 'N/A'),
(13, '4.2', 'Processed Application Systems and Software Installation/Update Requests a. Job Sheet b. Help Desk Report c. Application Systems Implementation Report', 'Application Systems', '100% of the logged requests for application systems and software installation/update were acted upon the discretion of the DITSO in 3 hours after assignment of incident number.', '100%', '3 hours', 'N/A'),
(14, '4.3', 'Processed Application Systems and Software Installation/Update Requests a. Job Sheet b. Help Desk Report c. Application Systems Implementation Report', 'Application Systems', '100% of the logged requests for application systems and software installation/update were accomplished with minor error in 1 hour after initial check.', '100%', '1 hour', 'minor error'),
(15, '5.1', 'Processed ICT Service Requests a. Duly Accomplished Request Form b. ITSD Ticket c. Job Sheet d. Email Communication', 'ICT Service Requests', '100% of the requests for access to intranet, internet, and email were logged to IICN Logbook and forwarded to DITSO for review/approval in 1 hour upon receipt.', '100%', '1 hour', 'N/A'),
(16, '5.2', 'Processed ICT Service Requests a. Duly Accomplished Request Form b. ITSD Ticket c. Job Sheet d. Email Communication', 'ICT Service Requests', '100% of the requests for set-up of training room, computers and other IT equipment via Job Sheet/IT Service Desk/Memorandum/Email Communication were logged to Trainings/Webinar/Virtual Conference Logbook in 1 hour upon receipt.', '100%', '1 hour', 'N/A'),
(17, '5.3', 'Processed ICT Service Requests a. Duly Accomplished Request Form b. ITSD Ticket c. Job Sheet d. Email Communication', 'ICT Service Requests', '100% of the requests for setting-up of equipment for training, CPE, BAC livestreaming, online meetings, etc. were facilitated as scheduled.', '100%', 'as scheduled', 'N/A'),
(18, '6.1', 'Database Backup', 'Database Backup', '100% of the Biometric Database backup and maintenance were conducted daily as scheduled, at the discretion of the DITSO.', '100%', 'daily', 'as scheduled'),
(19, '6.2', 'Database Backup', 'Database Backup', '100% of the Biometric Database backups were transferred daily as scheduled to an external storage upon the completion of the full backup, at the discretion of the DITSO.', '100%', 'daily', 'as scheduled'),
(20, '6.3', 'Database Backup', 'Database Backup', '100% of the eNgas and e-Budget Database backup and maintenance were conducted daily as scheduled, at the discretion of the DITSO.', '100%', 'daily', 'as scheduled'),
(21, '6.4', 'Database Backup', 'Database Backup', '100% of the eNgas and e-Budget Database backups were transferred daily as scheduled to an external storage upon the completion of the full backup, at the discretion of the DITSO.', '100%', 'daily', 'as scheduled'),
(22, '7.1', 'Facilitated ICT Equipment and Software Acquisition and Disposal a. Duly Accomplished Request Form b. ITSD Ticket c. Inspection Report d. ICT Equipment Disposal Report', 'ICT Acquisition', '100% of the requests for specifications of IT equipment and software were logged to the Hardware and Software Purchase Request Form (HSPRF) Logbook and forwarded to DITSO for evaluation in 1 hour upon receipt.', '100%', '1 hour', 'N/A'),
(23, '7.2', 'Facilitated ICT Equipment and Software Acquisition and Disposal a. Duly Accomplished Request Form b. ITSD Ticket c. Inspection Report d. ICT Equipment Disposal Report', 'ICT Acquisition', '100% of the requests for inspection of newly delivered IT equipment and software were facilitated per discretion of the DITSO in 1 hour upon delivery.', '100%', '1 hour', 'N/A'),
(24, '7.3', 'Facilitated ICT Equipment and Software Acquisition and Disposal a. Duly Accomplished Request Form b. ITSD Ticket c. Inspection Report d. ICT Equipment Disposal Report', 'ICT Acquisition', '100% of the requests for inspection and preparation of ICT Equipment Disposal Report were executed per discretion of the DITSO in 1 hour.', '100%', '1 hour', 'N/A'),
(25, '8.1', 'Reports', 'Reports', '100% of the IT Equipment Inspection Reports were prepared and forwarded to DITSO for review upon delivery, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(26, '8.2', 'Reports', 'Reports', '100% of the Server and Network Monitoring Reports were updated and forwarded to DITSO for review, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(27, '8.3', 'Reports', 'Reports', '100% of the Preventive Maintenance Reports for Datacenter and Floor Distributors (Servers and Network Equipment) were accomplished and forwarded to DITSO for review, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(28, '8.4', 'Reports', 'Reports', '100% of the Preventive Maintenance Reports for Workstations were updated and forwarded to DITSO for review, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(29, '8.5', 'Reports', 'Reports', '100% of the Job Sheets were duly filled-up, encoded to the Help Desk Report, and forwarded to DITSO for review, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(30, '8.6', 'Reports', 'Reports', '100% of the Application Systems Implementation Reports were updated and forwarded to DITSO for review, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(31, '8.7', 'Reports', 'Reports', '100% of the ICT Equipment Inventory Reports were updated and forwarded to DITSO for review, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(32, '8.8', 'Reports', 'Reports', '100% of the ICT Software Inventory Reports were updated and forwarded to DITSO for review, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(33, '9.1', 'Procurement documents relating to ICT', 'Procurement', '100% of the duly accomplished ICT related Purchase Requests (PRs) and other procurement documents such as IT Requisition needing approval from IMS, PPMP, APP, Justification (if applicable), Certification with IMS approval (if applicable) were forwarded to DITSO with minor error in 1 hour upon receipt.', '100%', '1 hour', 'minor error'),
(34, '9.2', 'Procurement documents relating to ICT', 'Procurement', '100% of the Request for Quotation (RFQ) were pre-evaluated with minor error in 1 hour upon receipt.', '100%', '1 hour', 'minor error'),
(35, '9.3', 'Procurement documents relating to ICT', 'Procurement', '100% of the duly accomplished and pre-evaluated Request For Quotation (RFQ) were forwarded to DITSO with minor error in 1 hour upon receipt.', '100%', '1 hour', 'minor error'),
(36, '9.4', 'Procurement documents relating to ICT', 'Procurement', '100% of the Bidding Documents for Post Qualification were pre-evaluated with minor error in 1 hour upon receipt.', '100%', '1 hour', 'minor error'),
(37, '9.5', 'Procurement documents relating to ICT', 'Procurement', '100% of the duly accomplished and pre-evaluated Bidding Documents for Post Qualification were forwarded to DITSO with minor error in 1 hour upon receipt.', '100%', '1 hour', 'minor error'),
(38, '9.6', 'Procurement documents relating to ICT', 'Procurement', '100% of the Duly accomplished IT Evaluation Slips and Post Qualification Reports were logged to the Evaluation Slip and/or IOC Logbooks for release in 1 hour upon receipt.', '100%', '1 hour', 'N/A'),
(39, '9.7', 'Procurement documents relating to ICT', 'Procurement', '100% of the duly accomplished Memorandum Requests to Obligate (MRO) were forwarded to the DITSO with minor error in 1 hour upon receipt of the Notice of Award (NOA).', '100%', '1 hour', 'minor error'),
(40, '9.8', 'Procurement documents relating to ICT', 'Procurement', '100% of the Consolidated Market Survey for ICT related Software and Equipment were conducted with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(41, '9.9', 'Procurement documents relating to ICT', 'Procurement', '100% of the Consolidated Certification on Market Survey for ICT related Software and Equipment were forwarded to DITSO for review, with minor error on the deadline.', '100%', 'on deadline', 'minor error'),
(42, '10.1', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% fuel availability checks in the Power House were conducted monthly.', '100%', 'monthly', 'N/A'),
(43, '10.2', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% of the Generator Set Operation History inspection were conducted monthly.', '100%', 'monthly', 'N/A'),
(44, '10.3', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% on the Preventive Maintenance (PM) of the Air Conditioning Units for dirty air filters, clogged drainage, and failing thermostat were conducted quarterly.', '100%', 'quarterly', 'N/A'),
(45, '10.4', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% of the scheduled Battery check-up to Rack mounted On-line UPS in the Network Cabinets were conducted monthly.', '100%', 'monthly', 'N/A'),
(46, '10.5', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% of the issues encountered during the conduct of scheduled Rack-mounted on-line UPS tests for Battery check-up in the Network Cabinets were referred to DITSO in 1 hour upon initial check.', '100%', '1 hour', 'N/A'),
(47, '10.6', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% of the scheduled cleaning in the Network Facility were conducted monthly.', '100%', 'monthly', 'N/A'),
(48, '10.7', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% of checks, maintenance, and repairs were conducted on all network cables with good quality and performed monthly.', '100%', 'monthly', 'good quality'),
(49, '10.8', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% of checks for error alerts and/or tampering, along with maintenance and repair, were conducted on all Wireless Access Points (WAPs) monthly to ensure 24/7 operation.', '100%', 'monthly', 'N/A'),
(50, '10.9', 'Preventive Maintenance on ICT Equipment and Network Facility', 'Preventive Maintenance', '100% of checks for error alerts and/or tampering, along with maintenance and repair, were conducted on all CCTV cameras monthly to ensure 24/7 operation.', '100%', 'monthly', 'N/A'),
(51, '11.1', 'Processed various communications a. Logbooks', 'Communications', '100% of the documents and communications relating to ICT were logged properly into the appropriate logbook in 1 hour upon receipt.', '100%', '1 hour', 'N/A'),
(52, '12.1', 'IT Equipment Warranty Claims Inspection of IT Equipment', 'Warranty Claims', '100% of the defective/malfunctioning IT Equipment were inspected and reported to respective Suppliers via Email and/or Equipment Gatepass for Warranty Claims with minor error in 1 hour upon discovery.', '100%', '1 hour', 'minor error'),
(53, '13.1', 'Inspection of IT Equipment', 'Equipment Inspection', '100% of the received IT Equipment for inspection were logged into the Inspection Report on Equipment (IRE) Logbook in 1 hour.', '100%', '1 hour', 'N/A'),
(54, '13.2', 'Inspection of IT Equipment', 'Equipment Inspection', '100% of the logged equipment were inspected and issued an Inspection Report on Equipment (IRE) with minor error in 1 hour.', '100%', '1 hour', 'minor error'),
(55, '14.1', 'Processed requests for access to CCTV Footage and Public Address System Announcement', 'CCTV & PA Requests', '100% of the requests for copies of CCTV Footage due to incidents were forwarded to DITSO for review and approval in 1 hour upon receipt.', '100%', '1 hour', 'N/A'),
(56, '14.2', 'Processed requests for access to CCTV Footage and Public Address System Announcement', 'CCTV & PA Requests', '100% of the requests for Public Service Announcements via Public Address System were forwarded to DITSO for review and appropriate action in 1 hour upon receipt.', '100%', '1 hour', 'N/A'),
(57, '14.3', 'Processed requests for access to CCTV Footage and Public Address System Announcement', 'CCTV & PA Requests', '100% of the requests for Public Service Announcement via Public Address System were executed per discretion of the DITSO in 1 hour.', '100%', '1 hour', 'N/A');

-- --------------------------------------------------------

--
-- Table structure for table `task_accomplishments`
--

CREATE TABLE `task_accomplishments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `period_id` int(11) NOT NULL,
  `q_input` varchar(100) DEFAULT NULL,
  `e_input` varchar(100) DEFAULT NULL,
  `t_input` varchar(100) DEFAULT NULL,
  `q_rating` tinyint(4) DEFAULT NULL,
  `e_rating` tinyint(4) DEFAULT NULL,
  `t_rating` tinyint(4) DEFAULT NULL,
  `final_rating` decimal(3,2) DEFAULT NULL,
  `actual_accomplishment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_accomplishments`
--

INSERT INTO `task_accomplishments` (`id`, `user_id`, `task_id`, `period_id`, `q_input`, `e_input`, `t_input`, `q_rating`, `e_rating`, `t_rating`, `final_rating`, `actual_accomplishment`, `created_at`) VALUES
(1, 5, 1, 16, NULL, NULL, NULL, 5, 4, 4, NULL, '1.1: 100% of WAN, LAN and telephone system connectivity were checked at least once a day (Due: once a day)<br>1.2: 100% of WAN, LAN and telephone system connectivity error/s encountered were logged/recorded in 2 hours upon discovery or receipt of notification (Due: 2 hours)<br>1.3: 100% of WAN, LAN and telephone system connectivity error/s encountered were resolved in 4 hours upon discovery (Due: 4 hours)<br>1.4: 100% of the WAN, LAN and telephone system connectivity error/s that cannot be resolved were reported to the RITSO/IMS in 2 hours upon assessment and troubleshooting (Due: 2 hours)', '2026-02-25 03:27:02'),
(6, 5, 2, 16, NULL, NULL, NULL, 5, 5, 2, NULL, '2.1: Draft Preventive Maintenance Schedule of ICT equipment were submitted with minor revisions to the DE for approval on the deadline (Due: 5th working day of every quarter)<br>2.2: 100% of the affected offices were notified on the scheduled Preventive Maintenance of ICT equipment 2 working days prior to the schedule (Due: 2 working days)<br>2.3: 100% of the ICT equipment scheduled for Preventive Maintenance were completed as scheduled (Due: as scheduled)', '2026-02-25 03:40:20'),
(7, 5, 3, 16, NULL, NULL, NULL, 3, 4, 4, NULL, '3.1: 100% of the reported incidents were responded, assessed and logged/recorded in 2 hours upon notification (Due: 2 hours)<br>3.2: 100% of the reported incidents were resolved (or provided with recommendations) in 4 hours upon notification (Due: 4 hours)<br>3.3: 100% of the reported problems that cannot be resolved were escalated to the RITSO/IMS in 2 hours after assessment and troubleshooting (Due: 2 hours)', '2026-02-25 03:40:20'),
(8, 5, 4, 16, NULL, NULL, NULL, 4, 3, 4, NULL, '4.1: 100% of the requests for application systems and software installation/update were responded, assessed and logged/recorded in 2 hours upon receipt of the request form (Due: 2 hours)<br>4.2: 100% of the requests for application systems and software installation/update were processed in 4 hours upon receipt of the request form (Due: 4 hours)', '2026-02-25 03:40:20'),
(9, 5, 5, 16, NULL, NULL, NULL, 5, 5, 5, NULL, '5.1: 100% of the requests for internet and internal/external email access were evaluated in 4 hours upon receipt of the request form signed by the DE (Due: 4 hours)<br>5.2: 100% of the requests for internet and internal/external email access were logged to the IT Service Desk in 4 hours upon receipt of the request form (Due: 4 hours)<br>5.3: 100% of the requests for telephone units/telephone features activation were processed in 3 working days upon receipt of the request form approved by the DE (Due: 3 working days)<br>5.4: 100% of the requests for setting-up of equipment for training, CPE, BAC livestreaming, online meetings, etc. were prepared/facilitated as scheduled (Due: as scheduled)', '2026-02-25 03:40:20'),
(10, 5, 6, 16, NULL, NULL, NULL, 5, 4, 5, NULL, '6.1: 100% of the databases were backed-up twice a day (Due: twice a day (12 noon and after office hours))<br>6.2: 100% of the database backups were transferred to an external storage device every after daily backup (Due: every after daily backup)<br>6.3: 100% of the latest database backups were submitted to the RO on the deadline (Due: on the 16th day of the month)', '2026-02-25 03:40:20'),
(11, 5, 7, 16, NULL, NULL, NULL, 5, 5, 1, NULL, '7.1: 100% of the requests for IMS certification and/or specifications of ICT equipment and software were assessed, evaluated and forwarded to the DE for approval in 4 hours upon receipt of the request form (Due: 4 hours)<br>7.2: 100% of the requests for IMS certification and/or specifications of ICT equipment and software were logged to the IT Service Desk in 4 hours upon receipt of the request form approved by the DE (Due: 4 hours)<br>7.3: 100% of the requests for inspection of newly delivered ICT equipment and software were inspected and issued an Inspection Report in 3 working days (Due: 3 working days)<br>7.4: 100% of the requests for inspection of ICT equipment were inspected and issued a report for disposal in 3 working days (Due: 3 working days)', '2026-02-25 03:40:20'),
(12, 5, 8, 16, NULL, NULL, NULL, 5, 5, 5, NULL, '8.1: Server and Network Monitoring Reports were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.2: Preventive Maintenance Reports for Datacenter and Floor Distributors (Servers and Network Equipment) were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.3: Preventive Maintenance Reports for Workstations were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.4: Help Desk Reports were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.5: Application Systems Implementation Reports were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.6: ICT Equipment Inventory Reports were submitted to IMS by uploading them to the RITSO-IMS Collaboration Site with minor revisions on the deadline (Due: 3rd working day of the following month)<br>8.7: ICT Software Inventory Reports were submitted to IMS by uploading them to the RITSO-IMS Collaboration Site with minor revisions on the deadline (Due: 1st working day of every quarter)', '2026-02-25 03:40:20'),
(37, 5, 1, 7, NULL, NULL, NULL, 5, 5, 5, NULL, '100% of WAN, LAN and telephone system connectivity were checked at least <u>more than twice a day</u>', '2026-03-04 12:44:49'),
(38, 5, 2, 7, NULL, NULL, NULL, 5, 4, 4, NULL, '<u>90-99.99%</u> of WAN, LAN and telephone system connectivity error/s encountered were logged/recorded in <u>1 hour</u>s upon discovery or receipt of notification', '2026-03-04 12:44:49'),
(39, 5, 3, 7, NULL, NULL, NULL, 5, 5, 4, NULL, '100% of WAN, LAN and telephone system connectivity error/s encountered were resolved in <u>3 hours</u> upon discovery', '2026-03-04 12:44:49'),
(40, 5, 4, 7, NULL, NULL, NULL, 5, 5, 5, NULL, '100% of the WAN, LAN and telephone system connectivity error/s that cannot be resolved were reported to the RITSO/IMS in <u>less than 1 hour</u> upon assessment and troubleshooting', '2026-03-04 12:44:49'),
(41, 5, 5, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(42, 5, 6, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(43, 5, 7, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(44, 5, 8, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(45, 5, 9, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(46, 5, 10, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(47, 5, 11, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(48, 5, 12, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(49, 5, 13, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(50, 5, 14, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(51, 5, 15, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(52, 5, 16, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(53, 5, 17, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(54, 5, 18, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(55, 5, 19, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(56, 5, 20, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(57, 5, 21, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(58, 5, 22, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(59, 5, 23, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(60, 5, 24, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(61, 5, 25, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(62, 5, 26, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(63, 5, 27, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(64, 5, 28, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(65, 5, 29, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49'),
(66, 5, 30, 7, NULL, NULL, NULL, 0, 0, 0, NULL, '', '2026-03-04 12:44:49');

-- --------------------------------------------------------

--
-- Table structure for table `task_performance_standards`
--

CREATE TABLE `task_performance_standards` (
  `id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `rating_level` int(11) NOT NULL,
  `accomplishment_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `position` varchar(150) NOT NULL,
  `division` varchar(150) NOT NULL,
  `role` enum('admin','moderator','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `position`, `division`, `role`, `created_at`) VALUES
(1, 'Rey L. Patlunag', 'Information Technology Officer', 'ICT Unit', 'user', '2026-02-01 03:29:18'),
(2, 'Victoria June T. Felias', '', '', 'user', '2026-02-01 03:29:18'),
(3, 'Aulmonjay F. Romo', '', '', 'user', '2026-02-01 03:29:18'),
(4, 'Lykah W. Tiu', '', '', 'user', '2026-02-01 03:29:18'),
(5, 'JAN MARK S. GUIBONE', '', '', 'moderator', '2026-02-01 03:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `user_tasks`
--

CREATE TABLE `user_tasks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_tasks`
--

INSERT INTO `user_tasks` (`id`, `user_id`, `task_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(6, 1, 6),
(7, 1, 7),
(8, 1, 8),
(9, 1, 9),
(10, 1, 10),
(11, 1, 11),
(12, 1, 13),
(13, 1, 14),
(14, 1, 17),
(15, 1, 19),
(16, 1, 20),
(17, 1, 21),
(18, 1, 26),
(19, 1, 30),
(20, 1, 40),
(21, 1, 41),
(4, 1, 52),
(5, 1, 57),
(32, 2, 1),
(36, 2, 5),
(37, 2, 6),
(38, 2, 7),
(39, 2, 9),
(40, 2, 10),
(41, 2, 11),
(42, 2, 13),
(43, 2, 14),
(44, 2, 17),
(45, 2, 23),
(46, 2, 25),
(47, 2, 27),
(48, 2, 28),
(49, 2, 31),
(50, 2, 33),
(51, 2, 39),
(33, 2, 42),
(34, 2, 49),
(35, 2, 57),
(66, 3, 4),
(67, 3, 6),
(68, 3, 9),
(69, 3, 17),
(70, 3, 18),
(71, 3, 27),
(72, 3, 29),
(63, 3, 42),
(64, 3, 49),
(65, 3, 52),
(80, 4, 9),
(81, 4, 12),
(82, 4, 15),
(83, 4, 16),
(84, 4, 18),
(85, 4, 22),
(86, 4, 29),
(87, 4, 34),
(88, 4, 38),
(78, 4, 51),
(79, 4, 55),
(93, 5, 1),
(94, 5, 2),
(95, 5, 3),
(112, 5, 4),
(113, 5, 5),
(114, 5, 6),
(115, 5, 7),
(116, 5, 8),
(117, 5, 9),
(118, 5, 10),
(119, 5, 11),
(120, 5, 12),
(121, 5, 13),
(122, 5, 14),
(123, 5, 15),
(124, 5, 16),
(125, 5, 17),
(126, 5, 18),
(127, 5, 19),
(128, 5, 20),
(129, 5, 21),
(130, 5, 22),
(131, 5, 23),
(132, 5, 24),
(133, 5, 25),
(134, 5, 26),
(135, 5, 27),
(136, 5, 28),
(137, 5, 29),
(138, 5, 30),
(139, 5, 31),
(140, 5, 32),
(141, 5, 33),
(142, 5, 34),
(143, 5, 35),
(144, 5, 36),
(145, 5, 37),
(146, 5, 38),
(147, 5, 39),
(148, 5, 40),
(149, 5, 41),
(96, 5, 42),
(97, 5, 43),
(98, 5, 44),
(99, 5, 45),
(100, 5, 46),
(101, 5, 47),
(102, 5, 48),
(103, 5, 49),
(104, 5, 50),
(105, 5, 51),
(106, 5, 52),
(107, 5, 53),
(108, 5, 54),
(109, 5, 55),
(110, 5, 56),
(111, 5, 57);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login_periods`
--
ALTER TABLE `login_periods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rating_matrix`
--
ALTER TABLE `rating_matrix`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `task_code` (`task_code`);

--
-- Indexes for table `task_accomplishments`
--
ALTER TABLE `task_accomplishments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`task_id`,`period_id`),
  ADD KEY `task_id` (`task_id`),
  ADD KEY `period_id` (`period_id`);

--
-- Indexes for table `task_performance_standards`
--
ALTER TABLE `task_performance_standards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_id` (`task_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `full_name` (`full_name`);

--
-- Indexes for table `user_tasks`
--
ALTER TABLE `user_tasks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`task_id`),
  ADD KEY `task_id` (`task_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login_periods`
--
ALTER TABLE `login_periods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `rating_matrix`
--
ALTER TABLE `rating_matrix`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=619;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `task_accomplishments`
--
ALTER TABLE `task_accomplishments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `task_performance_standards`
--
ALTER TABLE `task_performance_standards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_tasks`
--
ALTER TABLE `user_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=157;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `task_accomplishments`
--
ALTER TABLE `task_accomplishments`
  ADD CONSTRAINT `task_accomplishments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `task_accomplishments_ibfk_2` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`),
  ADD CONSTRAINT `task_accomplishments_ibfk_3` FOREIGN KEY (`period_id`) REFERENCES `login_periods` (`id`);

--
-- Constraints for table `task_performance_standards`
--
ALTER TABLE `task_performance_standards`
  ADD CONSTRAINT `task_performance_standards_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`);

--
-- Constraints for table `user_tasks`
--
ALTER TABLE `user_tasks`
  ADD CONSTRAINT `user_tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_tasks_ibfk_2` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
