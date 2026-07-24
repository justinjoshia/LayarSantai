-- LayarSantai database schema for CodeIgniter 3
-- Database name follows application/config/database.php: streaming_film

CREATE DATABASE IF NOT EXISTS `streaming_film`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `streaming_film`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `ci_sessions`;
DROP TABLE IF EXISTS `wishlists`;
DROP TABLE IF EXISTS `user_sessions`;
DROP TABLE IF EXISTS `films`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(255) NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_users_username` (`username`),
  UNIQUE KEY `uniq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `films` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `genre` VARCHAR(100) NULL,
  `duration` INT UNSIGNED NOT NULL COMMENT 'Duration in minutes',
  `release_year` YEAR NOT NULL,
  `director` VARCHAR(255) NOT NULL,
  `cast` TEXT NULL,
  `video_url` TEXT NULL,
  `video_file` VARCHAR(255) NULL,
  `thumbnail` TEXT NULL,
  `thumbnail_file` VARCHAR(255) NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_films_category` (`category`),
  KEY `idx_films_featured` (`featured`),
  KEY `idx_films_created_at` (`created_at`),
  FULLTEXT KEY `ft_films_search` (`title`, `genre`, `director`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wishlists` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `film_id` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_wishlists_user_film` (`user_id`, `film_id`),
  KEY `idx_wishlists_film_id` (`film_id`),
  CONSTRAINT `fk_wishlists_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_wishlists_film`
    FOREIGN KEY (`film_id`) REFERENCES `films` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_sessions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(255) NULL,
  `login_time` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_sessions_user_id` (`user_id`),
  KEY `idx_user_sessions_login_time` (`login_time`),
  CONSTRAINT `fk_user_sessions_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional CodeIgniter session table.
-- Current config uses the files driver, but this table is ready if sess_driver is changed to database.
CREATE TABLE `ci_sessions` (
  `id` VARCHAR(128) NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `timestamp` INT UNSIGNED NOT NULL DEFAULT 0,
  `data` BLOB NOT NULL,
  KEY `ci_sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default users.
-- admin / admin123
-- user / user123
INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `role`) VALUES
('admin', 'admin@layarsantai.local', '$2y$10$jy6MfMvqxQNQy/cDLPhAi.xf/GO8wP9k53E.GseTfQ4cyYegFHxnu', 'Administrator', 'admin'),
('user', 'user@layarsantai.local', '$2y$10$jy6MfMvqxQNQy/cDLPhAi.xf/GO8wP9k53E.GseTfQ4cyYegFHxnu', 'Demo User', 'user');

-- Sample film using files that already exist in uploads/.
INSERT INTO `films` (
  `title`,
  `description`,
  `category`,
  `genre`,
  `duration`,
  `release_year`,
  `director`,
  `cast`,
  `video_file`,
  `thumbnail`,
  `thumbnail_file`,
  `featured`
) VALUES (
  'LayarSantai Sample Movie',
  'Sample film record for the restored LayarSantai database.',
  'action',
  'Action',
  120,
  2026,
  'LayarSantai',
  'Demo Actor',
  '4d054ab66caa32a76efdc369f56c3e12.mp4',
  'http://begadangflix.test/uploads/thumbnails/f077652a2d99169a7fefee205c84e32d.jpg',
  'f077652a2d99169a7fefee205c84e32d.jpg',
  1
),
(
  'Star Wars: The Force Awakens',
  'A sci-fi action adventure set in a galaxy far, far away.',
  'action',
  'Action',
  138,
  2015,
  'J. J. Abrams',
  'Daisy Ridley, John Boyega, Harrison Ford, Adam Driver',
  NULL,
  'http://begadangflix.test/uploads/thumbnails/64370.jpg',
  '64370.jpg',
  1
),
(
  'Encanto',
  'A colorful animated family story filled with music and magic.',
  'comedy',
  'Comedy',
  102,
  2021,
  'Jared Bush, Byron Howard',
  'Stephanie Beatriz, Maria Cecilia Botero, John Leguizamo',
  NULL,
  'http://begadangflix.test/uploads/thumbnails/91uzwvS1PRL._AC_UF894,1000_QL80_.jpg',
  '91uzwvS1PRL._AC_UF894,1000_QL80_.jpg',
  0
),
(
  'Avengers: Endgame',
  'The Avengers assemble for one final battle to restore what was lost.',
  'action',
  'Action',
  181,
  2019,
  'Anthony Russo, Joe Russo',
  'Robert Downey Jr., Chris Evans, Scarlett Johansson, Chris Hemsworth',
  NULL,
  'http://begadangflix.test/uploads/thumbnails/images (1).jpg',
  'images (1).jpg',
  1
),
(
  'Sore: Istri dari Masa Depan',
  'A romance story about love, time, and second chances.',
  'romance',
  'Romance',
  120,
  2025,
  'Yandy Laurens',
  'Sheila Dara, Dion Wiyoko',
  NULL,
  'http://begadangflix.test/uploads/thumbnails/images (2).jpg',
  'images (2).jpg',
  0
);
