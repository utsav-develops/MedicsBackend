-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 04, 2025 at 05:44 AM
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
-- Database: `secondary`
--

-- --------------------------------------------------------

--
-- Table structure for table `ActivitiesAndSocial`
--

CREATE TABLE `ActivitiesAndSocial` (
  `ActivitiesAndSocialID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RecordedValue` varchar(255) DEFAULT NULL,
  `RecordedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Alerts`
--

CREATE TABLE `Alerts` (
  `AlertID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `Type` varchar(255) DEFAULT NULL,
  `Message` text DEFAULT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Allergies`
--

CREATE TABLE `Allergies` (
  `AllergyID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `Allergen` varchar(255) NOT NULL,
  `Reaction` text NOT NULL,
  `Severity` varchar(50) NOT NULL,
  `RecordedDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `BodyMaps`
--

CREATE TABLE `BodyMaps` (
  `BodyMapID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `BodyPart` varchar(255) DEFAULT NULL,
  `Observations` text DEFAULT NULL,
  `DateRecorded` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Caregiver`
--

CREATE TABLE `Caregiver` (
  `CaregiverID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `CreatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `CaregiverQualifications`
--

CREATE TABLE `CaregiverQualifications` (
  `QualificationID` int(11) NOT NULL,
  `CaregiverID` int(11) DEFAULT NULL,
  `QualificationName` varchar(255) DEFAULT NULL,
  `Institution` varchar(255) DEFAULT NULL,
  `DateObtained` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `CarePlan`
--

CREATE TABLE `CarePlan` (
  `CarePlanID` int(11) NOT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `IsActive` tinyint(1) DEFAULT NULL,
  `CreationDate` date DEFAULT NULL,
  `ReviewDate` date DEFAULT NULL,
  `Content` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `CarePlanReview`
--

CREATE TABLE `CarePlanReview` (
  `ReviewID` int(11) NOT NULL,
  `CarePlanID` int(11) DEFAULT NULL,
  `ReviewedBy` int(11) DEFAULT NULL,
  `ReviewDate` date DEFAULT NULL,
  `Notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `CareSession`
--

CREATE TABLE `CareSession` (
  `SessionID` int(11) NOT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `CaregiverID` int(11) DEFAULT NULL,
  `Timestamp` datetime DEFAULT NULL,
  `Duration` time DEFAULT NULL,
  `SessionType` varchar(255) DEFAULT NULL,
  `Notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Categories`
--

CREATE TABLE `Categories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(255) DEFAULT NULL,
  `CategoryIcon` varchar(255) DEFAULT NULL,
  `CategoryColor` varchar(7) DEFAULT '#FFFFFF'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Categories`
--

INSERT INTO `Categories` (`CategoryID`, `CategoryName`, `CategoryIcon`, `CategoryColor`) VALUES
(1, 'Health Records', 'image/health_records.png', '#6e58f1'),
(2, 'Food & Drink', 'image/food_drink.png', '#00c4aa'),
(3, 'Clinical Care', 'image/clinical_care.png', '#39b4e8'),
(4, 'Personal Hygiene', 'image/personal_care.png', '#7d2754'),
(5, 'Social Care', 'image/social_care.png', '#ec8500'),
(6, 'Health Visits', 'image/health_visits.png', '#015bbb'),
(7, 'Incident Reports', 'image/incidence.png', '#ff0000'),
(8, 'Handover', 'image/handover.png', '#6e58f1');

-- --------------------------------------------------------

--
-- Table structure for table `CategoryItemOptions`
--

CREATE TABLE `CategoryItemOptions` (
  `OptionID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `OptionText` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `CategoryItemOptions`
--

INSERT INTO `CategoryItemOptions` (`OptionID`, `ItemID`, `OptionText`) VALUES
(1, 1, 'Low'),
(2, 1, 'Normal'),
(3, 1, 'High'),
(4, 2, 'Low'),
(5, 2, 'Normal'),
(6, 2, 'High'),
(7, 3, 'Low'),
(8, 3, 'Normal'),
(9, 3, 'High'),
(10, 4, 'Calm'),
(11, 4, 'Agitated'),
(12, 4, 'Aggressive'),
(13, 4, 'Confused'),
(14, 5, 'Low'),
(15, 5, 'Normal'),
(16, 5, 'High'),
(17, 6, '<90/60 mmHg (Low)'),
(18, 6, '90/60 - 120/80 mmHg (Normal)'),
(19, 6, '>120/80 - 140/90 mmHg (Prehypertension)'),
(20, 7, 'Bradycardia'),
(21, 7, 'Normal'),
(22, 7, 'Tachycardia'),
(23, 8, 'Independent'),
(24, 8, 'Requires Assistance'),
(25, 8, 'Bedridden'),
(26, 9, 'Lowest'),
(27, 9, 'Low'),
(28, 9, 'Neutral'),
(29, 9, 'Good'),
(30, 9, 'Best'),
(31, 9, 'Agitated'),
(32, 9, 'Angry'),
(33, 9, 'Anxious'),
(34, 9, 'Cheerful'),
(35, 9, 'Confused'),
(36, 9, 'Content'),
(37, 9, 'Depressed'),
(38, 9, 'Energetic'),
(39, 9, 'Grumpy'),
(40, 9, 'Happy'),
(41, 9, 'Irritable'),
(42, 9, 'OK'),
(43, 9, 'Restless'),
(44, 9, 'Sad'),
(45, 9, 'Tearful'),
(46, 9, 'Tired'),
(47, 9, 'Unsettled'),
(48, 9, 'Unwell'),
(49, 9, 'Worried'),
(50, 10, '10%'),
(51, 10, '25%'),
(52, 10, '50%'),
(53, 10, '75%'),
(54, 10, '100%'),
(55, 11, '10%'),
(56, 11, '25%'),
(57, 11, '50%'),
(58, 11, '75%'),
(59, 11, '100%'),
(60, 12, '10%'),
(61, 12, '25%'),
(62, 12, '50%'),
(63, 12, '75%'),
(64, 12, '100%'),
(65, 13, '10%'),
(66, 13, '25%'),
(67, 13, '50%'),
(68, 13, '75%'),
(69, 13, '100%'),
(70, 14, '1 spoon'),
(71, 14, '2 spoons'),
(72, 14, '3 spoons'),
(73, 14, '4 spoons'),
(74, 14, '5 spoons'),
(75, 14, '1/2 cup'),
(76, 14, '1 cup'),
(77, 14, '2 cups'),
(78, 14, '3 cups'),
(79, 15, '<90/60 mmHg (Low)'),
(80, 15, '90/60 - 120/80 mmHg (Normal)'),
(81, 15, '>120/80 - 140/90 mmHg (Prehypertension)'),
(82, 15, '>140/90 mmHg (Hypertension)'),
(83, 16, '<60 bpm (Bradycardia)'),
(84, 16, '60-100 bpm (Normal)'),
(85, 16, '>100 bpm (Tachycardia)'),
(86, 17, '<12 breaths/min (Bradypnea)'),
(87, 17, '12-20 breaths/min (Normal)'),
(88, 17, '>20 breaths/min (Tachypnea)'),
(89, 18, '<36°C (Hypothermia)'),
(90, 18, '36-37.5°C (Normal)'),
(91, 18, '>37.5°C (Fever)'),
(92, 19, '<90% (Hypoxemia)'),
(93, 19, '90-94% (Low)'),
(94, 19, '95-100% (Normal)'),
(95, 20, 'Oral'),
(96, 20, 'Intravenous (IV)'),
(97, 20, 'Intramuscular (IM)'),
(98, 20, 'Subcutaneous (SC)'),
(99, 20, 'Topical'),
(100, 20, 'Inhalation'),
(101, 21, '0% (Non-Adherent)'),
(102, 21, '25%'),
(103, 21, '50%'),
(104, 21, '75%'),
(105, 21, '100% (Fully Adherent)'),
(106, 22, 'None'),
(107, 22, 'Mild'),
(108, 22, 'Moderate'),
(109, 22, 'Severe'),
(110, 25, 'Clean'),
(111, 25, 'Redness'),
(112, 25, 'Swelling'),
(113, 26, 'Clean'),
(114, 26, 'Redness'),
(115, 26, 'Swelling'),
(116, 27, 'Balanced'),
(117, 27, 'Positive'),
(118, 27, 'Negative'),
(119, 28, 'None'),
(120, 28, 'Redness'),
(121, 28, 'Swelling'),
(122, 28, 'Discharge'),
(123, 29, 'None'),
(124, 29, 'Phlebitis'),
(125, 29, 'Infiltration'),
(126, 29, 'Extravasation'),
(127, 44, 'Exercise 1'),
(128, 44, 'Exercise 2'),
(129, 44, 'Exercise 3'),
(130, 45, 'Aid 1'),
(131, 45, 'Aid 2'),
(132, 45, 'Aid 3'),
(133, 49, 'Log 1'),
(134, 49, 'Log 2'),
(135, 49, 'Log 3'),
(136, 51, 'Monitoring 1'),
(137, 51, 'Monitoring 2'),
(138, 51, 'Monitoring 3'),
(139, 57, 'PPE 1'),
(140, 57, 'PPE 2'),
(141, 57, 'PPE 3'),
(142, 74, 'IV 1'),
(143, 74, 'IV 2'),
(144, 74, 'IV 3'),
(145, 79, 'Hair brushed'),
(146, 79, 'Clean clothes'),
(147, 79, 'Nail care'),
(148, 79, 'Facial grooming'),
(149, 80, 'Incontinence pad change'),
(150, 80, 'Toilet assistance'),
(151, 80, 'Urine output monitoring'),
(152, 80, 'Bowel movement recording'),
(153, 81, 'Room cleaned'),
(154, 81, 'Safety check'),
(155, 81, 'Bed made'),
(156, 81, 'Temperature adjustment'),
(157, 82, 'Washed'),
(158, 82, 'Assisted shower'),
(159, 82, 'Sponge bath'),
(160, 82, 'Hair washing'),
(161, 83, 'Morning dressing'),
(162, 83, 'Evening dressing'),
(163, 83, 'Weather-appropriate clothing'),
(164, 83, 'Assistance with buttons/zippers'),
(165, 84, 'Cycle monitoring'),
(166, 84, 'Pad/tampon assistance'),
(167, 84, 'Pain management'),
(168, 84, 'Hygiene assistance'),
(169, 85, 'Fingernails trimmed'),
(170, 85, 'Toenails trimmed'),
(171, 85, 'Nails cleaned'),
(172, 85, 'Cuticle care'),
(173, 86, 'Oral hygiene'),
(174, 86, 'Teeth brushing'),
(175, 86, 'Denture cleaning'),
(176, 86, 'Mouthwash use'),
(177, 86, 'Oral health check'),
(178, 87, 'Morning Session'),
(179, 87, 'Afternoon Session'),
(180, 87, 'Evening Session'),
(181, 88, 'Painting'),
(182, 88, 'Drawing'),
(183, 88, 'Sculpting'),
(184, 89, 'Instrumental'),
(185, 89, 'Vocal'),
(186, 89, 'Listening Session'),
(187, 90, 'Board Games'),
(188, 90, 'Card Games'),
(189, 90, 'Puzzle Games'),
(190, 91, 'Park'),
(191, 91, 'Museum'),
(192, 91, 'Shopping'),
(193, 92, 'Breakfast'),
(194, 92, 'Lunch'),
(195, 92, 'Dinner'),
(196, 93, 'Planting'),
(197, 93, 'Weeding'),
(198, 93, 'Harvesting'),
(199, 94, 'Morning'),
(200, 94, 'Afternoon'),
(201, 94, 'Evening'),
(202, 95, 'TV'),
(203, 95, 'Movies'),
(204, 95, 'Documentaries'),
(205, 96, 'Crossword'),
(206, 96, 'Sudoku'),
(207, 96, 'Jigsaw'),
(208, 97, 'Park'),
(209, 97, 'Mall'),
(210, 97, 'Neighborhood'),
(211, 98, 'Painting'),
(212, 98, 'Knitting'),
(213, 98, 'Sewing'),
(214, 99, 'Diary'),
(215, 99, 'Letters'),
(216, 99, 'Creative Writing'),
(217, 100, 'Morning'),
(218, 100, 'Afternoon'),
(219, 100, 'Evening'),
(220, 101, 'Morning'),
(221, 101, 'Afternoon'),
(222, 101, 'Evening'),
(223, 102, 'Morning'),
(224, 102, 'Afternoon'),
(225, 102, 'Evening'),
(226, 103, 'Morning'),
(227, 103, 'Afternoon'),
(228, 103, 'Evening'),
(229, 104, 'Morning'),
(230, 104, 'Afternoon'),
(231, 104, 'Evening'),
(232, 105, 'Morning'),
(233, 105, 'Afternoon'),
(234, 105, 'Evening'),
(235, 106, 'Morning'),
(236, 106, 'Afternoon'),
(237, 106, 'Evening'),
(238, 107, 'Routine'),
(239, 107, 'Urgent'),
(240, 107, 'Follow-up'),
(241, 108, 'Routine'),
(242, 108, 'Urgent'),
(243, 108, 'Follow-up'),
(244, 109, 'Routine'),
(245, 109, 'Urgent'),
(246, 109, 'Follow-up'),
(247, 110, 'Routine'),
(248, 110, 'Urgent'),
(249, 110, 'Follow-up'),
(250, 111, 'Routine'),
(251, 111, 'Urgent'),
(252, 111, 'Follow-up'),
(253, 112, 'Routine'),
(254, 112, 'Urgent'),
(255, 112, 'Follow-up'),
(256, 113, 'Routine'),
(257, 113, 'Urgent'),
(258, 113, 'Follow-up'),
(259, 114, 'Routine'),
(260, 114, 'Urgent'),
(261, 114, 'Follow-up'),
(262, 115, 'Routine'),
(263, 115, 'Urgent'),
(264, 115, 'Follow-up'),
(265, 116, 'Routine'),
(266, 116, 'Urgent'),
(267, 116, 'Follow-up'),
(268, 117, 'Morning'),
(269, 117, 'Afternoon'),
(270, 117, 'Evening'),
(271, 118, 'Morning'),
(272, 118, 'Afternoon'),
(273, 118, 'Evening'),
(274, 119, 'Morning'),
(275, 119, 'Afternoon'),
(276, 119, 'Evening'),
(277, 120, 'Morning'),
(278, 120, 'Afternoon'),
(279, 120, 'Evening'),
(280, 121, 'Emergency'),
(281, 121, 'Scheduled'),
(282, 121, 'Follow-up'),
(283, 122, 'Emergency'),
(284, 122, 'Scheduled'),
(285, 122, 'Follow-up'),
(286, 123, 'Emergency'),
(287, 123, 'Scheduled'),
(288, 123, 'Follow-up'),
(289, 124, 'Emergency'),
(290, 124, 'Scheduled'),
(291, 124, 'Follow-up'),
(292, 125, 'Routine'),
(293, 125, 'Urgent'),
(294, 125, 'Follow-up'),
(295, 126, 'Routine'),
(296, 126, 'Urgent'),
(297, 126, 'Follow-up'),
(298, 127, 'Routine'),
(299, 127, 'Urgent'),
(300, 127, 'Follow-up'),
(301, 128, 'Routine'),
(302, 128, 'Urgent'),
(303, 128, 'Follow-up'),
(304, 129, 'Low Severity'),
(305, 129, 'Moderate Severity'),
(306, 129, 'High Severity'),
(307, 130, 'Low Severity'),
(308, 130, 'Moderate Severity'),
(309, 130, 'High Severity'),
(310, 131, 'Minor Injury'),
(311, 131, 'Major Injury'),
(312, 131, 'Bruise'),
(313, 131, 'Cut'),
(314, 131, 'Fracture'),
(315, 132, 'Wrong Medication'),
(316, 132, 'Wrong Dosage'),
(317, 132, 'Missed Dose'),
(318, 133, 'Aggression'),
(319, 133, 'Refusal of Care'),
(320, 133, 'Wandering'),
(321, 133, 'Other Behavioral Issue'),
(322, 134, 'Equipment Failure'),
(323, 134, 'Environmental Hazard'),
(324, 134, 'Unspecified Incident'),
(325, 135, 'Morning Shift'),
(326, 135, 'Evening Shift'),
(327, 135, 'Night Shift'),
(328, 136, 'Completed'),
(329, 136, 'Pending'),
(330, 136, 'Overdue'),
(331, 137, 'Completed'),
(332, 137, 'Pending'),
(333, 137, 'Overdue'),
(334, 138, 'Completed'),
(335, 138, 'Pending'),
(336, 138, 'Overdue'),
(337, 139, 'Completed'),
(338, 139, 'Pending'),
(339, 139, 'Overdue'),
(340, 140, 'New Instructions'),
(341, 140, 'Updated Instructions'),
(342, 140, 'Unchanged Instructions'),
(343, 141, 'New Medication'),
(344, 141, 'Updated Medication'),
(345, 141, 'Unchanged Medication'),
(346, 142, 'New Diet'),
(347, 142, 'Updated Diet'),
(348, 142, 'Unchanged Diet'),
(349, 143, 'New Mobility Assistance'),
(350, 143, 'Updated Mobility Assistance'),
(351, 143, 'Unchanged Mobility Assistance'),
(352, 144, 'Description Provided'),
(353, 144, 'Description Pending'),
(354, 145, 'Action Taken'),
(355, 145, 'Action Pending'),
(356, 146, 'Follow-up Required'),
(357, 146, 'No Follow-up Required'),
(358, 6, '>140/90 mmHg (Hypertension)');

-- --------------------------------------------------------

--
-- Table structure for table `CategoryItems`
--

CREATE TABLE `CategoryItems` (
  `ItemID` int(11) NOT NULL,
  `SubCategoryID` int(11) DEFAULT NULL,
  `ItemName` varchar(255) DEFAULT NULL,
  `Details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `CategoryItems`
--

INSERT INTO `CategoryItems` (`ItemID`, `SubCategoryID`, `ItemName`, `Details`) VALUES
(1, 1, 'Fasting', NULL),
(2, 1, 'Postprandial', NULL),
(3, 1, 'Random', NULL),
(4, 2, 'Behaviour', NULL),
(5, 3, 'Blood Oxygen', NULL),
(6, 4, 'Blood Pressure', NULL),
(7, 5, 'Heart Rate', NULL),
(8, 6, 'Mobility', NULL),
(9, 7, 'Mood', NULL),
(10, 61, 'Breakfast', NULL),
(11, 62, 'Lunch', NULL),
(12, 63, 'Dinner', NULL),
(13, 64, 'Snacks', NULL),
(14, 65, 'Fluid Intake', NULL),
(15, 48, 'Blood Pressure', NULL),
(16, 48, 'Heart Rate', NULL),
(17, 48, 'Respiratory Rate', NULL),
(18, 48, 'Body Temperature', NULL),
(19, 48, 'Oxygen Saturation', NULL),
(20, 49, 'Medication Administration', NULL),
(21, 49, 'Medication Adherence', NULL),
(22, 49, 'Side Effects Observation', NULL),
(23, 49, 'Medication Schedule', NULL),
(24, 49, 'Refill and Inventory Management', NULL),
(25, 50, 'Wound Description', NULL),
(26, 50, 'Dressing Changes', NULL),
(27, 50, 'Infection Signs', NULL),
(28, 50, 'Healing Progress', NULL),
(29, 50, 'Pain Level', NULL),
(30, 51, 'Blood Glucose Monitoring', NULL),
(31, 51, 'Insulin Administration', NULL),
(32, 51, 'Diet and Nutrition Logging', NULL),
(33, 51, 'Foot Care', NULL),
(34, 51, 'Hypo/Hyperglycemic Events', NULL),
(35, 52, 'Pain Level and Description', NULL),
(36, 52, 'Pain Medication Administration', NULL),
(37, 52, 'Non-Pharmacological Pain Management Techniques', NULL),
(38, 52, 'Pain Triggers and Relief Measures', NULL),
(39, 53, 'Oxygen Therapy', NULL),
(40, 53, 'Nebulizer Treatments', NULL),
(41, 53, 'Breathing Exercises', NULL),
(42, 53, 'Cough and Sputum Production', NULL),
(43, 53, 'Respiratory Distress Observation', NULL),
(44, 54, 'Physical Therapy Exercises', NULL),
(45, 54, 'Mobility Aids Usage', NULL),
(46, 54, 'Range of Motion Exercises', NULL),
(47, 54, 'Falls and Injury Prevention', NULL),
(48, 54, 'Progress and Setbacks', NULL),
(49, 55, 'Daily Intake Logs', NULL),
(50, 55, 'Special Dietary Needs', NULL),
(51, 55, 'Fluid Intake Monitoring', NULL),
(52, 55, 'Weight Tracking', NULL),
(53, 55, 'Feeding Assistance', NULL),
(54, 56, 'Infection Signs and Symptoms', NULL),
(55, 56, 'Hand Hygiene Practices', NULL),
(56, 56, 'Isolation Procedures', NULL),
(57, 56, 'Use of Personal Protective Equipment (PPE)', NULL),
(58, 56, 'Cleaning and Disinfection Practices', NULL),
(59, 57, 'Emergency Contact Information', NULL),
(60, 57, 'CPR and First Aid Procedures', NULL),
(61, 57, 'Incident Reports', NULL),
(62, 57, 'Emergency Medication Administration', NULL),
(63, 57, 'Response to Health Deterioration', NULL),
(64, 58, 'Mood and Behavior Logs', NULL),
(65, 58, 'Anxiety and Depression Screening', NULL),
(66, 58, 'Cognitive Function Tests', NULL),
(67, 58, 'Social Interaction and Engagement', NULL),
(68, 58, 'Counseling and Therapy Sessions', NULL),
(69, 59, 'Disease-Specific Symptoms Monitoring', NULL),
(70, 59, 'Treatment Plan Adherence', NULL),
(71, 59, 'Lifestyle Modifications', NULL),
(72, 59, 'Regular Check-Up Scheduling', NULL),
(73, 59, 'Patient Education and Support', NULL),
(74, 60, 'IV Medication Administration', NULL),
(75, 60, 'IV Line Care and Maintenance', NULL),
(76, 60, 'Fluid Balance Monitoring', NULL),
(77, 60, 'Infection Signs at IV Site', NULL),
(78, 60, 'Complications Observation', NULL),
(79, 33, 'Appearance', NULL),
(80, 34, 'Continence Care', NULL),
(81, 35, 'Environment Check', NULL),
(82, 36, 'Getting Washed', NULL),
(83, 37, 'Getting Dressed', NULL),
(84, 38, 'Menstrual Cycle', NULL),
(85, 39, 'Nail Care', NULL),
(86, 40, 'Oral Hygiene', NULL),
(87, 16, 'Exercise Class', NULL),
(88, 16, 'Art Class', NULL),
(89, 16, 'Music Therapy', NULL),
(90, 16, 'Games/Board Games', NULL),
(91, 16, 'Group Outing', NULL),
(92, 16, 'Cooking Class', NULL),
(93, 16, 'Gardening Club', NULL),
(94, 17, 'Reading', NULL),
(95, 17, 'Watching TV/Movies', NULL),
(96, 17, 'Puzzles', NULL),
(97, 17, 'Solo Outing', NULL),
(98, 17, 'Crafts', NULL),
(99, 17, 'Writing', NULL),
(100, 17, 'Listening to Music', NULL),
(101, 18, 'Family Visit', NULL),
(102, 18, 'Friend Visit', NULL),
(103, 18, 'Phone Call', NULL),
(104, 18, 'Video Call', NULL),
(105, 18, 'Social Events', NULL),
(106, 18, 'Community Meeting', NULL),
(107, 19, 'General Check-up', NULL),
(108, 19, 'Follow-up Visit', NULL),
(109, 19, 'Prescription Renewal', NULL),
(110, 19, 'Medical Consultation', NULL),
(111, 20, 'Cardiologist', NULL),
(112, 20, 'Dermatologist', NULL),
(113, 20, 'Neurologist', NULL),
(114, 20, 'Orthopedic', NULL),
(115, 20, 'Psychiatrist', NULL),
(116, 20, 'Dentist', NULL),
(117, 21, 'Physical Therapy', NULL),
(118, 21, 'Occupational Therapy', NULL),
(119, 21, 'Speech Therapy', NULL),
(120, 21, 'Mental Health Counseling', NULL),
(121, 22, 'Emergency Visit', NULL),
(122, 22, 'Scheduled Procedure', NULL),
(123, 22, 'Post-Surgery Follow-up', NULL),
(124, 22, 'Lab Tests', NULL),
(125, 23, 'Home Doctor Visit', NULL),
(126, 23, 'Nurse Visit', NULL),
(127, 23, 'Therapist Visit', NULL),
(128, 23, 'Home Health Aide Visit', NULL),
(129, 24, 'Minor', NULL),
(130, 24, 'Major', NULL),
(131, 25, 'Injury', NULL),
(132, 26, 'Medication Error', NULL),
(133, 27, 'Behavioral Issue', NULL),
(134, 28, 'Other Incident', NULL),
(135, 29, 'Shift Handover', NULL),
(136, 30, 'Medication Administration', NULL),
(137, 30, 'Personal Care Tasks', NULL),
(138, 30, 'Activity Schedule', NULL),
(139, 30, 'Special Instructions', NULL),
(140, 31, 'New Care Instructions', NULL),
(141, 31, 'Changes in Medication', NULL),
(142, 31, 'Changes in Diet', NULL),
(143, 31, 'Changes in Mobility Assistance', NULL),
(144, 32, 'Incident Description', NULL),
(145, 32, 'Actions Taken', NULL),
(146, 32, 'Follow-up Required', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Charts`
--

CREATE TABLE `Charts` (
  `ChartID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ChartType` varchar(255) DEFAULT NULL,
  `Value` float DEFAULT NULL,
  `DateRecorded` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ClinicalCare`
--

CREATE TABLE `ClinicalCare` (
  `ClinicalCareID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RecordedValue` varchar(255) DEFAULT NULL,
  `RecordedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Documents`
--

CREATE TABLE `Documents` (
  `DocumentID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `DocumentType` varchar(255) DEFAULT NULL,
  `DocumentPath` text DEFAULT NULL,
  `UploadedDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `DosageForms`
--

CREATE TABLE `DosageForms` (
  `FormID` int(11) NOT NULL,
  `FormName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eMAR`
--

CREATE TABLE `eMAR` (
  `MedicationID` int(11) NOT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `MedicationName` varchar(255) DEFAULT NULL,
  `Dosage` varchar(100) DEFAULT NULL,
  `Frequency` varchar(100) DEFAULT NULL,
  `StartDate` date DEFAULT NULL,
  `EndDate` date DEFAULT NULL,
  `AdministrationTime` time DEFAULT NULL,
  `Route` varchar(100) DEFAULT NULL,
  `AdminConfirmed` tinyint(1) DEFAULT NULL,
  `AdministeredBy` int(11) DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `SubCategoryID` int(11) DEFAULT NULL,
  `Indications` text DEFAULT NULL,
  `Contraindications` text DEFAULT NULL,
  `SideEffects` text DEFAULT NULL,
  `Interactions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eMARReminders`
--

CREATE TABLE `eMARReminders` (
  `ReminderID` int(11) NOT NULL,
  `MedicationID` int(11) NOT NULL,
  `ReminderTime` time DEFAULT NULL,
  `IsActive` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eMARStock`
--

CREATE TABLE `eMARStock` (
  `StockID` int(11) NOT NULL,
  `MedicationID` int(11) NOT NULL,
  `CurrentStock` int(11) DEFAULT NULL,
  `Threshold` int(11) DEFAULT NULL,
  `LastRefillDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `FamilyMembers`
--

CREATE TABLE `FamilyMembers` (
  `FamilyMemberID` int(11) NOT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL,
  `PhoneNumber` varchar(15) DEFAULT NULL,
  `CountryCode` varchar(5) DEFAULT NULL,
  `Permissions` set('view_reports','receive_alerts','make_payments') DEFAULT NULL,
  `OptInStatus` tinyint(1) DEFAULT NULL,
  `CreatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `FoodAndDrink`
--

CREATE TABLE `FoodAndDrink` (
  `FoodAndDrinkID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RecordedValue` varchar(255) DEFAULT NULL,
  `RecordedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Formulary`
--

CREATE TABLE `Formulary` (
  `FormularyID` int(11) NOT NULL,
  `MedicationID` int(11) NOT NULL,
  `FormularyName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Goals`
--

CREATE TABLE `Goals` (
  `GoalID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `Description` text DEFAULT NULL,
  `IsMet` tinyint(1) DEFAULT 0,
  `SetDate` date DEFAULT NULL,
  `TargetDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Handover`
--

CREATE TABLE `Handover` (
  `HandoverID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RecordedValue` varchar(255) DEFAULT NULL,
  `RecordedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `HealthRecord`
--

CREATE TABLE `HealthRecord` (
  `RecordID` int(11) NOT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `Date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `HealthRecords`
--

CREATE TABLE `HealthRecords` (
  `HealthRecordsID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RecordedValue` varchar(255) DEFAULT NULL,
  `RecordedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `HealthVisits`
--

CREATE TABLE `HealthVisits` (
  `HealthVisitsID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RecordedValue` varchar(255) DEFAULT NULL,
  `RecordedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Immunizations`
--

CREATE TABLE `Immunizations` (
  `ImmunizationID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `VaccineName` varchar(255) NOT NULL,
  `Dose` varchar(50) NOT NULL,
  `DateAdministered` date NOT NULL,
  `NextDueDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `IncidentReports`
--

CREATE TABLE `IncidentReports` (
  `IncidentReportsID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RecordedValue` varchar(255) DEFAULT NULL,
  `RecordedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `LabResults`
--

CREATE TABLE `LabResults` (
  `LabResultID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `TestName` varchar(255) NOT NULL,
  `Result` text NOT NULL,
  `NormalRange` varchar(255) DEFAULT NULL,
  `DateOfTest` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Logs`
--

CREATE TABLE `Logs` (
  `LogID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `Timestamp` datetime DEFAULT NULL,
  `LogType` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Medications`
--

CREATE TABLE `Medications` (
  `MedicationID` int(11) NOT NULL,
  `MedicationName` varchar(255) NOT NULL,
  `Route` varchar(255) NOT NULL,
  `Dose` varchar(255) NOT NULL,
  `Indications` text DEFAULT NULL,
  `SecondChoice` tinyint(1) DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `SubCategoryID` int(11) DEFAULT NULL,
  `IngredientID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Medications`
--

INSERT INTO `Medications` (`MedicationID`, `MedicationName`, `Route`, `Dose`, `Indications`, `SecondChoice`, `CategoryID`, `SubCategoryID`, `IngredientID`) VALUES
(1, 'halothane', 'Inhalation', 'Inhalation', 'General anaesthetics', NULL, 1, 1, 1),
(2, 'isoflurane', 'Inhalation', 'Inhalation', 'General anaesthetics', NULL, 1, 1, 2),
(3, 'ketamine', 'Injection', '50 mg (as hydrochloride)/ ml in 10 ml vial', 'General anaesthetics', NULL, 2, 2, 3),
(4, 'propofol', 'Injection', '10 mg/ ml in 20 ml ampoule', 'General anaesthetics', NULL, 2, 2, 4),
(5, 'bupivacaine', 'Injection', '0.25%, 0.5% (hydrochloride) in vial', 'Local anaesthetics', NULL, 3, 3, 5),
(6, 'lidocaine (lignocaine)', 'Injection', '2% (hydrochloride) in vial', 'Local anaesthetics', NULL, 3, 3, 6),
(7, 'lidocaine (lignocaine) + epinephrine (adrenaline)', 'Injection', '2% (as hydrochloride or sulfate) + epinephrine 1: 200 000 in vial', 'Local anaesthetics', NULL, 3, 3, 7),
(8, 'atropine', 'Injection', '0.6 mg (as sulfate)/ ml in 1 ml ampoule', 'Preoperative medication and sedation', NULL, 4, 4, 8),
(9, 'diazepam', 'Injection', '5 mg/ ml in 2 ml ampoule', 'Preoperative medication and sedation', NULL, 4, 4, 9),
(10, 'glycopyrrolate', 'Injection', '0.2 mg/ ml in ampoule', 'Preoperative medication and sedation', NULL, 4, 4, 10),
(11, 'midazolam', 'Injection', '1 mg/ ml, 5 mg/ ml', 'Preoperative medication and sedation', NULL, 4, 4, 11),
(12, 'morphine', 'Injection', '10 mg (sulfate or hydrochloride) in 1 ml ampoule', 'Preoperative medication and sedation', NULL, 4, 4, 12),
(13, 'ibuprofen', 'Oral liquid', '200 mg/ 5 ml', 'Non-opioid analgesics and NSAIMs', NULL, 5, 5, 13),
(14, 'paracetamol', 'Injection', '150 mg/ ml in 2 ml ampoule', 'Non-opioid analgesics and NSAIMs', NULL, 5, 5, 14),
(15, 'codeine', 'Tablet', '30 mg (phosphate)', 'Opioid analgesics', NULL, 6, 6, 15),
(16, 'fentanyl', 'Injection', '50 mcg/ ml', 'Opioid analgesics', NULL, 6, 6, 16),
(17, 'morphine', 'Injection', '10 mg (morphine sulfate or morphine hydrochloride) in 1 ml ampoule', 'Opioid analgesics', NULL, 6, 6, 12),
(18, 'pethidine', 'Injection', '50 mg (hydrochloride) in 1 ml ampoule', 'Opioid analgesics', NULL, 6, 6, 17),
(19, 'dexamethasone', 'Injection', '4 mg (as disodium phosphate salt)/ ml in 1 ml ampoule', 'Opioid analgesics', NULL, 6, 6, 18),
(20, 'epinephrine (adrenaline)', 'Injection', '1 mg (as hydrochloride or hydrogen tartrate) in 1 ml ampoule', 'Opioid analgesics', NULL, 6, 6, 19),
(21, 'hydrocortisone', 'Powder for injection', '100 mg (as sodium succinate) in vial with water for injection', 'Opioid analgesics', NULL, 6, 6, 20),
(22, 'pheniramine', 'Injection', '22.75 mg (maleate)/ ml', 'Opioid analgesics', NULL, 6, 6, 21),
(23, 'prednisolone', 'Tablet', '5 mg, 10 mg, 20 mg', 'Opioid analgesics', NULL, 6, 6, 22),
(24, 'fexofenadine', 'Oral solution', '30 mg/ 5 ml', 'Opioid analgesics', NULL, 6, 6, 23),
(25, 'charcoal, activated', 'Powder', '10 g in sachet (oral liquid as sorbitol-base slurry)', 'Non-specific antidotes', NULL, 7, 7, 24),
(26, 'acetylcysteine', 'Injection', '200 mg/ ml in 10 ml ampoule', 'Specific antidotes', NULL, 8, 8, 25),
(27, 'atropine', 'Injection', '0.6 mg/ ml in 1 ml ampoule, 30 ml vial', 'Specific antidotes', NULL, 8, 8, 8),
(28, 'calcium gluconate', 'Injection', '100 mg/ ml in 10 ml ampoule', 'Specific antidotes', NULL, 8, 8, 26),
(29, 'methylthioninium chloride (methylene blue)', 'Injection', '10 mg/ ml in 10 ml ampoule', 'Specific antidotes', NULL, 8, 8, 27),
(30, 'naloxone', 'Injection', '400 mcg (hydrochloride) in 1 ml ampoule', 'Specific antidotes', NULL, 8, 8, 28),
(31, 'potassium ferric hexacyanoferrate (II).2H2O (Prussian blue)', 'Powder', 'For oral administration', 'Specific antidotes', NULL, 8, 8, 29),
(32, 'pralidoxime', 'Injection', '500 mg , 1 g (mesilate, chloride or iodide) in ampoule', 'Specific antidotes', NULL, 8, 8, 30),
(33, 'sodium nitrite', 'Injection', '30 mg/ ml in 10 ml ampoule', 'Specific antidotes', NULL, 8, 8, 31),
(34, 'deferoxamine', 'Powder for injection', '500 mg (mesilate) in vial', 'Specific antidotes', NULL, 8, 8, 32),
(35, 'dimercaprol', 'Injection', 'In oil: 50 mg/ ml in 2 ml ampoule', 'Specific antidotes', NULL, 8, 8, 33),
(36, 'sodium calcium edetate', 'Injection', '200 mg/ ml in 5 ml ampoule', 'Specific antidotes', NULL, 8, 8, 34),
(37, 'carbamazepine', 'Oral liquid', '100 mg/5 ml', 'Anticonvulsants', NULL, 9, 9, 35),
(38, 'diazepam', 'Oral liquid', '500 mg/ ml in 2 ml ampoule', 'Anticonvulsants', NULL, 9, 9, 9),
(39, 'magnesium sulfate', 'Injection', '200 mg (sodium)/ ml', 'Anticonvulsants', NULL, 9, 9, 36),
(40, 'phenobarbital', 'Tablet', '15 mg, 30 mg, 60 mg', 'Anticonvulsants', NULL, 9, 9, 37),
(41, 'phenytoin', 'Injection', '50 mg (sodium salt)/ ml in 5 ml vial', 'Anticonvulsants', NULL, 9, 9, 38),
(42, 'valproic acid', 'Tablet (enteric coated)', '200 mg, 500 mg (sodium salt)', 'Anticonvulsants', NULL, 9, 9, 39),
(43, 'albendazole', 'Tablet (chewable)', '400 mg', 'Intestinal anthelminthics', NULL, 10, 10, 40),
(44, 'ivermectin', 'Tablet', '3 mg', 'Intestinal anthelminthics', NULL, 10, 10, 41),
(45, 'mebendazole', 'Tablet', '100 mg', 'Intestinal anthelminthics', NULL, 10, 10, 42),
(46, 'niclosamide', 'Tablet (chewable)', '500 mg', 'Intestinal anthelminthics', NULL, 10, 10, 43),
(47, 'praziquantel', 'Tablet', '150 mg, 600 mg', 'Intestinal anthelminthics', NULL, 10, 10, 44),
(48, 'diethylcarbamazine', 'Tablet', '50 mg, 100 mg, 150 mg (dihydrogen citrate)', 'Antifilarials', NULL, 11, 11, 45),
(49, 'amoxicillin', 'Powder for injection', '250 mg, 500 mg, 1 g (as sodium) in vial', 'Access group antibiotics', NULL, 12, 12, 46),
(50, 'ampicillin', 'Powder for injection', '500 mg (as sodium salt) in vial', 'Access group antibiotics', NULL, 12, 12, 47),
(51, 'benzathine benzylpenicillin', 'Powder for injection', '60000 IU, 1200000 IU, 2400000 IU in vial', 'Access group antibiotics', NULL, 12, 12, 48),
(52, 'benzylpenicillin (penicillin G)', 'Powder for injection', '300 mg, 600 mg (as sodium or potassium salt) in vial', 'Access group antibiotics', NULL, 12, 12, 49),
(53, 'cephalexin', 'Capsule', '250 mg (as monohydrate)', 'Access group antibiotics', NULL, 12, 12, 50),
(54, 'chloramphenicol', 'Capsule', '250 mg, 500 mg', 'Access group antibiotics', NULL, 12, 12, 51),
(55, 'cloxacillin', 'Capsule', '250 mg, 500 mg (as sodium salt)', 'Access group antibiotics', NULL, 12, 12, 52),
(56, 'doxycycline', 'Powder for injection', '100 mg in vial', 'Access group antibiotics', NULL, 12, 12, 53),
(57, 'gentamicin', 'Injection', '10 mg, 40 mg (as sulfate)/ ml in 2 ml vial', 'Access group antibiotics', NULL, 12, 12, 54),
(58, 'metronidazole', 'Injection', '500 mg in 100 ml vial', 'Access group antibiotics', NULL, 12, 12, 55),
(59, 'nalidixic acid', 'Tablet', '250 mg, 500 mg', 'Access group antibiotics', NULL, 12, 12, 56),
(60, 'nitrofurantoin', 'Oral liquid', '25 mg/ 5 ml', 'Access group antibiotics', NULL, 12, 12, 57),
(61, 'phenoxymethylpenicillin (penicillin V)', 'Tablet', '250 mg (as potassium salt)', 'Access group antibiotics', NULL, 12, 12, 58),
(62, 'procaine benzylpenicillin', 'Powder for injection', '300000 IU in vial', 'Access group antibiotics', NULL, 12, 12, 59),
(63, 'sulfamethoxazole + trimethoprim', 'Injection', '80 mg + 16 mg/ ml in 5 ml ampoule', 'Access group antibiotics', NULL, 12, 12, 60),
(64, 'cefazolin', 'Powder for injection', '1 g (as sodium salt) in vial', 'Watch group antibiotics', NULL, 13, 13, 61),
(65, 'amikacin', 'Injection', '250 mg (as sulfate)/ ml in 2 ml vial', 'Watch group antibiotics', NULL, 13, 13, 62),
(66, 'amoxicillin + clavulanic acid', 'Powder for injection', '500 mg (as sodium) + 100 mg (as potassium salt) in vial', 'Watch group antibiotics', NULL, 13, 13, 63),
(67, 'azithromycin', 'Powder for oral liquid', '200 mg/ 5 ml', 'Watch group antibiotics', NULL, 13, 13, 64),
(68, 'cefixime', 'Powder for oral liquid', '100 mg/ 5 ml', 'Watch group antibiotics', NULL, 13, 13, 65),
(69, 'ciprofloxacin', 'Oral liquid', '250 mg/ 5 ml (anhydrous)', 'Watch group antibiotics', NULL, 13, 13, 66),
(70, 'clindamycin', 'Capsule', '150 mg (as hydrochloride)', 'Watch group antibiotics', NULL, 13, 13, 67),
(71, 'erythromycin', 'Oral liquid', '250 mg/ 5 ml (as stearate)', 'Watch group antibiotics', NULL, 13, 13, 68),
(72, 'cefotaxime', 'Powder for injection', '1 g (as sodium salt) per vial', 'Watch group antibiotics', NULL, 13, 13, 69),
(73, 'ceftriaxone', 'Powder for injection', '1 g (as sodium salt) in vial', 'Watch group antibiotics', NULL, 13, 13, 70),
(74, 'ciprofloxacin', 'Solution for IV infusion', '2 mg/ ml in 100 ml bottle', 'Watch group antibiotics', NULL, 13, 13, 66),
(75, 'clarithromycin', 'Powder for oral liquid', '125 mg/ 5 ml', 'Watch group antibiotics', NULL, 13, 13, 71),
(76, 'meropenem', 'Powder for injection', '500 mg, 1 g (as trihydrate) in vial', 'Reserve group antibiotics', NULL, 14, 14, 72),
(77, 'polymyxin B', 'Powder for injection', '500,000 IU in vial', 'Reserve group antibiotics', NULL, 15, 14, 73),
(78, 'piperacillin + tazobactam', 'Powder for injection', '2 g + 250 mg, 4 g + 500 mg in vial', 'Reserve group antibiotics', NULL, 15, 14, 74),
(79, 'vancomycin', 'Powder for injection', '250 mg (as hydrochloride) in vial', 'Reserve group antibiotics', NULL, 15, 14, 75),
(80, 'colistin', 'Powder for injection', '1 million IU in vial', 'Reserve group antibiotics', NULL, 15, 14, 76),
(81, 'linezolid', 'Injection for intravenous administration', '2 mg/mL in 300 mL bag', 'Reserve group antibiotics', NULL, 15, 14, 77),
(82, 'linezolid', 'Powder for oral liquid', '100 mg/5 mL', 'Reserve group antibiotics', NULL, 15, 14, 77),
(83, 'linezolid', 'Tablet', '400 mg, 600 mg', 'Reserve group antibiotics', NULL, 15, 14, 77),
(84, 'clofazimine', 'Capsule', '50 mg, 100 mg', 'Antileprosy medicines', NULL, 16, 15, 78),
(85, 'dapsone', 'Tablet', '50 mg, 100 mg', 'Antileprosy medicines', NULL, 16, 15, 79),
(86, 'rifampicin', 'Solid oral dosage form', '150 mg, 300 mg', 'Antileprosy medicines', NULL, 16, 15, 80),
(87, 'ethambutol', 'Tablet', '100 mg, 400 mg, 600 mg (hydrochloride)', 'Antituberculosis medicines', NULL, 17, 16, 81),
(88, 'isoniazid', 'Tablet', '50 mg, 100 mg, 300 mg', 'Antituberculosis medicines', NULL, 17, 16, 82),
(89, 'pyrazinamide', 'Tablet', '150 mg', 'Antituberculosis medicines', NULL, 17, 16, 83),
(90, 'streptomycin', 'Powder for injection', '1 g (as sulfate) in vial', 'Antituberculosis medicines', NULL, 17, 16, 84),
(91, 'amphotericin B', 'Powder for injection', '50 mg in vial', 'Antifungal medicines', NULL, 18, 17, 85),
(92, 'clotrimazole', 'Cream', '1% w/w', 'Antifungal medicines', NULL, 18, 17, 86),
(93, 'fluconazole', 'Solid oral dosage form', '150 mg, 200 mg', 'Antifungal medicines', NULL, 18, 17, 87),
(94, 'flucytosine', 'Capsule', '500 mg', 'Antifungal medicines', NULL, 18, 17, 88),
(95, 'itraconazole', 'Capsule', '100 mg', 'Antifungal medicines', NULL, 18, 17, 89),
(96, 'nystatin', 'Oral liquid', '50 mg/5 ml', 'Antifungal medicines', NULL, 18, 17, 90),
(97, 'aciclovir', 'Tablet', '200 mg, 400 mg, 800 mg', 'Antiherpes medicines', NULL, 19, 18, 91),
(98, 'abacavir (ABC)', 'Tablet', '300 mg', 'Antiretroviral medicines', NULL, 20, 19, 92),
(99, 'lamivudine (3TC)', 'Oral liquid', '50 mg/5 ml', 'Antiretroviral medicines', NULL, 20, 19, 93),
(100, 'tenofovir disoproxil fumarate (TDF)', 'Tablet', '300 mg', 'Antiretroviral medicines', NULL, 20, 19, 94),
(101, 'zidovudine (ZDV or AZT)', 'Oral liquid', '50 mg/5 ml', 'Antiretroviral medicines', NULL, 20, 19, 95),
(102, 'efavirenz (EFV or EFZ)', 'Tablet', '200 mg, 600 mg', 'Antiretroviral medicines', NULL, 20, 19, 96),
(103, 'nevirapine (NVP)', 'Oral liquid', '50 mg/5 ml, 10 mg/ml', 'Antiretroviral medicines', NULL, 20, 19, 97),
(104, 'atazanavir + ritonavir', 'Tablet (heat stable)', '300 mg + 100 mg', 'Antiretroviral medicines', NULL, 20, 19, 98),
(105, 'darunavir', 'Tablet', '600 mg', 'Antiretroviral medicines', NULL, 20, 19, 99),
(106, 'lopinavir + ritonavir (LPV/r)', 'Solid oral dosage form', '40 mg + 10 mg', 'Antiretroviral medicines', NULL, 20, 19, 100),
(107, 'dolutegravir', 'Tablet', '50 mg', 'Antiretroviral medicines', NULL, 20, 19, 101),
(108, 'raltegravir', 'Tablet', '100 mg, 400 mg', 'Antiretroviral medicines', NULL, 20, 19, 102),
(109, 'sofosbuvir + velpatasvir', 'Tablet', '400 mg + 100 mg', 'Antihepatitis medicines', NULL, 21, 20, 103),
(110, 'ledipasvir + sofosbuvir', 'Tablet', '90 mg + 400 mg', 'Antihepatitis medicines', NULL, 21, 20, 104),
(111, 'ribavirin', 'Solid oral dosage form', '200 mg, 400 mg', 'Antihepatitis medicines', NULL, 21, 20, 105),
(112, 'metronidazole', 'Oral liquid', '200 mg/5 ml', 'Antiamoebic and antigiardiasis medicines', NULL, 22, 21, 55),
(113, 'secnidazole', 'Oral granules', '2 g', 'Antiamoebic and antigiardiasis medicines', NULL, 22, 21, 106),
(114, 'tinidazole', 'Tablet', '500 mg', 'Antiamoebic and antigiardiasis medicines', NULL, 23, 21, 107),
(115, 'artemether', 'Injection', '80 mg/ ml in 1 ml ampoule', 'Antimalarial medicines', NULL, 24, 22, 108),
(116, 'artemether + lumefantrine', 'Tablet', '20 mg + 120 mg', 'Antimalarial medicines', NULL, 24, 22, 109),
(117, 'chloroquine', 'Injection', '40 mg/ ml in 5 ml ampoule', 'Antimalarial medicines', NULL, 24, 22, 110),
(118, 'chloroquine', 'Oral liquid', '50 mg/ 5 ml', 'Antimalarial medicines', NULL, 24, 22, 110),
(119, 'chloroquine', 'Tablet', '150 mg', 'Antimalarial medicines', NULL, 24, 22, 110),
(120, 'dihydroartemisinin + piperaquine phosphate', 'Tablet', '40 mg + 320 mg', 'Antimalarial medicines', NULL, 24, 22, 111),
(121, 'primaquine', 'Tablet', '7.5 mg, 15 mg', 'Antimalarial medicines', NULL, 24, 22, 112),
(122, 'quinine', 'Injection', '300 mg/ ml in 2 ml ampoule', 'Antimalarial medicines', NULL, 24, 22, 113),
(123, 'quinine', 'Tablet', '300 mg', 'Antimalarial medicines', NULL, 24, 22, 113),
(124, 'sulfadoxine + pyrimethamine', 'Tablet', '500 mg + 25 mg', 'Antimalarial medicines', NULL, 24, 22, 114),
(125, 'atovaquone + proguanil', 'Tablet', '62.5 mg + 25 mg, 250 mg + 100 mg', 'Antimalarial medicines', NULL, 24, 22, 115),
(126, 'doxycycline', 'Solid oral dosage form', '100 mg', 'Antimalarial medicines', NULL, 24, 22, 53),
(127, 'mefloquine', 'Tablet', '250 mg', 'Antimalarial medicines', NULL, 24, 22, 116),
(128, 'paracetamol', 'Tablet', '500 mg', 'Antimigraine medicines', NULL, 25, 23, 14),
(129, 'propranolol', 'Tablet', '20 mg, 40 mg', 'Antimigraine medicines', NULL, 25, 23, 117),
(130, 'azathioprine', 'Tablet', '25 mg, 50 mg', 'Immunomodulators for non-malignant diseases', NULL, 26, 24, 118),
(131, 'ciclosporin (cyclosporine)', 'Capsule', '25 mg', 'Immunomodulators for non-malignant diseases', NULL, 26, 24, 119),
(132, 'bleomycin', 'Powder for injection', '15 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 120),
(133, 'bendamustine', 'Injection', '2.5 mg in 10 ml vial', 'Cytotoxic medicines', NULL, 27, 25, 121),
(134, 'capecitabine', 'Tablet', '500 mg', 'Cytotoxic medicines', NULL, 27, 25, 122),
(135, 'carboplatin', 'Injection', '150 mg, 450 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 123),
(136, 'chlorambucil', 'Tablet', '2 mg, 5 mg', 'Cytotoxic medicines', NULL, 27, 25, 124),
(137, 'cisplatin', 'Injection', '10 mg, 50 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 125),
(138, 'cyclophosphamide', 'Powder for injection', '200 mg, 500 mg, 1 g in vial', 'Cytotoxic medicines', NULL, 27, 25, 126),
(139, 'cyclophosphamide', 'Tablet', '50 mg', 'Cytotoxic medicines', NULL, 27, 25, 126),
(140, 'cytarabine', 'Powder for injection', '100 mg, 500 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 127),
(141, 'dacarbazine', 'Powder for injection', '100 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 128),
(142, 'dactinomycin', 'Powder for injection', '500 mcg in vial', 'Cytotoxic medicines', NULL, 27, 25, 129),
(143, 'daunorubicin', 'Powder for injection', '20 mg (hydrochloride) in vial', 'Cytotoxic medicines', NULL, 27, 25, 130),
(144, 'docetaxel', 'Injection', '20 mg/ ml, 40 mg/ ml', 'Cytotoxic medicines', NULL, 27, 25, 131),
(145, 'doxorubicin', 'Powder for injection', '10 mg, 50 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 132),
(146, 'epirubicin', 'Injection', '10 mg, 50 mg', 'Cytotoxic medicines', NULL, 27, 25, 133),
(147, 'etoposide', 'Capsule', '100 mg', 'Cytotoxic medicines', NULL, 27, 25, 134),
(148, 'etoposide', 'Injection', '20 mg/ ml in 5 ml ampoule', 'Cytotoxic medicines', NULL, 27, 25, 134),
(149, 'fluorouracil', 'Injection', '50 mg/ ml in 5 ml, 10 ml ampoule', 'Cytotoxic medicines', NULL, 27, 25, 135),
(150, 'fluorouracil', 'Powder for injection', '200 mg, 1 g in vial', 'Cytotoxic medicines', NULL, 27, 25, 135),
(151, 'gemcitabine', 'Powder for injection', '1 g', 'Cytotoxic medicines', NULL, 27, 25, 136),
(152, 'hydroxyurea', 'Capsule', '500 mg', 'Cytotoxic medicines', NULL, 27, 25, 137),
(153, 'ifosfamide + mesna', 'Powder for injection', '1 g + 200 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 138),
(154, 'l-asparaginase', 'Powder for injection', '50 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 139),
(155, 'melphalan', 'Tablet', '2 mg, 5 mg', 'Cytotoxic medicines', NULL, 27, 25, 140),
(156, 'mercaptopurine', 'Powder for injection', '15 mg, 50 mg (as sodium salt) in vial', 'Cytotoxic medicines', NULL, 27, 25, 141),
(157, 'methotrexate', 'Tablet', '2.5 mg, 5 mg, 10 mg (as sodium salt)', 'Cytotoxic medicines', NULL, 27, 25, 142),
(158, 'mitomycin', 'Powder for injection', '6 mg/ ml in 5 ml, 17 ml', 'Cytotoxic medicines', NULL, 27, 25, 143),
(159, 'paclitaxel', 'Capsule', '50 mg (as hydrochloride)', 'Cytotoxic medicines', NULL, 27, 25, 144),
(160, 'procarbazine', 'Powder for injection', '10 mg (sulfate) in vial', 'Cytotoxic medicines', NULL, 27, 25, 145),
(161, 'vinblastine', 'Powder for injection', '1 mg (sulfate) in vial', 'Cytotoxic medicines', NULL, 27, 25, 146),
(162, 'vincristine', 'Powder for injection', '1 mg (sulfate) in vial', 'Cytotoxic medicines', NULL, 27, 25, 147),
(163, 'all-trans retinoid acid', 'Capsule', '10 mg', 'Targeted therapies', NULL, 28, 26, 148),
(164, 'gefitinib', 'Tablet', '250 mg', 'Targeted therapies', NULL, 28, 26, 149),
(165, 'imatinib', 'Tablet', '100 mg, 400 mg', 'Targeted therapies', NULL, 28, 26, 150),
(166, 'filgrastim', 'Injection', '300 mcg/ 0.5 ml in prefilled syringe, 300 mcg/ ml in 1 ml vial', 'Immunomodulators', NULL, 29, 27, 151),
(167, 'lenalidomide', 'Capsule', '25 mg', 'Immunomodulators', NULL, 29, 27, 152),
(168, 'bicalitumide', 'Tablet', '50 mg', 'Hormones and antihormones', NULL, 30, 28, 153),
(169, 'dexamethasone', 'Injection', '4 mg (as diphosphate sodium salt)/ ml in 1 ml ampoule', 'Hormones and antihormones', NULL, 30, 28, 18),
(170, 'hydrocortisone', 'Powder for injection', '100 mg (as sodium succinate) in vial', 'Hormones and antihormones', NULL, 30, 28, 20),
(171, 'letrozole', 'Tablet', '2.5 mg', 'Hormones and antihormones', NULL, 30, 28, 154),
(172, 'methylprednisolone', 'Injection', '40 mg (as sodium succinate)/ ml in 1 ml, 80 mg (as sodium succinate)/ ml', 'Hormones and antihormones', NULL, 30, 28, 155),
(173, 'prednisolone', 'Tablet', '5 mg, 10 mg, 20 mg', 'Hormones and antihormones', NULL, 30, 28, 22),
(174, 'tamoxifen', 'Tablet', '20 mg (as citrate)', 'Hormones and antihormones', NULL, 30, 28, 156),
(175, 'allopurinol', 'Tablet', '100 mg, 300 mg', 'Supportive medicines', NULL, 31, 29, 157),
(176, 'mesna', 'Injection', '100 mg/ ml in 4 ml ampoule', 'Supportive medicines', NULL, 31, 29, 158),
(177, 'ondansetron', 'Injection', '2 mg (as hydrochloride)/ ml in 2 ml, 4 ml vial', 'Supportive medicines', NULL, 31, 29, 159),
(178, 'zoledronic acid', 'Solution for infusion', '4 mg/ 100 ml in 100 ml bottle', 'Supportive medicines', NULL, 31, 29, 160),
(179, 'levodopa + carbidopa', 'Tablet', '100 mg + 10 mg, 250 mg + 25 mg', 'Antiparkinsonism medicines', NULL, 32, 30, 161),
(180, 'trihexyphenidyl (benzhexol)', 'Tablet', '2 mg (hydrochloride)', 'Antiparkinsonism medicines', NULL, 32, 30, 162),
(181, 'cyanocobalamin', 'Injection', '30 mcg/ ml', 'Antianaemia medicines', NULL, 33, 31, 163),
(182, 'ferrous salt', 'Oral liquid', 'equivalent to 25 mg iron/ ml', 'Antianaemia medicines', NULL, 33, 31, 164),
(183, 'ferrous salt + folic acid', 'Tablet', 'equivalent to 60 mg iron+ 400 mcg folic acid', 'Antianaemia medicines', NULL, 33, 31, 165),
(184, 'folic acid', 'Tablet', '5 mg', 'Antianaemia medicines', NULL, 33, 31, 166),
(185, 'iron dextran', 'Injection', 'equivalent to 50 mg iron/ ml in 2 ml ampoule', 'Antianaemia medicines', NULL, 33, 31, 167),
(186, 'enoxaparin', 'Injection', '20 mg/ 0.2 ml, 60 mg/ 0.6 ml, 80 mg/ 0.8 ml', 'Medicines affecting coagulation', NULL, 34, 32, 168),
(187, 'heparin sodium', 'Injection', '1000 IU/ ml, 5000 IU/ ml, 20 000 IU/ ml in 1 ml ampoule', 'Medicines affecting coagulation', NULL, 34, 32, 169),
(188, 'phytomenadione', 'Injection', '1 mg/ ml, 10 mg / ml in 5 ml ampoule', 'Medicines affecting coagulation', NULL, 34, 32, 170),
(189, 'protamine sulfate', 'Injection', '10 mg/ ml in 5 ml ampoule', 'Medicines affecting coagulation', NULL, 34, 32, 171),
(190, 'warfarin', 'Tablet', '1 mg, 2 mg, 5 mg (sodium salt)', 'Medicines affecting coagulation', NULL, 34, 32, 172),
(191, 'tranexamic acid', 'Injection', '100 mg/ ml in 5 ml ampoule', 'Medicines affecting coagulation', NULL, 34, 32, 173),
(192, 'deferasirox', 'Solid oral dosage form', '250 mg, 500 mg', 'Medicines for haemoglobinopathies', NULL, 35, 33, 174),
(193, 'deferiprone', 'Tablet', '500 mg', 'Medicines for haemoglobinopathies', NULL, 35, 34, 175),
(194, 'deferoxamine', 'Powder for injection', '500 mg (mesilate) in vial', 'Medicines for haemoglobinopathies', NULL, 35, 34, 32),
(195, 'hydroxyurea', 'Capsule', '200 mg, 500 mg', 'Medicines for haemoglobinopathies', NULL, 35, 34, 137),
(196, 'chlorphenamine', 'Tablet', '4 mg', 'Antihistamines', NULL, 36, 35, 176),
(197, 'dexamethasone', 'Injection', '4 mg (as disodium phosphate)/ ml in 1 ml ampoule', 'Antihistamines', NULL, 36, 35, 18),
(198, 'epinephrine (adrenaline)', 'Injection', '1 mg (as hydrochloride or tartrate)/ ml in 1 ml ampoule', 'Antihistamines', NULL, 36, 35, 19),
(199, 'hydrocortisone', 'Injection', '100 mg (as sodium succinate) in vial', 'Antihistamines', NULL, 36, 35, 20),
(200, 'pheniramine', 'Injection', '22.75 mg (maleate)/ ml', 'Antihistamines', NULL, 36, 35, 21),
(201, 'prednisolone', 'Tablet', '5 mg, 10 mg, 20 mg', 'Antihistamines', NULL, 36, 35, 22),
(202, 'fexofenadine', 'Oral solution', '30 mg/ 5 ml', 'Antihistamines', NULL, 36, 35, 23),
(203, 'charcoal, activated', 'Powder', '10 g in sachet (oral liquid as sorbitol-base slurry)', 'Non-specific antidotes', NULL, 7, 7, 24),
(204, 'acetylcysteine', 'Injection', '200 mg/ ml in 10 ml ampoule', 'Specific antidotes', NULL, 8, 8, 25),
(205, 'atropine', 'Injection', '0.6 mg/ ml in 1 ml ampoule', 'Specific antidotes', NULL, 8, 8, 8),
(206, 'calcium gluconate', 'Injection', '100 mg/ ml in 10 ml ampoule', 'Specific antidotes', NULL, 8, 8, 26),
(207, 'methylthioninium chloride (methylene blue)', 'Injection', '10 mg/ ml in 10 ml ampoule', 'Specific antidotes', NULL, 8, 8, 27),
(208, 'naloxone', 'Injection', '400 mcg (hydrochloride) in 1 ml ampoule', 'Specific antidotes', NULL, 8, 8, 28),
(209, 'potassium ferric hexacyanoferrate (II).2H2O (Prussian blue)', 'Powder', 'For oral administration', 'Specific antidotes', NULL, 8, 8, 29),
(210, 'pralidoxime', 'Injection', '500 mg, 1 g (mesilate, chloride or iodide) in ampoule', 'Specific antidotes', NULL, 8, 8, 30),
(211, 'sodium nitrite', 'Injection', '30 mg/ ml in 10 ml ampoule', 'Specific antidotes', NULL, 8, 8, 31),
(212, 'deferoxamine', 'Powder for injection', '500 mg (mesilate) in vial', 'Specific antidotes', NULL, 8, 8, 32),
(213, 'dimercaprol', 'Injection in oil', '50 mg/ ml in 2 ml ampoule', 'Specific antidotes', NULL, 8, 8, 33),
(214, 'sodium calcium edetate', 'Injection', '200 mg/ ml in 5 ml ampoule', 'Specific antidotes', NULL, 8, 8, 34),
(215, 'carbamazepine', 'Oral liquid', '100 mg/ 5 ml', 'Anticonvulsants', NULL, 9, 9, 35),
(216, 'diazepam', 'Injection', '5 mg/ ml in 2 ml ampoule', 'Anticonvulsants', NULL, 9, 9, 9),
(217, 'magnesium sulfate', 'Injection', '200 mg (sodium)/ ml', 'Anticonvulsants', NULL, 9, 9, 36),
(218, 'phenobarbital', 'Tablet', '15 mg, 30 mg, 60 mg', 'Anticonvulsants', NULL, 9, 9, 37),
(219, 'phenytoin', 'Injection', '50 mg (sodium salt)/ ml in 5 ml vial', 'Anticonvulsants', NULL, 9, 9, 38),
(220, 'valproic acid', 'Tablet (enteric coated)', '200 mg, 500 mg (sodium salt)', 'Anticonvulsants', NULL, 9, 9, 39),
(221, 'albendazole', 'Tablet (chewable)', '400 mg', 'Intestinal anthelminthics', NULL, 10, 10, 40),
(222, 'ivermectin', 'Tablet', '3 mg', 'Intestinal anthelminthics', NULL, 10, 10, 41),
(223, 'mebendazole', 'Tablet', '100 mg', 'Intestinal anthelminthics', NULL, 10, 10, 42),
(224, 'niclosamide', 'Tablet (chewable)', '500 mg', 'Intestinal anthelminthics', NULL, 10, 10, 43),
(225, 'praziquantel', 'Tablet', '150 mg, 600 mg', 'Intestinal anthelminthics', NULL, 10, 10, 44),
(226, 'diethylcarbamazine', 'Tablet', '50 mg, 100 mg, 150 mg (dihydrogen citrate)', 'Antifilarials', NULL, 11, 11, 45),
(227, 'amoxicillin', 'Powder for injection', '250 mg, 500 mg, 1 g (as sodium) in vial', 'Access group antibiotics', NULL, 12, 12, 46),
(228, 'ampicillin', 'Powder for injection', '500 mg (as sodium salt) in vial', 'Access group antibiotics', NULL, 12, 12, 47),
(229, 'benzathine benzylpenicillin', 'Powder for injection', '60000 IU, 1200000 IU, 2400000 IU in vial', 'Access group antibiotics', NULL, 12, 12, 48),
(230, 'benzylpenicillin (penicillin G)', 'Powder for injection', '300 mg (= 0.5 million IU), 600 mg (=1 million IU) (as sodium or potassium salt) in vial', 'Antibiotics', NULL, 14, 36, 49),
(231, 'cephalexin', 'Capsule', '250 mg (as monohydrate)', 'Access group antibiotics', NULL, 12, 12, 50),
(232, 'chloramphenicol', 'Capsule', '250 mg, 500 mg', 'Access group antibiotics', NULL, 12, 12, 51),
(233, 'cloxacillin', 'Capsule', '250 mg, 500 mg (as sodium salt)', 'Access group antibiotics', NULL, 12, 12, 52),
(234, 'doxycycline', 'Powder for injection', '100 mg in vial', 'Access group antibiotics', NULL, 12, 12, 53),
(235, 'gentamicin', 'Injection', '10 mg, 40 mg (as sulfate)/ ml in 2 ml vial', 'Access group antibiotics', NULL, 12, 12, 54),
(236, 'metronidazole', 'Injection', '500 mg in 100 ml vial', 'Access group antibiotics', NULL, 12, 12, 55),
(237, 'nalidixic acid', 'Tablet', '250 mg, 500 mg', 'Access group antibiotics', NULL, 12, 12, 56),
(238, 'nitrofurantoin', 'Oral liquid', '25 mg/ 5 ml', 'Access group antibiotics', NULL, 12, 12, 57),
(239, 'phenoxymethylpenicillin (penicillin V)', 'Tablet', '250 mg (as potassium salt)', 'Access group antibiotics', NULL, 12, 12, 58),
(240, 'procaine benzylpenicillin', 'Powder for injection', '300000 IU in vial', 'Access group antibiotics', NULL, 12, 12, 59),
(241, 'sulfamethoxazole + trimethoprim', 'Injection', '80 mg + 16 mg/ ml in 5 ml ampoule', 'Access group antibiotics', NULL, 12, 12, 60),
(242, 'cefazolin', 'Powder for injection', '1 g (as sodium salt) in vial', 'Watch group antibiotics', NULL, 13, 13, 61),
(243, 'amikacin', 'Injection', '250 mg (as sulfate)/ ml in 2 ml vial', 'Watch group antibiotics', NULL, 13, 13, 62),
(244, 'amoxicillin + clavulanic acid', 'Powder for injection', '500 mg (as sodium) + 100 mg (as potassium salt) in vial', 'Watch group antibiotics', NULL, 13, 13, 63),
(245, 'azithromycin', 'Powder for oral liquid', '200 mg/ 5 ml', 'Watch group antibiotics', NULL, 13, 13, 64),
(246, 'cefixime', 'Powder for oral liquid', '100 mg/ 5 ml', 'Watch group antibiotics', NULL, 13, 13, 65),
(247, 'ciprofloxacin', 'Oral liquid', '250 mg/ 5 ml (anhydrous)', 'Watch group antibiotics', NULL, 13, 13, 66),
(248, 'clindamycin', 'Capsule', '150 mg (as hydrochloride)', 'Watch group antibiotics', NULL, 13, 13, 67),
(249, 'erythromycin', 'Oral liquid', '250 mg/ 5 ml (as stearate)', 'Watch group antibiotics', NULL, 13, 13, 68),
(250, 'cefotaxime', 'Powder for injection', '1 g (as sodium salt) per vial', 'Watch group antibiotics', NULL, 13, 13, 69),
(251, 'ceftriaxone', 'Powder for injection', '1 g (as sodium salt) in vial', 'Watch group antibiotics', NULL, 13, 13, 70),
(252, 'ciprofloxacin', 'Solution for IV infusion', '2 mg/ ml in 100 ml bottle', 'Watch group antibiotics', NULL, 13, 13, 66),
(253, 'clarithromycin', 'Powder for oral liquid', '125 mg/ 5 ml', 'Watch group antibiotics', NULL, 13, 13, 71),
(254, 'meropenem', 'Powder for injection', '500 mg (as trihydrate) in vial', 'Reserve group antibiotics', NULL, 15, 14, 72),
(255, 'polymyxin B', 'Powder for injection', '500,000 IU in vial', 'Reserve group antibiotics', NULL, 15, 14, 73),
(256, 'piperacillin + tazobactam', 'Powder for injection', '2 g + 250 mg, 4 g + 500 mg in vial', 'Reserve group antibiotics', NULL, 15, 14, 74),
(257, 'vancomycin', 'Powder for injection', '250 mg (as hydrochloride) in vial', 'Reserve group antibiotics', NULL, 15, 14, 75),
(258, 'colistin', 'Powder for injection', '1 million IU in vial', 'Reserve group antibiotics', NULL, 15, 14, 76),
(259, 'linezolid', 'Injection for intravenous administration', '2 mg/mL in 300 mL bag', 'Reserve group antibiotics', NULL, 15, 14, 77),
(260, 'linezolid', 'Powder for oral liquid', '100 mg/5 mL', 'Reserve group antibiotics', NULL, 15, 14, 77),
(261, 'linezolid', 'Tablet', '400 mg, 600 mg', 'Reserve group antibiotics', NULL, 15, 14, 77),
(262, 'clofazimine', 'Capsule', '50 mg, 100 mg', 'Antileprosy medicines', NULL, 16, 15, 78),
(263, 'dapsone', 'Tablet', '50 mg, 100 mg', 'Antileprosy medicines', NULL, 16, 15, 79),
(264, 'rifampicin', 'Solid oral dosage form', '150 mg, 300 mg', 'Antileprosy medicines', NULL, 16, 15, 80),
(265, 'ethambutol', 'Tablet', '100 mg, 400 mg, 600 mg (hydrochloride)', 'Antituberculosis medicines', NULL, 17, 16, 81),
(266, 'isoniazid', 'Tablet', '50 mg, 100 mg, 300 mg', 'Antituberculosis medicines', NULL, 17, 16, 82),
(267, 'pyrazinamide', 'Tablet', '150 mg', 'Antituberculosis medicines', NULL, 17, 16, 83),
(268, 'streptomycin', 'Powder for injection', '1 g (as sulfate) in vial', 'Antituberculosis medicines', NULL, 17, 16, 84),
(269, 'amphotericin B', 'Powder for injection', '50 mg in vial (as deoxycholate or liposomal complex)', 'Antifungal medicines', NULL, 18, 17, 85),
(270, 'clotrimazole', 'Cream', '1% w/w', 'Antifungal medicines', NULL, 18, 17, 86),
(271, 'fluconazole', 'Solid oral dosage form', '150 mg, 200 mg', 'Antifungal medicines', NULL, 18, 17, 87),
(272, 'flucytosine', 'Capsule', '500 mg', 'Antifungal medicines', NULL, 18, 17, 88),
(273, 'itraconazole', 'Capsule', '100 mg', 'Antifungal medicines', NULL, 18, 17, 89),
(274, 'nystatin', 'Oral liquid', '50 mg/5 ml', 'Antifungal medicines', NULL, 18, 17, 90),
(275, 'aciclovir', 'Tablet', '200 mg, 400 mg, 800 mg', 'Antiherpes medicines', NULL, 19, 18, 91),
(276, 'abacavir (ABC)', 'Tablet', '300 mg', 'Antiretroviral medicines', NULL, 20, 19, 92),
(277, 'lamivudine (3TC)', 'Oral liquid', '50 mg/5 ml', 'Antiretroviral medicines', NULL, 20, 19, 93),
(278, 'tenofovir disoproxil fumarate (TDF)', 'Tablet', '300 mg', 'Antiretroviral medicines', NULL, 20, 19, 94),
(279, 'zidovudine (ZDV or AZT)', 'Oral liquid', '50 mg/5 ml', 'Antiretroviral medicines', NULL, 20, 19, 95),
(280, 'efavirenz (EFV or EFZ)', 'Tablet', '200 mg, 600 mg', 'Antiretroviral medicines', NULL, 20, 19, 96),
(281, 'nevirapine (NVP)', 'Oral liquid', '50 mg/5 ml, 10 mg/ml', 'Antiretroviral medicines', NULL, 20, 19, 97),
(282, 'atazanavir + ritonavir', 'Tablet (heat stable)', '300 mg + 100 mg', 'Antiretroviral medicines', NULL, 20, 19, 98),
(283, 'darunavir', 'Tablet', '600 mg', 'Antiretroviral medicines', NULL, 20, 19, 99),
(284, 'lopinavir + ritonavir (LPV/r)', 'Solid oral dosage form', '40 mg + 10 mg', 'Antiretroviral medicines', NULL, 20, 19, 100),
(285, 'dolutegravir', 'Tablet', '50 mg', 'Antiretroviral medicines', NULL, 20, 19, 101),
(286, 'raltegravir', 'Tablet', '100 mg, 400 mg', 'Antiretroviral medicines', NULL, 20, 19, 102),
(287, 'sofosbuvir + velpatasvir', 'Tablet', '400 mg + 100 mg', 'Antihepatitis medicines', NULL, 21, 20, 103),
(288, 'ledipasvir + sofosbuvir', 'Tablet', '90 mg + 400 mg', 'Antihepatitis medicines', NULL, 21, 20, 104),
(289, 'ribavirin', 'Solid oral dosage form', '200 mg, 400 mg', 'Antihepatitis medicines', NULL, 21, 20, 105),
(290, 'metronidazole', 'Oral liquid', '200 mg/5 ml', 'Antiamoebic and antigiardiasis medicines', NULL, 22, 21, 55),
(291, 'secnidazole', 'Oral granules', '2 g', 'Antiamoebic and antigiardiasis medicines', NULL, 22, 21, 106),
(292, 'tinidazole', 'Tablet', '500 mg', 'Antiamoebic and antigiardiasis medicines', NULL, 22, 21, 107),
(293, 'artemether', 'Injection', '80 mg/ml in 1 ml ampoule', 'Antimalarial medicines', NULL, 24, 22, 108),
(294, 'artemether + lumefantrine', 'Tablet', '20 mg + 120 mg', 'Antimalarial medicines', NULL, 24, 22, 109),
(295, 'chloroquine', 'Injection', '40 mg/ml in 5 ml ampoule', 'Antimalarial medicines', NULL, 24, 22, 110),
(296, 'chloroquine', 'Oral liquid', '50 mg/5 ml', 'Antimalarial medicines', NULL, 24, 22, 110),
(297, 'chloroquine', 'Tablet', '150 mg', 'Antimalarial medicines', NULL, 24, 22, 110),
(298, 'dihydroartemisinin + piperaquine phosphate', 'Tablet', '40 mg + 320 mg', 'Antimalarial medicines', NULL, 24, 22, 111),
(299, 'primaquine', 'Tablet', '7.5 mg, 15 mg', 'Antimalarial medicines', NULL, 24, 22, 112),
(300, 'quinine', 'Injection', '300 mg/ml in 2 ml ampoule', 'Antimalarial medicines', NULL, 24, 22, 113),
(301, 'quinine', 'Tablet', '300 mg', 'Antimalarial medicines', NULL, 24, 22, 113),
(302, 'sulfadoxine + pyrimethamine', 'Tablet', '500 mg + 25 mg', 'Antimalarial medicines', NULL, 24, 22, 114),
(303, 'atovaquone + proguanil', 'Tablet', '62.5 mg + 25 mg, 250 mg + 100 mg', 'Antimalarial medicines', NULL, 24, 22, 115),
(304, 'doxycycline', 'Solid oral dosage form', '100 mg', 'Antimalarial medicines', NULL, 24, 22, 53),
(305, 'mefloquine', 'Tablet', '250 mg', 'Antimalarial medicines', NULL, 24, 22, 116),
(306, 'paracetamol', 'Tablet', '500 mg', 'Antimigraine medicines', NULL, 25, 23, 14),
(307, 'propranolol', 'Tablet', '20 mg, 40 mg', 'Antimigraine medicines', NULL, 25, 23, 117),
(308, 'azathioprine', 'Tablet', '25 mg, 50 mg', 'Immunomodulators for non-malignant diseases', NULL, 26, 24, 118),
(309, 'ciclosporin (cyclosporine)', 'Capsule', '25 mg', 'Immunomodulators for non-malignant diseases', NULL, 26, 24, 119),
(310, 'bleomycin', 'Powder for injection', '15 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 120),
(311, 'bendamustine', 'Injection', '2.5 mg in 10 ml vial', 'Cytotoxic medicines', NULL, 27, 25, 121),
(312, 'capecitabine', 'Tablet', '500 mg', 'Cytotoxic medicines', NULL, 27, 25, 122),
(313, 'carboplatin', 'Injection', '150 mg, 450 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 123),
(314, 'chlorambucil', 'Tablet', '2 mg, 5 mg', 'Cytotoxic medicines', NULL, 27, 25, 124),
(315, 'cisplatin', 'Injection', '10 mg, 50 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 125),
(316, 'cyclophosphamide', 'Powder for injection', '200 mg, 500 mg, 1 g in vial', 'Cytotoxic medicines', NULL, 27, 25, 126),
(317, 'cyclophosphamide', 'Tablet', '50 mg', 'Cytotoxic medicines', NULL, 27, 25, 126),
(318, 'cytarabine', 'Powder for injection', '100 mg, 500 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 127),
(319, 'dacarbazine', 'Powder for injection', '100 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 128),
(320, 'dactinomycin', 'Powder for injection', '500 mcg in vial', 'Cytotoxic medicines', NULL, 27, 25, 129),
(321, 'daunorubicin', 'Powder for injection', '20 mg (hydrochloride) in vial', 'Cytotoxic medicines', NULL, 27, 25, 130),
(322, 'docetaxel', 'Injection', '20 mg/ ml, 40 mg/ ml', 'Cytotoxic medicines', NULL, 27, 25, 131),
(323, 'doxorubicin', 'Powder for injection', '10 mg, 50 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 132),
(324, 'epirubicin', 'Injection', '10 mg, 50 mg', 'Cytotoxic medicines', NULL, 27, 25, 133),
(325, 'etoposide', 'Capsule', '100 mg', 'Cytotoxic medicines', NULL, 27, 25, 134),
(326, 'etoposide', 'Injection', '20 mg/ ml in 5 ml ampoule', 'Cytotoxic medicines', NULL, 27, 25, 134),
(327, 'fluorouracil', 'Injection', '50 mg/ ml in 5 ml, 10 ml ampoule', 'Cytotoxic medicines', NULL, 27, 25, 135),
(328, 'fluorouracil', 'Powder for injection', '200 mg, 1 g in vial', 'Cytotoxic medicines', NULL, 27, 25, 135),
(329, 'gemcitabine', 'Powder for injection', '1 g', 'Cytotoxic medicines', NULL, 27, 25, 136),
(330, 'hydroxyurea', 'Capsule', '500 mg', 'Cytotoxic medicines', NULL, 27, 25, 137),
(331, 'ifosfamide + mesna', 'Powder for injection', '1 g + 200 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 138),
(332, 'l-asparaginase', 'Powder for injection', '50 mg in vial', 'Cytotoxic medicines', NULL, 27, 25, 139),
(333, 'melphalan', 'Tablet', '2 mg, 5 mg', 'Cytotoxic medicines', NULL, 27, 25, 140),
(334, 'mercaptopurine', 'Powder for injection', '15 mg, 50 mg (as sodium salt) in vial', 'Cytotoxic medicines', NULL, 27, 25, 141),
(335, 'methotrexate', 'Tablet', '2.5 mg, 5 mg, 10 mg (as sodium salt)', 'Cytotoxic medicines', NULL, 27, 25, 142),
(336, 'mitomycin', 'Powder for injection', '6 mg/ ml in 5 ml, 17 ml', 'Cytotoxic medicines', NULL, 27, 25, 143),
(337, 'paclitaxel', 'Capsule', '50 mg (as hydrochloride)', 'Cytotoxic medicines', NULL, 27, 25, 144),
(338, 'procarbazine', 'Powder for injection', '10 mg (sulfate) in vial', 'Cytotoxic medicines', NULL, 27, 25, 145),
(339, 'vinblastine', 'Powder for injection', '1 mg (sulfate) in vial', 'Cytotoxic medicines', NULL, 27, 25, 146),
(340, 'vincristine', 'Powder for injection', '1 mg (sulfate) in vial', 'Cytotoxic medicines', NULL, 27, 25, 147),
(341, 'all-trans retinoid acid', 'Capsule', '10 mg', 'Targeted therapies', NULL, 28, 26, 148),
(342, 'gefitinib', 'Tablet', '250 mg', 'Targeted therapies', NULL, 28, 26, 149),
(343, 'imatinib', 'Tablet', '100 mg, 400 mg', 'Targeted therapies', NULL, 28, 26, 150),
(344, 'filgrastim', 'Injection', '300 mcg/ 0.5 ml in prefilled syringe, 300 mcg/ ml in 1 ml vial', 'Immunomodulators', NULL, 29, 27, 151),
(345, 'lenalidomide', 'Capsule', '25 mg', 'Immunomodulators', NULL, 29, 27, 152),
(346, 'bicalutamide', 'Tablet or capsule', '50 mg', 'Hormones and antihormones', NULL, 37, 28, 177),
(347, 'coagulation factor VIII', 'Powder for injection', '500 IU/vial', 'Blood products of human origin and plasma substitutes', NULL, 38, 37, 178),
(348, 'coagulation factor IX', 'Powder for injection', '500 IU/vial, 1000 IU/vial', 'Blood products of human origin and plasma substitutes', NULL, 38, 37, 179),
(349, 'albumin, human', 'Injectable solution', '20% or 25%', 'Blood products of human origin and plasma substitutes', NULL, 38, 37, 180),
(350, 'polygeline', 'Injectable solution', '0.035', 'Blood products of human origin and plasma substitutes', NULL, 38, 37, 181),
(351, 'bisoprolol', 'Tablet', '5 mg', 'Cardiovascular medicines', NULL, 39, 38, 182),
(352, 'glyceryl trinitrate', 'Tablet (sublingual)', '500 mcg', 'Cardiovascular medicines', NULL, 39, 38, 183),
(353, 'isosorbide dinitrate', 'Tablet (sublingual)', '5 mg, 10 mg', 'Cardiovascular medicines', NULL, 39, 38, 184),
(354, 'metoprolol', 'Tablet', '12.5 mg, 25 mg, 50 mg (as tartarate), 12.5 mg (as succinate)', 'Cardiovascular medicines', NULL, 39, 38, 185),
(355, 'verapamil', 'Injection', '2.5 mg/ml in 2 ml ampoule', 'Cardiovascular medicines', NULL, 39, 38, 186),
(356, 'verapamil', 'Tablet', '40 mg, 80 mg (hydrochloride)', 'Cardiovascular medicines', NULL, 39, 38, 186),
(357, 'amiodarone', 'Injection', '50 mg (hydrochloride)/ml in 3 ml ampoule', 'Cardiovascular medicines', NULL, 40, 39, 187),
(358, 'amiodarone', 'Tablet', '100 mg, 200 mg', 'Cardiovascular medicines', NULL, 40, 39, 187),
(359, 'digoxin', 'Injection', '250 mcg/ml in 2 ml ampoule', 'Cardiovascular medicines', NULL, 40, 39, 188),
(360, 'digoxin', 'Oral liquid', '50 mcg/ml', 'Cardiovascular medicines', NULL, 40, 39, 188),
(361, 'digoxin', 'Tablet', '62.5 mcg, 125 mg, 250 mcg', 'Cardiovascular medicines', NULL, 40, 39, 188),
(362, 'epinephrine (adrenaline)', 'Injection', '100 mcg (as acid tartrate or hydrochloride)/ml in 10 ml ampoule', 'Cardiovascular medicines', NULL, 40, 39, 19),
(363, 'isoprenaline', 'Injection', '1 mg (hydrochloride)/ml in vial', 'Cardiovascular medicines', NULL, 40, 39, 189),
(364, 'lidocaine (lignocaine preservative free)', 'Injection', '20 mg (hydrochloride)/ml in vial', 'Cardiovascular medicines', NULL, 40, 39, 190),
(365, 'metoprolol', 'Injection', '2.5 mg/ml in 2 ml ampoule', 'Cardiovascular medicines', NULL, 40, 39, 185),
(366, 'amlodipine', 'Tablet', '2.5 mg, 5 mg (as maleate, mesylate or besylate)', 'Cardiovascular medicines', NULL, 41, 40, 191),
(367, 'amlodipine + losartan', 'Tablet', '5 mg + 25 mg, 5 mg + 50 mg', 'Cardiovascular medicines', NULL, 41, 40, 192),
(368, 'enalapril', 'Tablet', '2.5 mg, 5 mg, 10 mg, 20 mg (as hydrogen maleate)', 'Cardiovascular medicines', NULL, 41, 40, 193),
(369, 'hydralazine', 'Powder for injection', '20 mg (hydrochloride) in ampoule', 'Cardiovascular medicines', NULL, 41, 40, 194),
(370, 'hydrochlorothiazide', 'Tablet', '12.5 mg, 25 mg', 'Cardiovascular medicines', NULL, 41, 40, 195),
(371, 'labetalol', 'Injection', '5 mg/ml in 20 ml', 'Cardiovascular medicines', NULL, 41, 40, 196),
(372, 'losartan', 'Tablet', '50 mg', 'Cardiovascular medicines', NULL, 41, 40, 197),
(373, 'methyldopa', 'Tablet', '25 mg, 50 mg, 250 mg', 'Cardiovascular medicines', NULL, 41, 40, 198),
(374, 'nifedipine', 'Tablet (sustained release)', '10 mg, 20 mg', 'Cardiovascular medicines', NULL, 41, 40, 199),
(375, 'prazosin', 'Tablet (sustained release)', '500 mcg, 1 mg (mesilate)', 'Cardiovascular medicines', NULL, 41, 40, 200),
(376, 'sodium nitroprusside', 'Powder for infusion', '50 mg in ampoule', 'Cardiovascular medicines', NULL, 41, 40, 201),
(377, 'furosemide', 'Injection', '10 mg/ml in 2 ml ampoule', 'Cardiovascular medicines', NULL, 42, 41, 202),
(378, 'furosemide', 'Tablet', '20 mg, 40 mg', 'Cardiovascular medicines', NULL, 42, 41, 202),
(379, 'losartan', 'Tablet', '25 mg, 50 mg', 'Cardiovascular medicines', NULL, 42, 41, 197),
(380, 'ramipril', 'Tablet', '2.5 mg, 5 mg', 'Cardiovascular medicines', NULL, 42, 41, 203),
(381, 'spironolactone', 'Tablet', '12.5 mg, 25 mg', 'Cardiovascular medicines', NULL, 42, 41, 204),
(382, 'dobutamine', 'Injection', '12.5 mg (as hydrochloride)/ml in 20 ml ampoule', 'Cardiovascular medicines', NULL, 42, 41, 205),
(383, 'dobutamine', 'Injection', '12.5 mg (as hydrochloride)/ml in 20 ml ampoule', 'Cardiovascular medicines', NULL, 42, 41, 206),
(384, 'dopamine', 'Injection', '40 mg (hydrochloride)/ml in 5 ml vial', 'Cardiovascular medicines', NULL, 42, 41, 207),
(385, 'norepinephrine (noradrenaline)', 'Injection', '1 mg/ml in 2 ml ampoule', 'Cardiovascular medicines', NULL, 42, 41, 208),
(386, 'acetylsalicylic acid (aspirin)', 'Tablet', '50 mg, 75 mg, 150 mg, 300 mg', 'Cardiovascular medicines', NULL, 43, 42, 209),
(387, 'clopidogrel', 'Tablet', '75 mg', 'Cardiovascular medicines', NULL, 43, 42, 210),
(388, 'streptokinase', 'Injection', '750,000 IU, 1,500,000 IU in vial', 'Cardiovascular medicines', NULL, 44, 43, 211),
(389, 'atorvastatin', 'Tablet', '10 mg, 20 mg (as calcium trihydrate)', 'Cardiovascular medicines', NULL, 45, 44, 212),
(390, 'fenofibrate', 'Tablet', '80 mg, 160 mg', 'Cardiovascular medicines', NULL, 45, 44, 213),
(391, 'benzoic acid + salicylic acid', 'Ointment or cream', '6% + 3% w/w', 'Dermatological medicines', NULL, 18, 17, 214),
(392, 'clotrimazole', 'Cream', '1% w/w', 'Dermatological medicines', NULL, 18, 17, 86),
(393, 'povidone iodine', 'Solution', '5% w/v', 'Dermatological medicines', NULL, 46, 45, 215),
(394, 'silver sulfadiazine', 'Cream', '1% w/w', 'Dermatological medicines', NULL, 46, 45, 216),
(395, 'mupirocin', 'Cream or ointment', '0.02', 'Dermatological medicines', NULL, 46, 45, 217),
(396, 'fusidic acid', 'Cream', '0.02', 'Dermatological medicines', NULL, 46, 45, 218),
(397, 'calamine', 'Lotion', '15% w/v', 'Dermatological medicines', NULL, 47, 46, 219),
(398, 'betamethasone', 'Ointment or cream', '0.1% (as valerate)', 'Dermatological medicines', NULL, 47, 46, 220),
(399, 'hydrocortisone', 'Ointment or cream', '1% w/w (acetate)', 'Dermatological medicines', NULL, 47, 46, 20),
(400, 'benzoyl peroxide', 'Cream or lotion', '0.05', 'Dermatological medicines', NULL, 48, 47, 221),
(401, 'salicylic acid', 'Cream', '0.1', 'Dermatological medicines', NULL, 48, 47, 222),
(402, 'podophyllotoxin', 'Solution', '0.5% w/v in 3.5 ml bottle', 'Dermatological medicines', NULL, 48, 47, 223),
(403, 'permethrin', 'Lotion', '1%, 5%', 'Dermatological medicines', NULL, 49, 48, 224),
(404, 'benzyl benzoate', 'Lotion', '25% w/v', 'Dermatological medicines', NULL, 49, 48, 225),
(405, 'fluorescein', 'Eye drops', '1%, 2% (sodium salt)', 'Diagnostic agents', NULL, 50, 49, 226),
(406, 'fluorescein', 'Injection', '10%, 20% (sodium salt) in 5 ml ampoule', 'Diagnostic agents', NULL, 50, 49, 226),
(407, 'amidotrizoate', 'Injection', '140-420 mg iodine (as sodium or meglumine salt)/ml in 20 ml, 50 ml ampoule', 'Diagnostic agents', NULL, 51, 50, 227),
(408, 'barium sulfate', 'Aqueous suspension', '100-250% w/v', 'Diagnostic agents', NULL, 51, 50, 228),
(409, 'iohexol', 'Injection', '140-350 mg iodine/ml in 10 ml, 20 ml ampoule or 50 ml vial', 'Diagnostic agents', NULL, 51, 50, 229),
(410, 'meglumine iotroxate', 'Solution', '5 g-8 g iodine in 100-250 ml', 'Diagnostic agents', NULL, 51, 50, 230),
(411, 'meglumine iotroxate', 'Solution', '5 g-8 g iodine in 100-250 ml', 'Diagnostic agents', NULL, 51, 50, 230),
(412, 'chlorhexidine', 'Solution', '5% (digluconate)', 'Disinfectants and antiseptics', NULL, 52, 51, 231),
(413, 'ethanol (rectified spirit)', 'Liquid', '70% (denatured)', 'Disinfectants and antiseptics', NULL, 52, 51, 232),
(414, 'povidone iodine', 'Solution', '10% w/v (equivalent to 1% available iodine)', 'Disinfectants and antiseptics', NULL, 52, 51, 215),
(415, 'glutaraldehyde', 'Solution', '0.02', 'Disinfectants and antiseptics', NULL, 53, 52, 233),
(416, 'furosemide', 'Injection', '10 mg/ml in 2 ml ampoule', 'Diuretics', NULL, 54, 53, 202),
(417, 'hydrochlorothiazide', 'Tablet', '25 mg', 'Diuretics', NULL, 54, 53, 195),
(418, 'spironolactone', 'Tablet', '25 mg', 'Diuretics', NULL, 54, 53, 204),
(419, 'omeprazole', 'Capsule', '20 mg', 'Gastrointestinal medicines', NULL, 55, 54, 234),
(420, 'ranitidine', 'Injection', '25 mg (as hydrochloride)/ml in 2 ml ampoule', 'Gastrointestinal medicines', NULL, 55, 54, 235),
(421, 'domperidone', 'Tablet', '10 mg', 'Gastrointestinal medicines', NULL, 56, 55, 236),
(422, 'ondansetron', 'Injection', '2 mg (as hydrochloride)/ml in 2 ml, 4 ml vial', 'Gastrointestinal medicines', NULL, 56, 55, 159),
(423, 'metoclopramide', 'Injection', '5 mg (hydrochloride)/ml in 2 ml ampoule', 'Gastrointestinal medicines', NULL, 56, 55, 237),
(424, 'promethazine', 'Injection', '25 mg (hydrochloride)/ml in 2 ml ampoule', 'Gastrointestinal medicines', NULL, 56, 55, 238),
(425, 'sulfasalazine', 'Tablet', '500 mg', 'Gastrointestinal medicines', NULL, 57, 56, 239),
(426, 'lactulose', 'Solution', '3.35 mg/5 ml', 'Gastrointestinal medicines', NULL, 58, 57, 240),
(427, 'magnesium sulfate', 'Powder', '500 g', 'Gastrointestinal medicines', NULL, 58, 57, 36),
(428, 'bisacodyl', 'Tablet', '5 mg', 'Gastrointestinal medicines', NULL, 58, 57, 241),
(429, 'ispaghula husk', 'Oral powder', '500 mg', 'Gastrointestinal medicines', NULL, 58, 57, 242),
(430, 'oral rehydration salts', 'ORS Powder', 'For dilution in 1 L (as per WHO recommended formula)', 'Gastrointestinal medicines', NULL, 59, 58, 243),
(431, 'zinc sulfate', 'Tablet (dispersible)', 'Equivalent to zinc 10 mg, 20 mg (scored)', 'Gastrointestinal medicines', NULL, 59, 58, 244),
(432, 'hyoscine butylbromide', 'Injection', '20 mg/ml in 1 ml ampoule', 'Gastrointestinal medicines', NULL, 60, 59, 245),
(433, 'dexamethasone', 'Injection', '4 mg (as disodium phosphate salt)/ml in 1 ml ampoule', 'Medicines for endocrine disorders', NULL, 61, 60, 18),
(434, 'hydrocortisone', 'Powder for injection', '100 mg (as sodium succinate) in vial', 'Medicines for endocrine disorders', NULL, 61, 60, 20),
(435, 'prednisolone', 'Tablet', '5 mg, 10 mg, 20 mg', 'Medicines for endocrine disorders', NULL, 61, 60, 22),
(436, 'fludrocortisone', 'Tablet', '100 mcg (acetate)', 'Medicines for endocrine disorders', NULL, 61, 60, 246),
(437, 'testosterone', 'Injection', '200 mg in 1 ml ampoule', 'Medicines for endocrine disorders', NULL, 62, 61, 247),
(438, 'ethinylestradiol', 'Tablet', '50 mcg', 'Medicines for endocrine disorders', NULL, 63, 62, 248),
(439, 'norethisterone', 'Tablet', '5 mg', 'Medicines for endocrine disorders', NULL, 64, 63, 249),
(440, 'medroxyprogesterone acetate', 'Injection (Depot intramuscular)', '150 mg/ml in 1 ml vial', 'Medicines for endocrine disorders', NULL, 64, 63, 250),
(441, 'insulin (soluble)', 'Injection', '40 IU/ml in 10 ml vial', 'Medicines for diabetes', NULL, 65, 64, 251),
(442, 'intermediate acting insulin (NPH)', 'Injection', '40 IU/ml in 10 ml vial (as compound insulin zinc suspension or isophane insulin)', 'Medicines for diabetes', NULL, 65, 64, 252),
(443, 'gliclazide', 'Tablet', '40 mg, 80 mg', 'Medicines for diabetes', NULL, 66, 65, 253),
(444, 'metformin', 'Tablet', '500 mg, 850 mg, 1 g (hydrochloride)', 'Medicines for diabetes', NULL, 66, 65, 254),
(445, 'carbimazole', 'Tablet', '5 mg', 'Medicines for endocrine disorders', NULL, 67, 66, 255),
(446, 'levothyroxine', 'Tablet', '25 mcg, 50 mcg, 75 mcg, 100 mcg (sodium salt)', 'Medicines for endocrine disorders', NULL, 67, 66, 256),
(447, 'lugol�s iodine', 'Oral solution', 'Iodine 5% + potassium iodide 10%', 'Medicines for endocrine disorders', NULL, 67, 66, 257),
(448, 'desmopressin', 'Injection', '4 mcg/ml', 'Medicines for endocrine disorders', NULL, 68, 67, 258),
(449, 'tuberculin, purified protein derivative (PPD)', 'Injection', '', 'Immunological diagnostic agents', NULL, 69, 68, 259),
(450, 'diphtheria antitoxin (immunoglobulin)', 'Injection', '10000 IU, 20000 IU in vial', 'Sera and immunoglobulins', NULL, 70, 69, 260),
(451, 'polyvenom anti-snake serum', 'Injection', 'in vial', 'Sera and immunoglobulins', NULL, 70, 69, 261),
(452, 'tetanus antitoxin (immunoglobulin)', 'Injection', '1000 IU/ ml, 3000 IU/ ml in vial', 'Sera and immunoglobulins', NULL, 70, 69, 262),
(453, 'BCG Vaccine', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 263),
(454, 'diphtheria, tetanus, pertussis, hepatitis B, haemophilus influenzae type b Vaccine (pentavalent)', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 264),
(455, 'japanese encephalitis SA 14-14-2 strain Vaccine', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 265),
(456, 'measles rubella (MR)', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 266);
INSERT INTO `Medications` (`MedicationID`, `MedicationName`, `Route`, `Dose`, `Indications`, `SecondChoice`, `CategoryID`, `SubCategoryID`, `IngredientID`) VALUES
(457, 'poliomyelitis (oral) Vaccine', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 267),
(458, 'poliomyelitis (inactivated) Vaccine', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 268),
(459, 'pneumococcal Vaccine', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 269),
(460, 'rotavirus Vaccine', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 270),
(461, 'tetanus diphtheria (Td)', 'Vaccine', '', 'Vaccines for universal immunization', NULL, 71, 70, 271),
(462, 'hepatitis A Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 272),
(463, 'hepatitis B Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 273),
(464, 'human papillomavirus vaccine (HPV)', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 274),
(465, 'Haemophilus influenzae type b vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 275),
(466, 'influenza (seasonal) Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 276),
(467, 'meningococcal meningitis Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 277),
(468, 'measles Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 278),
(469, 'mumps Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 279),
(470, 'rubella Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 280),
(471, 'tetanus toxoid', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 281),
(472, 'typhoid Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 282),
(473, 'yellow fever Vaccine', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 283),
(474, 'rabies vaccine, freeze-dried', 'Vaccine', '', 'Vaccines for specific groups of individuals', NULL, 72, 71, 284),
(475, 'neostigmine', 'Injection', '500 micrograms in 1 mL ampoule; 2.5 mg (metilsulfate) in 1 mL ampoule', 'Muscle relaxants (peripherally acting) and cholinesterase inhibitors', NULL, 73, 72, 285),
(476, 'suxamethonium (succinylcholine)', 'Injection', '50 mg (chloride)/ ml in 10 vial', 'Muscle relaxants (peripherally acting) and cholinesterase inhibitors', NULL, 73, 72, 286),
(477, 'vecuronium', 'Powder for injection', '4 mg, 10 mg (bromide) in vial', 'Muscle relaxants (peripherally acting) and cholinesterase inhibitors', NULL, 73, 72, 287),
(478, 'atracurium', 'Powder for injection', '10 mg (besylate)/ ml', 'Muscle relaxants (peripherally acting) and cholinesterase inhibitors', NULL, 73, 72, 288),
(479, 'aciclovir', 'Ointment', '3% W/W', 'Ophthalmological preparations', NULL, 74, 73, 91),
(480, 'ciprofloxacin', 'Solution (eye/ ear drops)', '0.3% (as hydrochloride)', 'Ophthalmological preparations', NULL, 74, 73, 289),
(481, 'ciprofloxacin', 'Solution (eye/ear drops)', '0.3% (as hydrochloride)', 'Ophthalmological preparations', NULL, 74, 73, 66),
(482, 'natamycin', 'Suspension (eye drop)', '0.05', 'Ophthalmological preparations', NULL, 74, 73, 290),
(483, 'chloramphenicol', 'Eye ointment', '1% w/w', 'Ophthalmological preparations', NULL, 74, 73, 51),
(484, 'fluconazole', 'Solution (eye drop)', '0.003', 'Ophthalmological preparations', NULL, 74, 73, 87),
(485, 'ofloxacin', 'Solution (eye drop)', '0.003', 'Ophthalmological preparations', NULL, 74, 73, 291),
(486, 'tetracycline', 'Eye ointment', '1% (hydrochloride)', 'Ophthalmological preparations', NULL, 74, 73, 292),
(487, 'prednisolone', 'Solution (eye drops)', '0.5% (sodium phosphate)', 'Ophthalmological preparations', NULL, 75, 74, 22),
(488, 'lidocaine (lignocaine)', 'Injection (topical)', '2%, 4%', 'Ophthalmological preparations', NULL, 3, 3, 6),
(489, 'proparacaine', 'Solution (eye drops)', '0.005', 'Ophthalmological preparations', NULL, 3, 3, 293),
(490, 'acetazolamide', 'Tablet', '250 mg', 'Ophthalmological preparations', NULL, 76, 75, 294),
(491, 'pilocarpine', 'Solution (eye drops)', '2%, 4% (hydrochloride)', 'Ophthalmological preparations', NULL, 76, 75, 295),
(492, 'timolol', 'Solution (eye drops)', '0.5% (maleate)', 'Ophthalmological preparations', NULL, 76, 75, 296),
(493, 'atropine', 'Solution (eye drops)', '1% (sulfate)', 'Ophthalmological preparations', NULL, 77, 76, 8),
(494, 'tropicamide', 'Solution (eye drops)', '0.005', 'Ophthalmological preparations', NULL, 77, 76, 297),
(495, 'ethinylestradiol + levonorgestrel', 'Tablet', '30 mcg + 150 mcg, 20 mcg + 1.0 mg', 'Medicines for reproductive health and perinatal care', NULL, 78, 77, 298),
(496, 'ethinylestradiol + norethisterone', 'Tablet', '35 mcg + 1 mg', 'Medicines for reproductive health and perinatal care', NULL, 78, 77, 299),
(497, 'levonorgestrel', 'Tablet', '750 mcg (pack of two), 1.5 mg', 'Medicines for reproductive health and perinatal care', NULL, 78, 77, 300),
(498, 'medroxyprogesterone acetate', 'Injection (Depot intramuscular)', '150 mg/ml in 1 ml vial', 'Medicines for reproductive health and perinatal care', NULL, 79, 78, 250),
(499, 'clomifene', 'Tablet', '50 mg (citrate)', 'Medicines for reproductive health and perinatal care', NULL, 80, 79, 301),
(500, 'methylergometrine', 'Injection', '200 mcg (maleate)/ml in ampoule', 'Medicines for reproductive health and perinatal care', NULL, 81, 80, 302),
(501, 'oxytocin', 'Injection', '5 IU/ml, 10 IU/ml in 1 ml ampoule', 'Medicines for reproductive health and perinatal care', NULL, 81, 80, 303),
(502, 'mifepristone', 'Tablet', '200 mg', 'Medicines for reproductive health and perinatal care', NULL, 81, 80, 304),
(503, 'misoprostol', 'Tablet', '200 mcg, 600 mcg', 'Medicines for reproductive health and perinatal care', NULL, 81, 80, 305),
(504, 'nifedipine', 'Capsule (immediate release)', '10 mg', 'Medicines for reproductive health and perinatal care', NULL, 82, 81, 199),
(505, 'caffeine citrate', 'Injection', '20 mg/ml (equivalent to 10 mg caffeine base/ml)', 'Medicines for reproductive health and perinatal care', NULL, 83, 82, 306),
(506, 'chlorhexidine', 'Solution or gel', '7.1% (digluconate) delivering 4% chlorhexidine (for umbilical cord care)', 'Medicines for reproductive health and perinatal care', NULL, 83, 82, 231),
(507, 'ibuprofen', 'Solution for Injection', '5 mg/ml', 'Medicines for reproductive health and perinatal care', NULL, 83, 82, 13),
(508, 'surfactant', 'Suspension for intratracheal instillation', '25 mg/ml', 'Medicines for reproductive health and perinatal care', NULL, 83, 82, 307),
(509, 'peritoneal dialysis solution', 'Intraperitoneal dialysis solution', 'Of appropriate composition', 'Medicines for peritoneal dialysis', NULL, 84, 83, 308),
(510, 'chlorpromazine', 'Injection', '25 mg (hydrochloride)/mL in 2 ml ampoule', 'Medicines for mental and behavioural disorders', NULL, 85, 84, 309),
(511, 'chlorpromazine', 'Oral liquid', '25 mg (hydrochloride)/5ml', 'Medicines for mental and behavioural disorders', NULL, 85, 84, 309),
(512, 'chlorpromazine', 'Tablet', '50 mg, 100 mg (hydrochloride)', 'Medicines for mental and behavioural disorders', NULL, 85, 84, 309),
(513, 'fluphenazine', 'Injection', '25 mg (decanoate or enantate) in 1 ml ampoule', 'Medicines for mental and behavioural disorders', NULL, 85, 84, 310),
(514, 'haloperidol', 'Injection', '5 mg/ml in 1 ml ampoule', 'Medicines for mental and behavioural disorders', NULL, 85, 84, 311),
(515, 'haloperidol', 'Tablet', '0.5 mg, 2 mg, 5 mg', 'Medicines for mental and behavioural disorders', NULL, 85, 84, 311),
(516, 'olanzapine', 'Tablet', '2.5 mg, 5 mg, 10 mg', 'Medicines for mental and behavioural disorders', NULL, 85, 84, 312),
(517, 'risperidone', 'Tablet', '1 mg, 2 mg, 4 mg', 'Medicines for mental and behavioural disorders', NULL, 85, 84, 313),
(518, 'amitriptyline', 'Tablet', '10 mg, 25 mg, 75 mg (hydrochloride)', 'Medicines for mental and behavioural disorders', NULL, 86, 85, 314),
(519, 'fluoxetine', 'Solid oral dosage form', '20 mg (hydrochloride)', 'Medicines for mental and behavioural disorders', NULL, 86, 85, 315),
(520, 'carbamazepine', 'Tablet (scored)', '100 mg, 200 mg', 'Medicines for mental and behavioural disorders', NULL, 87, 86, 35),
(521, 'lithium carbonate', 'Solid oral dosage form', '300 mg (sustained release)', 'Medicines for mental and behavioural disorders', NULL, 87, 86, 316),
(522, 'valproic acid (sodium valproate)', 'Oral liquid', '200 mg/5 ml', 'Medicines for mental and behavioural disorders', NULL, 87, 86, 317),
(523, 'valproic acid (sodium valproate)', 'Tablet (enteric coated)', '200 mg, 500 mg', 'Medicines for mental and behavioural disorders', NULL, 87, 86, 317),
(524, 'chlordiazepoxide', 'Tablet', '10 mg, 25 mg', 'Medicines for mental and behavioural disorders', NULL, 88, 87, 318),
(525, 'diazepam', 'Tablet', '2 mg, 5 mg', 'Medicines for mental and behavioural disorders', NULL, 88, 87, 9),
(526, 'lorazepam', 'Tablet', '0.5 mg, 1 mg, 2 mg', 'Medicines for mental and behavioural disorders', NULL, 88, 87, 319),
(527, 'methadone', 'Concentrate for oral liquid', '5 mg/ml, 10 mg/ml (hydrochloride)', 'Medicines for mental and behavioural disorders', NULL, 89, 88, 320),
(528, 'methadone', 'Oral liquid', '5 mg/5 ml, 10 mg/5 ml', 'Medicines for mental and behavioural disorders', NULL, 89, 88, 320),
(529, 'methadone', 'Tablet', '5 mg', 'Medicines for mental and behavioural disorders', NULL, 89, 88, 320),
(530, 'nicotine replacement therapy (NRT)', 'Chewing gum', '2 mg, 4 mg (as polacrilex)', 'Medicines for mental and behavioural disorders', NULL, 89, 88, 321),
(531, 'nicotine replacement therapy (NRT)', 'Transdermal patch', '5 mg to 30 mg/16 hrs, 7 mg to 21 mg/24 hrs', 'Medicines for mental and behavioural disorders', NULL, 89, 88, 321),
(532, 'buprenorphine', 'Sublingual tablet', '200 mcg', 'Medicines for mental and behavioural disorders', NULL, 89, 88, 322),
(533, 'disulfiram', 'Tablet', '200 mg', 'Medicines for mental and behavioural disorders', NULL, 89, 88, 323),
(534, 'aminophylline', 'Injection', '25 mg/ml', 'Medicines acting on the respiratory tract', NULL, 90, 89, 324),
(535, 'epinephrine (adrenaline)', 'Injection', '1 mg (as hydrochloride or acid tartrate) in 1 ml ampoule', 'Medicines acting on the respiratory tract', NULL, 90, 89, 19),
(536, 'hydrocortisone', 'Injection (sodium succinate)', '100 mg, 200 mg in vial', 'Medicines acting on the respiratory tract', NULL, 90, 89, 20),
(537, 'hydrocortisone', 'Tablet', '10 mg', 'Medicines acting on the respiratory tract', NULL, 90, 89, 20),
(538, 'ipratropium bromide', 'Inhalation (aerosol)', '20 mcg/metered dose', 'Medicines acting on the respiratory tract', NULL, 90, 89, 325),
(539, 'salbutamol', 'Inhalation', '100 mcg/dose', 'Medicines acting on the respiratory tract', NULL, 90, 90, 205),
(540, 'salbutamol', 'Inhalation', '100 mcg/dose', 'Medicines acting on the respiratory tract', NULL, 90, 89, 326),
(541, 'salbutamol', 'Injection', '50 mcg/ml in 5 ml ampoule', 'Medicines acting on the respiratory tract', NULL, 90, 89, 326),
(542, 'salbutamol', 'Metered dose inhaler (aerosol)', '200 mcg (as sulfate) per dose', 'Medicines acting on the respiratory tract', NULL, 90, 89, 326),
(543, 'salbutamol', 'Oral liquid', '2 mg (as sulfate)/5 ml', 'Medicines acting on the respiratory tract', NULL, 90, 89, 326),
(544, 'salbutamol', 'Tablet', '2 mg, 4 mg (as sulfate)', 'Medicines acting on the respiratory tract', NULL, 90, 89, 326),
(545, 'beclometasone', 'Inhalation (aerosol)', '50 mcg (as dipropionate) per dose (CFC free forms)', 'Medicines acting on the respiratory tract', NULL, 90, 89, 327),
(546, 'oral rehydration salts', 'ORS Powder', 'For dilution in 1 L (as per WHO recommended formula)', 'Solution correcting water, electrolyte and acid base disturbances', NULL, 91, 91, 243),
(547, 'compound solution of sodium lactate (ringer�s lactate)', 'Injectable solution', '', 'Solution correcting water, electrolyte and acid base disturbances', NULL, 92, 91, 328),
(548, 'glucose', 'Injectable solution', '5% isotonic, 25% hypertonic, 50% hypertonic', 'Solution correcting water, electrolyte and acid base disturbances', NULL, 92, 91, 329),
(549, 'glucose with sodium chloride', 'Injectable solution', '5% glucose + 0.9% sodium chloride', 'Solution correcting water, electrolyte and acid base disturbances', NULL, 92, 91, 330),
(550, 'potassium chloride', 'Injection', '15% in 20 ml ampoule', 'Solution correcting water, electrolyte and acid base disturbances', NULL, 92, 91, 331),
(551, 'sodium chloride', 'Injection', '0.9% isotonic (normal saline)', 'Solution correcting water, electrolyte and acid base disturbances', NULL, 92, 91, 332),
(552, 'sodium bicarbonate (sodium hydrogen carbonate)', 'Injectable solution', '7.5 % solution in 10 ml ampoule', 'Solution correcting water, electrolyte and acid base disturbances', NULL, 92, 91, 333),
(553, 'water for injection', 'Injection', '5 ml, 10 ml ampoule', 'Solution correcting water, electrolyte and acid base disturbances', NULL, 93, 91, 334),
(554, 'ascorbic acid', 'Tablet', '500 mg', 'Vitamins and minerals', NULL, 94, 92, 335),
(555, 'calcium', 'Tablet', '500 mg (elemental)', 'Vitamins and minerals', NULL, 94, 92, 336),
(556, 'colecalciferol', 'Capsule', '1000 IU', 'Vitamins and minerals', NULL, 94, 92, 337),
(557, 'colecalciferol', 'Oral liquid (drops)', '400 IU/ml', 'Vitamins and minerals', NULL, 94, 92, 337),
(558, 'colecalciferol', 'Tablet (chewable)', '60000 IU', 'Vitamins and minerals', NULL, 94, 92, 337),
(559, 'pyridoxine', 'Tablet', '25 mg (hydrochloride)', 'Vitamins and minerals', NULL, 94, 92, 338),
(560, 'retinol', 'Capsule', '20000 IU (as palmitate)', 'Vitamins and minerals', NULL, 94, 92, 339),
(561, 'retinol', 'Injection (water miscible)', '100000 IU (as palmitate) in 2 ml ampoule', 'Vitamins and minerals', NULL, 94, 92, 339),
(562, 'retinol', 'Oral solution (oil)', '100000 IU (as palmitate)/ml in multi-dose dispenser', 'Vitamins and minerals', NULL, 94, 92, 339),
(563, 'retinol', 'Tablet (sugar coated)', '10000 IU (as palmitate)', 'Vitamins and minerals', NULL, 94, 92, 339),
(564, 'riboflavin', 'Tablet', '5 mg', 'Vitamins and minerals', NULL, 94, 92, 340),
(565, 'thiamine', 'Tablet', '100 mg (as hydrochloride)', 'Vitamins and minerals', NULL, 94, 92, 341),
(566, 'calcium gluconate', 'Injection', '100 mg/ml in 10 ml ampoule', 'Vitamins and minerals', NULL, 95, 92, 26),
(567, 'betamethasone', 'Ear drop or cream', '0.0005', 'Ear, nose and throat preparations and dental preparations', NULL, 96, 93, 220),
(568, 'chloramphenicol', 'Ear drop', '0.05', 'Ear, nose and throat preparations and dental preparations', NULL, 96, 93, 51),
(569, 'ciprofloxacin', 'Ear drop', '0.3% (as hydrochloride)', 'Ear, nose and throat preparations and dental preparations', NULL, 96, 93, 66),
(570, 'clotrimazole', 'Ear drop', '0.01', 'Ear, nose and throat preparations and dental preparations', NULL, 96, 93, 86),
(571, 'lidocaine (lignocaine)', 'Topical (viscous)', '2%, 4%', 'Ear, nose and throat preparations and dental preparations', NULL, 96, 93, 6),
(572, 'oxymetazoline', 'Solution (nasal drops)', '0.025%, 0.05%', 'Ear, nose and throat preparations and dental preparations', NULL, 96, 93, 342),
(573, 'sodium bicarbonate + glycerin', 'Ear drop', '5% + 5%', 'Ear, nose and throat preparations and dental preparations', NULL, 96, 94, 205),
(574, 'sodium bicarbonate + glycerin', 'Ear drop', '5% + 5%', 'Ear, nose and throat preparations and dental preparations', NULL, 96, 93, 343),
(575, 'benzocaine', 'Ointment', '0.002', 'Ear, nose and throat preparations and dental preparations', NULL, 97, 93, 344),
(576, 'benzocaine', 'Solution', '0.2', 'Ear, nose and throat preparations and dental preparations', NULL, 97, 93, 344),
(577, 'chlorhexidine', 'Solution', '0.2% (gluconate)', 'Ear, nose and throat preparations and dental preparations', NULL, 97, 93, 231),
(578, 'zinc oxide', 'Powder', '', 'Ear, nose and throat preparations and dental preparations', NULL, 97, 93, 345),
(579, 'allopurinol', 'Tablet', '100 mg, 300 mg', 'Medicines for diseases of joints', NULL, 98, 95, 157),
(580, 'colchicine', 'Tablet', '500 mcg', 'Medicines for diseases of joints', NULL, 98, 95, 346),
(581, 'methotrexate', 'Tablet', '2.5 mg, 5 mg, 10 mg (as sodium salt)', 'Medicines for diseases of joints', NULL, 99, 96, 142),
(582, 'azathioprine', 'Tablet', '25 mg, 50 mg', 'Medicines for diseases of joints', NULL, 99, 96, 118),
(583, 'hydroxychloroquine', 'Solid oral dosage form', '200 mg', 'Medicines for diseases of joints', NULL, 99, 96, 347);

-- --------------------------------------------------------

--
-- Table structure for table `MedicineCategories`
--

CREATE TABLE `MedicineCategories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `MedicineCategories`
--

INSERT INTO `MedicineCategories` (`CategoryID`, `CategoryName`, `Description`) VALUES
(1, 'General anaesthetics', NULL),
(2, 'Injectable medicines', NULL),
(3, 'Local anaesthetics', NULL),
(4, 'Preoperative medication and sedation', NULL),
(5, 'Non-opioid analgesics and NSAIMs', NULL),
(6, 'Opioid analgesics', NULL),
(7, 'Non-specific antidotes', NULL),
(8, 'Specific antidotes', NULL),
(9, 'Anticonvulsants', NULL),
(10, 'Intestinal anthelminthics', NULL),
(11, 'Antifilarials', NULL),
(12, 'Access group antibiotics', NULL),
(13, 'Watch group antibiotics', NULL),
(14, 'Antibiotics', NULL),
(15, 'Reserve group antibiotics', NULL),
(16, 'Antileprosy medicines', NULL),
(17, 'Antituberculosis medicines', NULL),
(18, 'Antifungal medicines', NULL),
(19, 'Antiherpes medicines', NULL),
(20, 'Antiretroviral medicines', NULL),
(21, 'Antihepatitis medicines', NULL),
(22, 'Antiamoebic and antigiardiasis medicines', NULL),
(23, 'Antiprotozoal medicines', NULL),
(24, 'Antimalarial medicines', NULL),
(25, 'Antimigraine medicines', NULL),
(26, 'Immunomodulators for non-malignant diseases', NULL),
(27, 'Cytotoxic medicines', NULL),
(28, 'Targeted therapies', NULL),
(29, 'Immunomodulators', NULL),
(30, 'Hormones and antihormones', NULL),
(31, 'Supportive medicines', NULL),
(32, 'Antiparkinsonism medicines', NULL),
(33, 'Antianaemia medicines', NULL),
(34, 'Medicines affecting coagulation', NULL),
(35, 'Medicines for haemoglobinopathies', NULL),
(36, 'Antihistamines', NULL),
(37, 'Antineoplastic and immunomodulating agents', NULL),
(38, 'Blood products of human origin and plasma substitutes', NULL),
(39, 'Antianginal medicines', NULL),
(40, 'Antiarrhythmic medicines', NULL),
(41, 'Antihypertensive medicines', NULL),
(42, 'Medicines used in heart failure', NULL),
(43, 'Anti-platelet medicines', NULL),
(44, 'Thrombolytic medicines', NULL),
(45, 'Lipid-lowering agents', NULL),
(46, 'Anti-infective medicines', NULL),
(47, 'Anti-inflammatory and antipruritic medicines', NULL),
(48, 'Medicines affecting skin differentiation and proliferation', NULL),
(49, 'Scabicides and pediculicides', NULL),
(50, 'Ophthalmic medicines', NULL),
(51, 'Radiocontrast media', NULL),
(52, 'Antiseptics', NULL),
(53, 'Disinfectants', NULL),
(54, 'Diuretics', NULL),
(55, 'Antacids and antiulcer medicines', NULL),
(56, 'Antiemetic medicines', NULL),
(57, 'Anti-inflammatory medicines', NULL),
(58, 'Laxatives', NULL),
(59, 'Medicines used in diarrhea', NULL),
(60, 'Antispasmodic medicines', NULL),
(61, 'Adrenal hormones and synthetic substitutes', NULL),
(62, 'Androgens', NULL),
(63, 'Estrogens', NULL),
(64, 'Progestogens', NULL),
(65, 'Insulins', NULL),
(66, 'Oral hypoglycemic agent', NULL),
(67, 'Thyroid hormones and antithyroid medicines', NULL),
(68, 'Posterior pituitary hormone', NULL),
(69, 'Immunological diagnostic agents', NULL),
(70, 'Sera and immunoglobulins', NULL),
(71, 'Vaccines for universal immunization', NULL),
(72, 'Vaccines for specific groups of individuals', NULL),
(73, 'Muscle relaxants (peripherally acting) and cholinesterase inhibitors', NULL),
(74, 'Anti-infective agents', NULL),
(75, 'Anti-inflammatory agents', NULL),
(76, 'Miotics and antiglaucoma medicines', NULL),
(77, 'Mydriatics', NULL),
(78, 'Oral hormonal contraceptives', NULL),
(79, 'Injectable hormonal contraceptive', NULL),
(80, 'Ovulation inducers', NULL),
(81, 'Uterotonics', NULL),
(82, 'Antioxytocics (tocolytics)', NULL),
(83, 'Medicines administered to the neonate', NULL),
(84, 'Medicines for peritoneal dialysis', NULL),
(85, 'Medicines used in psychotic disorders', NULL),
(86, 'Medicines used in depressive disorders', NULL),
(87, 'Medicines used in bipolar disorders', NULL),
(88, 'Medicines used in generalized anxiety and sleep disorders', NULL),
(89, 'Medicines used in disorders due to psychoactive substance use', NULL),
(90, 'Antiasthmatic and medicines for chronic obstructive pulmonary disease', NULL),
(91, 'Oral', NULL),
(92, 'Parenteral', NULL),
(93, 'Miscellaneous', NULL),
(94, 'Vitamins and minerals', NULL),
(95, 'Complementary list', NULL),
(96, 'Ear, nose and throat preparations', NULL),
(97, 'Dental preparations', NULL),
(98, 'Medicines used to treat gout', NULL),
(99, 'Disease modifying agents used in rheumatic disorders (DMARDs)', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `MedicineIngredients`
--

CREATE TABLE `MedicineIngredients` (
  `IngredientID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `ChemicalName` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `MedicineIngredients`
--

INSERT INTO `MedicineIngredients` (`IngredientID`, `Name`, `ChemicalName`, `Description`) VALUES
(1, 'halothane', 'halothane', NULL),
(2, 'isoflurane', 'isoflurane', NULL),
(3, 'ketamine', 'ketamine', NULL),
(4, 'propofol', 'propofol', NULL),
(5, 'bupivacaine', 'bupivacaine', NULL),
(6, 'lidocaine (lignocaine)', 'lidocaine (lignocaine)', NULL),
(7, 'lidocaine (lignocaine) + epinephrine (adrenaline)', 'lidocaine (lignocaine) + epinephrine (adrenaline)', NULL),
(8, 'atropine', 'atropine', NULL),
(9, 'diazepam', 'diazepam', NULL),
(10, 'glycopyrrolate', 'glycopyrrolate', NULL),
(11, 'midazolam', 'midazolam', NULL),
(12, 'morphine', 'morphine', NULL),
(13, 'ibuprofen', 'ibuprofen', NULL),
(14, 'paracetamol', 'paracetamol', NULL),
(15, 'codeine', 'codeine', NULL),
(16, 'fentanyl', 'fentanyl', NULL),
(17, 'pethidine', 'pethidine', NULL),
(18, 'dexamethasone', 'dexamethasone', NULL),
(19, 'epinephrine (adrenaline)', 'epinephrine (adrenaline)', NULL),
(20, 'hydrocortisone', 'hydrocortisone', NULL),
(21, 'pheniramine', 'pheniramine', NULL),
(22, 'prednisolone', 'prednisolone', NULL),
(23, 'fexofenadine', 'fexofenadine', NULL),
(24, 'charcoal, activated', 'charcoal, activated', NULL),
(25, 'acetylcysteine', 'acetylcysteine', NULL),
(26, 'calcium gluconate', 'calcium gluconate', NULL),
(27, 'methylthioninium chloride (methylene blue)', 'methylthioninium chloride (methylene blue)', NULL),
(28, 'naloxone', 'naloxone', NULL),
(29, 'potassium ferric hexacyanoferrate (II).2H2O (Prussian blue)', 'potassium ferric hexacyanoferrate (II).2H2O (Prussian blue)', NULL),
(30, 'pralidoxime', 'pralidoxime', NULL),
(31, 'sodium nitrite', 'sodium nitrite', NULL),
(32, 'deferoxamine', 'deferoxamine', NULL),
(33, 'dimercaprol', 'dimercaprol', NULL),
(34, 'sodium calcium edetate', 'sodium calcium edetate', NULL),
(35, 'carbamazepine', 'carbamazepine', NULL),
(36, 'magnesium sulfate', 'magnesium sulfate', NULL),
(37, 'phenobarbital', 'phenobarbital', NULL),
(38, 'phenytoin', 'phenytoin', NULL),
(39, 'valproic acid', 'valproic acid', NULL),
(40, 'albendazole', 'albendazole', NULL),
(41, 'ivermectin', 'ivermectin', NULL),
(42, 'mebendazole', 'mebendazole', NULL),
(43, 'niclosamide', 'niclosamide', NULL),
(44, 'praziquantel', 'praziquantel', NULL),
(45, 'diethylcarbamazine', 'diethylcarbamazine', NULL),
(46, 'amoxicillin', 'amoxicillin', NULL),
(47, 'ampicillin', 'ampicillin', NULL),
(48, 'benzathine benzylpenicillin', 'benzathine benzylpenicillin', NULL),
(49, 'benzylpenicillin (penicillin G)', 'benzylpenicillin (penicillin G)', NULL),
(50, 'cephalexin', 'cephalexin', NULL),
(51, 'chloramphenicol', 'chloramphenicol', NULL),
(52, 'cloxacillin', 'cloxacillin', NULL),
(53, 'doxycycline', 'doxycycline', NULL),
(54, 'gentamicin', 'gentamicin', NULL),
(55, 'metronidazole', 'metronidazole', NULL),
(56, 'nalidixic acid', 'nalidixic acid', NULL),
(57, 'nitrofurantoin', 'nitrofurantoin', NULL),
(58, 'phenoxymethylpenicillin (penicillin V)', 'phenoxymethylpenicillin (penicillin V)', NULL),
(59, 'procaine benzylpenicillin', 'procaine benzylpenicillin', NULL),
(60, 'sulfamethoxazole + trimethoprim', 'sulfamethoxazole + trimethoprim', NULL),
(61, 'cefazolin', 'cefazolin', NULL),
(62, 'amikacin', 'amikacin', NULL),
(63, 'amoxicillin + clavulanic acid', 'amoxicillin + clavulanic acid', NULL),
(64, 'azithromycin', 'azithromycin', NULL),
(65, 'cefixime', 'cefixime', NULL),
(66, 'ciprofloxacin', 'ciprofloxacin', NULL),
(67, 'clindamycin', 'clindamycin', NULL),
(68, 'erythromycin', 'erythromycin', NULL),
(69, 'cefotaxime', 'cefotaxime', NULL),
(70, 'ceftriaxone', 'ceftriaxone', NULL),
(71, 'clarithromycin', 'clarithromycin', NULL),
(72, 'meropenem', 'meropenem', NULL),
(73, 'polymyxin B', 'polymyxin B', NULL),
(74, 'piperacillin + tazobactam', 'piperacillin + tazobactam', NULL),
(75, 'vancomycin', 'vancomycin', NULL),
(76, 'colistin', 'colistin', NULL),
(77, 'linezolid', 'linezolid', NULL),
(78, 'clofazimine', 'clofazimine', NULL),
(79, 'dapsone', 'dapsone', NULL),
(80, 'rifampicin', 'rifampicin', NULL),
(81, 'ethambutol', 'ethambutol', NULL),
(82, 'isoniazid', 'isoniazid', NULL),
(83, 'pyrazinamide', 'pyrazinamide', NULL),
(84, 'streptomycin', 'streptomycin', NULL),
(85, 'amphotericin B', 'amphotericin B', NULL),
(86, 'clotrimazole', 'clotrimazole', NULL),
(87, 'fluconazole', 'fluconazole', NULL),
(88, 'flucytosine', 'flucytosine', NULL),
(89, 'itraconazole', 'itraconazole', NULL),
(90, 'nystatin', 'nystatin', NULL),
(91, 'aciclovir', 'aciclovir', NULL),
(92, 'abacavir (ABC)', 'abacavir (ABC)', NULL),
(93, 'lamivudine (3TC)', 'lamivudine (3TC)', NULL),
(94, 'tenofovir disoproxil fumarate (TDF)', 'tenofovir disoproxil fumarate (TDF)', NULL),
(95, 'zidovudine (ZDV or AZT)', 'zidovudine (ZDV or AZT)', NULL),
(96, 'efavirenz (EFV or EFZ)', 'efavirenz (EFV or EFZ)', NULL),
(97, 'nevirapine (NVP)', 'nevirapine (NVP)', NULL),
(98, 'atazanavir + ritonavir', 'atazanavir + ritonavir', NULL),
(99, 'darunavir', 'darunavir', NULL),
(100, 'lopinavir + ritonavir (LPV/r)', 'lopinavir + ritonavir (LPV/r)', NULL),
(101, 'dolutegravir', 'dolutegravir', NULL),
(102, 'raltegravir', 'raltegravir', NULL),
(103, 'sofosbuvir + velpatasvir', 'sofosbuvir + velpatasvir', NULL),
(104, 'ledipasvir + sofosbuvir', 'ledipasvir + sofosbuvir', NULL),
(105, 'ribavirin', 'ribavirin', NULL),
(106, 'secnidazole', 'secnidazole', NULL),
(107, 'tinidazole', 'tinidazole', NULL),
(108, 'artemether', 'artemether', NULL),
(109, 'artemether + lumefantrine', 'artemether + lumefantrine', NULL),
(110, 'chloroquine', 'chloroquine', NULL),
(111, 'dihydroartemisinin + piperaquine phosphate', 'dihydroartemisinin + piperaquine phosphate', NULL),
(112, 'primaquine', 'primaquine', NULL),
(113, 'quinine', 'quinine', NULL),
(114, 'sulfadoxine + pyrimethamine', 'sulfadoxine + pyrimethamine', NULL),
(115, 'atovaquone + proguanil', 'atovaquone + proguanil', NULL),
(116, 'mefloquine', 'mefloquine', NULL),
(117, 'propranolol', 'propranolol', NULL),
(118, 'azathioprine', 'azathioprine', NULL),
(119, 'ciclosporin (cyclosporine)', 'ciclosporin (cyclosporine)', NULL),
(120, 'bleomycin', 'bleomycin', NULL),
(121, 'bendamustine', 'bendamustine', NULL),
(122, 'capecitabine', 'capecitabine', NULL),
(123, 'carboplatin', 'carboplatin', NULL),
(124, 'chlorambucil', 'chlorambucil', NULL),
(125, 'cisplatin', 'cisplatin', NULL),
(126, 'cyclophosphamide', 'cyclophosphamide', NULL),
(127, 'cytarabine', 'cytarabine', NULL),
(128, 'dacarbazine', 'dacarbazine', NULL),
(129, 'dactinomycin', 'dactinomycin', NULL),
(130, 'daunorubicin', 'daunorubicin', NULL),
(131, 'docetaxel', 'docetaxel', NULL),
(132, 'doxorubicin', 'doxorubicin', NULL),
(133, 'epirubicin', 'epirubicin', NULL),
(134, 'etoposide', 'etoposide', NULL),
(135, 'fluorouracil', 'fluorouracil', NULL),
(136, 'gemcitabine', 'gemcitabine', NULL),
(137, 'hydroxyurea', 'hydroxyurea', NULL),
(138, 'ifosfamide + mesna', 'ifosfamide + mesna', NULL),
(139, 'l-asparaginase', 'l-asparaginase', NULL),
(140, 'melphalan', 'melphalan', NULL),
(141, 'mercaptopurine', 'mercaptopurine', NULL),
(142, 'methotrexate', 'methotrexate', NULL),
(143, 'mitomycin', 'mitomycin', NULL),
(144, 'paclitaxel', 'paclitaxel', NULL),
(145, 'procarbazine', 'procarbazine', NULL),
(146, 'vinblastine', 'vinblastine', NULL),
(147, 'vincristine', 'vincristine', NULL),
(148, 'all-trans retinoid acid', 'all-trans retinoid acid', NULL),
(149, 'gefitinib', 'gefitinib', NULL),
(150, 'imatinib', 'imatinib', NULL),
(151, 'filgrastim', 'filgrastim', NULL),
(152, 'lenalidomide', 'lenalidomide', NULL),
(153, 'bicalitumide', 'bicalitumide', NULL),
(154, 'letrozole', 'letrozole', NULL),
(155, 'methylprednisolone', 'methylprednisolone', NULL),
(156, 'tamoxifen', 'tamoxifen', NULL),
(157, 'allopurinol', 'allopurinol', NULL),
(158, 'mesna', 'mesna', NULL),
(159, 'ondansetron', 'ondansetron', NULL),
(160, 'zoledronic acid', 'zoledronic acid', NULL),
(161, 'levodopa + carbidopa', 'levodopa + carbidopa', NULL),
(162, 'trihexyphenidyl (benzhexol)', 'trihexyphenidyl (benzhexol)', NULL),
(163, 'cyanocobalamin', 'cyanocobalamin', NULL),
(164, 'ferrous salt', 'ferrous salt', NULL),
(165, 'ferrous salt + folic acid', 'ferrous salt + folic acid', NULL),
(166, 'folic acid', 'folic acid', NULL),
(167, 'iron dextran', 'iron dextran', NULL),
(168, 'enoxaparin', 'enoxaparin', NULL),
(169, 'heparin sodium', 'heparin sodium', NULL),
(170, 'phytomenadione', 'phytomenadione', NULL),
(171, 'protamine sulfate', 'protamine sulfate', NULL),
(172, 'warfarin', 'warfarin', NULL),
(173, 'tranexamic acid', 'tranexamic acid', NULL),
(174, 'deferasirox', 'deferasirox', NULL),
(175, 'deferiprone', 'deferiprone', NULL),
(176, 'chlorphenamine', 'chlorphenamine', NULL),
(177, 'bicalutamide', 'bicalutamide', NULL),
(178, 'coagulation factor VIII', 'coagulation factor VIII', NULL),
(179, 'coagulation factor IX', 'coagulation factor IX', NULL),
(180, 'albumin, human', 'albumin, human', NULL),
(181, 'polygeline', 'polygeline', NULL),
(182, 'bisoprolol', 'bisoprolol', NULL),
(183, 'glyceryl trinitrate', 'glyceryl trinitrate', NULL),
(184, 'isosorbide dinitrate', 'isosorbide dinitrate', NULL),
(185, 'metoprolol', 'metoprolol', NULL),
(186, 'verapamil', 'verapamil', NULL),
(187, 'amiodarone', 'amiodarone', NULL),
(188, 'digoxin', 'digoxin', NULL),
(189, 'isoprenaline', 'isoprenaline', NULL),
(190, 'lidocaine (lignocaine preservative free)', 'lidocaine (lignocaine preservative free)', NULL),
(191, 'amlodipine', 'amlodipine', NULL),
(192, 'amlodipine + losartan', 'amlodipine + losartan', NULL),
(193, 'enalapril', 'enalapril', NULL),
(194, 'hydralazine', 'hydralazine', NULL),
(195, 'hydrochlorothiazide', 'hydrochlorothiazide', NULL),
(196, 'labetalol', 'labetalol', NULL),
(197, 'losartan', 'losartan', NULL),
(198, 'methyldopa', 'methyldopa', NULL),
(199, 'nifedipine', 'nifedipine', NULL),
(200, 'prazosin', 'prazosin', NULL),
(201, 'sodium nitroprusside', 'sodium nitroprusside', NULL),
(202, 'furosemide', 'furosemide', NULL),
(203, 'ramipril', 'ramipril', NULL),
(204, 'spironolactone', 'spironolactone', NULL),
(205, '', NULL, NULL),
(206, 'dobutamine', 'dobutamine', NULL),
(207, 'dopamine', 'dopamine', NULL),
(208, 'norepinephrine (noradrenaline)', 'norepinephrine (noradrenaline)', NULL),
(209, 'acetylsalicylic acid (aspirin)', 'acetylsalicylic acid (aspirin)', NULL),
(210, 'clopidogrel', 'clopidogrel', NULL),
(211, 'streptokinase', 'streptokinase', NULL),
(212, 'atorvastatin', 'atorvastatin', NULL),
(213, 'fenofibrate', 'fenofibrate', NULL),
(214, 'benzoic acid + salicylic acid', 'benzoic acid + salicylic acid', NULL),
(215, 'povidone iodine', 'povidone iodine', NULL),
(216, 'silver sulfadiazine', 'silver sulfadiazine', NULL),
(217, 'mupirocin', 'mupirocin', NULL),
(218, 'fusidic acid', 'fusidic acid', NULL),
(219, 'calamine', 'calamine', NULL),
(220, 'betamethasone', 'betamethasone', NULL),
(221, 'benzoyl peroxide', 'benzoyl peroxide', NULL),
(222, 'salicylic acid', 'salicylic acid', NULL),
(223, 'podophyllotoxin', 'podophyllotoxin', NULL),
(224, 'permethrin', 'permethrin', NULL),
(225, 'benzyl benzoate', 'benzyl benzoate', NULL),
(226, 'fluorescein', 'fluorescein', NULL),
(227, 'amidotrizoate', 'amidotrizoate', NULL),
(228, 'barium sulfate', 'barium sulfate', NULL),
(229, 'iohexol', 'iohexol', NULL),
(230, 'meglumine iotroxate', 'meglumine iotroxate', NULL),
(231, 'chlorhexidine', 'chlorhexidine', NULL),
(232, 'ethanol (rectified spirit)', 'ethanol (rectified spirit)', NULL),
(233, 'glutaraldehyde', 'glutaraldehyde', NULL),
(234, 'omeprazole', 'omeprazole', NULL),
(235, 'ranitidine', 'ranitidine', NULL),
(236, 'domperidone', 'domperidone', NULL),
(237, 'metoclopramide', 'metoclopramide', NULL),
(238, 'promethazine', 'promethazine', NULL),
(239, 'sulfasalazine', 'sulfasalazine', NULL),
(240, 'lactulose', 'lactulose', NULL),
(241, 'bisacodyl', 'bisacodyl', NULL),
(242, 'ispaghula husk', 'ispaghula husk', NULL),
(243, 'oral rehydration salts', 'oral rehydration salts', NULL),
(244, 'zinc sulfate', 'zinc sulfate', NULL),
(245, 'hyoscine butylbromide', 'hyoscine butylbromide', NULL),
(246, 'fludrocortisone', 'fludrocortisone', NULL),
(247, 'testosterone', 'testosterone', NULL),
(248, 'ethinylestradiol', 'ethinylestradiol', NULL),
(249, 'norethisterone', 'norethisterone', NULL),
(250, 'medroxyprogesterone acetate', 'medroxyprogesterone acetate', NULL),
(251, 'insulin (soluble)', 'insulin (soluble)', NULL),
(252, 'intermediate acting insulin (NPH)', 'intermediate acting insulin (NPH)', NULL),
(253, 'gliclazide', 'gliclazide', NULL),
(254, 'metformin', 'metformin', NULL),
(255, 'carbimazole', 'carbimazole', NULL),
(256, 'levothyroxine', 'levothyroxine', NULL),
(257, 'lugol�s iodine', 'lugol�s iodine', NULL),
(258, 'desmopressin', 'desmopressin', NULL),
(259, 'tuberculin', 'tuberculin', NULL),
(260, 'diphtheria antitoxin', 'diphtheria antitoxin', NULL),
(261, 'polyvenom anti-snake serum', 'polyvenom anti-snake serum', NULL),
(262, 'tetanus antitoxin', 'tetanus antitoxin', NULL),
(263, 'BCG Vaccine', 'BCG Vaccine', NULL),
(264, 'diphtheria, tetanus, pertussis, hepatitis B, haemophilus influenzae type b Vaccine (pentavalent)', 'diphtheria, tetanus, pertussis, hepatitis B, haemophilus influenzae type b Vaccine (pentavalent)', NULL),
(265, 'japanese encephalitis SA 14-14-2 strain Vaccine', 'japanese encephalitis SA 14-14-2 strain Vaccine', NULL),
(266, 'measles rubella (MR)', 'measles rubella (MR)', NULL),
(267, 'poliomyelitis (oral) Vaccine', 'poliomyelitis (oral) Vaccine', NULL),
(268, 'poliomyelitis (inactivated) Vaccine', 'poliomyelitis (inactivated) Vaccine', NULL),
(269, 'pneumococcal Vaccine', 'pneumococcal Vaccine', NULL),
(270, 'rotavirus Vaccine', 'rotavirus Vaccine', NULL),
(271, 'tetanus diphtheria (Td)', 'tetanus diphtheria (Td)', NULL),
(272, 'hepatitis A Vaccine', 'hepatitis A Vaccine', NULL),
(273, 'hepatitis B Vaccine', 'hepatitis B Vaccine', NULL),
(274, 'human papillomavirus vaccine (HPV)', 'human papillomavirus vaccine (HPV)', NULL),
(275, 'Haemophilus influenzae type b vaccine', 'Haemophilus influenzae type b vaccine', NULL),
(276, 'influenza (seasonal) Vaccine', 'influenza (seasonal) Vaccine', NULL),
(277, 'meningococcal meningitis Vaccine', 'meningococcal meningitis Vaccine', NULL),
(278, 'measles Vaccine', 'measles Vaccine', NULL),
(279, 'mumps Vaccine', 'mumps Vaccine', NULL),
(280, 'rubella Vaccine', 'rubella Vaccine', NULL),
(281, 'tetanus toxoid', 'tetanus toxoid', NULL),
(282, 'typhoid Vaccine', 'typhoid Vaccine', NULL),
(283, 'yellow fever Vaccine', 'yellow fever Vaccine', NULL),
(284, 'rabies vaccine, freeze-dried', 'rabies vaccine, freeze-dried', NULL),
(285, 'neostigmine', 'neostigmine', NULL),
(286, 'suxamethonium (succinylcholine)', 'suxamethonium (succinylcholine)', NULL),
(287, 'vecuronium', 'vecuronium', NULL),
(288, 'atracurium', 'atracurium', NULL),
(289, 'cip', NULL, NULL),
(290, 'natamycin', 'natamycin', NULL),
(291, 'ofloxacin', 'ofloxacin', NULL),
(292, 'tetracycline', 'tetracycline', NULL),
(293, 'proparacaine', 'proparacaine', NULL),
(294, 'acetazolamide', 'acetazolamide', NULL),
(295, 'pilocarpine', 'pilocarpine', NULL),
(296, 'timolol', 'timolol', NULL),
(297, 'tropicamide', 'tropicamide', NULL),
(298, 'ethinylestradiol + levonorgestrel', 'ethinylestradiol + levonorgestrel', NULL),
(299, 'ethinylestradiol + norethisterone', 'ethinylestradiol + norethisterone', NULL),
(300, 'levonorgestrel', 'levonorgestrel', NULL),
(301, 'clomifene', 'clomifene', NULL),
(302, 'methylergometrine', 'methylergometrine', NULL),
(303, 'oxytocin', 'oxytocin', NULL),
(304, 'mifepristone', 'mifepristone', NULL),
(305, 'misoprostol', 'misoprostol', NULL),
(306, 'caffeine citrate', 'caffeine citrate', NULL),
(307, 'surfactant', 'surfactant', NULL),
(308, 'peritoneal dialysis solution', 'peritoneal dialysis solution', NULL),
(309, 'chlorpromazine', 'chlorpromazine', NULL),
(310, 'fluphenazine', 'fluphenazine', NULL),
(311, 'haloperidol', 'haloperidol', NULL),
(312, 'olanzapine', 'olanzapine', NULL),
(313, 'risperidone', 'risperidone', NULL),
(314, 'amitriptyline', 'amitriptyline', NULL),
(315, 'fluoxetine', 'fluoxetine', NULL),
(316, 'lithium carbonate', 'lithium carbonate', NULL),
(317, 'valproic acid (sodium valproate)', 'valproic acid (sodium valproate)', NULL),
(318, 'chlordiazepoxide', 'chlordiazepoxide', NULL),
(319, 'lorazepam', 'lorazepam', NULL),
(320, 'methadone', 'methadone', NULL),
(321, 'nicotine replacement therapy (NRT)', 'nicotine replacement therapy (NRT)', NULL),
(322, 'buprenorphine', 'buprenorphine', NULL),
(323, 'disulfiram', 'disulfiram', NULL),
(324, 'aminophylline', 'aminophylline', NULL),
(325, 'ipratropium bromide', 'ipratropium bromide', NULL),
(326, 'salbutamol', 'salbutamol', NULL),
(327, 'beclometasone', 'beclometasone', NULL),
(328, 'compound solution of sodium lactate (ringer�s lactate)', 'compound solution of sodium lactate (ringer�s lactate)', NULL),
(329, 'glucose', 'glucose', NULL),
(330, 'glucose with sodium chloride', 'glucose with sodium chloride', NULL),
(331, 'potassium chloride', 'potassium chloride', NULL),
(332, 'sodium chloride', 'sodium chloride', NULL),
(333, 'sodium bicarbonate (sodium hydrogen carbonate)', 'sodium bicarbonate (sodium hydrogen carbonate)', NULL),
(334, 'water for injection', 'water for injection', NULL),
(335, 'ascorbic acid', 'ascorbic acid', NULL),
(336, 'calcium', 'calcium', NULL),
(337, 'colecalciferol', 'colecalciferol', NULL),
(338, 'pyridoxine', 'pyridoxine', NULL),
(339, 'retinol', 'retinol', NULL),
(340, 'riboflavin', 'riboflavin', NULL),
(341, 'thiamine', 'thiamine', NULL),
(342, 'oxymetazoline', 'oxymetazoline', NULL),
(343, 'sodium bicarbonate + glycerin', 'sodium bicarbonate + glycerin', NULL),
(344, 'benzocaine', 'benzocaine', NULL),
(345, 'zinc oxide', 'zinc oxide', NULL),
(346, 'colchicine', 'colchicine', NULL),
(347, 'hydroxychloroquine', 'hydroxychloroquine', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `MedicineSubcategories`
--

CREATE TABLE `MedicineSubcategories` (
  `SubCategoryID` int(11) NOT NULL,
  `CategoryID` int(11) NOT NULL,
  `SubCategoryName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `MedicineSubcategories`
--

INSERT INTO `MedicineSubcategories` (`SubCategoryID`, `CategoryID`, `SubCategoryName`, `Description`) VALUES
(1, 1, 'General anaesthetics', NULL),
(2, 2, 'Injectable medicines', NULL),
(3, 3, 'Local anaesthetics', NULL),
(4, 4, 'Preoperative medication and sedation', NULL),
(5, 5, 'Non-opioid analgesics and NSAIMs', NULL),
(6, 6, 'Opioid analgesics', NULL),
(7, 7, 'Non-specific antidotes', NULL),
(8, 8, 'Specific antidotes', NULL),
(9, 9, 'Anticonvulsants', NULL),
(10, 10, 'Intestinal anthelminthics', NULL),
(11, 11, 'Antifilarials', NULL),
(12, 12, 'Access group antibiotics', NULL),
(13, 13, 'Watch group antibiotics', NULL),
(14, 14, 'Reserve group antibiotics', NULL),
(15, 15, 'Reserve group antibiotics', NULL),
(16, 16, 'Antileprosy medicines', NULL),
(17, 17, 'Antituberculosis medicines', NULL),
(18, 18, 'Antifungal medicines', NULL),
(19, 19, 'Antiherpes medicines', NULL),
(20, 20, 'Antiretroviral medicines', NULL),
(21, 21, 'Antihepatitis medicines', NULL),
(22, 22, 'Antiamoebic and antigiardiasis medicines', NULL),
(23, 23, 'Antiamoebic and antigiardiasis medicines', NULL),
(24, 24, 'Antimalarial medicines', NULL),
(25, 25, 'Antimigraine medicines', NULL),
(26, 26, 'Immunomodulators for non-malignant diseases', NULL),
(27, 27, 'Cytotoxic medicines', NULL),
(28, 28, 'Targeted therapies', NULL),
(29, 29, 'Immunomodulators', NULL),
(30, 30, 'Hormones and antihormones', NULL),
(31, 31, 'Supportive medicines', NULL),
(32, 32, 'Antiparkinsonism medicines', NULL),
(33, 33, 'Antianaemia medicines', NULL),
(34, 34, 'Medicines affecting coagulation', NULL),
(35, 35, 'Other medicines for haemoglobinopathies', NULL),
(36, 35, 'Medicines for haemoglobinopathies', NULL),
(37, 36, 'Antihistamines', NULL),
(38, 14, 'Beta-lactam medicines', NULL),
(39, 37, 'Hormones and antihormones', NULL),
(40, 38, 'Blood products of human origin and plasma substitutes', NULL),
(41, 39, 'Antianginal medicines', NULL),
(42, 40, 'Antiarrhythmic medicines', NULL),
(43, 41, 'Antihypertensive medicines', NULL),
(44, 42, 'Medicines used in heart failure', NULL),
(45, 43, 'Anti-platelet medicines', NULL),
(46, 44, 'Thrombolytic medicines', NULL),
(47, 45, 'Lipid-lowering agents', NULL),
(48, 46, 'Anti-infective medicines', NULL),
(49, 47, 'Anti-inflammatory and antipruritic medicines', NULL),
(50, 48, 'Medicines affecting skin differentiation and proliferation', NULL),
(51, 49, 'Scabicides and pediculicides', NULL),
(52, 50, 'Ophthalmic medicines', NULL),
(53, 51, 'Radiocontrast media', NULL),
(54, 52, 'Antiseptics', NULL),
(55, 53, 'Disinfectants', NULL),
(56, 54, 'Diuretics', NULL),
(57, 55, 'Antacids and antiulcer medicines', NULL),
(58, 56, 'Antiemetic medicines', NULL),
(59, 57, 'Anti-inflammatory medicines', NULL),
(60, 58, 'Laxatives', NULL),
(61, 59, 'Medicines used in diarrhea', NULL),
(62, 60, 'Antispasmodic medicines', NULL),
(63, 61, 'Adrenal hormones and synthetic substitutes', NULL),
(64, 62, 'Androgens', NULL),
(65, 63, 'Estrogens', NULL),
(66, 64, 'Progestogens', NULL),
(67, 65, 'Insulins', NULL),
(68, 66, 'Oral hypoglycemic agent', NULL),
(69, 67, 'Thyroid hormones and antithyroid medicines', NULL),
(70, 68, 'Posterior pituitary hormone', NULL),
(71, 69, 'Immunological diagnostic agents', NULL),
(72, 70, 'Sera and immunoglobulins', NULL),
(73, 71, 'Vaccines for universal immunization', NULL),
(74, 72, 'Vaccines for specific groups of individuals', NULL),
(75, 73, 'Muscle relaxants (peripherally acting) and cholinesterase inhibitors', NULL),
(76, 74, 'Anti-infective agents', NULL),
(77, 75, 'Anti-inflammatory agents', NULL),
(78, 76, 'Miotics and antiglaucoma medicines', NULL),
(79, 77, 'Mydriatics', NULL),
(80, 78, 'Oral hormonal contraceptives', NULL),
(81, 79, 'Injectable hormonal contraceptive', NULL),
(82, 80, 'Ovulation inducers', NULL),
(83, 81, 'Uterotonics', NULL),
(84, 82, 'Antioxytocics (tocolytics)', NULL),
(85, 83, 'Medicines administered to the neonate', NULL),
(86, 84, 'Medicines for peritoneal dialysis', NULL),
(87, 85, 'Medicines used in psychotic disorders', NULL),
(88, 86, 'Medicines used in depressive disorders', NULL),
(89, 87, 'Medicines used in bipolar disorders', NULL),
(90, 88, 'Medicines used in generalized anxiety and sleep disorders', NULL),
(91, 89, 'Medicines used in disorders due to psychoactive substance use', NULL),
(92, 90, 'Antiasthmatic and medicines for chronic obstructive pulmonary disease', NULL),
(93, 90, 'Ant', NULL),
(94, 91, 'Solution correcting water, electrolyte and acid base disturbances', NULL),
(95, 92, 'Solution correcting water, electrolyte and acid base disturbances', NULL),
(96, 93, 'Solution correcting water, electrolyte and acid base disturbances', NULL),
(97, 94, 'Vitamins and minerals', NULL),
(98, 95, 'Vitamins and minerals', NULL),
(99, 96, 'Ear, nose and throat preparations', NULL),
(100, 96, 'Ear, nose', NULL),
(101, 97, 'Ear, nose and throat preparations', NULL),
(102, 98, 'Medicines used to treat gout', NULL),
(103, 99, 'Disease modifying agents used in rheumatic disorders (DMARDs)', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `MUSTScore`
--

CREATE TABLE `MUSTScore` (
  `MUSTScoreID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `BMI` float DEFAULT NULL,
  `WeightLossPercentage` float DEFAULT NULL,
  `AcuteDisease` tinyint(1) DEFAULT NULL,
  `Score` int(11) DEFAULT NULL,
  `Category` varchar(10) DEFAULT NULL,
  `RecordedDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `NestedOptions`
--

CREATE TABLE `NestedOptions` (
  `NestedOptionID` int(11) NOT NULL,
  `ParentOptionID` int(11) NOT NULL,
  `NestedOptionText` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `NestedOptions`
--

INSERT INTO `NestedOptions` (`NestedOptionID`, `ParentOptionID`, `NestedOptionText`) VALUES
(1, 50, 'food item 1'),
(2, 50, 'food item 2'),
(3, 50, 'food item 3'),
(4, 55, 'food item 1'),
(5, 55, 'food item 2'),
(6, 55, 'food item 4'),
(7, 60, 'food item 1'),
(8, 60, 'food item 2'),
(9, 60, 'food item 5'),
(10, 65, 'food item 1'),
(11, 65, 'food item 2'),
(12, 65, 'food item 6'),
(13, 70, 'Water'),
(14, 70, 'Black Tea'),
(15, 70, 'Milk'),
(16, 70, 'Tea'),
(17, 70, 'Black Coffee'),
(18, 70, 'Milk Coffee'),
(19, 70, 'Fresh Fruit Juices'),
(20, 70, 'Milk'),
(21, 133, 'Detail 1'),
(22, 133, 'Detail 2'),
(23, 133, 'Detail 3'),
(24, 136, 'Detail 1'),
(25, 136, 'Detail 2'),
(26, 136, 'Detail 3');

-- --------------------------------------------------------

--
-- Table structure for table `Notifications`
--

CREATE TABLE `Notifications` (
  `NotificationID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `Message` text DEFAULT NULL,
  `TypeID` int(11) DEFAULT NULL,
  `Timestamp` datetime DEFAULT NULL,
  `Status` enum('unread','read') DEFAULT NULL,
  `ForFamilyMember` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `NotificationTypes`
--

CREATE TABLE `NotificationTypes` (
  `TypeID` int(11) NOT NULL,
  `TypeName` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `PersonalHygiene`
--

CREATE TABLE `PersonalHygiene` (
  `PersonalHygieneID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RecordedValue` varchar(255) DEFAULT NULL,
  `RecordedDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `RadiologyReports`
--

CREATE TABLE `RadiologyReports` (
  `RadiologyReportID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `ImagingType` varchar(255) NOT NULL,
  `Findings` text NOT NULL,
  `DateOfImaging` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `RiskAssessments`
--

CREATE TABLE `RiskAssessments` (
  `AssessmentID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `AssessmentDate` date DEFAULT NULL,
  `NextReviewDate` date DEFAULT NULL,
  `RiskFactors` text DEFAULT NULL,
  `Outcomes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ServiceUser`
--

CREATE TABLE `ServiceUser` (
  `ServiceUserID` int(11) NOT NULL,
  `IsActive` tinyint(1) DEFAULT NULL,
  `CreatedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ServiceUserCategorySelections`
--

CREATE TABLE `ServiceUserCategorySelections` (
  `UserSelectionID` int(11) NOT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `SelectionID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ServiceUserHealthInfo`
--

CREATE TABLE `ServiceUserHealthInfo` (
  `HealthInfoID` int(11) NOT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `Allergies` text DEFAULT NULL,
  `MedicalConditions` text DEFAULT NULL,
  `MedicationID` int(11) DEFAULT NULL,
  `Weight` float DEFAULT NULL,
  `Height` float DEFAULT NULL,
  `BMI` float DEFAULT NULL,
  `AcuteDisease` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ServiceUserPersonalInfo`
--

CREATE TABLE `ServiceUserPersonalInfo` (
  `PersonalInfoID` int(11) NOT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `FullName` varchar(255) DEFAULT NULL,
  `DOB` date DEFAULT NULL,
  `Gender` enum('male','female','other') DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `SubCategories`
--

CREATE TABLE `SubCategories` (
  `SubCategoryID` int(11) NOT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `SubCategoryName` varchar(255) DEFAULT NULL,
  `SubCategoryIcon` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `SubCategories`
--

INSERT INTO `SubCategories` (`SubCategoryID`, `CategoryID`, `SubCategoryName`, `SubCategoryIcon`) VALUES
(1, 1, 'Blood Glucose', 'image/glucose.png'),
(2, 1, 'Behaviour', 'image/behaviour.png'),
(3, 1, 'Blood Oxygen', 'image/oxygen.png'),
(4, 1, 'Blood Pressure', 'image/blood_pressure.png'),
(5, 1, 'Heart Rate', 'image/heart_rate.png'),
(6, 1, 'Mobility', 'image/mobility.png'),
(7, 1, 'Mood', 'image/mood.png'),
(8, 1, 'MUST', 'image/fb7bb91a51b51e79300fa88a7bab2015.png'),
(9, 1, 'MUAC', 'image/muac.png'),
(10, 1, 'Stool', 'image/stool.png'),
(11, 1, 'Respiratory Rate', 'image/respiratory_rate.png'),
(12, 1, 'Symptoms', 'image/symptoms.png'),
(13, 1, 'Temperature', 'image/temperature.png'),
(14, 1, 'Waterlow', 'image/waterlow.png'),
(15, 1, 'Weight', 'image/weight.png'),
(16, 5, 'Group Activities', 'image/group_activity.png'),
(17, 5, 'Individual Activities', 'image/individual_activity.png'),
(18, 5, 'Social Interactions', 'image/social_interactions.png'),
(19, 6, 'Doctor Visit', 'image/doctor_visit.png'),
(20, 6, 'Specialist Visit', 'image/specialist_visit.png'),
(21, 6, 'Therapy Session', 'image/therapy_sessions.png'),
(22, 6, 'Hospital Visit', 'image/hospital_visit.png'),
(23, 6, 'Home Visit', 'image/home_visit.png'),
(24, 7, 'Fall', 'image/fall.png'),
(25, 7, 'Injury', 'image/injury.png'),
(26, 7, 'Medication Error', 'image/medication_issue.png'),
(27, 7, 'Behavioral Issue', 'image/behavioural_issue.png'),
(28, 7, 'Other Incident', 'image/other_incident.png'),
(29, 8, 'Shift Handover', 'image/shift_handover.png'),
(30, 8, 'Task Handover', 'image/task_handover.png'),
(31, 8, 'Care Plan Update', 'image/care_plan_update.png'),
(32, 8, 'Incident Reporting', 'image/incident_reporting.png'),
(33, 4, 'Appearance', 'image/1ca50969d2c025a5f9633e411f1fe5aa.png'),
(34, 4, 'Continence care', 'image/eac64501238d89ab1db0a1ad62f941fc.png'),
(35, 4, 'Environment check', 'image/e7fe1eb95b923156b69032aca94e8720.png'),
(36, 4, 'Getting Washed', 'image/getting_washed.png'),
(37, 4, 'Getting Dressed', 'image/getting_dressed.png'),
(38, 4, 'Menstrual Cycle', 'image/menstrual_cycle.png'),
(39, 4, 'Nail Care', 'image/nail_care.png'),
(40, 4, 'Oral Hygiene', 'image/e7ad2e5aefd6a146f38010b2ff81f1dd.png'),
(41, 4, 'Pad check', 'image/pad_check.png'),
(42, 4, 'Personal Care Routine', 'image/ee2b637b8897a07e87d42df410bcc776.png'),
(43, 4, 'Re-positioning', 'image/repositioning.png'),
(44, 4, 'Shaving', 'image/shaving.png'),
(45, 4, 'Skin Care', 'image/skincare.png'),
(46, 4, 'Sleep Check', 'image/sleep_check.png'),
(47, 4, 'Toileting', 'image/toileting.png'),
(48, 3, 'Vital Signs Monitoring', 'image/vital_signs_monitoring.png'),
(49, 3, 'Medication Management', 'image/medication_management.png'),
(50, 3, 'Wound Care', 'image/wound_care.png'),
(51, 3, 'Diabetes Management', 'image/diabetes_management.png'),
(52, 3, 'Pain Management', 'image/pain_managment.png'),
(53, 3, 'Respiratory Care', 'image/respiratory_care.png'),
(54, 3, 'Mobility and Rehabilitation', 'image/mobility_rehabilitation.png'),
(55, 3, 'Nutrition and Hydration', 'image/nutrition_hydration.png'),
(56, 3, 'Infection Control', 'image/infection_cControl.png'),
(57, 3, 'Emergency Care', 'image/emegency_care.png'),
(58, 3, 'Mental Health Monitoring', 'image/mental_health_monitoring.png'),
(59, 3, 'Chronic Disease Management', 'image/chronic_disease.png'),
(60, 3, 'Intravenous (IV) Therapy', 'image/Intravenous_therapy.png'),
(61, 2, 'Breakfast', 'image/breakfast.png'),
(62, 2, 'Lunch', 'image/lunch.png'),
(63, 2, 'Dinner', 'image/dinner.png'),
(64, 2, 'Snacks', 'image/snacks.png'),
(65, 2, 'Fluid Intake', 'image/fluid_intake.png');

-- --------------------------------------------------------

--
-- Table structure for table `Surgeries`
--

CREATE TABLE `Surgeries` (
  `SurgeryID` int(11) NOT NULL,
  `ServiceUserID` int(11) NOT NULL,
  `SurgeryType` varchar(255) NOT NULL,
  `Surgeon` varchar(255) NOT NULL,
  `DateOfSurgery` date NOT NULL,
  `Notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Task`
--

CREATE TABLE `Task` (
  `TaskID` int(11) NOT NULL,
  `Description` text DEFAULT NULL,
  `ServiceUserID` int(11) DEFAULT NULL,
  `CaregiverID` int(11) DEFAULT NULL,
  `Status` enum('pending','completed','overdue') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `UserCategorySelections`
--

CREATE TABLE `UserCategorySelections` (
  `SelectionID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `SubCategoryID` int(11) DEFAULT NULL,
  `ItemID` int(11) DEFAULT NULL,
  `Timestamp` datetime DEFAULT NULL,
  `AdditionalInfo` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`AdditionalInfo`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Users`
--

CREATE TABLE `Users` (
  `UserID` int(11) NOT NULL,
  `Username` varchar(255) DEFAULT NULL,
  `Email` varchar(255) DEFAULT NULL,
  `PasswordHash` varchar(255) DEFAULT NULL,
  `Role` enum('admin','caregiver','manager','family_member') DEFAULT NULL,
  `CreatedAt` datetime DEFAULT NULL,
  `LastLogin` datetime DEFAULT NULL,
  `Key` char(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `Users`
--
DELIMITER $$
CREATE TRIGGER `before_insert_users` BEFORE INSERT ON `Users` FOR EACH ROW BEGIN
    SET NEW.`Key` = UUID();
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ActivitiesAndSocial`
--
ALTER TABLE `ActivitiesAndSocial`
  ADD PRIMARY KEY (`ActivitiesAndSocialID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `Alerts`
--
ALTER TABLE `Alerts`
  ADD PRIMARY KEY (`AlertID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `Allergies`
--
ALTER TABLE `Allergies`
  ADD PRIMARY KEY (`AllergyID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `BodyMaps`
--
ALTER TABLE `BodyMaps`
  ADD PRIMARY KEY (`BodyMapID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `Caregiver`
--
ALTER TABLE `Caregiver`
  ADD PRIMARY KEY (`CaregiverID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `CaregiverQualifications`
--
ALTER TABLE `CaregiverQualifications`
  ADD PRIMARY KEY (`QualificationID`),
  ADD KEY `CaregiverID` (`CaregiverID`);

--
-- Indexes for table `CarePlan`
--
ALTER TABLE `CarePlan`
  ADD PRIMARY KEY (`CarePlanID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `CarePlanReview`
--
ALTER TABLE `CarePlanReview`
  ADD PRIMARY KEY (`ReviewID`),
  ADD KEY `CarePlanID` (`CarePlanID`),
  ADD KEY `ReviewedBy` (`ReviewedBy`);

--
-- Indexes for table `CareSession`
--
ALTER TABLE `CareSession`
  ADD PRIMARY KEY (`SessionID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `CaregiverID` (`CaregiverID`);

--
-- Indexes for table `Categories`
--
ALTER TABLE `Categories`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `CategoryItemOptions`
--
ALTER TABLE `CategoryItemOptions`
  ADD PRIMARY KEY (`OptionID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `CategoryItems`
--
ALTER TABLE `CategoryItems`
  ADD PRIMARY KEY (`ItemID`),
  ADD KEY `SubCategoryID` (`SubCategoryID`);

--
-- Indexes for table `Charts`
--
ALTER TABLE `Charts`
  ADD PRIMARY KEY (`ChartID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `ClinicalCare`
--
ALTER TABLE `ClinicalCare`
  ADD PRIMARY KEY (`ClinicalCareID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `Documents`
--
ALTER TABLE `Documents`
  ADD PRIMARY KEY (`DocumentID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `DosageForms`
--
ALTER TABLE `DosageForms`
  ADD PRIMARY KEY (`FormID`);

--
-- Indexes for table `eMAR`
--
ALTER TABLE `eMAR`
  ADD PRIMARY KEY (`MedicationID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `AdministeredBy` (`AdministeredBy`),
  ADD KEY `CategoryID` (`CategoryID`),
  ADD KEY `SubCategoryID` (`SubCategoryID`);

--
-- Indexes for table `eMARReminders`
--
ALTER TABLE `eMARReminders`
  ADD PRIMARY KEY (`ReminderID`),
  ADD KEY `MedicationID` (`MedicationID`);

--
-- Indexes for table `eMARStock`
--
ALTER TABLE `eMARStock`
  ADD PRIMARY KEY (`StockID`),
  ADD KEY `MedicationID` (`MedicationID`);

--
-- Indexes for table `FamilyMembers`
--
ALTER TABLE `FamilyMembers`
  ADD PRIMARY KEY (`FamilyMemberID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `FoodAndDrink`
--
ALTER TABLE `FoodAndDrink`
  ADD PRIMARY KEY (`FoodAndDrinkID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `Formulary`
--
ALTER TABLE `Formulary`
  ADD PRIMARY KEY (`FormularyID`),
  ADD KEY `MedicationID` (`MedicationID`);

--
-- Indexes for table `Goals`
--
ALTER TABLE `Goals`
  ADD PRIMARY KEY (`GoalID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `Handover`
--
ALTER TABLE `Handover`
  ADD PRIMARY KEY (`HandoverID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `HealthRecord`
--
ALTER TABLE `HealthRecord`
  ADD PRIMARY KEY (`RecordID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `HealthRecords`
--
ALTER TABLE `HealthRecords`
  ADD PRIMARY KEY (`HealthRecordsID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `HealthVisits`
--
ALTER TABLE `HealthVisits`
  ADD PRIMARY KEY (`HealthVisitsID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `Immunizations`
--
ALTER TABLE `Immunizations`
  ADD PRIMARY KEY (`ImmunizationID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `IncidentReports`
--
ALTER TABLE `IncidentReports`
  ADD PRIMARY KEY (`IncidentReportsID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `LabResults`
--
ALTER TABLE `LabResults`
  ADD PRIMARY KEY (`LabResultID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `Logs`
--
ALTER TABLE `Logs`
  ADD PRIMARY KEY (`LogID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `Medications`
--
ALTER TABLE `Medications`
  ADD PRIMARY KEY (`MedicationID`),
  ADD KEY `fk_med_category` (`CategoryID`),
  ADD KEY `fk_med_subcategory` (`SubCategoryID`),
  ADD KEY `fk_med_ingredient` (`IngredientID`);

--
-- Indexes for table `MedicineCategories`
--
ALTER TABLE `MedicineCategories`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `MedicineIngredients`
--
ALTER TABLE `MedicineIngredients`
  ADD PRIMARY KEY (`IngredientID`);

--
-- Indexes for table `MedicineSubcategories`
--
ALTER TABLE `MedicineSubcategories`
  ADD PRIMARY KEY (`SubCategoryID`),
  ADD KEY `fk_category` (`CategoryID`);

--
-- Indexes for table `MUSTScore`
--
ALTER TABLE `MUSTScore`
  ADD PRIMARY KEY (`MUSTScoreID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `NestedOptions`
--
ALTER TABLE `NestedOptions`
  ADD PRIMARY KEY (`NestedOptionID`),
  ADD KEY `ParentOptionID` (`ParentOptionID`);

--
-- Indexes for table `Notifications`
--
ALTER TABLE `Notifications`
  ADD PRIMARY KEY (`NotificationID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `TypeID` (`TypeID`);

--
-- Indexes for table `NotificationTypes`
--
ALTER TABLE `NotificationTypes`
  ADD PRIMARY KEY (`TypeID`);

--
-- Indexes for table `PersonalHygiene`
--
ALTER TABLE `PersonalHygiene`
  ADD PRIMARY KEY (`PersonalHygieneID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `ItemID` (`ItemID`);

--
-- Indexes for table `RadiologyReports`
--
ALTER TABLE `RadiologyReports`
  ADD PRIMARY KEY (`RadiologyReportID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `RiskAssessments`
--
ALTER TABLE `RiskAssessments`
  ADD PRIMARY KEY (`AssessmentID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `ServiceUser`
--
ALTER TABLE `ServiceUser`
  ADD PRIMARY KEY (`ServiceUserID`);

--
-- Indexes for table `ServiceUserCategorySelections`
--
ALTER TABLE `ServiceUserCategorySelections`
  ADD PRIMARY KEY (`UserSelectionID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `SelectionID` (`SelectionID`);

--
-- Indexes for table `ServiceUserHealthInfo`
--
ALTER TABLE `ServiceUserHealthInfo`
  ADD PRIMARY KEY (`HealthInfoID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `MedicationID` (`MedicationID`);

--
-- Indexes for table `ServiceUserPersonalInfo`
--
ALTER TABLE `ServiceUserPersonalInfo`
  ADD PRIMARY KEY (`PersonalInfoID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `SubCategories`
--
ALTER TABLE `SubCategories`
  ADD PRIMARY KEY (`SubCategoryID`),
  ADD KEY `SubCategories_ibfk_1` (`CategoryID`);

--
-- Indexes for table `Surgeries`
--
ALTER TABLE `Surgeries`
  ADD PRIMARY KEY (`SurgeryID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`);

--
-- Indexes for table `Task`
--
ALTER TABLE `Task`
  ADD PRIMARY KEY (`TaskID`),
  ADD KEY `ServiceUserID` (`ServiceUserID`),
  ADD KEY `CaregiverID` (`CaregiverID`);

--
-- Indexes for table `UserCategorySelections`
--
ALTER TABLE `UserCategorySelections`
  ADD PRIMARY KEY (`SelectionID`),
  ADD KEY `UserCategorySelections_ibfk_1` (`UserID`),
  ADD KEY `UserCategorySelections_ibfk_2` (`CategoryID`),
  ADD KEY `UserCategorySelections_ibfk_3` (`SubCategoryID`),
  ADD KEY `UserCategorySelections_ibfk_4` (`ItemID`);

--
-- Indexes for table `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Key` (`Key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ActivitiesAndSocial`
--
ALTER TABLE `ActivitiesAndSocial`
  MODIFY `ActivitiesAndSocialID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Alerts`
--
ALTER TABLE `Alerts`
  MODIFY `AlertID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Allergies`
--
ALTER TABLE `Allergies`
  MODIFY `AllergyID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `BodyMaps`
--
ALTER TABLE `BodyMaps`
  MODIFY `BodyMapID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Caregiver`
--
ALTER TABLE `Caregiver`
  MODIFY `CaregiverID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `CaregiverQualifications`
--
ALTER TABLE `CaregiverQualifications`
  MODIFY `QualificationID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `CarePlan`
--
ALTER TABLE `CarePlan`
  MODIFY `CarePlanID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `CarePlanReview`
--
ALTER TABLE `CarePlanReview`
  MODIFY `ReviewID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `CareSession`
--
ALTER TABLE `CareSession`
  MODIFY `SessionID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Categories`
--
ALTER TABLE `Categories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `CategoryItemOptions`
--
ALTER TABLE `CategoryItemOptions`
  MODIFY `OptionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=359;

--
-- AUTO_INCREMENT for table `CategoryItems`
--
ALTER TABLE `CategoryItems`
  MODIFY `ItemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT for table `Charts`
--
ALTER TABLE `Charts`
  MODIFY `ChartID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ClinicalCare`
--
ALTER TABLE `ClinicalCare`
  MODIFY `ClinicalCareID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Documents`
--
ALTER TABLE `Documents`
  MODIFY `DocumentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `DosageForms`
--
ALTER TABLE `DosageForms`
  MODIFY `FormID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eMAR`
--
ALTER TABLE `eMAR`
  MODIFY `MedicationID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eMARReminders`
--
ALTER TABLE `eMARReminders`
  MODIFY `ReminderID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eMARStock`
--
ALTER TABLE `eMARStock`
  MODIFY `StockID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `FamilyMembers`
--
ALTER TABLE `FamilyMembers`
  MODIFY `FamilyMemberID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `FoodAndDrink`
--
ALTER TABLE `FoodAndDrink`
  MODIFY `FoodAndDrinkID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Formulary`
--
ALTER TABLE `Formulary`
  MODIFY `FormularyID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Goals`
--
ALTER TABLE `Goals`
  MODIFY `GoalID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Handover`
--
ALTER TABLE `Handover`
  MODIFY `HandoverID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `HealthRecord`
--
ALTER TABLE `HealthRecord`
  MODIFY `RecordID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `HealthRecords`
--
ALTER TABLE `HealthRecords`
  MODIFY `HealthRecordsID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `HealthVisits`
--
ALTER TABLE `HealthVisits`
  MODIFY `HealthVisitsID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Immunizations`
--
ALTER TABLE `Immunizations`
  MODIFY `ImmunizationID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `IncidentReports`
--
ALTER TABLE `IncidentReports`
  MODIFY `IncidentReportsID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `LabResults`
--
ALTER TABLE `LabResults`
  MODIFY `LabResultID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Logs`
--
ALTER TABLE `Logs`
  MODIFY `LogID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Medications`
--
ALTER TABLE `Medications`
  MODIFY `MedicationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=584;

--
-- AUTO_INCREMENT for table `MedicineCategories`
--
ALTER TABLE `MedicineCategories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `MedicineIngredients`
--
ALTER TABLE `MedicineIngredients`
  MODIFY `IngredientID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=348;

--
-- AUTO_INCREMENT for table `MedicineSubcategories`
--
ALTER TABLE `MedicineSubcategories`
  MODIFY `SubCategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `MUSTScore`
--
ALTER TABLE `MUSTScore`
  MODIFY `MUSTScoreID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `NestedOptions`
--
ALTER TABLE `NestedOptions`
  MODIFY `NestedOptionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `Notifications`
--
ALTER TABLE `Notifications`
  MODIFY `NotificationID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `NotificationTypes`
--
ALTER TABLE `NotificationTypes`
  MODIFY `TypeID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `PersonalHygiene`
--
ALTER TABLE `PersonalHygiene`
  MODIFY `PersonalHygieneID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `RadiologyReports`
--
ALTER TABLE `RadiologyReports`
  MODIFY `RadiologyReportID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `RiskAssessments`
--
ALTER TABLE `RiskAssessments`
  MODIFY `AssessmentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ServiceUser`
--
ALTER TABLE `ServiceUser`
  MODIFY `ServiceUserID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ServiceUserCategorySelections`
--
ALTER TABLE `ServiceUserCategorySelections`
  MODIFY `UserSelectionID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ServiceUserHealthInfo`
--
ALTER TABLE `ServiceUserHealthInfo`
  MODIFY `HealthInfoID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ServiceUserPersonalInfo`
--
ALTER TABLE `ServiceUserPersonalInfo`
  MODIFY `PersonalInfoID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `SubCategories`
--
ALTER TABLE `SubCategories`
  MODIFY `SubCategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `Surgeries`
--
ALTER TABLE `Surgeries`
  MODIFY `SurgeryID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Task`
--
ALTER TABLE `Task`
  MODIFY `TaskID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `UserCategorySelections`
--
ALTER TABLE `UserCategorySelections`
  MODIFY `SelectionID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Users`
--
ALTER TABLE `Users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ActivitiesAndSocial`
--
ALTER TABLE `ActivitiesAndSocial`
  ADD CONSTRAINT `ActivitiesAndSocial_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `ActivitiesAndSocial_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `Alerts`
--
ALTER TABLE `Alerts`
  ADD CONSTRAINT `Alerts_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `Users` (`UserID`);

--
-- Constraints for table `Allergies`
--
ALTER TABLE `Allergies`
  ADD CONSTRAINT `Allergies_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `BodyMaps`
--
ALTER TABLE `BodyMaps`
  ADD CONSTRAINT `BodyMaps_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `Caregiver`
--
ALTER TABLE `Caregiver`
  ADD CONSTRAINT `Caregiver_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `Users` (`UserID`);

--
-- Constraints for table `CaregiverQualifications`
--
ALTER TABLE `CaregiverQualifications`
  ADD CONSTRAINT `CaregiverQualifications_ibfk_1` FOREIGN KEY (`CaregiverID`) REFERENCES `Caregiver` (`CaregiverID`);

--
-- Constraints for table `CarePlan`
--
ALTER TABLE `CarePlan`
  ADD CONSTRAINT `CarePlan_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `CarePlanReview`
--
ALTER TABLE `CarePlanReview`
  ADD CONSTRAINT `CarePlanReview_ibfk_1` FOREIGN KEY (`CarePlanID`) REFERENCES `CarePlan` (`CarePlanID`),
  ADD CONSTRAINT `CarePlanReview_ibfk_2` FOREIGN KEY (`ReviewedBy`) REFERENCES `Users` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `CareSession`
--
ALTER TABLE `CareSession`
  ADD CONSTRAINT `CareSession_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `CareSession_ibfk_2` FOREIGN KEY (`CaregiverID`) REFERENCES `Caregiver` (`CaregiverID`);

--
-- Constraints for table `CategoryItemOptions`
--
ALTER TABLE `CategoryItemOptions`
  ADD CONSTRAINT `CategoryItemOptions_ibfk_1` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `CategoryItems`
--
ALTER TABLE `CategoryItems`
  ADD CONSTRAINT `CategoryItems_ibfk_1` FOREIGN KEY (`SubCategoryID`) REFERENCES `SubCategories` (`SubCategoryID`);

--
-- Constraints for table `Charts`
--
ALTER TABLE `Charts`
  ADD CONSTRAINT `Charts_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `ClinicalCare`
--
ALTER TABLE `ClinicalCare`
  ADD CONSTRAINT `ClinicalCare_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `ClinicalCare_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `Documents`
--
ALTER TABLE `Documents`
  ADD CONSTRAINT `Documents_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `eMAR`
--
ALTER TABLE `eMAR`
  ADD CONSTRAINT `eMAR_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `eMAR_ibfk_2` FOREIGN KEY (`AdministeredBy`) REFERENCES `Caregiver` (`CaregiverID`),
  ADD CONSTRAINT `eMAR_ibfk_3` FOREIGN KEY (`CategoryID`) REFERENCES `MedicineCategories` (`CategoryID`),
  ADD CONSTRAINT `eMAR_ibfk_4` FOREIGN KEY (`SubCategoryID`) REFERENCES `MedicineSubcategories` (`SubCategoryID`);

--
-- Constraints for table `eMARReminders`
--
ALTER TABLE `eMARReminders`
  ADD CONSTRAINT `eMARReminders_ibfk_1` FOREIGN KEY (`MedicationID`) REFERENCES `eMAR` (`MedicationID`);

--
-- Constraints for table `eMARStock`
--
ALTER TABLE `eMARStock`
  ADD CONSTRAINT `eMARStock_ibfk_1` FOREIGN KEY (`MedicationID`) REFERENCES `eMAR` (`MedicationID`);

--
-- Constraints for table `FamilyMembers`
--
ALTER TABLE `FamilyMembers`
  ADD CONSTRAINT `FamilyMembers_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `FamilyMembers_ibfk_2` FOREIGN KEY (`UserID`) REFERENCES `Users` (`UserID`);

--
-- Constraints for table `FoodAndDrink`
--
ALTER TABLE `FoodAndDrink`
  ADD CONSTRAINT `FoodAndDrink_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `FoodAndDrink_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `Formulary`
--
ALTER TABLE `Formulary`
  ADD CONSTRAINT `Formulary_ibfk_1` FOREIGN KEY (`MedicationID`) REFERENCES `eMAR` (`MedicationID`);

--
-- Constraints for table `Goals`
--
ALTER TABLE `Goals`
  ADD CONSTRAINT `Goals_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `Handover`
--
ALTER TABLE `Handover`
  ADD CONSTRAINT `Handover_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `Handover_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `HealthRecord`
--
ALTER TABLE `HealthRecord`
  ADD CONSTRAINT `HealthRecord_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `HealthRecords`
--
ALTER TABLE `HealthRecords`
  ADD CONSTRAINT `HealthRecords_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `HealthRecords_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `HealthVisits`
--
ALTER TABLE `HealthVisits`
  ADD CONSTRAINT `HealthVisits_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `HealthVisits_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `Immunizations`
--
ALTER TABLE `Immunizations`
  ADD CONSTRAINT `Immunizations_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `IncidentReports`
--
ALTER TABLE `IncidentReports`
  ADD CONSTRAINT `IncidentReports_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `IncidentReports_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `LabResults`
--
ALTER TABLE `LabResults`
  ADD CONSTRAINT `LabResults_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `Logs`
--
ALTER TABLE `Logs`
  ADD CONSTRAINT `Logs_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `Medications`
--
ALTER TABLE `Medications`
  ADD CONSTRAINT `fk_med_category` FOREIGN KEY (`CategoryID`) REFERENCES `MedicineCategories` (`CategoryID`),
  ADD CONSTRAINT `fk_med_ingredient` FOREIGN KEY (`IngredientID`) REFERENCES `MedicineIngredients` (`IngredientID`),
  ADD CONSTRAINT `fk_med_subcategory` FOREIGN KEY (`SubCategoryID`) REFERENCES `MedicineSubcategories` (`SubCategoryID`);

--
-- Constraints for table `MedicineSubcategories`
--
ALTER TABLE `MedicineSubcategories`
  ADD CONSTRAINT `MedicineSubcategories_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `MedicineCategories` (`CategoryID`),
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`CategoryID`) REFERENCES `MedicineCategories` (`CategoryID`);

--
-- Constraints for table `MUSTScore`
--
ALTER TABLE `MUSTScore`
  ADD CONSTRAINT `MUSTScore_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `NestedOptions`
--
ALTER TABLE `NestedOptions`
  ADD CONSTRAINT `NestedOptions_ibfk_1` FOREIGN KEY (`ParentOptionID`) REFERENCES `CategoryItemOptions` (`OptionID`) ON DELETE CASCADE;

--
-- Constraints for table `Notifications`
--
ALTER TABLE `Notifications`
  ADD CONSTRAINT `Notifications_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `Users` (`UserID`),
  ADD CONSTRAINT `Notifications_ibfk_2` FOREIGN KEY (`TypeID`) REFERENCES `NotificationTypes` (`TypeID`);

--
-- Constraints for table `PersonalHygiene`
--
ALTER TABLE `PersonalHygiene`
  ADD CONSTRAINT `PersonalHygiene_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `PersonalHygiene_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `CategoryItems` (`ItemID`);

--
-- Constraints for table `RadiologyReports`
--
ALTER TABLE `RadiologyReports`
  ADD CONSTRAINT `RadiologyReports_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `RiskAssessments`
--
ALTER TABLE `RiskAssessments`
  ADD CONSTRAINT `RiskAssessments_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `ServiceUserCategorySelections`
--
ALTER TABLE `ServiceUserCategorySelections`
  ADD CONSTRAINT `ServiceUserCategorySelections_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `ServiceUserCategorySelections_ibfk_2` FOREIGN KEY (`SelectionID`) REFERENCES `UserCategorySelections` (`SelectionID`);

--
-- Constraints for table `ServiceUserHealthInfo`
--
ALTER TABLE `ServiceUserHealthInfo`
  ADD CONSTRAINT `ServiceUserHealthInfo_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `ServiceUserHealthInfo_ibfk_2` FOREIGN KEY (`MedicationID`) REFERENCES `eMAR` (`MedicationID`);

--
-- Constraints for table `ServiceUserPersonalInfo`
--
ALTER TABLE `ServiceUserPersonalInfo`
  ADD CONSTRAINT `ServiceUserPersonalInfo_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `SubCategories`
--
ALTER TABLE `SubCategories`
  ADD CONSTRAINT `SubCategories_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `Categories` (`CategoryID`);

--
-- Constraints for table `Surgeries`
--
ALTER TABLE `Surgeries`
  ADD CONSTRAINT `Surgeries_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`);

--
-- Constraints for table `Task`
--
ALTER TABLE `Task`
  ADD CONSTRAINT `Task_ibfk_1` FOREIGN KEY (`ServiceUserID`) REFERENCES `ServiceUser` (`ServiceUserID`),
  ADD CONSTRAINT `Task_ibfk_2` FOREIGN KEY (`CaregiverID`) REFERENCES `Caregiver` (`CaregiverID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
