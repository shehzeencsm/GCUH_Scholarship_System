-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 03:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12
--
-- Combined Database File for GCUH Scholarship Portal
-- This file combines gcu_scholarship_portal.sql and gcuh_scholarship (1).sql

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gcuh_scholarship_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `email`) VALUES
(1, 'admin', '$2y$10$Rm5D9Pjlv0Xo5jFgnAwT8e.2ts/3xo9Zy3Zq5o1WaSTN05P5oPZgO', 'admin@gcuh.edu.pk');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `app_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `sch_id` int(11) NOT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `date_submitted` datetime DEFAULT current_timestamp(),
  `supporting_docs` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`app_id`, `student_id`, `sch_id`, `status`, `date_submitted`, `supporting_docs`) VALUES
(1, 1, 1, 'Pending', '2025-11-23 13:14:02', 'uploads/ahmed_income_certificate.pdf'),
(2, 2, 2, 'Approved', '2025-11-23 13:14:02', 'uploads/fatima_merit_award.pdf'),
(3, 3, 3, 'Rejected', '2025-11-23 13:14:02', 'uploads/bilal_app.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `application`
--

CREATE TABLE `application` (
  `sno` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `father_name` varchar(40) NOT NULL,
  `cnic_number` varchar(20) NOT NULL,
  `phone_no` int(11) NOT NULL,
  `age` int(12) NOT NULL,
  `domicle` text NOT NULL,
  `marital_status` text NOT NULL,
  `gender` text NOT NULL,
  `address` varchar(20) NOT NULL,
  `degree` varchar(20) NOT NULL,
  `board` varchar(30) NOT NULL,
  `year` varchar(30) NOT NULL,
  `marks_obtained` int(20) NOT NULL,
  `total_marks` int(20) NOT NULL,
  `grade` varchar(20) NOT NULL,
  `inter_degree` varchar(30) NOT NULL,
  `inter_board` varchar(30) NOT NULL,
  `inter_year` varchar(35) NOT NULL,
  `inter_marks_obtained` int(35) NOT NULL,
  `inter_total_marks` int(10) NOT NULL,
  `inter_grade` varchar(30) NOT NULL,
  `cnic/b-form` varchar(255) NOT NULL,
  `domicile file` varchar(255) NOT NULL,
  `matric_certificate` varchar(255) NOT NULL,
  `intermediate_certificate` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `father/cnic` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `application`
--

INSERT INTO `application` (`sno`, `name`, `father_name`, `cnic_number`, `phone_no`, `age`, `domicle`, `marital_status`, `gender`, `address`, `degree`, `board`, `year`, `marks_obtained`, `total_marks`, `grade`, `inter_degree`, `inter_board`, `inter_year`, `inter_marks_obtained`, `inter_total_marks`, `inter_grade`, `cnic/b-form`, `domicile file`, `matric_certificate`, `intermediate_certificate`, `image`, `father/cnic`) VALUES
(1, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  ', ' ', ' ', ' ', ' ', ''),
(2, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  ', ' ', ' ', ' ', ' ', ''),
(3, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  ', ' ', ' ', ' ', ' ', ''),
(4, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  ', ' ', ' ', ' ', ' ', ''),
(5, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  Array', ' Array', ' Array', ' Array', ' Array', ''),
(6, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  Array', ' Array', ' Array', ' Array', ' Array', 'Array'),
(7, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  Array', ' Array', ' Array', ' Array', ' Array', 'Array'),
(8, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  Array', ' Array', ' Array', ' Array', ' Array', 'Array'),
(9, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  ', ' ', ' ', ' ', ' ', ''),
(10, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  ', ' ', ' ', ' ', ' ', ''),
(11, ' ', '', ' ', 0, 0, ' ', '', '', ' ', ' Matric', '', ' ', 0, 0, '  ', '  Intermediate', '', ' ', 0, 0, ' ', '  ', ' ', ' ', ' ', ' ', ''),
(12, ' Durreshehwar', 'mubeen', ' 41303-2961129-6', 2147483647, 18, ' Hyderabad', 'Single', 'Female', ' al afazal town phul', ' Matric', 'Sindh', ' 2022', 914, 1110, '  A1', '  Intermediate', 'Sindh', ' 2024', 914, 1000, ' A', '  comp2.jpg', ' contact.jpg', ' contact.jpg', ' allhumdulllilah.jpg', ' 1000_F_588792245_CBQkspCpFHnbSShLX38gKXtWiLdEInBT (1) - Copy.jpg', 'allah huakber.png');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `grade_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `semester` varchar(10) NOT NULL,
  `course_code` varchar(10) NOT NULL,
  `gpa_or_marks` decimal(3,2) DEFAULT NULL,
  `merit_position` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`grade_id`, `student_id`, `semester`, `course_code`, `gpa_or_marks`, `merit_position`) VALUES
(1, 2, 'Spring 202', 'EE-301', 3.90, 1),
(2, 1, 'Fall 2022', 'CS-101', 3.25, NULL),
(3, 3, 'Fall 2022', 'BA-205', 2.80, NULL),
(4, 2, 'Spring 202', 'EE-305', 4.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `login_signupdb`
--

CREATE TABLE `login_signupdb` (
  `Name` varchar(100) NOT NULL,
  `Roll number` varchar(20) NOT NULL,
  `CNIC number` varchar(33) NOT NULL,
  `Email` varchar(20) NOT NULL,
  `Password` varchar(20) NOT NULL,
  `Confirm Password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_signupdb`
--

INSERT INTO `login_signupdb` (`Name`, `Roll number`, `CNIC number`, `Email`, `Password`, `Confirm Password`) VALUES
('Shehzeen', ' BSIT-2025-001 ', ' 41303-678990-8', ' mubeenarain131@gmai', '567890', ' 4567890'),
('aisha', ' BSIT-2025-022', ' 41303-2961129-6', ' Alisha@gamil.com', '6789900', ' 567889999'),
('Durr-e-Shehwar', ' BSIT-2025-023', ' 41303-2961129-6', ' durreshehwararain54', '1234', ' 1234');

-- --------------------------------------------------------

--
-- Table structure for table `scholarships`
--

CREATE TABLE `scholarships` (
  `sch_id` int(11) NOT NULL,
  `sch_name` varchar(100) NOT NULL,
  `sch_type` enum('Need','Merit') NOT NULL,
  `description` text DEFAULT NULL,
  `criteria` text DEFAULT NULL,
  `percent_funded` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scholarships`
--

INSERT INTO `scholarships` (`sch_id`, `sch_name`, `sch_type`, `description`, `criteria`, `percent_funded`) VALUES
(1, 'Need-cum-Merit 100%', 'Need', 'Fully Funded scholarship for highly deserving students.', 'Family income below Rs. 40,000/month and GPA > 3.0. Priority to orphans.', 100.00),
(2, 'Performance-based Scholarship', 'Merit', 'Scholarship awarded based on academic performance.', 'Must be in the Top 10% GPA of the department; no failed courses.', 100.00),
(3, 'Need-cum-Merit 50%', 'Need', 'Partial financial assistance based on demonstrated need.', 'Family income below Rs. 60,000/month. Good academic standing required.', 50.00),
(4, 'Merit Position Holder', 'Merit', 'Award for students securing a top position in the semester.', 'Must be 1st, 2nd, or 3rd position in the previous semester. Requires official notification.', 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `reg_number` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `department` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `name`, `reg_number`, `password_hash`, `contact_email`, `department`) VALUES
(1, 'Ahmed Khan', '2022-CS-001', '$2y$10$wN4g1I2h8J/F8c9sK.9MvOUm7gYq3C9p/o0M1A9nF.t0E.t/j9y', 'ahmed.k@test.edu', 'Computer Science'),
(2, 'Fatima Ali', '2023-EE-045', '$2y$10$wN4g1I2h8J/F8c9sK.9MvOUm7gYq3C9p/o0M1A9nF.t0E.t/j9y', 'fatima.a@test.edu', 'Electrical Engineering'),
(3, 'Bilal Raza', '2022-BA-112', '$2y$10$wN4g1I2h8J/F8c9sK.9MvOUm7gYq3C9p/o0M1A9nF.t0E.t/j9y', 'bilal.r@test.edu', 'Business Administration');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`app_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `sch_id` (`sch_id`);

--
-- Indexes for table `application`
--
ALTER TABLE `application`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`grade_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `login_signupdb`
--
ALTER TABLE `login_signupdb`
  ADD PRIMARY KEY (`Roll number`),
  ADD UNIQUE KEY `Roll number` (`Roll number`),
  ADD KEY `Roll number_2` (`Roll number`);

--
-- Indexes for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD PRIMARY KEY (`sch_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `reg_number` (`reg_number`),
  ADD UNIQUE KEY `contact_email` (`contact_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `app_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `application`
--
ALTER TABLE `application`
  MODIFY `sno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `grade_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `scholarships`
--
ALTER TABLE `scholarships`
  MODIFY `sch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`),
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`sch_id`) REFERENCES `scholarships` (`sch_id`);

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

