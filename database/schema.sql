-- Laravel Live Poll Platform - Database Schema
-- Generated for MySQL/MariaDB

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Database: poll_admin_panel
-- Character Set: utf8mb4
-- Collation: utf8mb4_unicode_ci

-- Table: users
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: polls
CREATE TABLE `polls` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: poll_options
CREATE TABLE `poll_options` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `poll_id` bigint(20) UNSIGNED NOT NULL,
  `option_text` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `poll_options_poll_id_foreign` (`poll_id`),
  CONSTRAINT `poll_options_poll_id_foreign` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: votes
CREATE TABLE `votes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `poll_id` bigint(20) UNSIGNED NOT NULL,
  `option_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `votes_poll_id_index` (`poll_id`),
  KEY `votes_ip_address_index` (`ip_address`),
  KEY `votes_option_id_foreign` (`option_id`),
  UNIQUE KEY `votes_poll_id_ip_address_unique` (`poll_id`, `ip_address`),
  CONSTRAINT `votes_option_id_foreign` FOREIGN KEY (`option_id`) REFERENCES `poll_options` (`id`) ON DELETE CASCADE,
  CONSTRAINT `votes_poll_id_foreign` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: vote_histories
CREATE TABLE `vote_histories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `poll_id` bigint(20) UNSIGNED NOT NULL,
  `old_option` bigint(20) UNSIGNED NOT NULL,
  `new_option` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `released_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vote_histories_poll_id_index` (`poll_id`),
  KEY `vote_histories_ip_address_index` (`ip_address`),
  KEY `vote_histories_old_option_foreign` (`old_option`),
  KEY `vote_histories_new_option_foreign` (`new_option`),
  CONSTRAINT `vote_histories_new_option_foreign` FOREIGN KEY (`new_option`) REFERENCES `poll_options` (`id`) ON DELETE SET NULL,
  CONSTRAINT `vote_histories_old_option_foreign` FOREIGN KEY (`old_option`) REFERENCES `poll_options` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vote_histories_poll_id_foreign` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: password_reset_tokens (Laravel default)
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: sessions (Laravel default)
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Indexes Summary:
-- users: id (PK), email (UNIQUE)
-- polls: id (PK)
-- poll_options: id (PK), poll_id (FK, INDEX)
-- votes: id (PK), poll_id (FK, INDEX), ip_address (INDEX), (poll_id, ip_address) (UNIQUE)
-- vote_histories: id (PK), poll_id (FK, INDEX), ip_address (INDEX), old_option (FK), new_option (FK)
