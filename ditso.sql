-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 08, 2026 at 10:04 AM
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
-- Database: `ditso`
--
CREATE DATABASE IF NOT EXISTS `ditso` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ditso`;

-- --------------------------------------------------------

--
-- Table structure for table `ditso_rating_matrix`
--

DROP TABLE IF EXISTS `ditso_rating_matrix`;
CREATE TABLE `ditso_rating_matrix` (
  `id` int(11) NOT NULL,
  `success_indicator` varchar(255) DEFAULT NULL,
  `category` char(1) DEFAULT NULL,
  `input_value` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `major_final_outputs`
--

DROP TABLE IF EXISTS `major_final_outputs`;
CREATE TABLE `major_final_outputs` (
  `mfo_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `related_docs` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `major_final_outputs`
--

INSERT INTO `major_final_outputs` (`mfo_id`, `title`, `description`, `related_docs`) VALUES
(1, 'Wide Area Network (WAN), Local Area Network (LAN) and Telephone System Uptime', NULL, 'Server and Network Monitoring Report, ITSD Ticket'),
(2, 'ICT Equipment Preventive Maintenance Plan', NULL, 'Preventive Maintenance Schedule, Preventive Maintenance Report'),
(3, 'Resolved ICT Problems', NULL, 'Job Sheet, Help Desk Report, ITSD Ticket'),
(4, 'Processed Application Systems and Software Installation/Update Requests', NULL, 'Job Sheet, Help Desk Report'),
(5, 'Processed ICT Service Requests', NULL, 'Duly Accomplished Request Form, ITSD Ticket, Job Sheet'),
(6, 'Database Backup', NULL, 'N/A'),
(7, 'Facilitated ICT Equipment and Software Acquisition and Disposal', NULL, 'Duly Accomplished Request Form, ITSD Ticket, Inspection Report, ICT Equipment Disposal Report'),
(8, 'Reports', NULL, 'Various Reports');

-- --------------------------------------------------------

--
-- Table structure for table `other_functions`
--

DROP TABLE IF EXISTS `other_functions`;
CREATE TABLE `other_functions` (
  `of_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `related_docs` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `other_functions`
--

INSERT INTO `other_functions` (`of_id`, `title`, `related_docs`) VALUES
(1, 'BAC – TWG Evaluation', 'BAC – TWG Evaluation Sheet, Post – Qualification Report');

-- --------------------------------------------------------

--
-- Table structure for table `other_performance_ratings`
--

DROP TABLE IF EXISTS `other_performance_ratings`;
CREATE TABLE `other_performance_ratings` (
  `opr_id` int(11) NOT NULL,
  `osi_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `quality` varchar(50) DEFAULT NULL,
  `efficiency` varchar(50) DEFAULT NULL,
  `timeliness` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `other_performance_ratings`
--

INSERT INTO `other_performance_ratings` (`opr_id`, `osi_id`, `rating`, `quality`, `efficiency`, `timeliness`) VALUES
(1, 1, 5, 'with no revisions', '100%', 'more than 2 days before the deadline'),
(2, 1, 4, 'N/A', '90-99.99%', '1-2 days before the deadline'),
(3, 1, 3, 'with minor revisions', '80-89.99%', 'on the deadline'),
(4, 1, 2, 'N/A', '70-79.99%', '1-2 days beyond the deadline'),
(5, 1, 1, 'with major revisions', 'below 70%', 'more than 2 days beyond the deadline'),
(6, 2, 5, 'with no revisions', '100%', 'more than 2 days before the deadline'),
(7, 2, 4, 'N/A', '90-99.99%', '1-2 days before the deadline'),
(8, 2, 3, 'with minor revisions', '80-89.99%', 'on the deadline'),
(9, 2, 2, 'N/A', '70-79.99%', '1-2 days beyond the deadline'),
(10, 2, 1, 'with major revisions', 'below 70%', 'more than 2 days beyond the deadline');

-- --------------------------------------------------------

--
-- Table structure for table `other_success_indicators`
--

DROP TABLE IF EXISTS `other_success_indicators`;
CREATE TABLE `other_success_indicators` (
  `osi_id` int(11) NOT NULL,
  `of_id` int(11) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `due_date_timeline` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `other_success_indicators`
--

INSERT INTO `other_success_indicators` (`osi_id`, `of_id`, `code`, `description`, `due_date_timeline`) VALUES
(1, 1, '9.1', '100% of the Requests for Quotation (RFQ) concerning ICT resources (goods) and services were issued evaluation reports with minor revisions on the deadline', '7 calendar days upon receipt or after the opening of bids'),
(2, 1, '9.2', '100% of the Contracts under Competitive Bidding concerning ICT resources (goods) and services were issued evaluation reports with minor revisions on the deadline', '7 calendar days upon receipt or after the opening of bids');

-- --------------------------------------------------------

--
-- Table structure for table `performance_ratings`
--

DROP TABLE IF EXISTS `performance_ratings`;
CREATE TABLE `performance_ratings` (
  `pr_id` int(11) NOT NULL,
  `si_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `quality` varchar(50) DEFAULT NULL,
  `efficiency` varchar(50) DEFAULT NULL,
  `timeliness` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `performance_ratings`
--

INSERT INTO `performance_ratings` (`pr_id`, `si_id`, `rating`, `quality`, `efficiency`, `timeliness`) VALUES
(1, 1, 5, 'N/A', '100%', 'more than twice a day'),
(2, 1, 4, 'N/A', '90-99.99%', 'twice a day'),
(3, 1, 3, 'N/A', '80-89.99%', 'once a day'),
(4, 1, 2, 'N/A', '70-79.99%', 'N/A'),
(5, 1, 1, 'N/A', 'below 70%', 'not checked'),
(6, 2, 5, 'N/A', '100%', 'less than 1 hour'),
(7, 2, 4, 'N/A', '90-99.99%', '1 hour'),
(8, 2, 3, 'N/A', '80-89.99%', '2 hour'),
(9, 2, 2, 'N/A', '70-79.99%', '3 hour'),
(10, 2, 1, 'N/A', 'below 70%', 'beyond 3 hours'),
(11, 3, 5, 'N/A', '100%', 'less than 3 hours'),
(12, 3, 4, 'N/A', '90-99.99%', '3 hours'),
(13, 3, 3, 'N/A', '80-89.99%', '4 hours'),
(14, 3, 2, 'N/A', '70-79.99%', '5 hours'),
(15, 3, 1, 'N/A', 'below 70%', 'beyond 5 hours'),
(16, 4, 5, 'N/A', '100%', 'less than 1 hour'),
(17, 4, 4, 'N/A', '90-99.99%', '1 hour'),
(18, 4, 3, 'N/A', '80-89.99%', '2 hours'),
(19, 4, 2, 'N/A', '70-79.99%', '3 hours'),
(20, 4, 1, 'N/A', 'below 70%', 'beyond 3 hours');

-- --------------------------------------------------------

--
-- Table structure for table `success_indicators`
--

DROP TABLE IF EXISTS `success_indicators`;
CREATE TABLE `success_indicators` (
  `si_id` int(11) NOT NULL,
  `mfo_id` int(11) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `due_date_timeline` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `success_indicators`
--

INSERT INTO `success_indicators` (`si_id`, `mfo_id`, `code`, `description`, `due_date_timeline`) VALUES
(1, 1, '1.1', '100% of WAN, LAN and telephone system connectivity were checked at least once a day', 'once a day'),
(2, 1, '1.2', '100% of WAN, LAN and telephone system connectivity error/s encountered were logged/recorded in 2 hours upon discovery or receipt of notification', '2 hours'),
(3, 1, '1.3', '100% of WAN, LAN and telephone system connectivity error/s encountered were resolved in 4 hours upon discovery', '4 hours'),
(4, 1, '1.4', '100% of the WAN, LAN and telephone system connectivity error/s that cannot be resolved were reported to the RITSO/IMS in 2 hours upon assessment and troubleshooting', '2 hours'),
(5, 2, '2.1', 'Draft Preventive Maintenance Schedule of ICT equipment were submitted with minor revisions to the DE for approval on the deadline', '5th working day of every quarter'),
(6, 2, '2.2', '100% of the affected offices were notified on the scheduled Preventive Maintenance of ICT equipment 2 working days prior to the schedule', '2 working days'),
(7, 2, '2.3', '100% of the ICT equipment scheduled for Preventive Maintenance were completed as scheduled', 'as scheduled'),
(8, 3, '3.1', '100% of the reported incidents were responded, assessed and logged/recorded in 2 hours upon notification', '2 hours'),
(9, 3, '3.2', '100% of the reported incidents were resolved (or provided with recommendations) in 4 hours upon notification', '4 hours'),
(10, 3, '3.3', '100% of the reported problems that cannot be resolved were escalated to the RITSO/IMS in 2 hours after assessment and troubleshooting', '2 hours'),
(11, 4, '4.1', '100% of the requests for application systems and software installation/update were responded, assessed and logged/recorded in 2 hours upon receipt of the request form', '2 hours'),
(12, 4, '4.2', '100% of the requests for application systems and software installation/update were processed in 4 hours upon receipt of the request form', '4 hours'),
(13, 5, '5.1', '100% of the requests for internet and internal/external email access were evaluated in 4 hours upon receipt of the request form signed by the DE', '4 hours'),
(14, 5, '5.2', '100% of the requests for internet and internal/external email access were logged to the IT Service Desk in 4 hours upon receipt of the request form', '4 hours'),
(15, 5, '5.3', '100% of the requests for telephone units/telephone features activation were processed in 3 working days upon receipt of the request form approved by the DE', '3 working days'),
(16, 5, '5.4', '100% of the requests for setting-up of equipment for training, CPE, BAC livestreaming, online meetings, etc. were prepared/facilitated as scheduled', 'as scheduled'),
(17, 6, '6.1', '100% of the databases were backed-up twice a day', 'twice a day (12 noon and after office hours)'),
(18, 6, '6.2', '100% of the database backups were transferred to an external storage device every after daily backup', 'every after daily backup'),
(19, 6, '6.3', '100% of the latest database backups were submitted to the RO on the deadline', 'on the 16th day of the month'),
(20, 7, '7.1', '100% of the requests for IMS certification and/or specifications of ICT equipment and software were assessed, evaluated and forwarded to the DE for approval in 4 hours upon receipt of the request form', '4 hours'),
(21, 7, '7.2', '100% of the requests for IMS certification and/or specifications of ICT equipment and software were logged to the IT Service Desk in 4 hours upon receipt of the request form approved by the DE', '4 hours'),
(22, 7, '7.3', '100% of the requests for inspection of newly delivered ICT equipment and software were inspected and issued an Inspection Report in 3 working days', '3 working days'),
(23, 7, '7.4', '100% of the requests for inspection of ICT equipment were inspected and issued a report for disposal in 3 working days', '3 working days'),
(24, 8, '8.1', 'Server and Network Monitoring Reports were submitted to RITSO with minor revisions on the deadline', 'on the 5th working day of the following month'),
(25, 8, '8.2', 'Preventive Maintenance Reports for Datacenter and Floor Distributors (Servers and Network Equipment) were submitted to RITSO with minor revisions on the deadline', 'on the 5th working day of the following month'),
(26, 8, '8.3', 'Preventive Maintenance Reports for Workstations were submitted to RITSO with minor revisions on the deadline', 'on the 5th working day of the following month'),
(27, 8, '8.4', 'Help Desk Reports were submitted to RITSO with minor revisions on the deadline', 'on the 5th working day of the following month'),
(28, 8, '8.5', 'Application Systems Implementation Reports were submitted to RITSO with minor revisions on the deadline', 'on the 5th working day of the following month'),
(29, 8, '8.6', 'ICT Equipment Inventory Reports were submitted to IMS by uploading them to the RITSO-IMS Collaboration Site with minor revisions on the deadline', '3rd working day of the following month'),
(30, 8, '8.7', 'ICT Software Inventory Reports were submitted to IMS by uploading them to the RITSO-IMS Collaboration Site with minor revisions on the deadline', '1st working day of every quarter');

-- --------------------------------------------------------

--
-- Table structure for table `task_accomplishments`
--

DROP TABLE IF EXISTS `task_accomplishments`;
CREATE TABLE `task_accomplishments` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `period_id` int(11) NOT NULL,
  `actual_accomplishment` text DEFAULT NULL,
  `q_rating` tinyint(4) DEFAULT NULL,
  `e_rating` tinyint(4) DEFAULT NULL,
  `t_rating` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_accomplishments`
--

INSERT INTO `task_accomplishments` (`id`, `user_id`, `task_id`, `period_id`, `actual_accomplishment`, `q_rating`, `e_rating`, `t_rating`, `created_at`, `updated_at`) VALUES
(25, 5, 1, 16, '1.1: 100% of WAN, LAN and telephone system connectivity were checked at least once a day (Due: once a day)<br>1.2: 100% of WAN, LAN and telephone system connectivity error/s encountered were logged/recorded in 2 hours upon discovery or receipt of notification (Due: 2 hours)<br>1.3: 100% of WAN, LAN and telephone system connectivity error/s encountered were resolved in 4 hours upon discovery (Due: 4 hours)<br>1.4: 100% of the WAN, LAN and telephone system connectivity error/s that cannot be resolved were reported to the RITSO/IMS in 2 hours upon assessment and troubleshooting (Due: 2 hours)', 5, 4, 4, '2026-02-25 03:42:06', '2026-02-25 03:42:06'),
(26, 5, 2, 16, '2.1: Draft Preventive Maintenance Schedule of ICT equipment were submitted with minor revisions to the DE for approval on the deadline (Due: 5th working day of every quarter)<br>2.2: 100% of the affected offices were notified on the scheduled Preventive Maintenance of ICT equipment 2 working days prior to the schedule (Due: 2 working days)<br>2.3: 100% of the ICT equipment scheduled for Preventive Maintenance were completed as scheduled (Due: as scheduled)', 5, 5, 2, '2026-02-25 03:42:06', '2026-02-25 03:42:06'),
(27, 5, 3, 16, '3.1: 100% of the reported incidents were responded, assessed and logged/recorded in 2 hours upon notification (Due: 2 hours)<br>3.2: 100% of the reported incidents were resolved (or provided with recommendations) in 4 hours upon notification (Due: 4 hours)<br>3.3: 100% of the reported problems that cannot be resolved were escalated to the RITSO/IMS in 2 hours after assessment and troubleshooting (Due: 2 hours)', 3, 4, 4, '2026-02-25 03:42:06', '2026-02-25 03:42:06'),
(28, 5, 4, 16, '4.1: 100% of the requests for application systems and software installation/update were responded, assessed and logged/recorded in 2 hours upon receipt of the request form (Due: 2 hours)<br>4.2: 100% of the requests for application systems and software installation/update were processed in 4 hours upon receipt of the request form (Due: 4 hours)', 4, 3, 4, '2026-02-25 03:42:06', '2026-02-25 03:42:06'),
(29, 5, 5, 16, '5.1: 100% of the requests for internet and internal/external email access were evaluated in 4 hours upon receipt of the request form signed by the DE (Due: 4 hours)<br>5.2: 100% of the requests for internet and internal/external email access were logged to the IT Service Desk in 4 hours upon receipt of the request form (Due: 4 hours)<br>5.3: 100% of the requests for telephone units/telephone features activation were processed in 3 working days upon receipt of the request form approved by the DE (Due: 3 working days)<br>5.4: 100% of the requests for setting-up of equipment for training, CPE, BAC livestreaming, online meetings, etc. were prepared/facilitated as scheduled (Due: as scheduled)', 5, 5, 5, '2026-02-25 03:42:06', '2026-02-25 03:42:06'),
(30, 5, 6, 16, '6.1: 100% of the databases were backed-up twice a day (Due: twice a day (12 noon and after office hours))<br>6.2: 100% of the database backups were transferred to an external storage device every after daily backup (Due: every after daily backup)<br>6.3: 100% of the latest database backups were submitted to the RO on the deadline (Due: on the 16th day of the month)', 5, 4, 5, '2026-02-25 03:42:06', '2026-02-25 03:42:06'),
(31, 5, 7, 16, '7.1: 100% of the requests for IMS certification and/or specifications of ICT equipment and software were assessed, evaluated and forwarded to the DE for approval in 4 hours upon receipt of the request form (Due: 4 hours)<br>7.2: 100% of the requests for IMS certification and/or specifications of ICT equipment and software were logged to the IT Service Desk in 4 hours upon receipt of the request form approved by the DE (Due: 4 hours)<br>7.3: 100% of the requests for inspection of newly delivered ICT equipment and software were inspected and issued an Inspection Report in 3 working days (Due: 3 working days)<br>7.4: 100% of the requests for inspection of ICT equipment were inspected and issued a report for disposal in 3 working days (Due: 3 working days)', 5, 5, 1, '2026-02-25 03:42:06', '2026-02-25 03:42:06'),
(32, 5, 8, 16, '8.1: Server and Network Monitoring Reports were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.2: Preventive Maintenance Reports for Datacenter and Floor Distributors (Servers and Network Equipment) were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.3: Preventive Maintenance Reports for Workstations were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.4: Help Desk Reports were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.5: Application Systems Implementation Reports were submitted to RITSO with minor revisions on the deadline (Due: on the 5th working day of the following month)<br>8.6: ICT Equipment Inventory Reports were submitted to IMS by uploading them to the RITSO-IMS Collaboration Site with minor revisions on the deadline (Due: 3rd working day of the following month)<br>8.7: ICT Software Inventory Reports were submitted to IMS by uploading them to the RITSO-IMS Collaboration Site with minor revisions on the deadline (Due: 1st working day of every quarter)', 5, 5, 5, '2026-02-25 03:42:06', '2026-02-25 03:42:06'),
(33, 5, 1, 7, '100% of WAN, LAN and telephone system connectivity were checked at least <u>more than twice a day</u>', 5, 5, 5, '2026-03-04 12:44:49', '2026-03-04 12:47:42'),
(34, 5, 2, 7, '<u>90-99.99%</u> of WAN, LAN and telephone system connectivity error/s encountered were logged/recorded in <u>1 hour</u>s upon discovery or receipt of notification', 5, 4, 4, '2026-03-04 12:44:49', '2026-03-04 12:47:42'),
(35, 5, 3, 7, '100% of WAN, LAN and telephone system connectivity error/s encountered were resolved in <u>3 hours</u> upon discovery', 5, 5, 4, '2026-03-04 12:44:49', '2026-03-04 12:47:42'),
(36, 5, 4, 7, '100% of the WAN, LAN and telephone system connectivity error/s that cannot be resolved were reported to the RITSO/IMS in <u>less than 1 hour</u> upon assessment and troubleshooting', 5, 5, 5, '2026-03-04 12:44:49', '2026-03-04 12:47:42'),
(37, 5, 5, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(38, 5, 6, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(39, 5, 7, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(40, 5, 8, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(41, 5, 9, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(42, 5, 10, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(43, 5, 11, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(44, 5, 12, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(45, 5, 13, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(46, 5, 14, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(47, 5, 15, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(48, 5, 16, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(49, 5, 17, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(50, 5, 18, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(51, 5, 19, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(52, 5, 20, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(53, 5, 21, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(54, 5, 22, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(55, 5, 23, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(56, 5, 24, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(57, 5, 25, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(58, 5, 26, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(59, 5, 27, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(60, 5, 28, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(61, 5, 29, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49'),
(62, 5, 30, 7, '', 0, 0, 0, '2026-03-04 12:44:49', '2026-03-04 12:44:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ditso_rating_matrix`
--
ALTER TABLE `ditso_rating_matrix`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `major_final_outputs`
--
ALTER TABLE `major_final_outputs`
  ADD PRIMARY KEY (`mfo_id`);

--
-- Indexes for table `other_functions`
--
ALTER TABLE `other_functions`
  ADD PRIMARY KEY (`of_id`);

--
-- Indexes for table `other_performance_ratings`
--
ALTER TABLE `other_performance_ratings`
  ADD PRIMARY KEY (`opr_id`),
  ADD KEY `osi_id` (`osi_id`);

--
-- Indexes for table `other_success_indicators`
--
ALTER TABLE `other_success_indicators`
  ADD PRIMARY KEY (`osi_id`),
  ADD KEY `of_id` (`of_id`);

--
-- Indexes for table `performance_ratings`
--
ALTER TABLE `performance_ratings`
  ADD PRIMARY KEY (`pr_id`),
  ADD KEY `si_id` (`si_id`);

--
-- Indexes for table `success_indicators`
--
ALTER TABLE `success_indicators`
  ADD PRIMARY KEY (`si_id`),
  ADD KEY `mfo_id` (`mfo_id`);

--
-- Indexes for table `task_accomplishments`
--
ALTER TABLE `task_accomplishments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_task_period` (`user_id`,`task_id`,`period_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ditso_rating_matrix`
--
ALTER TABLE `ditso_rating_matrix`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `major_final_outputs`
--
ALTER TABLE `major_final_outputs`
  MODIFY `mfo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `other_functions`
--
ALTER TABLE `other_functions`
  MODIFY `of_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `other_performance_ratings`
--
ALTER TABLE `other_performance_ratings`
  MODIFY `opr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `other_success_indicators`
--
ALTER TABLE `other_success_indicators`
  MODIFY `osi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `performance_ratings`
--
ALTER TABLE `performance_ratings`
  MODIFY `pr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `success_indicators`
--
ALTER TABLE `success_indicators`
  MODIFY `si_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `task_accomplishments`
--
ALTER TABLE `task_accomplishments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `other_performance_ratings`
--
ALTER TABLE `other_performance_ratings`
  ADD CONSTRAINT `other_performance_ratings_ibfk_1` FOREIGN KEY (`osi_id`) REFERENCES `other_success_indicators` (`osi_id`);

--
-- Constraints for table `other_success_indicators`
--
ALTER TABLE `other_success_indicators`
  ADD CONSTRAINT `other_success_indicators_ibfk_1` FOREIGN KEY (`of_id`) REFERENCES `other_functions` (`of_id`);

--
-- Constraints for table `performance_ratings`
--
ALTER TABLE `performance_ratings`
  ADD CONSTRAINT `performance_ratings_ibfk_1` FOREIGN KEY (`si_id`) REFERENCES `success_indicators` (`si_id`);

--
-- Constraints for table `success_indicators`
--
ALTER TABLE `success_indicators`
  ADD CONSTRAINT `success_indicators_ibfk_1` FOREIGN KEY (`mfo_id`) REFERENCES `major_final_outputs` (`mfo_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
