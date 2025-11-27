-- =====================================================
-- Viral Quiz Website - Complete Database Setup
-- Database: icei_40510298_quiz
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- =====================================================
-- Table: categories
-- =====================================================

CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text,
  `icon` varchar(100) NOT NULL,
  `color` varchar(7) NOT NULL,
  `background_color` varchar(7) NOT NULL,
  `quiz_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert categories
INSERT INTO `categories` (`name`, `slug`, `description`, `icon`, `color`, `background_color`, `quiz_count`) VALUES
('Aesthetic', 'aesthetic', 'Discover your aesthetic vibe and style', 'fas fa-palette', '#8B5CF6', '#F3E8FF', 1),
('Personality', 'personality', 'Learn more about your personality traits', 'fas fa-user-circle', '#F97316', '#FFF7ED', 0),
('School & Study', 'school-study', 'Fun quizzes about school and learning', 'fas fa-graduation-cap', '#06B6D4', '#ECFEFF', 1),
('Gaming', 'gaming', 'Test your gaming knowledge', 'fas fa-gamepad', '#10B981', '#ECFDF5', 0),
('Friendship', 'friendship', 'Quizzes about friends and relationships', 'fas fa-heart', '#EC4899', '#FDF2F8', 1),
('Lifestyle', 'lifestyle', 'Discover your lifestyle preferences', 'fas fa-coffee', '#8B5CF6', '#F3E8FF', 0),
('Fun & Random', 'fun-random', 'Random fun quizzes for entertainment', 'fas fa-dice', '#F97316', '#FFF7ED', 0);

-- =====================================================
-- Table: quizzes
-- =====================================================

CREATE TABLE IF NOT EXISTS `quizzes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` varchar(160) NOT NULL,
  `category_id` int(11) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `play_count` int(11) DEFAULT 0,
  `share_count` int(11) DEFAULT 0,
  `is_user_generated` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category_id`),
  KEY `idx_play_count` (`play_count`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample quizzes
INSERT INTO `quizzes` (`title`, `description`, `category_id`, `thumbnail_url`, `play_count`, `is_active`) VALUES
('Which Aesthetic Are You? (2025 Quiz)', 'Discover your unique aesthetic vibe! Are you soft academia, dark academia, cottagecore, or something else?', 1, 'https://images.unsplash.com/photo-1513151233558-d860c5398176?w=800', 1250, 1),
('What Type of Friend Are You? (2025)', 'Discover your friendship style! Are you the loyal supporter, the fun adventurer, or the wise advisor?', 5, 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=800', 980, 1),
('Which Study Style Matches Your Brain? (2025)', 'Find out the best way for you to learn and study! Visual, auditory, kinesthetic, or reading/writing?', 3, 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=800', 1450, 1);

-- =====================================================
-- Table: questions
-- =====================================================

CREATE TABLE IF NOT EXISTS `questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quiz_id` int(11) NOT NULL,
  `text` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `question_order` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quiz` (`quiz_id`),
  CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert questions for Quiz 1 (Aesthetic Quiz)
INSERT INTO `questions` (`quiz_id`, `text`, `question_order`) VALUES
(1, 'What\'s your ideal weekend activity?', 1),
(1, 'Pick a color palette:', 2),
(1, 'What\'s your fashion style?', 3);

-- =====================================================
-- Table: options
-- =====================================================

CREATE TABLE IF NOT EXISTS `options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question_id` int(11) NOT NULL,
  `text` varchar(255) NOT NULL,
  `result_mapping` json NOT NULL,
  `option_order` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_question` (`question_id`),
  CONSTRAINT `options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert options for Question 1
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(1, 'Reading in a cozy library', '{"1": 3, "2": 1}', 1),
(1, 'Exploring nature trails', '{"3": 3, "4": 1}', 2),
(1, 'Visiting art museums', '{"2": 3, "1": 1}', 3),
(1, 'Hanging out at a cafe', '{"4": 3, "3": 1}', 4);

-- Insert options for Question 2
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(2, 'Warm browns and creams', '{"1": 3, "3": 1}', 1),
(2, 'Deep blacks and grays', '{"2": 3, "1": 1}', 2),
(2, 'Soft pastels and whites', '{"3": 3, "4": 1}', 3),
(2, 'Vibrant and bold colors', '{"4": 3, "2": 1}', 4);

-- Insert options for Question 3
INSERT INTO `options` (`question_id`, `text`, `result_mapping`, `option_order`) VALUES
(3, 'Vintage and classic', '{"1": 3, "2": 1}', 1),
(3, 'Dark and mysterious', '{"2": 3, "1": 1}', 2),
(3, 'Flowy and natural', '{"3": 3, "4": 1}', 3),
(3, 'Modern and trendy', '{"4": 3, "3": 1}', 4);

-- =====================================================
-- Table: results
-- =====================================================

CREATE TABLE IF NOT EXISTS `results` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quiz_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `color_palette` json DEFAULT NULL,
  `share_message` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quiz` (`quiz_id`),
  CONSTRAINT `results_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert results for Quiz 1
INSERT INTO `results` (`quiz_id`, `name`, `description`, `image_url`, `share_message`) VALUES
(1, 'Soft Academia', 'You\'re all about cozy libraries, warm sweaters, and the pursuit of knowledge. Your aesthetic is gentle, intellectual, and timeless.', 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800', 'I got Soft Academia! 📚✨'),
(1, 'Dark Academia', 'You embrace the mysterious and intellectual. Gothic architecture, classical literature, and deep conversations are your vibe.', 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=800', 'I got Dark Academia! 🖤📖'),
(1, 'Cottagecore', 'You love nature, simplicity, and a peaceful rural life. Baking, gardening, and cozy cottages are your happy place.', 'https://images.unsplash.com/photo-1464207687429-7505649dae38?w=800', 'I got Cottagecore! 🌿🏡'),
(1, 'Modern Minimalist', 'Clean lines, neutral colors, and simplicity define you. You appreciate modern design and uncluttered spaces.', 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800', 'I got Modern Minimalist! ✨🤍');

-- =====================================================
-- Table: quiz_sessions
-- =====================================================

CREATE TABLE IF NOT EXISTS `quiz_sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quiz_id` int(11) NOT NULL,
  `result_id` int(11) NOT NULL,
  `answers` json NOT NULL,
  `shared_platforms` json DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `completed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quiz` (`quiz_id`),
  KEY `idx_completed_at` (`completed_at`),
  CONSTRAINT `quiz_sessions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`),
  CONSTRAINT `quiz_sessions_ibfk_2` FOREIGN KEY (`result_id`) REFERENCES `results` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Table: analytics_events
-- =====================================================

CREATE TABLE IF NOT EXISTS `analytics_events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_name` varchar(100) NOT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `data` json DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event` (`event_name`),
  KEY `idx_quiz` (`quiz_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- End of SQL Script
-- =====================================================
