-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 18, 2025 at 08:44 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `allergy_track_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `food`
--

CREATE TABLE `food` (
  `id` int NOT NULL,
  `food_name` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `food_type_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food`
--

INSERT INTO `food` (`id`, `food_name`, `food_type_id`) VALUES
(1, 'יוגורט', 1),
(2, 'לחם', 2),
(3, 'חלב', 1),
(4, 'שמנת', 1),
(5, 'גבינה', 1),
(6, 'גלידה ', 1),
(7, 'לחמנייה', 2),
(8, 'עוגה', 2),
(9, 'עוגיות', 2),
(10, 'מלפפון', 4),
(11, 'פיצה', 2),
(23, 'המבורגר', 3),
(24, 'פסטה ברוטב שמנת', 2),
(25, 'מילקשייק', 1),
(26, 'עגבנייה', 4),
(27, 'תפוח', 4),
(28, 'בננה', 4),
(29, 'תפוח אדמה', 4),
(30, 'גזר', 4),
(31, 'קוסקוס', 2),
(32, 'טוסט', 2),
(33, 'שניצל', 3),
(34, 'עוגת גבינה', 1),
(35, 'פתיתים', 2),
(36, 'במבה', 2);

-- --------------------------------------------------------

--
-- Table structure for table `food_types`
--

CREATE TABLE `food_types` (
  `id` int NOT NULL,
  `food_type_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_types`
--

INSERT INTO `food_types` (`id`, `food_type_name`) VALUES
(1, 'מוצרי חלב'),
(2, 'לחמים ומאפים'),
(3, 'בשר'),
(4, 'פירות וירקות');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `food_id` int NOT NULL,
  `symptom_id` int DEFAULT NULL,
  `conclusion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `user_id`, `food_id`, `symptom_id`, `conclusion`, `created_at`) VALUES
(1, 1, 1, 1, NULL, '2025-03-27 12:04:43'),
(2, 1, 4, 1, NULL, '2025-03-27 12:22:03'),
(3, 1, 5, 1, NULL, '2025-03-27 12:22:21'),
(4, 2, 1, NULL, NULL, '2025-03-27 12:27:29'),
(5, 2, 1, 1, NULL, '2025-03-27 12:27:55'),
(6, 2, 6, 4, NULL, '2025-03-27 12:28:11'),
(7, 2, 2, 1, NULL, '2025-03-27 12:31:56'),
(8, 1, 2, NULL, NULL, '2025-03-27 12:31:56'),
(13, 2, 3, NULL, NULL, '2025-04-01 10:36:15'),
(14, 2, 3, 3, NULL, '2025-04-01 10:37:15'),
(15, 2, 6, NULL, NULL, '2025-04-01 10:47:50'),
(16, 2, 6, 1, NULL, '2025-04-01 10:48:08'),
(17, 2, 8, 3, NULL, '2025-04-01 10:54:10'),
(25, 2, 9, 1, NULL, '2025-04-01 11:15:31'),
(26, 2, 8, NULL, NULL, '2025-04-01 11:24:48'),
(27, 2, 2, 5, NULL, '2025-04-01 11:25:04'),
(28, 2, 2, NULL, NULL, '2025-03-31 10:36:15'),
(29, 2, 2, 1, NULL, '2025-03-30 10:36:15'),
(30, 2, 2, 1, NULL, '2025-03-29 10:36:15'),
(31, 1, 1, 1, NULL, '2025-04-08 10:20:01'),
(32, 1, 3, 1, NULL, '2025-04-08 10:20:13'),
(33, 1, 6, 1, NULL, '2025-04-08 10:20:30'),
(34, 2, 1, 1, NULL, '2025-04-08 10:21:22'),
(35, 2, 3, 1, NULL, '2025-04-08 10:21:31'),
(36, 2, 11, 1, NULL, '2025-04-08 10:51:35'),
(38, 2, 1, 1, NULL, '2025-04-10 13:55:42'),
(39, 2, 1, NULL, NULL, '2025-04-10 14:18:46'),
(49, 2, 1, 1, 'המערכת זיהתה בסבירות גבוה שייתכן ויש לך רגישות ללקטוזאנו ממליצים לבדוק עם רופא', '2025-04-21 17:03:38'),
(50, 2, 1, NULL, NULL, '2025-04-24 16:32:21'),
(51, 2, 2, 3, 'המערכת זיהתה בסבירות גבוה שייתכן ויש לך רגישות ל<strong>גלוטן</strong> <br>אנו ממליצים לבדוק עם רופא', '2025-04-24 16:32:31'),
(52, 2, 24, 3, NULL, '2025-07-18 08:09:06'),
(53, 2, 23, 1, NULL, '2025-07-18 08:15:46'),
(54, 2, 10, 2, NULL, '2025-07-18 08:22:50'),
(55, 2, 26, 6, NULL, '2025-07-18 08:23:24');

-- --------------------------------------------------------

--
-- Table structure for table `intolerances`
--

CREATE TABLE `intolerances` (
  `id` int NOT NULL,
  `intolerance_name` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `intolerances`
--

INSERT INTO `intolerances` (`id`, `intolerance_name`) VALUES
(1, 'לקטוז'),
(2, 'גלוטן'),
(3, 'בוטנים ואגוזים');

-- --------------------------------------------------------

--
-- Table structure for table `intolerances_food`
--

CREATE TABLE `intolerances_food` (
  `id` int NOT NULL,
  `intolerance_id` int DEFAULT NULL,
  `food_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `intolerances_food`
--

INSERT INTO `intolerances_food` (`id`, `intolerance_id`, `food_id`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 1, 3),
(4, 1, 4),
(11, 1, 5),
(12, 1, 6),
(13, 2, 7),
(14, 2, 8),
(21, 2, 9),
(24, NULL, 10),
(25, 1, 11),
(26, 2, 11),
(27, 2, 23),
(28, 1, 24),
(29, 2, 24),
(30, 1, 25),
(31, 2, 31),
(32, 2, 33),
(33, 2, 35),
(34, 1, 32),
(35, 2, 32),
(36, 1, 34),
(37, 2, 34),
(38, 3, 36);

-- --------------------------------------------------------

--
-- Table structure for table `symptoms`
--

CREATE TABLE `symptoms` (
  `id` int NOT NULL,
  `symptom_name` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `symptoms`
--

INSERT INTO `symptoms` (`id`, `symptom_name`) VALUES
(1, 'כאב בטן'),
(2, 'נפיחות'),
(3, 'בחילות'),
(4, 'שלשולים'),
(5, 'גירוי בעור'),
(6, 'צרבות');

-- --------------------------------------------------------

--
-- Table structure for table `symptoms_food`
--

CREATE TABLE `symptoms_food` (
  `id` int NOT NULL,
  `symptom_id` int NOT NULL,
  `food_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `symptoms_food`
--

INSERT INTO `symptoms_food` (`id`, `symptom_id`, `food_id`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 1, 2),
(4, 1, 3),
(5, 3, 3),
(11, 1, 4),
(12, 4, 4),
(13, 4, 5),
(14, 1, 6),
(15, 2, 7),
(16, 2, 8),
(17, 2, 9),
(25, 5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `birthdate` date NOT NULL,
  `last_login` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `first_name`, `last_name`, `birthdate`, `last_login`) VALUES
(1, 'merav@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'מרב', 'שקל', '2002-10-12', '2025-03-17 15:03:44'),
(2, 'boaz@sampi.co.il', 'e10adc3949ba59abbe56e057f20f883e', 'בועז', 'שעבון', '2017-01-11', '2025-03-17 15:05:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `food`
--
ALTER TABLE `food`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_FoodFoodTypes` (`food_type_id`);

--
-- Indexes for table `food_types`
--
ALTER TABLE `food_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_HistoryUsers` (`user_id`),
  ADD KEY `FK_HistoryFood` (`food_id`),
  ADD KEY `FK_HistorySymptoms` (`symptom_id`);

--
-- Indexes for table `intolerances`
--
ALTER TABLE `intolerances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `intolerances_food`
--
ALTER TABLE `intolerances_food`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_intolerances_food_food` (`food_id`),
  ADD KEY `FK_intolerances_food_intolerance` (`intolerance_id`);

--
-- Indexes for table `symptoms`
--
ALTER TABLE `symptoms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `symptoms_food`
--
ALTER TABLE `symptoms_food`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_symptoms_food_symptom` (`symptom_id`),
  ADD KEY `FK_symptoms_food_food` (`food_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `food`
--
ALTER TABLE `food`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `food_types`
--
ALTER TABLE `food_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `intolerances`
--
ALTER TABLE `intolerances`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `intolerances_food`
--
ALTER TABLE `intolerances_food`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `symptoms`
--
ALTER TABLE `symptoms`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `symptoms_food`
--
ALTER TABLE `symptoms_food`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `food`
--
ALTER TABLE `food`
  ADD CONSTRAINT `FK_FoodFoodTypes` FOREIGN KEY (`food_type_id`) REFERENCES `food_types` (`id`);

--
-- Constraints for table `history`
--
ALTER TABLE `history`
  ADD CONSTRAINT `FK_HistoryFood` FOREIGN KEY (`food_id`) REFERENCES `food` (`id`),
  ADD CONSTRAINT `FK_HistorySymptoms` FOREIGN KEY (`symptom_id`) REFERENCES `symptoms` (`id`),
  ADD CONSTRAINT `FK_HistoryUsers` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `intolerances_food`
--
ALTER TABLE `intolerances_food`
  ADD CONSTRAINT `FK_intolerances_food_food` FOREIGN KEY (`food_id`) REFERENCES `food` (`id`),
  ADD CONSTRAINT `FK_intolerances_food_intolerance` FOREIGN KEY (`intolerance_id`) REFERENCES `intolerances` (`id`);

--
-- Constraints for table `symptoms_food`
--
ALTER TABLE `symptoms_food`
  ADD CONSTRAINT `FK_symptoms_food_food` FOREIGN KEY (`food_id`) REFERENCES `food` (`id`),
  ADD CONSTRAINT `FK_symptoms_food_symptom` FOREIGN KEY (`symptom_id`) REFERENCES `symptoms` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
