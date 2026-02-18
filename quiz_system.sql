-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Feb 18, 2026 at 07:06 AM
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
-- Database: `quiz_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `fullname`, `created_at`) VALUES
(1, 'admin', '$2y$10$9MNTTrSacO7FNi2K08CfkOM5fHJ85eta2jq5kNNerc0mfSX0Iixia', 'Administrator', '2026-02-10 13:36:07');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `option1` varchar(255) NOT NULL,
  `option2` varchar(255) NOT NULL,
  `option3` varchar(255) NOT NULL,
  `option4` varchar(255) NOT NULL,
  `correct_answer` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option1`, `option2`, `option3`, `option4`, `correct_answer`) VALUES
(1, 1, 'What is the capital of France?', 'London', 'Berlin', 'Paris', 'Madrid', 3),
(2, 1, 'Which planet is known as the Red Planet?', 'Venus', 'Mars', 'Jupiter', 'Saturn', 2),
(3, 1, 'What is 2 + 2?', '3', '4', '5', '6', 2),
(4, 2, 'WHat is moouse', 'animal', 'E device', 'haha', 'lol', 2),
(5, 2, 'monitor', 'screen', 'gamne', 'awdasda', 'awdasda', 1),
(6, 3, 'Constitution of Nepal promulgated on:', '2072 Ashoj 4', 'Ashoj 3', 'Ashoj 2', 'Ashoj 1', 1),
(7, 3, 'Father of Computer:', 'Charles Babbage', 'Bill Gates', 'Zuckerberg', 'Von Neumann', 1),
(8, 3, 'Not awarded Nobel Prize:', 'Literature', 'Economics', 'Physics', 'Computer Science', 4),
(9, 3, 'Belongs to SSD:', 'RAM', 'ROM', 'Cache', 'Mass Storage', 4),
(10, 3, 'FIFA World Cup 2018 winner:', 'England', 'Croatia', 'France', 'Germany', 3),
(11, 3, 'Not an output device:', 'OCR', 'Plotter', 'Monitor', 'Printer', 1),
(12, 3, 'Scientific name of human:', 'Rana Tigrina', 'Homo sapiens', 'Felis Catus', 'Rattus', 2),
(13, 3, 'Deepest river of Nepal:', 'Karnali', 'Koshi', 'Mahakali', 'Gandaki', 4),
(14, 3, 'First Prime Minister of Nepal:', 'Janga Bahadur Rana', 'Matrika Prasad Koirala', 'Bhimsen Thapa', 'Mathabar Sing Thapa', 3),
(15, 3, 'Writer of Basain:', 'Lil Bahadur Kshetri', 'Ramlal Joshi', 'Gopal Prasad Rimal', 'Lokendra Chand', 1),
(16, 3, 'Muktinath Temple is in:', 'Tanahun', 'Makwanpur', 'Mustang', 'Gorkha', 3),
(17, 3, 'Longest river in world:', 'Nile', 'Ganga', 'Amazon', 'Indus', 1),
(18, 3, 'OS stands for:', 'Order Significance', 'Open Software', 'Operating System', 'Optical Sensor', 3),
(19, 3, 'Yesterday was:', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 1),
(20, 3, 'Bits in one byte:', '4', '16', '8', '32', 3),
(21, 3, 'FIFA 2018 winner country:', 'Croatia', 'Russia', 'Argentina', 'France', 4),
(22, 3, 'Arrange data is called:', 'Crop', 'Report', 'Sort', 'Record', 3),
(23, 3, 'Districts in Nepal:', '75', '73', '77', '76', 3),
(24, 3, 'Not part of internet:', 'WWW', 'E-mail', 'CD-ROM', 'HTTP', 3),
(25, 3, 'Mass storage example:', 'RAM', 'Cache', 'Hard Disk', 'Register', 3),
(26, 3, 'OCR is a:', 'Input device', 'Output device', 'Storage device', 'Processing device', 1),
(27, 3, 'Longest river of Nepal:', 'Koshi', 'Gandaki', 'Karnali', 'Mahakali', 3),
(28, 3, 'Father of modern computer:', 'Babbage', 'Von Neumann', 'Gates', 'Jobs', 2),
(29, 3, 'Visual output device:', 'Keyboard', 'Mouse', 'Monitor', 'Scanner', 3),
(30, 3, 'Secondary storage:', 'RAM', 'ROM', 'Hard Disk', 'Cache', 3),
(31, 3, 'Full form of RAM:', 'Random Access Memory', 'Read Access Memory', 'Rapid Access Memory', 'Ready Access Memory', 1),
(32, 3, 'Input device:', 'Printer', 'Monitor', 'Keyboard', 'Plotter', 3),
(33, 3, 'FIFA 2018 host:', 'France', 'Brazil', 'Russia', 'Qatar', 3),
(34, 3, 'HTTP stands for:', 'HyperText Transfer Protocol', 'High Transfer Text Protocol', 'Hyper Tool Transfer Process', 'Home Transfer Text Protocol', 1),
(35, 3, 'Hard copy device:', 'Monitor', 'Printer', 'Speaker', 'Scanner', 2),
(36, 4, 'When did you ______ on the last stage of your journey?', 'set to', 'set out', 'set up', 'set off', 4),
(37, 4, 'Jenny always ______ when you least expect her.', 'showed up', 'shut up', 'showed off', 'shut down', 1),
(38, 4, 'It will give me a chance ______ my reading.', 'catch up on', 'catch on', 'catch up with', 'catch out', 1),
(39, 4, 'Mrs. MacDonald is having the old cottage ______.', 'do for something', 'do without', 'do over', 'do with', 3),
(40, 4, 'The new commercial ______ very well.', 'gets away', 'gets across', 'gets about', 'gets along', 2),
(41, 4, 'I\'m still trying to ______ common cold.', 'shake off', 'shake up', 'shack up', 'show off', 1),
(42, 4, 'Take a brisk walk to ______ a good appetite.', 'work out', 'work up', 'wrap up', 'write off', 2),
(43, 4, 'Synonym of ameliorate:', 'finish', 'appreciate', 'improve', 'affluent', 3),
(44, 4, 'Synonym of squalor:', 'miser', 'indolent', 'hinder', 'shabby', 4),
(45, 4, 'Synonym of hallowed:', 'mellowed', 'sacred', 'decayed', 'mixed', 2),
(46, 4, 'Antonym of cynical:', 'rustic', 'friendly', 'hostile', 'simple', 2),
(47, 4, 'Antonym of corpulent:', 'bulky', 'skinny', 'obese', 'fat', 2),
(48, 4, 'Killing of one\'s sister is called:', 'regicide', 'genocide', 'sororicide', 'suicide', 3),
(49, 4, 'Killing of snake is:', 'apicide', 'avicide', 'herpeticide', 'filicide', 3),
(50, 4, 'Boxing is played in a:', 'court', 'track', 'ring', 'arena', 3),
(51, 4, 'A nun lives in a ______ and a hermit in a ______.', 'prison, sty', 'convent, hermitage', 'asylum, stable', 'cottage, inn', 2),
(52, 4, 'The bell ______ but bracelets jingle.', 'tolls', 'jingles', 'whistle', 'rattles', 1),
(53, 4, 'Opposite of pompous:', 'humble', 'rough', 'cheap', 'unique', 1),
(54, 4, 'One who abandons religious faith:', 'apostate', 'atheist', 'secular', 'credulous', 1),
(55, 4, 'Word-for-word repetition is:', 'pedantic', 'extempore', 'epilogue', 'verbatim', 4),
(56, 4, 'Johnson died ______ cancer.', 'by', 'in', 'of', 'from', 3),
(57, 4, 'Agree ______ me on this issue.', 'to', 'on', 'with', 'for', 3),
(58, 4, 'Angry ______ your manner but not angry ______ you.', 'at, with', 'with, with', 'to, with', 'to, to', 1),
(59, 4, 'Looking ______ a job.', 'for', 'at', 'with', 'by', 1),
(60, 4, 'Not useful ______ me.', 'to', 'with', 'for', 'by', 3),
(61, 4, 'Fined ______ parking.', 'for', 'on', 'in', 'at', 1),
(62, 4, 'Good ______ it.', 'in', 'with', 'at', 'about', 3),
(63, 4, 'Meaning of ad interim:', 'at pleasure', 'at will', 'extreme', 'for the time being', 4),
(64, 4, 'Government by the rich:', 'oligarchy', 'aristocracy', 'plutocracy', 'democracy', 3),
(65, 4, 'Be early ______ we won\'t get a seat.', 'otherwise', 'yet', 'however', 'but', 1),
(66, 5, 'Slope equally inclined with axes; k = ?', '6', '−6', '3', '−2', 1),
(67, 5, 'Value of cot 90°:', '3', '1/2', '0', '1', 3),
(68, 5, 'Probability of a queen from 52 cards:', '1/26', '5/6', '3/4', '15/36', 1),
(69, 5, 'A − (B ∪ C) equals:', '(A−B)∩(A−C)', '(A−B)∪(A−C)', '(A∩B)−(A∩C)', '(A∪B)−(A∪C)', 1),
(70, 5, 'Students taking both subjects:', '50', '45', '52', '58', 2),
(71, 5, 'Absolute form of −5<x<7:', '|x−1|<6', '|x−1|<7', '|x−2|<5', '|x+1|<6', 1),
(72, 5, 'Range of R:', '{2,3,4,5}', '{1,2,3,4}', '{1,2,3,5}', '{1,3,4,5}', 1),
(73, 5, 'tan 180° equals:', '1', '−1', '0', '∞', 3),
(74, 5, 'Sum 1²+2²+…+n²:', 'n(n+1)/2', 'n(n+1)(2n+1)/6', '(n+1)²/2', 'none', 2),
(75, 5, 'Matrix type given is:', 'Symmetric', 'Skew-symmetric', 'Diagonal', 'Triangular', 2),
(76, 5, 'Radius of x²+y²=9:', '4', '3', '5', '9', 2),
(77, 5, 'Value of √(16²+12²):', '225', '34', '0', '60', 2),
(78, 5, 'Value of A²−2A−5I:', '1', '−1', '2', '0', 4),
(79, 5, 'Half of quarter of 400:', '200', '100', '50', '90', 3),
(80, 5, 'Half percent as decimal:', '0.2', '0.02', '0.005', '0.05', 4),
(81, 5, 'True discount rate:', '12%', '13%', '14%', '15%', 3),
(82, 5, '% increase in area (each side +20%):', '40%', '42%', '44%', '46%', 3),
(83, 5, 'If diagonals bisect; BC equals:', '5.9', '6', '4.8', '7', 2),
(84, 5, 'Period for CI:', '2', '3', '4', '8', 2),
(85, 5, 'Selling price to gain 25%:', '1200', '1000', '960', '900', 1),
(86, 5, 'Gain/Loss percentage:', '13%', '20%', '4%', '12.5%', 4),
(87, 5, 'cos²30°−sin²30° equals:', '1/2', '3/2', '1/3', '−1/2', 1),
(88, 5, 'Stones required:', '60', '100', '50', '165', 4),
(89, 5, 'Area of equilateral triangle:', '√3 a²/4', '1/2 bh', 'Heron', 'none', 1),
(90, 5, 'Commission amount:', '196', '440', '360', '1000', 1),
(91, 5, 'Discount percent:', '12%', '20%', '5%', '38%', 1),
(92, 5, 'Tax rate:', '20%', '17.39%', '35%', '10%', 1),
(93, 5, 'Son\'s present age:', '10', '20', '12', '15', 3),
(94, 5, 'Number when square−4=21:', '5', '4', '6', '3', 1),
(95, 5, 'Radius of given circle:', '18', '7', '10', '2', 2);

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT 'General',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `title`, `description`, `category`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'General Knowledge', 'Test your basic knowledge', 'General', 1, '2026-02-10 13:36:07', '2026-02-10 13:36:07'),
(3, 'BCA GK quiz', 'Questions frequently asked in GK section of entrance exam', 'General Knowledge', 1, '2026-02-10 14:17:45', '2026-02-10 14:17:45'),
(4, 'BCA eng quiz', '30 questions on English grammar BCA', 'English Language', 1, '2026-02-10 14:21:56', '2026-02-10 14:21:56'),
(5, 'BCA Entrance Mathematics Quiz', '30 questions on algebra, geometry, trigonometry, probability, and arithmetic', 'Mathematics', 1, '2026-02-10 14:22:33', '2026-02-10 14:22:33');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `score` decimal(5,2) NOT NULL,
  `total_questions` int(11) NOT NULL,
  `correct_answers` int(11) NOT NULL,
  `taken_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `teacher_comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `user_id`, `quiz_id`, `score`, `total_questions`, `correct_answers`, `taken_at`, `teacher_comment`) VALUES
(1, 1, 1, 100.00, 3, 3, '2026-02-10 13:50:41', NULL),
(2, 1, 1, 0.00, 0, 0, '2026-02-10 13:55:08', NULL),
(3, 1, 1, 0.00, 0, 0, '2026-02-10 13:55:21', NULL),
(4, 1, 1, 0.00, 0, 0, '2026-02-10 13:55:44', NULL),
(5, 1, 1, 100.00, 3, 3, '2026-02-10 13:59:29', NULL),
(6, 1, 2, 100.00, 2, 2, '2026-02-10 14:13:07', NULL),
(7, 1, 5, 13.33, 30, 4, '2026-02-10 14:30:06', NULL),
(8, 2, 1, 100.00, 3, 3, '2026-02-10 14:36:32', NULL),
(9, 1, 5, 30.00, 30, 9, '2026-02-10 17:13:33', NULL),
(10, 1, 3, 56.67, 30, 17, '2026-02-10 17:18:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_progress`
--

CREATE TABLE `student_progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `score` decimal(5,2) NOT NULL,
  `attempt_number` int(11) DEFAULT 1,
  `time_taken` int(11) DEFAULT NULL COMMENT 'Time in seconds',
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `teacher_comment` text DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL COMMENT 'Admin/teacher who commented',
  `comment_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Demo User', 'demo@example.com', 'demo', '$2y$10$0XMvcXrv5vkS9c2i3pR7LO/Dd0keGroqoufD.11ylIZDwdJjRT/Xm', 'user', '2026-02-10 13:36:07'),
(2, 'Apil Chaulagain', 'apilxyz123@gmail.com', 'apil', '$2y$10$nQaACwLBeALcnfFTsYZHp.1V60EoIe5uIV3w9cx1ZAEyziD07lCpe', 'user', '2026-02-10 14:36:12');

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
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_progress`
--
ALTER TABLE `student_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `idx_student_progress_user` (`user_id`),
  ADD KEY `idx_student_progress_quiz` (`quiz_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `student_progress`
--
ALTER TABLE `student_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `student_progress`
--
ALTER TABLE `student_progress`
  ADD CONSTRAINT `student_progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_progress_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_progress_ibfk_3` FOREIGN KEY (`teacher_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
