-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 07:18 PM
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
-- Database: `native`
--

-- --------------------------------------------------------

--
-- Table structure for table `diet_features`
--

CREATE TABLE `diet_features` (
  `id` int(11) NOT NULL,
  `diet_plan_id` int(11) NOT NULL,
  `feature_text` varchar(500) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diet_features`
--

INSERT INTO `diet_features` (`id`, `diet_plan_id`, `feature_text`, `sort_order`, `created_at`) VALUES
(4, 2, 'Lower cholesterol levels', 1, '2025-12-07 15:38:16'),
(5, 2, 'Reduced risk of heart disease', 2, '2025-12-07 15:38:16'),
(6, 2, 'Environmental sustainability', 3, '2025-12-07 15:38:16'),
(10, 1, 'Rapid weight loss', 0, '2025-12-07 17:58:06'),
(11, 1, 'Improved mental clarity', 1, '2025-12-07 17:58:06'),
(12, 1, 'Reduced inflammation', 2, '2025-12-07 17:58:06');

-- --------------------------------------------------------

--
-- Table structure for table `diet_foods`
--

CREATE TABLE `diet_foods` (
  `id` int(11) NOT NULL,
  `diet_plan_id` int(11) NOT NULL,
  `food_name` varchar(255) NOT NULL,
  `food_type` enum('allowed','avoid') NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diet_foods`
--

INSERT INTO `diet_foods` (`id`, `diet_plan_id`, `food_name`, `food_type`, `sort_order`, `created_at`) VALUES
(13, 1, 'Avocados', 'allowed', 0, '2025-12-07 17:58:06'),
(14, 1, 'Nuts and seeds', 'allowed', 1, '2025-12-07 17:58:06'),
(15, 1, 'Leafy greens', 'allowed', 2, '2025-12-07 17:58:06'),
(16, 1, 'Bread', 'avoid', 0, '2025-12-07 17:58:06'),
(17, 1, 'Pasta', 'avoid', 1, '2025-12-07 17:58:06'),
(18, 1, 'Sugar', 'avoid', 2, '2025-12-07 17:58:06');

-- --------------------------------------------------------

--
-- Table structure for table `diet_meal_plans`
--

CREATE TABLE `diet_meal_plans` (
  `id` int(11) NOT NULL,
  `diet_plan_id` int(11) NOT NULL,
  `day_of_week` enum('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
  `breakfast` text DEFAULT NULL,
  `lunch` text DEFAULT NULL,
  `dinner` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diet_meal_plans`
--

INSERT INTO `diet_meal_plans` (`id`, `diet_plan_id`, `day_of_week`, `breakfast`, `lunch`, `dinner`, `created_at`, `updated_at`) VALUES
(11, 4, 'monday', '', '', '', '2025-12-07 17:46:35', '2025-12-07 17:46:35'),
(12, 4, 'tuesday', '', '', '', '2025-12-07 17:46:35', '2025-12-07 17:46:35'),
(13, 4, 'wednesday', '', '', '', '2025-12-07 17:46:35', '2025-12-07 17:46:35'),
(14, 4, 'thursday', '', '', '', '2025-12-07 17:46:35', '2025-12-07 17:46:35'),
(15, 4, 'friday', '', '', '', '2025-12-07 17:46:35', '2025-12-07 17:46:35'),
(16, 4, 'saturday', '', '', '', '2025-12-07 17:46:35', '2025-12-07 17:46:35'),
(17, 4, 'sunday', '', '', '', '2025-12-07 17:46:35', '2025-12-07 17:46:35'),
(25, 1, 'monday', 'Avocado and eggs', 'Grilled chicken salad', 'Salmon with vegetables', '2025-12-07 17:58:06', '2025-12-07 17:58:06'),
(26, 1, 'tuesday', 'Keto smoothie', 'Turkey lettuce wraps', 'Beef stir-fry', '2025-12-07 17:58:06', '2025-12-07 17:58:06'),
(27, 1, 'wednesday', 'Bacon and eggs', 'Tuna salad', 'Pork chops with broccoli', '2025-12-07 17:58:06', '2025-12-07 17:58:06'),
(28, 1, 'thursday', '', '', '', '2025-12-07 17:58:06', '2025-12-07 17:58:06'),
(29, 1, 'friday', '', '', '', '2025-12-07 17:58:06', '2025-12-07 17:58:06'),
(30, 1, 'saturday', '', '', '', '2025-12-07 17:58:06', '2025-12-07 17:58:06'),
(31, 1, 'sunday', '', '', '', '2025-12-07 17:58:06', '2025-12-07 17:58:06');

-- --------------------------------------------------------

--
-- Table structure for table `diet_plans`
--

CREATE TABLE `diet_plans` (
  `id` int(11) NOT NULL,
  `diet_type` varchar(100) NOT NULL,
  `hero_title` varchar(255) NOT NULL,
  `hero_subtitle` text DEFAULT NULL,
  `overview_title` varchar(255) NOT NULL,
  `overview_text` text DEFAULT NULL,
  `status` enum('active','inactive','draft') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diet_plans`
--

INSERT INTO `diet_plans` (`id`, `diet_type`, `hero_title`, `hero_subtitle`, `overview_title`, `overview_text`, `status`, `created_at`, `updated_at`) VALUES
(1, 'keto', 'Keto Diet', 'Low-carb, high-fat diet for weight loss and health', 'About the Keto Diet', 'The ketogenic diet is a high-fat, adequate-protein, low-carbohydrate diet that forces the body to burn fats rather than carbohydrates.', 'draft', '2025-12-07 15:38:16', '2025-12-07 17:58:06'),
(2, 'vegan', 'Vegan Diet', 'Plant-based nutrition for health and sustainability', 'About the Vegan Diet', 'A vegan diet excludes all animal products and focuses on plant-based foods for optimal health and environmental sustainability.', 'draft', '2025-12-07 15:38:16', '2025-12-07 15:38:16'),
(3, 'mediterranean', 'Mediterranean Diet', 'Heart-healthy eating inspired by Mediterranean cultures', 'About the Mediterranean Diet', 'The Mediterranean diet emphasizes fruits, vegetables, whole grains, legumes, nuts, and olive oil with moderate amounts of fish and poultry.', 'draft', '2025-12-07 15:38:16', '2025-12-07 15:38:16'),
(4, 'low-carb', 'Low-Carb Diet', 'Reduced carbohydrate intake for weight management', 'About the Low-Carb Diet', 'A low-carb diet limits carbohydrates, typically found in sugary foods, pasta, and bread, focusing instead on protein and healthy fats.', 'draft', '2025-12-07 15:38:16', '2025-12-07 17:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `diet_recipes`
--

CREATE TABLE `diet_recipes` (
  `id` int(11) NOT NULL,
  `diet_plan_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `time_minutes` int(11) DEFAULT 15,
  `servings` int(11) DEFAULT 2,
  `image_name` varchar(255) DEFAULT NULL,
  `ingredients` text DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diet_recipes`
--

INSERT INTO `diet_recipes` (`id`, `diet_plan_id`, `title`, `time_minutes`, `servings`, `image_name`, `ingredients`, `instructions`, `sort_order`, `created_at`, `updated_at`) VALUES
(5, 1, 'Keto Avocado Smoothie', 5, 1, '', '1 avocado\\n1 cup almond milk\\n1 tbsp coconut oil\\nStevia to taste', NULL, 0, '2025-12-07 17:58:06', '2025-12-07 17:58:06'),
(6, 1, 'Grilled Chicken Salad', 15, 2, '', '2 chicken breasts\\nMixed greens\\nOlive oil\\nLemon juice\\nSalt and pepper', NULL, 1, '2025-12-07 17:58:06', '2025-12-07 17:58:06');

-- --------------------------------------------------------

--
-- Table structure for table `diet_tips`
--

CREATE TABLE `diet_tips` (
  `id` int(11) NOT NULL,
  `diet_plan_id` int(11) NOT NULL,
  `tip_text` varchar(500) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diet_tips`
--

INSERT INTO `diet_tips` (`id`, `diet_plan_id`, `tip_text`, `sort_order`, `created_at`) VALUES
(7, 1, 'Stay hydrated and drink plenty of water', 0, '2025-12-07 17:58:06'),
(8, 1, 'Track your macros to ensure proper ratios', 1, '2025-12-07 17:58:06'),
(9, 1, 'Plan meals in advance to avoid temptations', 2, '2025-12-07 17:58:06');

-- --------------------------------------------------------

--
-- Table structure for table `exercises`
--

CREATE TABLE `exercises` (
  `id` int(11) NOT NULL,
  `exercise_type` varchar(100) NOT NULL,
  `hero_title` varchar(255) NOT NULL,
  `hero_subtitle` text DEFAULT NULL,
  `overview_title` varchar(255) NOT NULL,
  `overview_text` text DEFAULT NULL,
  `difficulty` enum('beginner','intermediate','advanced') DEFAULT 'beginner',
  `duration_minutes` int(11) DEFAULT 30,
  `category` enum('cardio','strength','flexibility','core','upper-body','lower-body') DEFAULT 'cardio',
  `image_name` varchar(255) DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `sets` varchar(50) DEFAULT '3-4 sets',
  `rest_time_seconds` int(11) DEFAULT 45,
  `frequency_per_week` varchar(100) DEFAULT '2-3 times per week',
  `status` enum('active','inactive','draft') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercises`
--

INSERT INTO `exercises` (`id`, `exercise_type`, `hero_title`, `hero_subtitle`, `overview_title`, `overview_text`, `difficulty`, `duration_minutes`, `category`, `image_name`, `video_url`, `sets`, `rest_time_seconds`, `frequency_per_week`, `status`, `created_at`, `updated_at`) VALUES
(1, 'running-in-place', 'Running in Place', 'Excellent exercise for improving cardiovascular fitness and burning calories', 'About Running in Place', 'Running in place is a simple yet effective cardio exercise that can be done anywhere without equipment. It helps improve cardiovascular fitness, burn calories, and boost endurance.', 'beginner', 12, 'cardio', 'young-man-practicing-interval-workout-stairs.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(2, 'jump-rope', 'Jump Rope', 'High-intensity exercise to improve coordination and cardiovascular fitness', 'About Jump Rope', 'Jump rope is a high-intensity cardiovascular exercise that improves coordination, agility, and cardiovascular fitness. It can be done with minimal equipment and provides excellent calorie burn.', 'intermediate', 7, 'cardio', 'young-female-exercising-with-jumping-rope.jpg', '#', '4-5 sets', 45, '3-4 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(3, 'burpees', 'Burpees', 'Comprehensive high-intensity exercise combining strength and cardio', 'About Burpees', 'Burpees are a full-body, high-intensity exercise that combines strength and cardio training. They target multiple muscle groups while providing excellent cardiovascular benefits.', 'advanced', 0, 'cardio', 'full-shot-fit-people-doing-exercises-together.jpg', '#', '3-4 sets', 90, '2-3 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 16:23:37'),
(4, 'push-ups', 'Push-ups', 'Basic exercise to strengthen upper body muscles', 'About Push-ups', 'Push-ups are a fundamental bodyweight exercise that targets the chest, shoulders, and triceps while engaging the core. They can be modified for different fitness levels.', 'beginner', 7, 'strength', 'portrait-fit-male-training-outdoors.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(5, 'squats', 'Squats', 'Basic exercise to strengthen lower body muscles', 'About Squats', 'Squats are a compound exercise that primarily targets the quadriceps, glutes, and hamstrings. They are essential for building lower body strength and functional movement.', 'beginner', 7, 'strength', 'full-shot-man-doing-squats-with-dumbbell.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(6, 'deadlift', 'Deadlift', 'Advanced compound exercise to strengthen back and leg muscles', 'About Deadlift', 'The deadlift is a compound exercise that targets the posterior chain including the back, glutes, and hamstrings. It is considered one of the most effective exercises for overall strength.', 'advanced', 12, 'strength', 'muscular-build-man-making-effort-while-weightlifting-cross-training-gym.jpg', '#', '4-5 sets', 120, '2-3 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(7, 'back-stretches', 'Back Stretches', 'Stretching exercises to improve back flexibility and reduce tension', 'About Back Stretches', 'Back stretches help improve flexibility, reduce muscle tension, and prevent back pain. They are essential for maintaining good posture and spinal health.', 'beginner', 7, 'flexibility', 'close-up-young-beautiful-woman-jogging.jpg', '#', '2-3 sets', 30, 'Daily', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(8, 'leg-stretches', 'Leg Stretches', 'Stretching exercises to improve leg muscle flexibility', 'About Leg Stretches', 'Leg stretches improve flexibility in the hamstrings, quadriceps, and hip flexors. Regular stretching can help prevent injuries and improve range of motion.', 'beginner', 7, 'flexibility', 'indoors-mature-woman-stretching-her-legs.jpg', '#', '2-3 sets', 30, 'Daily', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(9, 'plank', 'Plank', 'Excellent exercise to strengthen abdominal and core muscles', 'About Plank', 'The plank is an isometric exercise that strengthens the entire core, including the abdominals, obliques, and lower back. It improves stability and posture.', 'intermediate', 7, 'core', 'people-sports-fitness-strength-endurance-concept-stylish-brunette-athletic-girl-sportswear-exercising-spacious-hall-by-window-doing-elbow-plank-green-yoga-mat-wooden-floor.jpg', '', '3-4 sets', 60, '3-4 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 18:02:29'),
(10, 'crunches', 'Crunches', 'Basic exercise to strengthen upper abdominal muscles', 'About Crunches', 'Crunches are a classic abdominal exercise that targets the rectus abdominis. They help build core strength and can be easily modified for different fitness levels.', 'beginner', 7, 'core', 'young-sporty-woman-doing-crisscross-exercise.jpg', '#', '3-4 sets', 45, '3-4 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(11, 'dumbbell-shoulder-press', 'Dumbbell Shoulder Press', 'Exercise to strengthen shoulder and arm muscles', 'About Dumbbell Shoulder Press', 'The dumbbell shoulder press targets the deltoids, triceps, and core muscles. It helps build upper body strength and shoulder stability.', 'intermediate', 12, 'upper-body', 'front-view-fit-man-with-tank-top-holding-up-weights.jpg', '#', '3-4 sets', 90, '2-3 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(12, 'pull-ups', 'Pull-ups', 'Advanced exercise to strengthen back and arm muscles', 'About Pull-ups', 'Pull-ups are a challenging upper body exercise that primarily targets the latissimus dorsi, biceps, and rear deltoids. They require significant upper body strength.', 'advanced', 12, 'upper-body', 'back-view-woman-performing-pull-ups.jpg', '#', '3-4 sets', 120, '2-3 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(13, 'lunges', 'Lunges', 'Excellent exercise to strengthen leg and glute muscles', 'About Lunges', 'Lunges are a unilateral exercise that targets the quadriceps, glutes, and hamstrings. They help improve balance, coordination, and lower body strength.', 'intermediate', 12, 'lower-body', 'slim-sporty-woman-working-out-making-lunges-indoors.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17'),
(14, 'glute-bridges', 'Glute Bridges', 'Effective exercise to strengthen glute and leg muscles', 'About Glute Bridges', 'Glute bridges primarily target the glutes and hamstrings while also engaging the core. They help improve hip stability and posterior chain strength.', 'beginner', 7, 'lower-body', 'athletic-middle-age-man-doing-stomach-workouts-home.jpg', '#', '3-4 sets', 45, '3-4 times per week', 'active', '2025-12-07 15:38:17', '2025-12-07 15:38:17');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_benefits`
--

CREATE TABLE `exercise_benefits` (
  `id` int(11) NOT NULL,
  `exercise_id` int(11) NOT NULL,
  `benefit_text` varchar(500) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_benefits`
--

INSERT INTO `exercise_benefits` (`id`, `exercise_id`, `benefit_text`, `sort_order`, `created_at`) VALUES
(1, 1, 'Improves cardiovascular fitness', 1, '2025-12-07 15:38:18'),
(2, 1, 'Burns calories effectively', 2, '2025-12-07 15:38:18'),
(3, 1, 'Can be done anywhere', 3, '2025-12-07 15:38:18'),
(4, 1, 'No equipment required', 4, '2025-12-07 15:38:18'),
(5, 2, 'Improves coordination and agility', 1, '2025-12-07 15:38:18'),
(6, 2, 'High calorie burn', 2, '2025-12-07 15:38:18'),
(7, 2, 'Portable and convenient', 3, '2025-12-07 15:38:18'),
(8, 2, 'Improves cardiovascular health', 4, '2025-12-07 15:38:18'),
(13, 4, 'Builds upper body strength', 1, '2025-12-07 15:38:18'),
(14, 4, 'Strengthens core muscles', 2, '2025-12-07 15:38:18'),
(15, 4, 'No equipment required', 3, '2025-12-07 15:38:18'),
(16, 4, 'Can be modified for all levels', 4, '2025-12-07 15:38:18'),
(17, 5, 'Builds lower body strength', 1, '2025-12-07 15:38:18'),
(18, 5, 'Improves functional movement', 2, '2025-12-07 15:38:18'),
(19, 5, 'Strengthens core', 3, '2025-12-07 15:38:18'),
(20, 5, 'No equipment needed', 4, '2025-12-07 15:38:18'),
(21, 6, 'Builds overall strength', 1, '2025-12-07 15:38:18'),
(22, 6, 'Targets multiple muscle groups', 2, '2025-12-07 15:38:18'),
(23, 6, 'Improves posture', 3, '2025-12-07 15:38:18'),
(24, 6, 'Functional movement pattern', 4, '2025-12-07 15:38:18'),
(25, 7, 'Improves flexibility', 1, '2025-12-07 15:38:18'),
(26, 7, 'Reduces back tension', 2, '2025-12-07 15:38:18'),
(27, 7, 'Prevents back pain', 3, '2025-12-07 15:38:18'),
(28, 7, 'Improves posture', 4, '2025-12-07 15:38:18'),
(29, 8, 'Improves leg flexibility', 1, '2025-12-07 15:38:18'),
(30, 8, 'Prevents muscle tightness', 2, '2025-12-07 15:38:18'),
(31, 8, 'Reduces injury risk', 3, '2025-12-07 15:38:18'),
(32, 8, 'Improves range of motion', 4, '2025-12-07 15:38:18'),
(37, 10, 'Targets abdominal muscles', 1, '2025-12-07 15:38:18'),
(38, 10, 'Easy to perform', 2, '2025-12-07 15:38:18'),
(39, 10, 'No equipment needed', 3, '2025-12-07 15:38:18'),
(40, 10, 'Can be done anywhere', 4, '2025-12-07 15:38:18'),
(41, 11, 'Builds shoulder strength', 1, '2025-12-07 15:38:18'),
(42, 11, 'Improves upper body power', 2, '2025-12-07 15:38:18'),
(43, 11, 'Strengthens core', 3, '2025-12-07 15:38:18'),
(44, 11, 'Functional movement', 4, '2025-12-07 15:38:18'),
(49, 13, 'Builds leg and glute strength', 1, '2025-12-07 15:38:18'),
(50, 13, 'Improves balance', 2, '2025-12-07 15:38:18'),
(51, 13, 'Unilateral training', 3, '2025-12-07 15:38:18'),
(52, 13, 'Functional movement', 4, '2025-12-07 15:38:18'),
(53, 14, 'Strengthens glutes', 1, '2025-12-07 15:38:18'),
(54, 14, 'Improves hip stability', 2, '2025-12-07 15:38:18'),
(55, 14, 'Reduces lower back pain', 3, '2025-12-07 15:38:18'),
(56, 14, 'No equipment required', 4, '2025-12-07 15:38:18'),
(57, 3, 'Full-body workout', 0, '2025-12-07 16:23:37'),
(58, 3, 'High-intensity calorie burn', 1, '2025-12-07 16:23:37'),
(59, 3, 'Improves strength and endurance', 2, '2025-12-07 16:23:37'),
(60, 3, 'No equipment needed', 3, '2025-12-07 16:23:37'),
(61, 12, 'Builds back and arm strength', 0, '2025-12-07 17:57:00'),
(62, 12, 'Improves grip strength', 1, '2025-12-07 17:57:00'),
(63, 12, 'Compound movement', 2, '2025-12-07 17:57:00'),
(64, 12, 'Bodyweight exercise', 3, '2025-12-07 17:57:00'),
(73, 9, 'Strengthens entire core', 0, '2025-12-07 18:02:29'),
(74, 9, 'Improves posture', 1, '2025-12-07 18:02:29'),
(75, 9, 'Reduces back pain', 2, '2025-12-07 18:02:29'),
(76, 9, 'No equipment required', 3, '2025-12-07 18:02:29');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_equipment`
--

CREATE TABLE `exercise_equipment` (
  `id` int(11) NOT NULL,
  `exercise_id` int(11) NOT NULL,
  `equipment_name` varchar(255) NOT NULL,
  `equipment_type` enum('required','optional') NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_equipment`
--

INSERT INTO `exercise_equipment` (`id`, `exercise_id`, `equipment_name`, `equipment_type`, `sort_order`, `created_at`) VALUES
(1, 1, 'None (Bodyweight)', 'required', 1, '2025-12-07 15:38:17'),
(2, 2, 'Jump Rope', 'required', 1, '2025-12-07 15:38:17'),
(4, 4, 'None (Bodyweight)', 'required', 1, '2025-12-07 15:38:17'),
(5, 5, 'None (Bodyweight)', 'required', 1, '2025-12-07 15:38:17'),
(6, 6, 'Barbell', 'required', 1, '2025-12-07 15:38:17'),
(7, 7, 'None (Bodyweight)', 'required', 1, '2025-12-07 15:38:17'),
(8, 8, 'None (Bodyweight)', 'required', 1, '2025-12-07 15:38:17'),
(10, 10, 'None (Bodyweight)', 'required', 1, '2025-12-07 15:38:17'),
(11, 11, 'Dumbbells', 'required', 1, '2025-12-07 15:38:17'),
(13, 13, 'None (Bodyweight)', 'required', 1, '2025-12-07 15:38:17'),
(14, 14, 'None (Bodyweight)', 'required', 1, '2025-12-07 15:38:17'),
(15, 3, 'None (Bodyweight)', 'required', 0, '2025-12-07 16:23:37'),
(16, 12, 'Pull-up Bar', 'required', 0, '2025-12-07 17:57:00'),
(19, 9, 'None (Bodyweight)', 'required', 0, '2025-12-07 18:02:29');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_muscles`
--

CREATE TABLE `exercise_muscles` (
  `id` int(11) NOT NULL,
  `exercise_id` int(11) NOT NULL,
  `muscle_name` varchar(100) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_muscles`
--

INSERT INTO `exercise_muscles` (`id`, `exercise_id`, `muscle_name`, `sort_order`, `created_at`) VALUES
(1, 1, 'Legs', 1, '2025-12-07 15:38:17'),
(2, 1, 'Heart', 2, '2025-12-07 15:38:17'),
(3, 1, 'Lungs', 3, '2025-12-07 15:38:17'),
(4, 2, 'Legs', 1, '2025-12-07 15:38:17'),
(5, 2, 'Shoulders', 2, '2025-12-07 15:38:17'),
(6, 2, 'Heart', 3, '2025-12-07 15:38:17'),
(10, 4, 'Chest', 1, '2025-12-07 15:38:17'),
(11, 4, 'Shoulders', 2, '2025-12-07 15:38:17'),
(12, 4, 'Arms', 3, '2025-12-07 15:38:17'),
(13, 5, 'Legs', 1, '2025-12-07 15:38:17'),
(14, 5, 'Glutes', 2, '2025-12-07 15:38:17'),
(15, 5, 'Core', 3, '2025-12-07 15:38:17'),
(16, 6, 'Back', 1, '2025-12-07 15:38:17'),
(17, 6, 'Legs', 2, '2025-12-07 15:38:17'),
(18, 6, 'Glutes', 3, '2025-12-07 15:38:17'),
(19, 6, 'Core', 4, '2025-12-07 15:38:17'),
(20, 7, 'Back', 1, '2025-12-07 15:38:17'),
(21, 7, 'Shoulders', 2, '2025-12-07 15:38:17'),
(22, 7, 'Spine', 3, '2025-12-07 15:38:17'),
(23, 8, 'Legs', 1, '2025-12-07 15:38:17'),
(24, 8, 'Hamstrings', 2, '2025-12-07 15:38:17'),
(25, 8, 'Hips', 3, '2025-12-07 15:38:17'),
(29, 10, 'Abs', 1, '2025-12-07 15:38:17'),
(30, 10, 'Core', 2, '2025-12-07 15:38:17'),
(31, 11, 'Shoulders', 1, '2025-12-07 15:38:17'),
(32, 11, 'Arms', 2, '2025-12-07 15:38:17'),
(33, 11, 'Core', 3, '2025-12-07 15:38:17'),
(37, 13, 'Legs', 1, '2025-12-07 15:38:17'),
(38, 13, 'Glutes', 2, '2025-12-07 15:38:17'),
(39, 13, 'Core', 3, '2025-12-07 15:38:17'),
(40, 14, 'Glutes', 1, '2025-12-07 15:38:17'),
(41, 14, 'Legs', 2, '2025-12-07 15:38:17'),
(42, 14, 'Core', 3, '2025-12-07 15:38:17'),
(43, 3, 'Full Body', 0, '2025-12-07 16:23:37'),
(44, 3, 'Heart', 1, '2025-12-07 16:23:37'),
(45, 3, 'Lungs', 2, '2025-12-07 16:23:37'),
(46, 12, 'Back', 0, '2025-12-07 17:57:00'),
(47, 12, 'Arms', 1, '2025-12-07 17:57:00'),
(48, 12, 'Shoulders', 2, '2025-12-07 17:57:00'),
(55, 9, 'Abs', 0, '2025-12-07 18:02:29'),
(56, 9, 'Core', 1, '2025-12-07 18:02:29'),
(57, 9, 'Shoulders', 2, '2025-12-07 18:02:29');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_steps`
--

CREATE TABLE `exercise_steps` (
  `id` int(11) NOT NULL,
  `exercise_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `duration_seconds` int(11) DEFAULT 30,
  `repetitions` int(11) DEFAULT 10,
  `image_name` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_steps`
--

INSERT INTO `exercise_steps` (`id`, `exercise_id`, `title`, `description`, `duration_seconds`, `repetitions`, `image_name`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Starting Position', 'Stand straight with feet shoulder-width apart', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(2, 1, 'Begin Movement', 'Start running in place by lifting your knees high', 10, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(3, 1, 'Arm Movement', 'Move your arms naturally as in regular running', 10, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(4, 1, 'Maintain Rhythm', 'Maintain a steady and comfortable rhythm', 600, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(5, 1, 'Breathing', 'Breathe deeply and regularly throughout', 600, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(6, 2, 'Grip Position', 'Hold the rope by the handles with hands shoulder-width apart', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(7, 2, 'Starting Stance', 'Stand straight with feet close together', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(8, 2, 'Begin Jumping', 'Start jumping by lifting the rope over your head', 10, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(9, 2, 'Landing Technique', 'Land on the balls of your feet while keeping knees flexible', 30, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(10, 2, 'Maintain Rhythm', 'Maintain a steady and comfortable rhythm', 300, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(17, 4, 'Plank Position', 'Start in plank position with hands shoulder-width apart', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(18, 4, 'Body Alignment', 'Keep body in a straight line from head to feet', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(19, 4, 'Lower Body', 'Lower slowly until chest nearly touches the ground', 3, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(20, 4, 'Push Up', 'Push body up to starting position', 2, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(21, 4, 'Breathing', 'Maintain regular breathing throughout', 10, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(22, 5, 'Starting Position', 'Stand with feet shoulder-width apart', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(23, 5, 'Arm Position', 'Extend arms forward for balance', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(24, 5, 'Lower Body', 'Lower slowly as if sitting in a chair', 3, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(25, 5, 'Knee Position', 'Ensure knees don\'t go beyond toes', 3, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(26, 5, 'Return Up', 'Raise body up to starting position', 2, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(27, 6, 'Stance', 'Stand with feet hip-width apart', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(28, 6, 'Grip', 'Grip the bar with double overhand grip, hands outside legs', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(29, 6, 'Lower Bar', 'Lower the bar slowly along the legs', 3, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(30, 6, 'Posture', 'Keep back straight and chest up', 3, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(31, 6, 'Lift', 'Lift the bar using leg and back muscles', 2, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(32, 7, 'Sitting Position', 'Sit on the floor with legs extended forward', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(33, 7, 'Arm Extension', 'Extend arms upward and clasp hands together', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(34, 7, 'Forward Bend', 'Bend forward slowly trying to touch your toes', 10, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(35, 7, 'Hold Position', 'Hold the position for 30 seconds', 30, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(36, 7, 'Relax', 'Breathe deeply and relax', 5, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(37, 8, 'Sitting Position', 'Sit on the floor with right leg extended forward', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(38, 8, 'Leg Position', 'Bend left leg and place left foot on right thigh', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(39, 8, 'Forward Bend', 'Bend forward slowly toward the extended leg', 10, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(40, 8, 'Hold Position', 'Hold the position for 30 seconds', 30, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(41, 8, 'Switch Legs', 'Repeat with the other leg', 30, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(47, 10, 'Starting Position', 'Lie on your back with knees bent', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(48, 10, 'Hand Position', 'Place hands behind head or on chest', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(49, 10, 'Lift Upper Body', 'Lift upper body toward knees', 2, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(50, 10, 'Muscle Focus', 'Make sure to use abdominal muscles, not neck', 2, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(51, 10, 'Lower Slowly', 'Lower slowly to starting position', 2, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(52, 11, 'Stance', 'Stand with feet shoulder-width apart', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(53, 11, 'Hold Weights', 'Hold dumbbells in each hand', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(54, 11, 'Raise to Shoulders', 'Raise weights to shoulder level', 3, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(55, 11, 'Press Overhead', 'Press weights overhead', 2, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(56, 11, 'Lower Slowly', 'Lower weights slowly to starting position', 3, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(62, 13, 'Starting Position', 'Stand with feet hip-width apart', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(63, 13, 'Step Forward', 'Step forward with right foot', 2, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(64, 13, 'Lower Body', 'Lower slowly until right knee is at 90 degrees', 3, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(65, 13, 'Return Position', 'Push with right foot to return to starting position', 2, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(66, 13, 'Switch Legs', 'Repeat with left foot', 2, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(67, 14, 'Starting Position', 'Lie on your back with knees bent', 5, 1, NULL, 1, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(68, 14, 'Foot Position', 'Place feet on the ground hip-width apart', 5, 1, NULL, 2, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(69, 14, 'Lift Hips', 'Lift hips off the ground until body forms a straight line', 3, 1, NULL, 3, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(70, 14, 'Squeeze Glutes', 'Squeeze glute muscles at the top of the movement', 2, 1, NULL, 4, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(71, 14, 'Lower Slowly', 'Lower slowly to starting position', 3, 1, NULL, 5, '2025-12-07 15:38:18', '2025-12-07 15:38:18'),
(72, 3, 'Starting Position', 'Start in a standing position', 5, 1, 'uploads/images/6935aa09bff14_1765124617.webp', 0, '2025-12-07 16:23:37', '2025-12-07 16:23:37'),
(73, 3, 'Squat Down', 'Lower into a squat position and place hands on the ground', 3, 1, '', 1, '2025-12-07 16:23:37', '2025-12-07 16:23:37'),
(74, 3, 'Jump to Plank', 'Jump feet back into a plank position', 2, 1, '', 2, '2025-12-07 16:23:37', '2025-12-07 16:23:37'),
(75, 3, 'Push-up', 'Perform one push-up', 3, 1, '', 3, '2025-12-07 16:23:37', '2025-12-07 16:23:37'),
(76, 3, 'Jump Forward', 'Jump feet forward to squat position', 2, 1, '', 4, '2025-12-07 16:23:37', '2025-12-07 16:23:37'),
(77, 3, 'Jump Up', 'Jump up high with arms raised overhead', 2, 1, '', 5, '2025-12-07 16:23:37', '2025-12-07 16:23:37'),
(78, 12, 'Grip Position', 'Grip pull-up bar with hands wider than shoulder-width', 5, 1, '', 0, '2025-12-07 17:57:00', '2025-12-07 17:57:00'),
(79, 12, 'Hanging Position', 'Hang from bar with arms fully extended', 5, 1, '', 1, '2025-12-07 17:57:00', '2025-12-07 17:57:00'),
(80, 12, 'Pull Up', 'Pull body up until chin touches the bar', 3, 1, '', 2, '2025-12-07 17:57:00', '2025-12-07 17:57:00'),
(81, 12, 'Lower Slowly', 'Lower slowly to starting position', 3, 1, '', 3, '2025-12-07 17:57:00', '2025-12-07 17:57:00'),
(82, 12, 'Body Position', 'Keep body straight throughout the exercise', 5, 1, '', 4, '2025-12-07 17:57:00', '2025-12-07 17:57:00'),
(91, 9, 'Forearm Position', 'Start in plank position with forearms on the ground', 5, 1, '', 0, '2025-12-07 18:02:29', '2025-12-07 18:02:29'),
(92, 9, 'Body Alignment', 'Keep body in a straight line from head to feet', 5, 1, '', 1, '2025-12-07 18:02:29', '2025-12-07 18:02:29'),
(93, 9, 'Engage Core', 'Engage abdominal and core muscles', 5, 1, 'uploads/images/6935c08216594_1765130370.png', 2, '2025-12-07 18:02:29', '2025-12-07 18:02:29'),
(94, 9, 'Hold Position', 'Hold this position for as long as possible', 60, 1, '', 3, '2025-12-07 18:02:29', '2025-12-07 18:02:29');

-- --------------------------------------------------------

--
-- Table structure for table `exercise_tips`
--

CREATE TABLE `exercise_tips` (
  `id` int(11) NOT NULL,
  `exercise_id` int(11) NOT NULL,
  `tip_text` varchar(500) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercise_tips`
--

INSERT INTO `exercise_tips` (`id`, `exercise_id`, `tip_text`, `sort_order`, `created_at`) VALUES
(1, 1, 'Start slowly and gradually increase intensity', 1, '2025-12-07 15:38:18'),
(2, 1, 'Maintain good posture throughout', 2, '2025-12-07 15:38:18'),
(3, 1, 'Land softly on the balls of your feet', 3, '2025-12-07 15:38:18'),
(4, 1, 'Keep your core engaged', 4, '2025-12-07 15:38:18'),
(5, 2, 'Start with shorter sessions and build up', 1, '2025-12-07 15:38:18'),
(6, 2, 'Keep your elbows close to your body', 2, '2025-12-07 15:38:18'),
(7, 2, 'Jump just high enough to clear the rope', 3, '2025-12-07 15:38:18'),
(8, 2, 'Use a rope that reaches your armpits when stepped on', 4, '2025-12-07 15:38:18'),
(13, 4, 'Keep your body in a straight line', 1, '2025-12-07 15:38:18'),
(14, 4, 'Don\'t let your hips sag or pike up', 2, '2025-12-07 15:38:18'),
(15, 4, 'Lower yourself with control', 3, '2025-12-07 15:38:18'),
(16, 4, 'Modify on knees if needed', 4, '2025-12-07 15:38:18'),
(17, 5, 'Keep your chest up and back straight', 1, '2025-12-07 15:38:18'),
(18, 5, 'Don\'t let your knees cave inward', 2, '2025-12-07 15:38:18'),
(19, 5, 'Go as low as you can with good form', 3, '2025-12-07 15:38:18'),
(20, 5, 'Push through your heels', 4, '2025-12-07 15:38:18'),
(21, 6, 'Keep the bar close to your body', 1, '2025-12-07 15:38:18'),
(22, 6, 'Maintain a neutral spine', 2, '2025-12-07 15:38:18'),
(23, 6, 'Start with lighter weights to perfect form', 3, '2025-12-07 15:38:18'),
(24, 6, 'Engage your core throughout', 4, '2025-12-07 15:38:18'),
(25, 7, 'Stretch to the point of mild tension, not pain', 1, '2025-12-07 15:38:18'),
(26, 7, 'Breathe deeply and relax into the stretch', 2, '2025-12-07 15:38:18'),
(27, 7, 'Hold each stretch for 30 seconds', 3, '2025-12-07 15:38:18'),
(28, 7, 'Stretch regularly for best results', 4, '2025-12-07 15:38:18'),
(29, 8, 'Stretch both legs equally', 1, '2025-12-07 15:38:18'),
(30, 8, 'Don\'t bounce during stretches', 2, '2025-12-07 15:38:18'),
(31, 8, 'Focus on breathing deeply', 3, '2025-12-07 15:38:18'),
(32, 8, 'Stretch after warming up', 4, '2025-12-07 15:38:18'),
(37, 10, 'Don\'t pull on your neck', 1, '2025-12-07 15:38:18'),
(38, 10, 'Focus on lifting your shoulders, not your head', 2, '2025-12-07 15:38:18'),
(39, 10, 'Keep your lower back pressed to the floor', 3, '2025-12-07 15:38:18'),
(40, 10, 'Control the movement both up and down', 4, '2025-12-07 15:38:18'),
(41, 11, 'Keep your core engaged', 1, '2025-12-07 15:38:18'),
(42, 11, 'Don\'t arch your back excessively', 2, '2025-12-07 15:38:18'),
(43, 11, 'Control the weight on the way down', 3, '2025-12-07 15:38:18'),
(44, 11, 'Start with lighter weights', 4, '2025-12-07 15:38:18'),
(49, 13, 'Keep your front knee over your ankle', 1, '2025-12-07 15:38:18'),
(50, 13, 'Don\'t let your back knee touch the ground', 2, '2025-12-07 15:38:18'),
(51, 13, 'Keep your torso upright', 3, '2025-12-07 15:38:18'),
(52, 13, 'Step back to starting position with control', 4, '2025-12-07 15:38:18'),
(53, 14, 'Squeeze your glutes at the top', 1, '2025-12-07 15:38:18'),
(54, 14, 'Don\'t overextend your lower back', 2, '2025-12-07 15:38:18'),
(55, 14, 'Keep your feet flat on the ground', 3, '2025-12-07 15:38:18'),
(56, 14, 'Control the movement both up and down', 4, '2025-12-07 15:38:18'),
(57, 3, 'Focus on form over speed', 0, '2025-12-07 16:23:37'),
(58, 3, 'Keep your core engaged throughout', 1, '2025-12-07 16:23:37'),
(59, 3, 'Modify by stepping instead of jumping if needed', 2, '2025-12-07 16:23:37'),
(60, 3, 'Rest between sets to maintain quality', 3, '2025-12-07 16:23:37'),
(61, 12, 'Start with assisted pull-ups if needed', 0, '2025-12-07 17:57:00'),
(62, 12, 'Keep your body straight', 1, '2025-12-07 17:57:00'),
(63, 12, 'Focus on pulling with your back muscles', 2, '2025-12-07 17:57:00'),
(64, 12, 'Lower yourself with control', 3, '2025-12-07 17:57:00'),
(73, 9, 'Keep your body in a straight line', 0, '2025-12-07 18:02:29'),
(74, 9, 'Don\'t hold your breath', 1, '2025-12-07 18:02:29'),
(75, 9, 'Start with shorter holds and build up', 2, '2025-12-07 18:02:29'),
(76, 9, 'Engage your core throughout', 3, '2025-12-07 18:02:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `phone` varchar(255) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `avatar` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `phone`, `google_id`, `avatar`, `created_at`, `updated_at`) VALUES
(3, 'Griffith Christian', 'kydivo@mailinator.com', '$2y$10$5x1kssAfyYYbcN2u3vGgju0gkfrjaIGE2pcFuE.aNYxksrdkSAnfG', 'user', 'active', NULL, NULL, NULL, '2025-12-07 15:49:32', '2025-12-07 15:49:32'),
(4, 'Admin User', 'admin@fitlife.com', '$2y$10$rWlzFTJ1e4GvEXq79UICX.jIOpJyu7hykM0C7J7BelKFgQ1M6Zpy6', 'admin', 'active', NULL, NULL, NULL, '2025-12-07 16:03:47', '2025-12-07 16:03:47');

-- --------------------------------------------------------

--
-- Table structure for table `user_data`
--

CREATE TABLE `user_data` (
  `id` int(11) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `goal` varchar(100) DEFAULT NULL,
  `height` int(11) DEFAULT NULL,
  `weight` int(11) DEFAULT NULL,
  `activity_level` varchar(100) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_data`
--

INSERT INTO `user_data` (`id`, `age`, `gender`, `goal`, `height`, `weight`, `activity_level`, `user_id`, `created_at`, `updated_at`) VALUES
(3, 96, 'Female', 'Weight loss', 241, 267, 'Very active', 3, '2025-12-07 15:49:32', '2025-12-07 17:54:33'),
(4, 32, 'Male', 'Weight loss', 182, 75, 'Lightly active', 4, '2025-12-07 16:03:47', '2025-12-07 18:09:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `diet_features`
--
ALTER TABLE `diet_features`
  ADD PRIMARY KEY (`id`),
  ADD KEY `diet_plan_id` (`diet_plan_id`);

--
-- Indexes for table `diet_foods`
--
ALTER TABLE `diet_foods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `diet_plan_id` (`diet_plan_id`);

--
-- Indexes for table `diet_meal_plans`
--
ALTER TABLE `diet_meal_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_diet_day` (`diet_plan_id`,`day_of_week`);

--
-- Indexes for table `diet_plans`
--
ALTER TABLE `diet_plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `diet_type` (`diet_type`);

--
-- Indexes for table `diet_recipes`
--
ALTER TABLE `diet_recipes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `diet_plan_id` (`diet_plan_id`);

--
-- Indexes for table `diet_tips`
--
ALTER TABLE `diet_tips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `diet_plan_id` (`diet_plan_id`);

--
-- Indexes for table `exercises`
--
ALTER TABLE `exercises`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `exercise_type` (`exercise_type`);

--
-- Indexes for table `exercise_benefits`
--
ALTER TABLE `exercise_benefits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exercise_id` (`exercise_id`);

--
-- Indexes for table `exercise_equipment`
--
ALTER TABLE `exercise_equipment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exercise_id` (`exercise_id`);

--
-- Indexes for table `exercise_muscles`
--
ALTER TABLE `exercise_muscles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exercise_id` (`exercise_id`);

--
-- Indexes for table `exercise_steps`
--
ALTER TABLE `exercise_steps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exercise_id` (`exercise_id`);

--
-- Indexes for table `exercise_tips`
--
ALTER TABLE `exercise_tips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exercise_id` (`exercise_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `google_id` (`google_id`);

--
-- Indexes for table `user_data`
--
ALTER TABLE `user_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `diet_features`
--
ALTER TABLE `diet_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `diet_foods`
--
ALTER TABLE `diet_foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `diet_meal_plans`
--
ALTER TABLE `diet_meal_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `diet_plans`
--
ALTER TABLE `diet_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `diet_recipes`
--
ALTER TABLE `diet_recipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `diet_tips`
--
ALTER TABLE `diet_tips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `exercises`
--
ALTER TABLE `exercises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `exercise_benefits`
--
ALTER TABLE `exercise_benefits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `exercise_equipment`
--
ALTER TABLE `exercise_equipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `exercise_muscles`
--
ALTER TABLE `exercise_muscles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `exercise_steps`
--
ALTER TABLE `exercise_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `exercise_tips`
--
ALTER TABLE `exercise_tips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_data`
--
ALTER TABLE `user_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `diet_features`
--
ALTER TABLE `diet_features`
  ADD CONSTRAINT `diet_features_ibfk_1` FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `diet_foods`
--
ALTER TABLE `diet_foods`
  ADD CONSTRAINT `diet_foods_ibfk_1` FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `diet_meal_plans`
--
ALTER TABLE `diet_meal_plans`
  ADD CONSTRAINT `diet_meal_plans_ibfk_1` FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `diet_recipes`
--
ALTER TABLE `diet_recipes`
  ADD CONSTRAINT `diet_recipes_ibfk_1` FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `diet_tips`
--
ALTER TABLE `diet_tips`
  ADD CONSTRAINT `diet_tips_ibfk_1` FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `exercise_benefits`
--
ALTER TABLE `exercise_benefits`
  ADD CONSTRAINT `exercise_benefits_ibfk_1` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `exercise_equipment`
--
ALTER TABLE `exercise_equipment`
  ADD CONSTRAINT `exercise_equipment_ibfk_1` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `exercise_muscles`
--
ALTER TABLE `exercise_muscles`
  ADD CONSTRAINT `exercise_muscles_ibfk_1` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `exercise_steps`
--
ALTER TABLE `exercise_steps`
  ADD CONSTRAINT `exercise_steps_ibfk_1` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `exercise_tips`
--
ALTER TABLE `exercise_tips`
  ADD CONSTRAINT `exercise_tips_ibfk_1` FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_data`
--
ALTER TABLE `user_data`
  ADD CONSTRAINT `user_data_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
