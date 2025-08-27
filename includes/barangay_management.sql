-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2024 at 08:55 AM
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
-- Database: `barangay_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `barangay_officials`
--

CREATE TABLE `barangay_officials` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `contact_number` varchar(15) NOT NULL,
  `email` varchar(25) NOT NULL,
  `address` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `profile_picture` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barangay_officials`
--

INSERT INTO `barangay_officials` (`id`, `full_name`, `contact_number`, `email`, `address`, `position`, `profile_picture`) VALUES
(19, 'HON. NOEL S. BIALA', '', '', '', 'Punong Barangay', ''),
(26, 'MRS. LEIZL M. RAMIREZ', '', '', '', 'Barangay Secretary', ''),
(27, 'MR. JOSHUA D. DELOS REYES', '', '', '', 'Barangay Treasurer', ''),
(29, 'HON. DIEGO G. CASTRO', '', '', '', 'SK Chairman', ''),
(30, 'HON. CHRISTOPHER P. CASTRO', '', '', '', 'Barangay Kagawad', ''),
(32, 'HON. RAYMOND V. LACASTE', '', '', '', 'Barangay Kagawad', ''),
(33, 'HON. JOEY G. PASCUA', '', '', '', 'Barangay Kagawad', ''),
(34, 'HON. JUAN C. CAAGUSAN', '', '', '', 'Barangay Kagawad', ''),
(35, 'HON. PHILIP F. BIALA', '', '', '', 'Barangay Kagawad', ''),
(36, 'HON. ABRAHAM A. VISPERAS', '', '', '', 'Barangay Kagawad', ''),
(37, 'HON. RENATO S. MARQUEZ', '', '', '', 'Barangay Kagawad', '');

-- --------------------------------------------------------

--
-- Table structure for table `blotter_records`
--

CREATE TABLE `blotter_records` (
  `id` int(11) NOT NULL,
  `blotter_no` varchar(50) NOT NULL,
  `filing_date` date NOT NULL,
  `case_title` varchar(255) NOT NULL,
  `case_nature` varchar(255) NOT NULL,
  `complainant_name` varchar(255) NOT NULL,
  `complainant_address` text NOT NULL,
  `respondent_name` varchar(255) NOT NULL,
  `respondent_address` text NOT NULL,
  `case_details` text NOT NULL,
  `incident_location` varchar(255) NOT NULL,
  `incident_time` datetime NOT NULL,
  `filing_purpose` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `certificate_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blotter_records`
--

INSERT INTO `blotter_records` (`id`, `blotter_no`, `filing_date`, `case_title`, `case_nature`, `complainant_name`, `complainant_address`, `respondent_name`, `respondent_address`, `case_details`, `incident_location`, `incident_time`, `filing_purpose`, `created_at`, `certificate_type`) VALUES
(20, '789789798', '2024-09-19', 'abuse', 'Criminal', 'carlos', 'Sitio madriaga pantal manaoag pangasinan', 'ricardo', 'Halog Compound Sitio Madriaga', 'sadasdasdasdasdasd', 'pantal', '2024-09-18 14:26:00', 'Blotter Purpose Only', '2024-09-18 04:42:19', ''),
(21, '566457', '2024-09-18', 'Child Abuse', 'Civil', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Carlos dimagiba', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Poblacion', '2024-09-18 07:31:00', 'Blotter Purpose Only', '2024-09-18 05:28:55', ''),
(22, '986247', '2024-09-18', 'Child Abuse', 'Civil', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Okitnamkitde', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Pantal', '2024-09-18 07:05:00', 'Blotter Purpose Only', '2024-09-18 06:03:25', ''),
(23, '739456', '2024-09-18', 'Child Abuse', 'Civil', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Okitnamkitde', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Pantal', '2024-09-18 07:05:00', 'Identification of Respondent', '2024-09-18 06:12:38', ''),
(24, '280838', '2024-09-18', 'Child Abuse', 'Civil', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Okitnamkitde', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Pantal', '2024-09-18 07:05:00', 'Blotter Purpose for Mediation', '2024-09-18 06:14:29', ''),
(25, '216870', '2024-09-18', 'Child Abuse', 'Civil', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Okitnamkitde', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Pantal', '2024-09-18 07:05:00', 'Filing for Police Report', '2024-09-18 06:15:42', ''),
(26, '511168', '2024-09-18', 'Child Abuse', 'Civil', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Okitnamkitde', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Pantal', '2024-09-18 07:05:00', 'Blotter Purpose for Mediation', '2024-09-18 06:16:36', ''),
(27, '779837', '2024-09-18', 'Child Abuse', 'Civil', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Okitnamkitde', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Pantal', '2024-09-18 07:05:00', 'Identification of Respondent', '2024-09-18 06:16:47', ''),
(28, '983984', '2024-09-18', 'Child Abuse', 'Civil', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Okitnamkitde', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Pantal', '2024-09-18 07:05:00', 'Blotter Purpose Only', '2024-09-18 06:17:16', ''),
(29, '828671', '2024-09-18', 'Child Abuse', 'Criminal', 'Ricardo R. Halog Jr.', 'Sitio madriaga pantal manaoag pangasinan', 'Okitnamkitde', 'Sitio madriaga pantal manaoag pangasinan', '“For example, Insiders told us that they’d like to see more use of grey tones — which we added to areas like the view pane. We also adjusted the address bar and ribbon colors. (The effect is that your eye is drawn more to the content in the center of the screen.) And take a close look below at the Navigation Pane. We removed the folder backplates from the folder icons and enlarged the icons to make them stand out more on high DPI displays.” ', 'Pantal', '2024-09-18 07:05:00', 'Blotter Purpose Only', '2024-09-18 06:28:31', '');

-- --------------------------------------------------------

--
-- Table structure for table `certification`
--

CREATE TABLE `certification` (
  `id` int(11) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `address` varchar(255) NOT NULL,
  `birthplace` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `residency_start_date` date DEFAULT NULL,
  `age` int(11) NOT NULL,
  `requestor` varchar(50) DEFAULT NULL,
  `barangay` varchar(255) NOT NULL,
  `issue_date` date DEFAULT NULL,
  `civil_status` enum('Single','Married','Widowed','Divorced') NOT NULL,
  `contact_type` enum('Mobile','Landline','Email') DEFAULT NULL,
  `mothers_name` varchar(50) NOT NULL,
  `fathers_name` varchar(50) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `height` varchar(20) DEFAULT NULL,
  `weight` varchar(20) DEFAULT NULL,
  `citizenship` varchar(50) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `occupation_status` varchar(50) DEFAULT NULL,
  `occupation` varchar(50) DEFAULT NULL,
  `business_name` varchar(255) NOT NULL,
  `adding_occupation` varchar(50) DEFAULT NULL,
  `unit_room_floor` varchar(50) DEFAULT NULL,
  `building_name` varchar(50) DEFAULT NULL,
  `lot` varchar(50) DEFAULT NULL,
  `block` varchar(50) DEFAULT NULL,
  `phase` varchar(50) DEFAULT NULL,
  `house_number` varchar(50) NOT NULL,
  `street` varchar(50) DEFAULT NULL,
  `subdivision` varchar(50) DEFAULT NULL,
  `zone_no` varchar(50) NOT NULL,
  `address_type` varchar(50) NOT NULL,
  `certificate_type` varchar(255) NOT NULL,
  `count_certificate` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `legal_age_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certification`
--

INSERT INTO `certification` (`id`, `id_number`, `first_name`, `middle_name`, `last_name`, `suffix`, `sex`, `address`, `birthplace`, `birthdate`, `residency_start_date`, `age`, `requestor`, `barangay`, `issue_date`, `civil_status`, `contact_type`, `mothers_name`, `fathers_name`, `contact`, `height`, `weight`, `citizenship`, `religion`, `occupation_status`, `occupation`, `business_name`, `adding_occupation`, `unit_room_floor`, `building_name`, `lot`, `block`, `phase`, `house_number`, `street`, `subdivision`, `zone_no`, `address_type`, `certificate_type`, `count_certificate`, `created_at`, `legal_age_date`) VALUES
(285, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'adfad', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', '', '', '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-06-30 23:35:32', '0000-00-00'),
(286, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'cararak arotjas4', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', '', '', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', '', '', '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-RESIDENCY', '', '2024-07-01 02:40:30', '0000-00-00'),
(287, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'ricardo', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', '', '', '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 02:47:30', '0000-00-00'),
(288, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'adgv', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', '', '', '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:05:33', '0000-00-00'),
(289, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'fetwtg', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'ocltai-rwikg]a]', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:07:47', '0000-00-00'),
(290, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'dsoctlwta]g', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'etvwtwg', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:10:31', '0000-00-00'),
(291, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'dst agkeb', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'ewopkatsrjtm', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:12:50', '0000-00-00'),
(292, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'dsgkdsjgs', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'srwjhij', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:13:44', '0000-00-00'),
(293, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'sgkjs', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'RiczzIoT', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:15:46', '0000-00-00'),
(294, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'tkvjea oj', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'aewtkviyea', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:19:57', '0000-00-00'),
(295, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'aslskjemh', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'International Container Terminal Services', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:21:19', '0000-00-00'),
(296, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'wectkjaehy', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'International Container Terminal Services', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:22:11', '0000-00-00'),
(297, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'ajfalkfj', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'International Container Terminal Services', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:22:45', '0000-00-00'),
(298, 'TORRES-WCPN1D41E', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal manaoag pangasinan', '1999-11-11', '2024-07-01', 24, 'skgl;k', 'Pantal, Manaoag, Pangasinan', '2024-07-01', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo F. Halog Sr.', '09558923149', '178', '60', 'Filipino', 'Manaoag Dos', 'RiczzIoT', 'Self employee', 'International Container Terminal Services', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-01 03:23:27', '0000-00-00'),
(299, 'TORRES-F7KIHCP1M', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal Manaoag Pangasinan', '1999-11-11', '2024-07-10', 24, 'Carlos R Halog', 'Pantal', '2024-07-10', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo R. Halog Jr.', '09558923149', '187', '60', 'Filipino', 'Manaoag Dos', 'self employee', 'Web Developer', 'dfgkdf;lgkdf', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-PERMIT', '', '2024-07-10 15:04:25', '0000-00-00'),
(300, 'TORRES-F7KIHCP1M', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', '', 'Pantal Manaoag Pangasinan', '1999-11-11', '2024-07-14', 24, 'sgsdg', 'Pantal', '2024-07-14', 'Single', 'Mobile', 'Flordeliza R. Halog', 'Ricardo R. Halog Jr.', '09558923149', '187', '60', 'Filipino', 'Manaoag Dos', 'self employee', 'Web Developer', 'cxvSDGSgs', NULL, '', 'Halog Compound', '', '', '', '551', 'Sitio Madriaga', '', '7', 'Permanent', 'BARANGAY-CLEARANCE', '', '2024-07-13 22:46:51', '0000-00-00'),
(301, '', '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', 0, '', '', '2024-09-18', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', '', '', '', 'BARANGAY-BLOTTER', '', '2024-09-18 03:35:54', '0000-00-00'),
(302, '', '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', 0, '', '', '2024-09-18', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', '', '', '', 'BARANGAY-BLOTTER', '', '2024-09-18 03:39:02', '0000-00-00'),
(303, '', '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', 0, '', '', '2024-09-18', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', '', '', '', 'BARANGAY-BLOTTER', '', '2024-09-18 03:40:36', '0000-00-00'),
(304, '', '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', 0, '', '', '2024-09-18', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', '', '', '', 'BARANGAY-BLOTTER', '', '2024-09-18 03:41:46', '0000-00-00'),
(305, '', '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', 0, '', '', '2024-09-18', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', '', '', '', 'BARANGAY-BLOTTER', '', '2024-09-18 03:45:25', '0000-00-00'),
(306, '', '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', 0, '', '', '2024-09-18', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', '', '', '', 'BARANGAY-BLOTTER', '', '2024-09-18 03:50:27', '0000-00-00'),
(307, '', '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', 0, '', '', '2024-09-18', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', '', '', '', 'BARANGAY-BLOTTER', '', '2024-09-18 03:50:29', '0000-00-00'),
(308, '', '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', 0, '', '', '2024-09-18', '', '', '', '', '', '', '', '', '', '', '', '', NULL, '', '', '', '', '', '', '', '', '', '', 'BARANGAY-BLOTTER', '', '2024-09-18 03:51:39', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(7) DEFAULT '#007bff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `id` int(11) NOT NULL,
  `id_number` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `birthplace` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `age` int(11) NOT NULL,
  `civil_status` enum('Single','Married','Widowed','Divorced') NOT NULL,
  `barangay` varchar(255) NOT NULL,
  `contact_type` enum('Mobile','Landline','Email') DEFAULT NULL,
  `mothers_name` varchar(255) NOT NULL,
  `fathers_name` varchar(255) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `height` varchar(20) DEFAULT NULL,
  `weight` varchar(20) DEFAULT NULL,
  `citizenship` varchar(50) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `occupation_status` varchar(50) DEFAULT NULL,
  `occupation` varchar(50) DEFAULT NULL,
  `adding_occupation` varchar(50) DEFAULT NULL,
  `unit_room_floor` varchar(50) DEFAULT NULL,
  `building_name` varchar(50) DEFAULT NULL,
  `lot` varchar(50) DEFAULT NULL,
  `block` varchar(50) DEFAULT NULL,
  `phase` varchar(50) DEFAULT NULL,
  `house_number` varchar(50) NOT NULL,
  `street` varchar(50) DEFAULT NULL,
  `subdivision` varchar(50) DEFAULT NULL,
  `zone_no` varchar(50) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `qr_code` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `address_type` enum('Permanent','Present','Birth Place') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `id_number`, `first_name`, `middle_name`, `last_name`, `suffix`, `sex`, `birthplace`, `birthdate`, `age`, `civil_status`, `barangay`, `contact_type`, `mothers_name`, `fathers_name`, `contact`, `height`, `weight`, `citizenship`, `religion`, `occupation_status`, `occupation`, `adding_occupation`, `unit_room_floor`, `building_name`, `lot`, `block`, `phase`, `house_number`, `street`, `subdivision`, `zone_no`, `profile_picture`, `qr_code`, `created_at`, `address_type`) VALUES
(59, 'TORRES-ZRTDTDHCN', 'Ricardo', 'Ragojos', 'Halog', 'Jr.', 'Male', 'Pantal manaoag pangasinan', '1999-11-11', 24, 'Single', '', 'Mobile', '', '', '09558923149', '178', '60kg', 'Filipino', 'Manaoag Dos', 'previous', 'Self employee', '', '12', 'sddasd', '1', '122', '12easwe', 'Halog Compound', 'Sitio Madriaga', 'waewae', '7', '../uploads/c73f4be006f6afb461235c93e06a593a copy.jpg', '../qr-codes/66daa08c61ca1.png', '2024-09-06 06:26:20', 'Permanent');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `background_image` varchar(255) NOT NULL,
  `favicon` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `capture_image` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `security_settings` int(1) NOT NULL DEFAULT 0,
  `passcode` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `user_id`, `background_image`, `favicon`, `created_at`, `updated_at`, `capture_image`, `logo`, `security_settings`, `passcode`) VALUES
(16, 21, '../assets/445609468_447506957915290_6030978488922668036_n.jpg', '../assets/torres.png', '2024-06-26 07:02:56', '2024-09-02 05:59:37', '0', '../assets/torres.png', 0, '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918'),
(18, 29, '', '../assets/torres.png', '2024-06-29 02:54:59', '2024-06-29 08:05:03', '', '../assets/torres.png', 0, ''),
(19, 28, '', '../assets/torres.png', '2024-06-29 03:04:40', '2024-06-30 07:25:19', '', '../assets/torres.png', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','captain') NOT NULL DEFAULT 'staff',
  `image_path` varchar(255) DEFAULT NULL,
  `login_time` timestamp NULL DEFAULT NULL,
  `middlename` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `suffix` varchar(50) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `barangay` varchar(255) DEFAULT '',
  `profile_picture` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `name`, `password`, `role`, `image_path`, `login_time`, `middlename`, `lastname`, `suffix`, `age`, `birthdate`, `barangay`, `profile_picture`, `reset_token`) VALUES
(21, 'admin@gmail.com', 'Romel', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 'admin', 'logins/1719759143.png', '2024-09-18 06:36:09', 'Castro', 'Aquino', '', 21, '2003-08-26', ' Torres Mapanda Pangasinan', '447641512_2663966870431311_6004538159833643640_n.jpg', ''),
(28, 'captain@gmail.com', 'Barangay', '2780b8eef998d6eaca5dbfe00e4043e626c79bc214195e1848af17a85d51519c', 'captain', NULL, '2024-07-13 18:55:21', 'Captain', 'Torres', '0', 24, '0001-01-01', 'Torres mapandan pangasinan', '450366307_122119708736325932_117611171693487544_n.jpg', NULL),
(29, 'staff@gmail.com', 'Staff', '1562206543da764123c21bd524674f0a8aaf49c8a89744c97352fe677f7e4006', 'staff', NULL, '2024-07-13 19:43:54', 'Barangay', 'Torres', '0', 24, '0001-01-01', 'Torres mapandan pangasinan', '52915d71126a11969e9398c73cdcc38c.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_logs`
--

CREATE TABLE `user_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `role` varchar(100) NOT NULL,
  `log_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_logs`
--

INSERT INTO `user_logs` (`id`, `user_id`, `email`, `name`, `action`, `role`, `log_time`, `image_path`) VALUES
(550, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-07-15 22:02:23', 'logins/1719759143.png'),
(551, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-08-30 18:13:21', 'logins/1719759143.png'),
(552, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-08-30 18:15:41', 'logins/1719759143.png'),
(553, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-08-30 20:11:00', 'logins/1719759143.png'),
(554, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-08-30 20:12:30', 'logins/1719759143.png'),
(555, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-08-30 20:12:56', 'logins/1719759143.png'),
(556, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-08-30 20:32:13', 'logins/1719759143.png'),
(557, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-08-30 20:36:51', 'logins/1719759143.png'),
(558, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-08-30 20:40:43', 'logins/1719759143.png'),
(559, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-02 05:06:16', 'logins/1719759143.png'),
(560, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-02 05:17:48', 'logins/1719759143.png'),
(561, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-02 05:29:49', 'logins/1719759143.png'),
(562, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-02 05:59:23', 'logins/1719759143.png'),
(563, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-02 06:14:45', 'logins/1719759143.png'),
(564, 21, 'castroaquiromel@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-05 15:03:00', 'logins/1719759143.png'),
(565, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-05 15:21:09', 'logins/1719759143.png'),
(566, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-05 15:29:17', 'logins/1719759143.png'),
(567, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-06 03:40:03', 'logins/1719759143.png'),
(568, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-06 03:54:15', 'logins/1719759143.png'),
(569, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-06 04:49:55', 'logins/1719759143.png'),
(570, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-06 05:01:02', 'logins/1719759143.png'),
(571, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-06 05:36:11', 'logins/1719759143.png'),
(572, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-06 06:16:25', 'logins/1719759143.png'),
(573, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-07 00:37:29', 'logins/1719759143.png'),
(574, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-08 09:33:13', 'logins/1719759143.png'),
(575, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-08 13:40:16', 'logins/1719759143.png'),
(576, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-08 13:52:11', 'logins/1719759143.png'),
(577, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-08 14:03:02', 'logins/1719759143.png'),
(578, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-08 14:17:21', 'logins/1719759143.png'),
(579, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-09 11:17:36', 'logins/1719759143.png'),
(580, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-10 04:09:58', 'logins/1719759143.png'),
(581, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-13 04:36:21', 'logins/1719759143.png'),
(582, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-13 05:30:15', 'logins/1719759143.png'),
(583, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-13 06:43:39', 'logins/1719759143.png'),
(584, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-16 13:05:55', 'logins/1719759143.png'),
(585, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-18 02:25:29', 'logins/1719759143.png'),
(586, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-18 03:33:41', 'logins/1719759143.png'),
(587, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-18 03:51:58', 'logins/1719759143.png'),
(588, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-18 06:02:24', 'logins/1719759143.png'),
(589, 21, 'admin@gmail.com', 'Romel', 'Logged in', 'admin', '2024-09-18 06:36:09', 'logins/1719759143.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barangay_officials`
--
ALTER TABLE `barangay_officials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blotter_records`
--
ALTER TABLE `blotter_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certification`
--
ALTER TABLE `certification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_number` (`id_number`),
  ADD UNIQUE KEY `id_number_2` (`id_number`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_logs`
--
ALTER TABLE `user_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barangay_officials`
--
ALTER TABLE `barangay_officials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `blotter_records`
--
ALTER TABLE `blotter_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `certification`
--
ALTER TABLE `certification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=309;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user_logs`
--
ALTER TABLE `user_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=590;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `settings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_logs`
--
ALTER TABLE `user_logs`
  ADD CONSTRAINT `fk_user_logs_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
