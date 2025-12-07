-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2025 at 11:45 AM
-- Server version: 8.0.41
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
CREATE DATABASE IF NOT EXISTS `native` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `native`;

-- --------------------------------------------------------

-- Drop existing tables in correct order (respecting foreign key constraints)
DROP TABLE IF EXISTS `diet_meal_plans`;
DROP TABLE IF EXISTS `diet_recipes`;
DROP TABLE IF EXISTS `diet_foods`;
DROP TABLE IF EXISTS `diet_features`;
DROP TABLE IF EXISTS `diet_tips`;
DROP TABLE IF EXISTS `diet_plans`;

DROP TABLE IF EXISTS `exercise_steps`;
DROP TABLE IF EXISTS `exercise_equipment`;
DROP TABLE IF EXISTS `exercise_benefits`;
DROP TABLE IF EXISTS `exercise_tips`;
DROP TABLE IF EXISTS `exercise_muscles`;
DROP TABLE IF EXISTS `exercises`;

DROP TABLE IF EXISTS `user_data`;
DROP TABLE IF EXISTS `users`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` text,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `phone` varchar(255) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL UNIQUE,
  `avatar` text DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_data`
--
CREATE TABLE IF NOT EXISTS `user_data` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `age` int DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `goal` varchar(100) DEFAULT NULL,
  `height` int DEFAULT NULL,
  `weight` int DEFAULT NULL,
  `activity_level` varchar(100) DEFAULT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diet_plans`
--
CREATE TABLE IF NOT EXISTS `diet_plans` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `diet_type` varchar(100) NOT NULL UNIQUE,
  `hero_title` varchar(255) NOT NULL,
  `hero_subtitle` text,
  `overview_title` varchar(255) NOT NULL,
  `overview_text` text,
  `status` enum('active', 'inactive', 'draft') DEFAULT 'draft',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diet_features`
--
CREATE TABLE IF NOT EXISTS `diet_features` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `diet_plan_id` int NOT NULL,
  `feature_text` varchar(500) NOT NULL,
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diet_foods`
--
CREATE TABLE IF NOT EXISTS `diet_foods` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `diet_plan_id` int NOT NULL,
  `food_name` varchar(255) NOT NULL,
  `food_type` enum('allowed', 'avoid') NOT NULL,
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diet_meal_plans`
--
CREATE TABLE IF NOT EXISTS `diet_meal_plans` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `diet_plan_id` int NOT NULL,
  `day_of_week` enum('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday') NOT NULL,
  `breakfast` text,
  `lunch` text,
  `dinner` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  UNIQUE KEY `unique_diet_day` (`diet_plan_id`, `day_of_week`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diet_recipes`
--
CREATE TABLE IF NOT EXISTS `diet_recipes` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `diet_plan_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `time_minutes` int DEFAULT 15,
  `servings` int DEFAULT 2,
  `image_name` varchar(255),
  `ingredients` text,
  `instructions` text,
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diet_tips`
--
CREATE TABLE IF NOT EXISTS `diet_tips` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `diet_plan_id` int NOT NULL,
  `tip_text` varchar(500) NOT NULL,
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`diet_plan_id`) REFERENCES `diet_plans` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exercises`
--
CREATE TABLE IF NOT EXISTS `exercises` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `exercise_type` varchar(100) NOT NULL UNIQUE,
  `hero_title` varchar(255) NOT NULL,
  `hero_subtitle` text,
  `overview_title` varchar(255) NOT NULL,
  `overview_text` text,
  `difficulty` enum('beginner', 'intermediate', 'advanced') DEFAULT 'beginner',
  `duration_minutes` int DEFAULT 30,
  `category` enum('cardio', 'strength', 'flexibility', 'core', 'upper-body', 'lower-body') DEFAULT 'cardio',
  `image_name` varchar(255),
  `video_url` varchar(500),
  `sets` varchar(50) DEFAULT '3-4 sets',
  `rest_time_seconds` int DEFAULT 45,
  `frequency_per_week` varchar(100) DEFAULT '2-3 times per week',
  `status` enum('active', 'inactive', 'draft') DEFAULT 'draft',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exercise_benefits`
--
CREATE TABLE IF NOT EXISTS `exercise_benefits` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `exercise_id` int NOT NULL,
  `benefit_text` varchar(500) NOT NULL,
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exercise_muscles`
--
CREATE TABLE IF NOT EXISTS `exercise_muscles` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `exercise_id` int NOT NULL,
  `muscle_name` varchar(100) NOT NULL,
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exercise_steps`
--
CREATE TABLE IF NOT EXISTS `exercise_steps` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `exercise_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `duration_seconds` int DEFAULT 30,
  `repetitions` int DEFAULT 10,
  `image_name` varchar(255),
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exercise_equipment`
--
CREATE TABLE IF NOT EXISTS `exercise_equipment` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `exercise_id` int NOT NULL,
  `equipment_name` varchar(255) NOT NULL,
  `equipment_type` enum('required', 'optional') NOT NULL,
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exercise_tips`
--
CREATE TABLE IF NOT EXISTS `exercise_tips` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `exercise_id` int NOT NULL,
  `tip_text` varchar(500) NOT NULL,
  `sort_order` int DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`exercise_id`) REFERENCES `exercises` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Insert sample data for testing

-- Sample Diet Plans
INSERT INTO `diet_plans` (`diet_type`, `hero_title`, `hero_subtitle`, `overview_title`, `overview_text`) VALUES
('keto', 'Keto Diet', 'Low-carb, high-fat diet for weight loss and health', 'About the Keto Diet', 'The ketogenic diet is a high-fat, adequate-protein, low-carbohydrate diet that forces the body to burn fats rather than carbohydrates.'),
('vegan', 'Vegan Diet', 'Plant-based nutrition for health and sustainability', 'About the Vegan Diet', 'A vegan diet excludes all animal products and focuses on plant-based foods for optimal health and environmental sustainability.'),
('mediterranean', 'Mediterranean Diet', 'Heart-healthy eating inspired by Mediterranean cultures', 'About the Mediterranean Diet', 'The Mediterranean diet emphasizes fruits, vegetables, whole grains, legumes, nuts, and olive oil with moderate amounts of fish and poultry.'),
('low-carb', 'Low-Carb Diet', 'Reduced carbohydrate intake for weight management', 'About the Low-Carb Diet', 'A low-carb diet limits carbohydrates, typically found in sugary foods, pasta, and bread, focusing instead on protein and healthy fats.');

-- Sample Diet Features
INSERT INTO `diet_features` (`diet_plan_id`, `feature_text`, `sort_order`) VALUES
(1, 'Rapid weight loss', 1),
(1, 'Improved mental clarity', 2),
(1, 'Reduced inflammation', 3),
(2, 'Lower cholesterol levels', 1),
(2, 'Reduced risk of heart disease', 2),
(2, 'Environmental sustainability', 3);

-- Sample Diet Foods
INSERT INTO `diet_foods` (`diet_plan_id`, `food_name`, `food_type`, `sort_order`) VALUES
(1, 'Avocados', 'allowed', 1),
(1, 'Nuts and seeds', 'allowed', 2),
(1, 'Leafy greens', 'allowed', 3),
(1, 'Bread', 'avoid', 1),
(1, 'Pasta', 'avoid', 2),
(1, 'Sugar', 'avoid', 3);

-- Sample Diet Meal Plans
INSERT INTO `diet_meal_plans` (`diet_plan_id`, `day_of_week`, `breakfast`, `lunch`, `dinner`) VALUES
(1, 'monday', 'Avocado and eggs', 'Grilled chicken salad', 'Salmon with vegetables'),
(1, 'tuesday', 'Keto smoothie', 'Turkey lettuce wraps', 'Beef stir-fry'),
(1, 'wednesday', 'Bacon and eggs', 'Tuna salad', 'Pork chops with broccoli');

-- Sample Diet Recipes
INSERT INTO `diet_recipes` (`diet_plan_id`, `title`, `time_minutes`, `servings`, `ingredients`) VALUES
(1, 'Keto Avocado Smoothie', 5, 1, '1 avocado\n1 cup almond milk\n1 tbsp coconut oil\nStevia to taste'),
(1, 'Grilled Chicken Salad', 15, 2, '2 chicken breasts\nMixed greens\nOlive oil\nLemon juice\nSalt and pepper');

-- Sample Diet Tips
INSERT INTO `diet_tips` (`diet_plan_id`, `tip_text`, `sort_order`) VALUES
(1, 'Stay hydrated and drink plenty of water', 1),
(1, 'Track your macros to ensure proper ratios', 2),
(1, 'Plan meals in advance to avoid temptations', 3);

-- Sample Exercises
-- Migration script to insert exercises from JavaScript data into database
-- This script migrates the exercises from exercises-sample.js into the database

-- Clear existing exercise data (optional - uncomment if you want to start fresh)
-- DELETE FROM exercise_tips;
-- DELETE FROM exercise_equipment;
-- DELETE FROM exercise_steps;
-- DELETE FROM exercise_muscles;
-- DELETE FROM exercise_benefits;
-- DELETE FROM exercises;

-- Insert main exercises data
INSERT INTO `exercises` (`exercise_type`, `hero_title`, `hero_subtitle`, `overview_title`, `overview_text`, `difficulty`, `duration_minutes`, `category`, `image_name`, `video_url`, `sets`, `rest_time_seconds`, `frequency_per_week`, `status`) VALUES
-- Cardio Exercises
('running-in-place', 'Running in Place', 'Excellent exercise for improving cardiovascular fitness and burning calories', 'About Running in Place', 'Running in place is a simple yet effective cardio exercise that can be done anywhere without equipment. It helps improve cardiovascular fitness, burn calories, and boost endurance.', 'beginner', 12, 'cardio', 'young-man-practicing-interval-workout-stairs.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active'),

('jump-rope', 'Jump Rope', 'High-intensity exercise to improve coordination and cardiovascular fitness', 'About Jump Rope', 'Jump rope is a high-intensity cardiovascular exercise that improves coordination, agility, and cardiovascular fitness. It can be done with minimal equipment and provides excellent calorie burn.', 'intermediate', 7, 'cardio', 'young-female-exercising-with-jumping-rope.jpg', '#', '4-5 sets', 45, '3-4 times per week', 'active'),

('burpees', 'Burpees', 'Comprehensive high-intensity exercise combining strength and cardio', 'About Burpees', 'Burpees are a full-body, high-intensity exercise that combines strength and cardio training. They target multiple muscle groups while providing excellent cardiovascular benefits.', 'advanced', 7, 'cardio', 'full-shot-fit-people-doing-exercises-together.jpg', '#', '3-4 sets', 90, '2-3 times per week', 'active'),

-- Strength Exercises
('push-ups', 'Push-ups', 'Basic exercise to strengthen upper body muscles', 'About Push-ups', 'Push-ups are a fundamental bodyweight exercise that targets the chest, shoulders, and triceps while engaging the core. They can be modified for different fitness levels.', 'beginner', 7, 'strength', 'portrait-fit-male-training-outdoors.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active'),

('squats', 'Squats', 'Basic exercise to strengthen lower body muscles', 'About Squats', 'Squats are a compound exercise that primarily targets the quadriceps, glutes, and hamstrings. They are essential for building lower body strength and functional movement.', 'beginner', 7, 'strength', 'full-shot-man-doing-squats-with-dumbbell.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active'),

('deadlift', 'Deadlift', 'Advanced compound exercise to strengthen back and leg muscles', 'About Deadlift', 'The deadlift is a compound exercise that targets the posterior chain including the back, glutes, and hamstrings. It is considered one of the most effective exercises for overall strength.', 'advanced', 12, 'strength', 'muscular-build-man-making-effort-while-weightlifting-cross-training-gym.jpg', '#', '4-5 sets', 120, '2-3 times per week', 'active'),

-- Flexibility Exercises
('back-stretches', 'Back Stretches', 'Stretching exercises to improve back flexibility and reduce tension', 'About Back Stretches', 'Back stretches help improve flexibility, reduce muscle tension, and prevent back pain. They are essential for maintaining good posture and spinal health.', 'beginner', 7, 'flexibility', 'close-up-young-beautiful-woman-jogging.jpg', '#', '2-3 sets', 30, 'Daily', 'active'),

('leg-stretches', 'Leg Stretches', 'Stretching exercises to improve leg muscle flexibility', 'About Leg Stretches', 'Leg stretches improve flexibility in the hamstrings, quadriceps, and hip flexors. Regular stretching can help prevent injuries and improve range of motion.', 'beginner', 7, 'flexibility', 'indoors-mature-woman-stretching-her-legs.jpg', '#', '2-3 sets', 30, 'Daily', 'active'),

-- Core Exercises
('plank', 'Plank', 'Excellent exercise to strengthen abdominal and core muscles', 'About Plank', 'The plank is an isometric exercise that strengthens the entire core, including the abdominals, obliques, and lower back. It improves stability and posture.', 'intermediate', 7, 'core', 'people-sports-fitness-strength-endurance-concept-stylish-brunette-athletic-girl-sportswear-exercising-spacious-hall-by-window-doing-elbow-plank-green-yoga-mat-wooden-floor.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active'),

('crunches', 'Crunches', 'Basic exercise to strengthen upper abdominal muscles', 'About Crunches', 'Crunches are a classic abdominal exercise that targets the rectus abdominis. They help build core strength and can be easily modified for different fitness levels.', 'beginner', 7, 'core', 'young-sporty-woman-doing-crisscross-exercise.jpg', '#', '3-4 sets', 45, '3-4 times per week', 'active'),

-- Upper Body Exercises
('dumbbell-shoulder-press', 'Dumbbell Shoulder Press', 'Exercise to strengthen shoulder and arm muscles', 'About Dumbbell Shoulder Press', 'The dumbbell shoulder press targets the deltoids, triceps, and core muscles. It helps build upper body strength and shoulder stability.', 'intermediate', 12, 'upper-body', 'front-view-fit-man-with-tank-top-holding-up-weights.jpg', '#', '3-4 sets', 90, '2-3 times per week', 'active'),

('pull-ups', 'Pull-ups', 'Advanced exercise to strengthen back and arm muscles', 'About Pull-ups', 'Pull-ups are a challenging upper body exercise that primarily targets the latissimus dorsi, biceps, and rear deltoids. They require significant upper body strength.', 'advanced', 12, 'upper-body', 'back-view-woman-performing-pull-ups.jpg', '#', '3-4 sets', 120, '2-3 times per week', 'active'),

-- Lower Body Exercises
('lunges', 'Lunges', 'Excellent exercise to strengthen leg and glute muscles', 'About Lunges', 'Lunges are a unilateral exercise that targets the quadriceps, glutes, and hamstrings. They help improve balance, coordination, and lower body strength.', 'intermediate', 12, 'lower-body', 'slim-sporty-woman-working-out-making-lunges-indoors.jpg', '#', '3-4 sets', 60, '3-4 times per week', 'active'),

('glute-bridges', 'Glute Bridges', 'Effective exercise to strengthen glute and leg muscles', 'About Glute Bridges', 'Glute bridges primarily target the glutes and hamstrings while also engaging the core. They help improve hip stability and posterior chain strength.', 'beginner', 7, 'lower-body', 'athletic-middle-age-man-doing-stomach-workouts-home.jpg', '#', '3-4 sets', 45, '3-4 times per week', 'active');

-- Insert exercise muscles data
INSERT INTO `exercise_muscles` (`exercise_id`, `muscle_name`, `sort_order`) VALUES
-- Running in Place (ID: 1)
(1, 'Legs', 1),
(1, 'Heart', 2),
(1, 'Lungs', 3),

-- Jump Rope (ID: 2)
(2, 'Legs', 1),
(2, 'Shoulders', 2),
(2, 'Heart', 3),

-- Burpees (ID: 3)
(3, 'Full Body', 1),
(3, 'Heart', 2),
(3, 'Lungs', 3),

-- Push-ups (ID: 4)
(4, 'Chest', 1),
(4, 'Shoulders', 2),
(4, 'Arms', 3),

-- Squats (ID: 5)
(5, 'Legs', 1),
(5, 'Glutes', 2),
(5, 'Core', 3),

-- Deadlift (ID: 6)
(6, 'Back', 1),
(6, 'Legs', 2),
(6, 'Glutes', 3),
(6, 'Core', 4),

-- Back Stretches (ID: 7)
(7, 'Back', 1),
(7, 'Shoulders', 2),
(7, 'Spine', 3),

-- Leg Stretches (ID: 8)
(8, 'Legs', 1),
(8, 'Hamstrings', 2),
(8, 'Hips', 3),

-- Plank (ID: 9)
(9, 'Abs', 1),
(9, 'Core', 2),
(9, 'Shoulders', 3),

-- Crunches (ID: 10)
(10, 'Abs', 1),
(10, 'Core', 2),

-- Dumbbell Shoulder Press (ID: 11)
(11, 'Shoulders', 1),
(11, 'Arms', 2),
(11, 'Core', 3),

-- Pull-ups (ID: 12)
(12, 'Back', 1),
(12, 'Arms', 2),
(12, 'Shoulders', 3),

-- Lunges (ID: 13)
(13, 'Legs', 1),
(13, 'Glutes', 2),
(13, 'Core', 3),

-- Glute Bridges (ID: 14)
(14, 'Glutes', 1),
(14, 'Legs', 2),
(14, 'Core', 3);

-- Insert exercise equipment data
INSERT INTO `exercise_equipment` (`exercise_id`, `equipment_name`, `equipment_type`, `sort_order`) VALUES
-- Running in Place (ID: 1)
(1, 'None (Bodyweight)', 'required', 1),

-- Jump Rope (ID: 2)
(2, 'Jump Rope', 'required', 1),

-- Burpees (ID: 3)
(3, 'None (Bodyweight)', 'required', 1),

-- Push-ups (ID: 4)
(4, 'None (Bodyweight)', 'required', 1),

-- Squats (ID: 5)
(5, 'None (Bodyweight)', 'required', 1),

-- Deadlift (ID: 6)
(6, 'Barbell', 'required', 1),

-- Back Stretches (ID: 7)
(7, 'None (Bodyweight)', 'required', 1),

-- Leg Stretches (ID: 8)
(8, 'None (Bodyweight)', 'required', 1),

-- Plank (ID: 9)
(9, 'None (Bodyweight)', 'required', 1),

-- Crunches (ID: 10)
(10, 'None (Bodyweight)', 'required', 1),

-- Dumbbell Shoulder Press (ID: 11)
(11, 'Dumbbells', 'required', 1),

-- Pull-ups (ID: 12)
(12, 'Pull-up Bar', 'required', 1),

-- Lunges (ID: 13)
(13, 'None (Bodyweight)', 'required', 1),

-- Glute Bridges (ID: 14)
(14, 'None (Bodyweight)', 'required', 1);

-- Insert exercise steps data
INSERT INTO `exercise_steps` (`exercise_id`, `title`, `description`, `duration_seconds`, `repetitions`, `sort_order`) VALUES
-- Running in Place (ID: 1)
(1, 'Starting Position', 'Stand straight with feet shoulder-width apart', 5, 1, 1),
(1, 'Begin Movement', 'Start running in place by lifting your knees high', 10, 1, 2),
(1, 'Arm Movement', 'Move your arms naturally as in regular running', 10, 1, 3),
(1, 'Maintain Rhythm', 'Maintain a steady and comfortable rhythm', 600, 1, 4),
(1, 'Breathing', 'Breathe deeply and regularly throughout', 600, 1, 5),

-- Jump Rope (ID: 2)
(2, 'Grip Position', 'Hold the rope by the handles with hands shoulder-width apart', 5, 1, 1),
(2, 'Starting Stance', 'Stand straight with feet close together', 5, 1, 2),
(2, 'Begin Jumping', 'Start jumping by lifting the rope over your head', 10, 1, 3),
(2, 'Landing Technique', 'Land on the balls of your feet while keeping knees flexible', 30, 1, 4),
(2, 'Maintain Rhythm', 'Maintain a steady and comfortable rhythm', 300, 1, 5),

-- Burpees (ID: 3)
(3, 'Starting Position', 'Start in a standing position', 5, 1, 1),
(3, 'Squat Down', 'Lower into a squat position and place hands on the ground', 3, 1, 2),
(3, 'Jump to Plank', 'Jump feet back into a plank position', 2, 1, 3),
(3, 'Push-up', 'Perform one push-up', 3, 1, 4),
(3, 'Jump Forward', 'Jump feet forward to squat position', 2, 1, 5),
(3, 'Jump Up', 'Jump up high with arms raised overhead', 2, 1, 6),

-- Push-ups (ID: 4)
(4, 'Plank Position', 'Start in plank position with hands shoulder-width apart', 5, 1, 1),
(4, 'Body Alignment', 'Keep body in a straight line from head to feet', 5, 1, 2),
(4, 'Lower Body', 'Lower slowly until chest nearly touches the ground', 3, 1, 3),
(4, 'Push Up', 'Push body up to starting position', 2, 1, 4),
(4, 'Breathing', 'Maintain regular breathing throughout', 10, 1, 5),

-- Squats (ID: 5)
(5, 'Starting Position', 'Stand with feet shoulder-width apart', 5, 1, 1),
(5, 'Arm Position', 'Extend arms forward for balance', 5, 1, 2),
(5, 'Lower Body', 'Lower slowly as if sitting in a chair', 3, 1, 3),
(5, 'Knee Position', 'Ensure knees don''t go beyond toes', 3, 1, 4),
(5, 'Return Up', 'Raise body up to starting position', 2, 1, 5),

-- Deadlift (ID: 6)
(6, 'Stance', 'Stand with feet hip-width apart', 5, 1, 1),
(6, 'Grip', 'Grip the bar with double overhand grip, hands outside legs', 5, 1, 2),
(6, 'Lower Bar', 'Lower the bar slowly along the legs', 3, 1, 3),
(6, 'Posture', 'Keep back straight and chest up', 3, 1, 4),
(6, 'Lift', 'Lift the bar using leg and back muscles', 2, 1, 5),

-- Back Stretches (ID: 7)
(7, 'Sitting Position', 'Sit on the floor with legs extended forward', 5, 1, 1),
(7, 'Arm Extension', 'Extend arms upward and clasp hands together', 5, 1, 2),
(7, 'Forward Bend', 'Bend forward slowly trying to touch your toes', 10, 1, 3),
(7, 'Hold Position', 'Hold the position for 30 seconds', 30, 1, 4),
(7, 'Relax', 'Breathe deeply and relax', 5, 1, 5),

-- Leg Stretches (ID: 8)
(8, 'Sitting Position', 'Sit on the floor with right leg extended forward', 5, 1, 1),
(8, 'Leg Position', 'Bend left leg and place left foot on right thigh', 5, 1, 2),
(8, 'Forward Bend', 'Bend forward slowly toward the extended leg', 10, 1, 3),
(8, 'Hold Position', 'Hold the position for 30 seconds', 30, 1, 4),
(8, 'Switch Legs', 'Repeat with the other leg', 30, 1, 5),

-- Plank (ID: 9)
(9, 'Forearm Position', 'Start in plank position with forearms on the ground', 5, 1, 1),
(9, 'Body Alignment', 'Keep body in a straight line from head to feet', 5, 1, 2),
(9, 'Engage Core', 'Engage abdominal and core muscles', 5, 1, 3),
(9, 'Breathing', 'Maintain natural breathing', 30, 1, 4),
(9, 'Hold Position', 'Hold this position for as long as possible', 60, 1, 5),

-- Crunches (ID: 10)
(10, 'Starting Position', 'Lie on your back with knees bent', 5, 1, 1),
(10, 'Hand Position', 'Place hands behind head or on chest', 5, 1, 2),
(10, 'Lift Upper Body', 'Lift upper body toward knees', 2, 1, 3),
(10, 'Muscle Focus', 'Make sure to use abdominal muscles, not neck', 2, 1, 4),
(10, 'Lower Slowly', 'Lower slowly to starting position', 2, 1, 5),

-- Dumbbell Shoulder Press (ID: 11)
(11, 'Stance', 'Stand with feet shoulder-width apart', 5, 1, 1),
(11, 'Hold Weights', 'Hold dumbbells in each hand', 5, 1, 2),
(11, 'Raise to Shoulders', 'Raise weights to shoulder level', 3, 1, 3),
(11, 'Press Overhead', 'Press weights overhead', 2, 1, 4),
(11, 'Lower Slowly', 'Lower weights slowly to starting position', 3, 1, 5),

-- Pull-ups (ID: 12)
(12, 'Grip Position', 'Grip pull-up bar with hands wider than shoulder-width', 5, 1, 1),
(12, 'Hanging Position', 'Hang from bar with arms fully extended', 5, 1, 2),
(12, 'Pull Up', 'Pull body up until chin touches the bar', 3, 1, 3),
(12, 'Lower Slowly', 'Lower slowly to starting position', 3, 1, 4),
(12, 'Body Position', 'Keep body straight throughout the exercise', 5, 1, 5),

-- Lunges (ID: 13)
(13, 'Starting Position', 'Stand with feet hip-width apart', 5, 1, 1),
(13, 'Step Forward', 'Step forward with right foot', 2, 1, 2),
(13, 'Lower Body', 'Lower slowly until right knee is at 90 degrees', 3, 1, 3),
(13, 'Return Position', 'Push with right foot to return to starting position', 2, 1, 4),
(13, 'Switch Legs', 'Repeat with left foot', 2, 1, 5),

-- Glute Bridges (ID: 14)
(14, 'Starting Position', 'Lie on your back with knees bent', 5, 1, 1),
(14, 'Foot Position', 'Place feet on the ground hip-width apart', 5, 1, 2),
(14, 'Lift Hips', 'Lift hips off the ground until body forms a straight line', 3, 1, 3),
(14, 'Squeeze Glutes', 'Squeeze glute muscles at the top of the movement', 2, 1, 4),
(14, 'Lower Slowly', 'Lower slowly to starting position', 3, 1, 5);

-- Insert exercise benefits data
INSERT INTO `exercise_benefits` (`exercise_id`, `benefit_text`, `sort_order`) VALUES
-- Running in Place (ID: 1)
(1, 'Improves cardiovascular fitness', 1),
(1, 'Burns calories effectively', 2),
(1, 'Can be done anywhere', 3),
(1, 'No equipment required', 4),

-- Jump Rope (ID: 2)
(2, 'Improves coordination and agility', 1),
(2, 'High calorie burn', 2),
(2, 'Portable and convenient', 3),
(2, 'Improves cardiovascular health', 4),

-- Burpees (ID: 3)
(3, 'Full-body workout', 1),
(3, 'High-intensity calorie burn', 2),
(3, 'Improves strength and endurance', 3),
(3, 'No equipment needed', 4),

-- Push-ups (ID: 4)
(4, 'Builds upper body strength', 1),
(4, 'Strengthens core muscles', 2),
(4, 'No equipment required', 3),
(4, 'Can be modified for all levels', 4),

-- Squats (ID: 5)
(5, 'Builds lower body strength', 1),
(5, 'Improves functional movement', 2),
(5, 'Strengthens core', 3),
(5, 'No equipment needed', 4),

-- Deadlift (ID: 6)
(6, 'Builds overall strength', 1),
(6, 'Targets multiple muscle groups', 2),
(6, 'Improves posture', 3),
(6, 'Functional movement pattern', 4),

-- Back Stretches (ID: 7)
(7, 'Improves flexibility', 1),
(7, 'Reduces back tension', 2),
(7, 'Prevents back pain', 3),
(7, 'Improves posture', 4),

-- Leg Stretches (ID: 8)
(8, 'Improves leg flexibility', 1),
(8, 'Prevents muscle tightness', 2),
(8, 'Reduces injury risk', 3),
(8, 'Improves range of motion', 4),

-- Plank (ID: 9)
(9, 'Strengthens entire core', 1),
(9, 'Improves posture', 2),
(9, 'Reduces back pain', 3),
(9, 'No equipment required', 4),

-- Crunches (ID: 10)
(10, 'Targets abdominal muscles', 1),
(10, 'Easy to perform', 2),
(10, 'No equipment needed', 3),
(10, 'Can be done anywhere', 4),

-- Dumbbell Shoulder Press (ID: 11)
(11, 'Builds shoulder strength', 1),
(11, 'Improves upper body power', 2),
(11, 'Strengthens core', 3),
(11, 'Functional movement', 4),

-- Pull-ups (ID: 12)
(12, 'Builds back and arm strength', 1),
(12, 'Improves grip strength', 2),
(12, 'Compound movement', 3),
(12, 'Bodyweight exercise', 4),

-- Lunges (ID: 13)
(13, 'Builds leg and glute strength', 1),
(13, 'Improves balance', 2),
(13, 'Unilateral training', 3),
(13, 'Functional movement', 4),

-- Glute Bridges (ID: 14)
(14, 'Strengthens glutes', 1),
(14, 'Improves hip stability', 2),
(14, 'Reduces lower back pain', 3),
(14, 'No equipment required', 4);

-- Insert exercise tips data
INSERT INTO `exercise_tips` (`exercise_id`, `tip_text`, `sort_order`) VALUES
-- Running in Place (ID: 1)
(1, 'Start slowly and gradually increase intensity', 1),
(1, 'Maintain good posture throughout', 2),
(1, 'Land softly on the balls of your feet', 3),
(1, 'Keep your core engaged', 4),

-- Jump Rope (ID: 2)
(2, 'Start with shorter sessions and build up', 1),
(2, 'Keep your elbows close to your body', 2),
(2, 'Jump just high enough to clear the rope', 3),
(2, 'Use a rope that reaches your armpits when stepped on', 4),

-- Burpees (ID: 3)
(3, 'Focus on form over speed', 1),
(3, 'Keep your core engaged throughout', 2),
(3, 'Modify by stepping instead of jumping if needed', 3),
(3, 'Rest between sets to maintain quality', 4),

-- Push-ups (ID: 4)
(4, 'Keep your body in a straight line', 1),
(4, 'Don''t let your hips sag or pike up', 2),
(4, 'Lower yourself with control', 3),
(4, 'Modify on knees if needed', 4),

-- Squats (ID: 5)
(5, 'Keep your chest up and back straight', 1),
(5, 'Don''t let your knees cave inward', 2),
(5, 'Go as low as you can with good form', 3),
(5, 'Push through your heels', 4),

-- Deadlift (ID: 6)
(6, 'Keep the bar close to your body', 1),
(6, 'Maintain a neutral spine', 2),
(6, 'Start with lighter weights to perfect form', 3),
(6, 'Engage your core throughout', 4),

-- Back Stretches (ID: 7)
(7, 'Stretch to the point of mild tension, not pain', 1),
(7, 'Breathe deeply and relax into the stretch', 2),
(7, 'Hold each stretch for 30 seconds', 3),
(7, 'Stretch regularly for best results', 4),

-- Leg Stretches (ID: 8)
(8, 'Stretch both legs equally', 1),
(8, 'Don''t bounce during stretches', 2),
(8, 'Focus on breathing deeply', 3),
(8, 'Stretch after warming up', 4),

-- Plank (ID: 9)
(9, 'Keep your body in a straight line', 1),
(9, 'Don''t hold your breath', 2),
(9, 'Start with shorter holds and build up', 3),
(9, 'Engage your core throughout', 4),

-- Crunches (ID: 10)
(10, 'Don''t pull on your neck', 1),
(10, 'Focus on lifting your shoulders, not your head', 2),
(10, 'Keep your lower back pressed to the floor', 3),
(10, 'Control the movement both up and down', 4),

-- Dumbbell Shoulder Press (ID: 11)
(11, 'Keep your core engaged', 1),
(11, 'Don''t arch your back excessively', 2),
(11, 'Control the weight on the way down', 3),
(11, 'Start with lighter weights', 4),

-- Pull-ups (ID: 12)
(12, 'Start with assisted pull-ups if needed', 1),
(12, 'Keep your body straight', 2),
(12, 'Focus on pulling with your back muscles', 3),
(12, 'Lower yourself with control', 4),

-- Lunges (ID: 13)
(13, 'Keep your front knee over your ankle', 1),
(13, 'Don''t let your back knee touch the ground', 2),
(13, 'Keep your torso upright', 3),
(13, 'Step back to starting position with control', 4),

-- Glute Bridges (ID: 14)
(14, 'Squeeze your glutes at the top', 1),
(14, 'Don''t overextend your lower back', 2),
(14, 'Keep your feet flat on the ground', 3),
(14, 'Control the movement both up and down', 4);