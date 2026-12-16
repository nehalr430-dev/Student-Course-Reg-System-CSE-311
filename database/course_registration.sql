CREATE DATABASE IF NOT EXISTS `course_registration` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `course_registration`;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 06:44 PM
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
-- Database: `course_registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `admin_name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `user_id`, `admin_name`) VALUES
(1, 6, 'Kamrul Hasan'),
(2, 7, 'Shirin Sultana'),
(3, 8, 'Imran Chowdhury');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_title` varchar(200) NOT NULL,
  `credits` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `course_title`, `credits`) VALUES
(1, 'CSE225', 'Data Structures and Algorithms', 3),
(2, 'CSE311', 'Database Systems', 3),
(3, 'CSE327', 'Software Engineering', 3),
(4, 'CSE373', 'Design and Analysis of Algorithms', 3),
(5, 'MAT361', 'Probability and Statistics', 3),
(6, 'CSE215', 'Programming Language II', 3),
(7, 'CSE231', 'Digital Logic Design', 3),
(8, 'CSE325', 'Operating Systems', 3),
(9, 'CSE332', 'Computer Organization and Architecture', 3),
(10, 'CSE445', 'Machine Learning', 3);

-- --------------------------------------------------------

--
-- Table structure for table `course_offerings`
--

CREATE TABLE `course_offerings` (
  `offering_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `semester_id` int(11) NOT NULL,
  `faculty_id` int(11) NOT NULL,
  `section` varchar(10) NOT NULL,
  `class_days` varchar(20) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `capacity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_offerings`
--

INSERT INTO `course_offerings` (`offering_id`, `course_id`, `semester_id`, `faculty_id`, `section`, `class_days`, `start_time`, `end_time`, `capacity`) VALUES
(1, 2, 4, 1, '1', 'ST', '08:30:00', '09:55:00', 40),
(2, 3, 4, 2, '2', 'MW', '10:00:00', '11:25:00', 35),
(3, 4, 4, 3, '1', 'ST', '11:30:00', '12:55:00', 40),
(4, 5, 4, 4, '3', 'MW', '14:30:00', '15:55:00', 45),
(5, 1, 4, 5, '1', 'ST', '10:00:00', '11:25:00', 40),
(6, 6, 4, 1, '1', 'MW', '08:30:00', '09:55:00', 40),
(7, 7, 4, 2, '1', 'ST', '13:00:00', '14:25:00', 35),
(8, 8, 4, 3, '2', 'MW', '13:00:00', '14:25:00', 40),
(9, 9, 4, 4, '1', 'ST', '14:30:00', '15:55:00', 40),
(10, 10, 4, 5, '1', 'MW', '16:00:00', '17:25:00', 30);

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `faculty_id` int(11) NOT NULL,
  `faculty_name` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`faculty_id`, `faculty_name`, `email`) VALUES
(1, 'Dr. Sabbir Rahman', 'sabbir.rahman@northsouth.edu'),
(2, 'Dr. Nasreen Sultana', 'nasreen.sultana@northsouth.edu'),
(3, 'Md. Arif Mahmud', 'arif.mahmud@northsouth.edu'),
(4, 'Dr. Tahmina Khanam', 'tahmina.khanam@northsouth.edu'),
(5, 'Rezaul Karim', 'rezaul.karim@northsouth.edu');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `registration_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `offering_id` int(11) NOT NULL,
  `registration_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('registered','dropped','waitlisted') NOT NULL DEFAULT 'registered'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`registration_id`, `student_id`, `offering_id`, `registration_date`, `status`) VALUES
(1, 1, 1, '2026-08-25 09:14:32', 'registered'),
(2, 1, 2, '2026-08-25 09:16:05', 'registered'),
(3, 2, 1, '2026-08-26 11:02:48', 'registered'),
(4, 2, 4, '2026-08-26 11:05:19', 'registered'),
(5, 3, 3, '2026-08-27 14:33:10', 'registered'),
(6, 3, 4, '2026-08-27 14:35:41', 'dropped'),
(7, 4, 2, '2026-08-28 10:20:57', 'registered'),
(8, 4, 3, '2026-09-01 16:48:23', 'waitlisted'),
(9, 5, 1, '2026-08-29 08:55:02', 'registered'),
(10, 5, 3, '2026-08-29 08:57:30', 'registered');

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `semester_id` int(11) NOT NULL,
  `semester_name` varchar(50) NOT NULL,
  `academic_year` int(11) NOT NULL,
  `registration_start` date NOT NULL,
  `registration_end` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`semester_id`, `semester_name`, `academic_year`, `registration_start`, `registration_end`) VALUES
(1, 'Fall', 2025, '2025-08-18', '2025-09-04'),
(2, 'Spring', 2026, '2026-01-05', '2026-01-22'),
(3, 'Summer', 2026, '2026-05-04', '2026-05-18'),
(4, 'Fall', 2026, '2026-08-24', '2026-09-10'),
(5, 'Spring', 2027, '2027-01-04', '2027-01-21');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `student_no` varchar(20) NOT NULL,
  `student_name` varchar(150) NOT NULL,
  `max_credits` int(11) NOT NULL DEFAULT 15
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `user_id`, `student_no`, `student_name`, `max_credits`) VALUES
(1, 1, '2111042642', 'Tanvir Ahmed', 15),
(2, 2, '2121563042', 'Nusrat Jahan', 15),
(3, 3, '2022189642', 'Rafiul Islam', 18),
(4, 4, '2131405042', 'Farhana Akter', 12),
(5, 5, '2211876642', 'Mahir Hossain', 15);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password_hash`, `role`) VALUES
(1, 'tanvir.ahmed@northsouth.edu', '$2y$10$ztaYgSDgrNyx.TTWBVoBXuNJntlNy.JjweY0q.f033UbhkSQFy.9W', 'student'),
(2, 'nusrat.jahan@northsouth.edu', '$2y$10$ztaYgSDgrNyx.TTWBVoBXuNJntlNy.JjweY0q.f033UbhkSQFy.9W', 'student'),
(3, 'rafiul.islam@northsouth.edu', '$2y$10$ztaYgSDgrNyx.TTWBVoBXuNJntlNy.JjweY0q.f033UbhkSQFy.9W', 'student'),
(4, 'farhana.akter@northsouth.edu', '$2y$10$ztaYgSDgrNyx.TTWBVoBXuNJntlNy.JjweY0q.f033UbhkSQFy.9W', 'student'),
(5, 'mahir.hossain@northsouth.edu', '$2y$10$ztaYgSDgrNyx.TTWBVoBXuNJntlNy.JjweY0q.f033UbhkSQFy.9W', 'student'),
(6, 'kamrul.hasan@northsouth.edu', '$2y$10$ztaYgSDgrNyx.TTWBVoBXuNJntlNy.JjweY0q.f033UbhkSQFy.9W', 'admin'),
(7, 'shirin.sultana@northsouth.edu', '$2y$10$ztaYgSDgrNyx.TTWBVoBXuNJntlNy.JjweY0q.f033UbhkSQFy.9W', 'admin'),
(8, 'imran.chowdhury@northsouth.edu', '$2y$10$ztaYgSDgrNyx.TTWBVoBXuNJntlNy.JjweY0q.f033UbhkSQFy.9W', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `uq_admins_user` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `uq_courses_code` (`course_code`);

--
-- Indexes for table `course_offerings`
--
ALTER TABLE `course_offerings`
  ADD PRIMARY KEY (`offering_id`),
  ADD UNIQUE KEY `uq_offering` (`course_id`,`semester_id`,`section`),
  ADD KEY `fk_offering_faculty` (`faculty_id`),
  ADD KEY `idx_offering_semester` (`semester_id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`faculty_id`),
  ADD UNIQUE KEY `uq_faculty_email` (`email`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD UNIQUE KEY `uq_student_offering` (`student_id`,`offering_id`),
  ADD KEY `fk_reg_offering` (`offering_id`),
  ADD KEY `idx_reg_status` (`status`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`semester_id`),
  ADD UNIQUE KEY `uq_semesters_name_year` (`semester_name`,`academic_year`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `uq_students_user` (`user_id`),
  ADD UNIQUE KEY `uq_students_student_no` (`student_no`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `course_offerings`
--
ALTER TABLE `course_offerings`
  MODIFY `offering_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `faculty_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `semester_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `fk_admins_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_offerings`
--
ALTER TABLE `course_offerings`
  ADD CONSTRAINT `fk_offering_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_offering_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_offering_semester` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`semester_id`) ON UPDATE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `fk_reg_offering` FOREIGN KEY (`offering_id`) REFERENCES `course_offerings` (`offering_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reg_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
