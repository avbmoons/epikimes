-- --------------------------------------------------------
-- Хост:                         127.0.0.1
-- Версия сервера:               8.0.44 - MySQL Community Server - GPL
-- Операционная система:         Linux
-- HeidiSQL Версия:              12.15.0.7171
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Дамп структуры базы данных epikimes
CREATE DATABASE IF NOT EXISTS `epikimes` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `epikimes`;

-- Дамп структуры для таблица epikimes.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_ru` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_ru` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','active','close') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.categories: ~5 rows (приблизительно)
INSERT INTO `categories` (`id`, `title`, `title_ru`, `description`, `description_ru`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Epic linocuts', 'Эпос линогравюры', '<p>Nordic epics themes in linocuts</p>', NULL, 'active', '2026-10-10 21:07:26', '2026-12-05 13:45:22'),
	(2, 'Other', 'Прочее', '<p>other themes</p>', NULL, 'active', '2026-10-10 21:07:33', '2026-12-05 13:45:43'),
	(3, 'Kids arts', 'Детское', '<p>The magic kids arts in this series.&nbsp;</p>', NULL, 'active', '2026-10-12 11:36:15', '2026-12-05 13:46:08'),
	(4, 'Laser engrave', 'Лазерная гравировка', '<p>Laser engraving arts</p>', NULL, 'active', '2026-10-30 10:59:37', '2026-12-05 13:46:40'),
	(5, 'New series', 'Новая серия', '<p>new series description</p>', '<p>Описание новой серии</p>', 'draft', '2026-11-03 11:19:18', '2026-12-05 13:43:57');

-- Дамп структуры для таблица epikimes.colors
CREATE TABLE IF NOT EXISTS `colors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_ru` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.colors: ~13 rows (приблизительно)
INSERT INTO `colors` (`id`, `title`, `title_ru`, `description`, `created_at`, `updated_at`) VALUES
	(1, 'grey', 'серый', '<p>HEX #837E7B; rgb(131, 126, 123)</p>', '2026-10-10 21:07:56', '2026-12-05 15:50:01'),
	(2, 'grey dark', 'серый темный', '<p>HEX #453B3A; rgb(69, 59, 58)</p>', '2026-10-10 21:08:04', '2026-12-05 15:51:24'),
	(3, 'brown', 'коричневый', '<p>HEX #5A0402; rgb(90, 4, 2)</p>', '2026-10-10 21:08:12', '2026-12-05 15:51:43'),
	(4, 'green', 'зеленый', '<p>HEX #30522F; rgb(48, 82, 47)</p>', '2026-10-10 21:08:20', '2026-12-05 15:52:12'),
	(5, 'blue', 'синий', '<p>HEX #295173; rgb(41, 81, 115)</p>', '2026-10-10 21:08:26', '2026-12-05 15:52:55'),
	(6, 'blue light', 'синий светлый', '<p>HEX #3D70AF; rgb(61, 112, 175)</p>', '2026-10-10 21:08:30', '2026-12-05 15:53:11'),
	(7, 'black', 'черный', '<p>HEX #000000; rgb(0, 0, 0)</p>', '2026-10-10 21:08:33', '2026-12-05 15:53:29'),
	(8, 'red', 'красный', '<p>HEX #c0271e; //rgb(192, 39, 30)</p>', '2026-10-10 21:08:36', '2026-12-05 15:53:46'),
	(9, 'violet', 'фиолетовый', '<p>HEX #ee82ee, rgb(238, 130, 238)</p>', '2026-10-11 14:48:07', '2026-12-05 15:54:05'),
	(10, 'orange', 'оранжевый', '<p>HEX #EF9C33; rgb(239, 156, 51)</p>', '2026-10-11 14:48:31', '2026-12-05 15:54:30'),
	(11, 'yellow', 'желтый', '<p>HEX #F9E352; rgb(249, 227, 82)</p>', '2026-10-11 14:48:52', '2026-12-05 15:54:57'),
	(12, 'test color', NULL, 'HEX #eeeaaa color test', '2026-10-12 14:23:06', '2026-10-12 14:25:01'),
	(13, 'color-test test pagination', NULL, '<p>test-color #aabbdd</p><p>test pagination</p>', '2026-10-30 11:01:24', '2026-12-05 10:15:30');

-- Дамп структуры для таблица epikimes.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.failed_jobs: ~0 rows (приблизительно)

-- Дамп структуры для таблица epikimes.item_has_colors
CREATE TABLE IF NOT EXISTS `item_has_colors` (
  `item_id` bigint unsigned NOT NULL,
  `color_id` bigint unsigned NOT NULL,
  KEY `item_has_colors_item_id_foreign` (`item_id`),
  KEY `item_has_colors_color_id_foreign` (`color_id`),
  CONSTRAINT `item_has_colors_color_id_foreign` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `item_has_colors_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.item_has_colors: ~66 rows (приблизительно)
INSERT INTO `item_has_colors` (`item_id`, `color_id`) VALUES
	(1, 3),
	(2, 1),
	(3, 2),
	(3, 8),
	(4, 5),
	(5, 3),
	(6, 1),
	(7, 4),
	(8, 2),
	(9, 7),
	(10, 3),
	(11, 5),
	(12, 2),
	(13, 7),
	(14, 2),
	(15, 6),
	(16, 1),
	(17, 5),
	(17, 8),
	(1, 3),
	(2, 1),
	(3, 2),
	(3, 8),
	(4, 5),
	(5, 3),
	(6, 1),
	(7, 4),
	(8, 2),
	(9, 7),
	(10, 3),
	(11, 5),
	(12, 2),
	(13, 7),
	(14, 2),
	(15, 6),
	(16, 1),
	(17, 5),
	(17, 8),
	(18, 1),
	(18, 3),
	(19, 2),
	(22, 4),
	(22, 5),
	(22, 8),
	(22, 9),
	(23, 4),
	(23, 5),
	(23, 8),
	(23, 9),
	(24, 4),
	(24, 5),
	(24, 8),
	(24, 9),
	(24, 11),
	(25, 4),
	(25, 5),
	(26, 1),
	(26, 2),
	(26, 4),
	(27, 2),
	(27, 3),
	(21, 5),
	(21, 10),
	(21, 11),
	(20, 7),
	(20, 8),
	(20, 11);

-- Дамп структуры для таблица epikimes.item_images
CREATE TABLE IF NOT EXISTS `item_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint unsigned NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_main` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `item_images_item_id_foreign` (`item_id`),
  CONSTRAINT `item_images_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.item_images: ~39 rows (приблизительно)
INSERT INTO `item_images` (`id`, `item_id`, `file_path`, `is_main`, `created_at`, `updated_at`) VALUES
	(1, 1, 'item-1.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:22:54'),
	(2, 2, 'item-2.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:22:28'),
	(3, 3, 'item-3.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:22:02'),
	(4, 4, 'item-4.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:21:38'),
	(5, 5, 'item-5.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:21:11'),
	(6, 6, 'item-6.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:20:52'),
	(7, 7, 'item-7.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:20:31'),
	(8, 8, 'item-8.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:20:02'),
	(9, 9, 'item-9.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:19:40'),
	(10, 10, 'item-10.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:19:13'),
	(11, 11, 'item-11.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:18:34'),
	(12, 12, 'item-12.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:17:55'),
	(13, 13, 'item-13.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:17:23'),
	(14, 14, 'item-14.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:59:30'),
	(15, 15, 'item-15.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:16:34'),
	(16, 16, 'Dragon+_29x21_grey_0001.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:58:24'),
	(17, 17, 'Birds_21x15_blue_0001.png', 1, '2026-12-01 08:01:40', '2026-12-05 19:59:03'),
	(19, 19, '003-2.png', 1, '2026-12-01 08:01:40', '2026-12-03 14:16:20'),
	(23, 23, '_picture_2-2.png', 0, '2026-12-01 08:01:40', '2026-12-05 14:01:25'),
	(25, 25, '002-1.png', 1, '2026-12-01 16:56:11', '2026-12-07 17:33:21'),
	(26, 25, '003-2.png', 0, '2026-12-01 16:56:12', '2026-12-07 17:33:21'),
	(27, 25, '003-3.png', 0, '2026-12-01 16:56:12', '2026-12-07 17:33:21'),
	(29, 25, 'base-2.jpg', 0, '2026-12-01 17:17:11', '2026-12-07 17:33:21'),
	(30, 26, 'item-6.png', 1, '2026-12-02 10:39:27', '2026-12-05 19:14:54'),
	(31, 26, 'item-8.png', 0, '2026-12-02 10:39:27', '2026-12-05 19:14:54'),
	(32, 27, 'Odinn_15x21_brown_0001.png', 0, '2026-12-02 10:47:55', '2026-12-05 19:14:26'),
	(33, 27, 'Odinn_15x21_grey_0001.png', 1, '2026-12-02 10:47:55', '2026-12-05 19:14:26'),
	(34, 27, 'item-2.png', 0, '2026-12-02 10:47:55', '2026-12-05 19:14:26'),
	(35, 27, 'item-5.png', 0, '2026-12-02 10:47:55', '2026-12-05 19:14:26'),
	(39, 18, 'keyring_wolf_fine-back.png', 1, '2026-12-03 13:51:25', '2026-12-05 14:22:38'),
	(40, 18, 'keyring_wolf_fine-noback.png', 0, '2026-12-03 13:51:25', '2026-12-05 14:22:38'),
	(41, 22, '_pic_3-1.png', 1, '2026-12-03 15:27:55', '2026-12-05 14:23:58'),
	(42, 22, '_pic_3-2.png', 0, '2026-12-03 15:27:55', '2026-12-05 14:23:58'),
	(43, 24, '_pic_1-1.png', 1, '2026-12-03 15:29:05', '2026-12-05 13:58:35'),
	(44, 24, '_pic_1-2.png', 0, '2026-12-03 15:29:05', '2026-12-05 13:58:35'),
	(45, 24, '_pic_1-3.png', 0, '2026-12-03 15:29:05', '2026-12-05 13:58:35'),
	(46, 23, '_pic_2-1.png', 1, '2026-12-03 15:31:31', '2026-12-05 14:01:25'),
	(47, 23, '_pic_2-2.png', 0, '2026-12-03 15:31:31', '2026-12-05 14:01:25'),
	(49, 20, '_pic_5.png', 1, '2026-12-05 19:57:09', '2026-12-05 19:57:09'),
	(50, 21, '_pic_4.png', 1, '2026-12-05 20:09:21', '2026-12-05 20:09:21');

-- Дамп структуры для таблица epikimes.items
CREATE TABLE IF NOT EXISTS `items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_ru` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description_ru` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `palette` enum('monochrome','multicolor') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency` enum('amd','eur','usd','rur') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'amd',
  `cost` decimal(10,2) DEFAULT '0.00',
  `year` smallint unsigned NOT NULL,
  `file_path` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint NOT NULL,
  `is_new` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('draft','active','close') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.items: ~27 rows (приблизительно)
INSERT INTO `items` (`id`, `title`, `title_ru`, `description`, `description_ru`, `palette`, `size`, `currency`, `cost`, `year`, `file_path`, `category_id`, `is_new`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Ulfhedinn', 'Улфхедин', '<p>The epic character Ulfhedinn</p>', NULL, 'monochrome', '21x14 cm', 'amd', 0.00, 2026, 'item-1.png', 1, 1, 'active', '2026-10-10 13:59:30', '2026-12-05 19:22:54'),
	(2, 'Odinn', 'Один', '<p>The epic character Odinn</p>', NULL, 'monochrome', '15x21 cm', 'amd', 0.00, 2026, 'item-2.png', 1, 1, 'active', '2026-10-10 13:59:34', '2026-12-05 19:22:28'),
	(3, 'Fenrir', 'Фенрир', '<p>The epic character Fenrir</p>', NULL, 'multicolor', '19x14 cm', 'amd', 0.00, 2026, 'item-3.png', 1, 0, 'active', '2026-10-10 13:59:37', '2026-12-05 19:22:02'),
	(4, 'Odinn', 'Один', '<p>The epic character Odinn</p>', NULL, 'monochrome', '15x21 cm', 'amd', 0.00, 2026, 'item-4.png', 1, 0, 'active', '2026-10-10 13:59:40', '2026-12-05 19:21:37'),
	(5, 'Odinn', 'Один', '<p>The epic character Odinn</p>', NULL, 'monochrome', '15x21 cm', 'amd', 0.00, 2024, 'item-5.png', 1, 0, 'active', '2026-10-10 13:59:43', '2026-12-05 19:21:11'),
	(6, 'Drengir', 'Дренгир', '<p>The epic character Drengir</p>', NULL, 'monochrome', '15x21 cm', 'amd', 0.00, 2026, 'item-6.png', 1, 1, 'active', '2026-10-10 13:59:46', '2026-12-05 19:20:52'),
	(7, 'Dragon', 'Дракон', '<p>The epic character Dragon</p>', NULL, 'monochrome', '29x21 cm', 'amd', 0.00, 2026, 'item-7.png', 1, 0, 'active', '2026-10-10 13:59:48', '2026-12-05 19:20:31'),
	(8, 'Drengir', 'Дренгир', '<p>The epic character Drengir</p>', NULL, 'monochrome', '29x14 cm', 'amd', 0.00, 2024, 'item-8.png', 1, 0, 'active', '2026-10-10 13:59:13', '2026-12-05 19:20:02'),
	(9, 'Fenrir', 'Фенрир', '<p>The epic character Fenrir</p>', NULL, 'monochrome', '29x 21 cm', 'amd', 0.00, 2024, 'item-9.png', 1, 0, 'active', '2026-10-10 14:01:54', '2026-12-05 19:19:40'),
	(10, 'Ulfhedinn', 'Улфхедин', '<p>The epic character Ulfhedinn</p>', NULL, 'monochrome', '18x13 cm', 'amd', 0.00, 2024, 'item-10.png', 1, 0, 'active', '2026-10-10 14:03:55', '2026-12-05 19:19:13'),
	(11, 'Huginn & Muninn', 'Хугин и Мунин', '<p>The epic character Huginn and Muninn</p>', NULL, 'monochrome', '29x21 cm', 'amd', 0.00, 2026, 'item-11.png', 1, 1, 'active', '2026-10-10 14:06:28', '2026-12-05 19:18:34'),
	(12, 'Odinn', 'Один', '<p>The epic character Odinn</p>', NULL, 'monochrome', '21x29 cm', 'amd', 0.00, 2024, 'item-12.png', 1, 0, 'active', '2026-10-10 14:07:32', '2026-12-05 19:17:55'),
	(13, 'Birds', 'Птицы', '<p>The epic character Birds</p>', NULL, 'monochrome', '15x21 cm', 'amd', 0.00, 2026, 'item-13.png', 1, 0, 'active', '2026-10-10 14:09:44', '2026-12-05 19:17:23'),
	(14, 'Elf', 'Эльф', '<p>The character Elf</p>', NULL, 'monochrome', '14x10 cm', 'amd', 0.00, 2025, 'item-14.png', 1, 0, 'active', '2026-10-10 14:12:22', '2026-12-05 19:59:30'),
	(15, 'Huginn & Muninn', 'Хугин и Мунин', '<p>The epic character Huginn and Muninn</p>', NULL, 'monochrome', '21x15 cm', 'amd', 0.00, 2024, 'item-15.png', 1, 0, 'draft', '2026-10-10 14:38:30', '2026-12-05 19:16:34'),
	(16, 'test image', NULL, '<p>test image</p>', NULL, 'monochrome', '15x21 cm', 'amd', 0.00, 2026, 'Dragon+_29x21_grey_0001.png', 2, 1, 'draft', '2026-10-13 14:18:37', '2026-12-05 19:58:24'),
	(17, 'test 2', NULL, '<p>test 2</p>', NULL, 'multicolor', '21x15', 'amd', 0.00, 2025, 'Birds_21x15_blue_0001.png', 2, 1, 'draft', '2026-10-13 14:40:02', '2026-12-05 19:59:03'),
	(18, 'keyring Wolf-fine', 'Брелок "Волчок"', '<p>The Wolf-fine keyring.&nbsp;</p><p>Laser wood engraving.</p>', '<p>Картинка на брелоке сделана лазерным гравером.</p><p>Есть металлическое колечко для ключей.</p>', 'multicolor', '40x40 mm', 'amd', 0.00, 2026, 'base-2.jpg', 4, 1, 'active', '2026-10-30 11:09:38', '2026-12-05 14:22:38'),
	(19, 'test curr', NULL, '<p>test curr &amp; cost</p>', NULL, 'monochrome', '13x15 cm', 'amd', 32.11, 2026, '003-2.png', 5, 0, 'draft', '2026-11-15 12:03:13', '2026-12-03 14:16:20'),
	(20, 'Sport', 'Спорт', '<p>The Sport</p><p>on the kids arts show</p><p>by Misha A.</p>', '<p>Спорт</p><p>на выставке детских работ</p><p>Миша А.</p>', 'multicolor', '20х30 cm', 'amd', 100.00, 2026, '003-3.png', 3, 1, 'active', '2026-11-15 12:30:36', '2026-12-05 19:57:08'),
	(21, 'Game', 'Игра', '<p>The Game</p><p>on the kids arts show</p><p>by Misha A.</p>', '<p>Игра</p><p>на выставке детских работ</p><p>Миша А.</p>', 'multicolor', '20х30 cm', 'amd', 100.00, 2026, '_picture_1-1.png', 3, 1, 'active', '2026-11-15 12:54:44', '2026-12-05 19:53:42'),
	(22, 'Flowerbed', 'Клумба цветов', '<p><strong>Kid\'s art</strong></p><p>&nbsp;</p><p>The remarcable art</p><p>&nbsp;</p><p>by Misha A.</p>', '<p>Это прекрасная работа Миши А.</p>', 'multicolor', '21x30 cm', 'amd', 100.00, 2026, '_picture_3-2.png', 3, 1, 'active', '2026-11-15 14:04:24', '2026-12-05 14:23:58'),
	(23, 'Spring', 'Весна', '<p><strong>Spring</strong></p><p>&nbsp;</p><p>The remarcable art</p><p>&nbsp;</p><p>by Misha A.</p>', '<p>Весна</p><p>Замечательная работа</p><p>Миши А.</p>', 'multicolor', '21x31 cm', 'amd', 100.00, 2026, '_picture_2-2.png', 3, 0, 'active', '2026-11-15 14:06:27', '2026-12-05 14:01:24'),
	(24, 'Summer', 'Лето', '<p>Summer</p><p>&nbsp;</p><p>The remarcalble art</p><p>&nbsp;</p><p>by Misha A.</p>', '<p>Лето</p><p>Прекрасная работа</p><p>Миши А.</p>', 'multicolor', '21x31 cm', 'amd', 100.00, 2026, '_picture_1-1.png', 3, 1, 'active', '2026-11-15 14:08:15', '2026-12-05 13:58:35'),
	(25, 'test multi images', 'тест мульти карт', '<p>test multi images</p><p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut nesciunt voluptas nihil necessitatibus, consequuntur repellat est error aliquid veniam. Asperiores sapiente, a officia magni mollitia temporibus tenetur repellendus error nobis in maxime non voluptate quibusdam <strong>saepe officiis</strong>, laudantium illo quam. Et incidunt minima amet eos placeat quidem, quasi ducimus. Dolores omnis rerum eveniet nisi necessitatibus recusandae tempora officiis dolore vitae, accusantium id tempore autem, quae, quidem debitis pariatur error! Molestiae inventore tenetur asperiores aliquid harum deserunt nisi dolor error eaque at praesentium consequuntur sunt maxime minus, nulla quis et explicabo porro voluptates, dolore numquam minima deleniti. Adipisci doloribus deleniti ratione</p>', NULL, 'multicolor', '30x20', 'amd', 1000.00, 2026, NULL, 5, 0, 'draft', '2026-12-01 16:56:11', '2026-12-07 17:33:21'),
	(26, 'Drengir', 'Дренгир', '<p>multi images for Drengir scandi epic</p>', NULL, 'monochrome', '20x30 cm', 'amd', 0.00, 2026, NULL, 1, 1, 'active', '2026-12-02 10:30:42', '2026-12-05 19:14:54'),
	(27, 'Odinn', 'Один', '<p>multi images Odinn</p><p>Dolores omnis rerum eveniet nisi necessitatibus recusandae tempora officiis dolore vitae, accusantium id tempore autem, quae, quidem debitis pariatur error! Molestiae inventore tenetur asperiores aliquid harum deserunt nisi dolor error eaque at praesentium consequuntur sunt maxime minus, nulla quis et explicabo porro voluptates, dolore numquam minima deleniti. Adipisci doloribus deleniti ratione</p>', NULL, 'monochrome', '20x30', 'amd', 2000.00, 2026, NULL, 1, 1, 'active', '2026-12-02 10:47:55', '2026-12-05 19:14:26');

-- Дамп структуры для таблица epikimes.mails
CREATE TABLE IF NOT EXISTS `mails` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','active','close') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.mails: ~5 rows (приблизительно)
INSERT INTO `mails` (`id`, `user_id`, `username`, `email`, `description`, `status`, `created_at`, `updated_at`) VALUES
	(1, 1, 'avbmoons', 'avb_2@mail.ru', 'test text\r\nhere', 'close', '2026-10-19 12:30:20', '2026-11-03 11:26:08'),
	(2, 1, 'avbmoons', 'avb_2@mail.ru', '<p>another test text here</p><p>test pagination</p>', 'active', '2026-10-19 12:31:02', '2026-12-05 10:53:36'),
	(3, 1, 'avbmoons', 'avb_2@mail.ru', '<p>the new test text here</p>', 'close', '2026-10-19 12:35:34', '2026-12-09 17:52:20'),
	(4, 1, 'avbmoons', 'avb_2@mail.ru', 'other test\r\ntext\r\nhere', 'active', '2026-10-19 12:37:46', '2026-10-19 12:37:46'),
	(5, 1, 'avbmoons', 'avb_2@mail.ru', 'other\r\nother\r\ntest\r\ntext', 'close', '2026-10-19 12:41:46', '2026-10-19 13:57:26'),
	(6, 6, 'Vlad', 'vlad.test@test.co', 'test message from Vlad', 'close', '2026-10-30 11:25:03', '2026-10-30 11:26:17'),
	(7, 1, 'avbmoons', 'avb_2@mail.ru', '<p><i><strong>Hi there!</strong></i></p><p>the test message here</p><p>edit</p>', 'active', '2026-11-15 18:51:40', '2026-11-15 18:58:36'),
	(8, 1, 'avbmoons', 'avb_2@mail.ru', '<p>это тестовое письмо</p><p>сегодня сделана версия 1.0</p><p>заливаю в гит</p>', 'close', '2026-11-28 15:27:21', '2026-11-28 15:31:05');

-- Дамп структуры для таблица epikimes.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.migrations: ~20 rows (приблизительно)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
	(4, '2019_08_19_000000_create_failed_jobs_table', 1),
	(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(6, '2026_10_09_143040_create_categories_table', 1),
	(7, '2026_10_09_143226_create_items_table', 1),
	(8, '2026_10_09_143309_create_colors_table', 1),
	(9, '2026_10_10_111804_item_has_colors', 1),
	(10, '2026_10_15_162303_create_page_elements_table', 1),
	(11, '2026_10_15_181601_change_title_in_page_elements_table', 1),
	(12, '2026_10_18_120657_add_is_admin_column_to_users_table', 1),
	(13, '2026_10_18_121937_add_last_login_at_column_to_users_table', 1),
	(14, '2026_10_19_110042_create_mails_table', 1),
	(15, '2026_10_19_162921_create_notifications_table', 1),
	(16, '2026_11_15_103755_add_cost_column_to_items_table', 2),
	(17, '2026_11_16_140413_add_title_ru_column_to_page_elements_table', 3),
	(18, '2026_12_01_065140_create_item_images_table', 4),
	(19, '2026_12_05_124552_add_ru_translation_columns_to_categories_and_items', 5),
	(20, '2026_12_05_152955_add_title_ru_colomn_to_colors_table', 6),
	(21, '2026_12_09_180011_create_site_visits_table', 7);

-- Дамп структуры для таблица epikimes.notifications
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.notifications: ~19 rows (приблизительно)
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
	('0cad2ff7-f9d9-4259-9e9c-a0f10bdecc98', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 4, '{"title":"new template","message":"new template message"}', NULL, '2026-10-20 19:19:33', '2026-10-20 19:19:33'),
	('1ea72265-f27f-4a2b-8fd6-5a96fc35f9c1', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 3, '{"title":"Administrator\'s newslettertest subject all users","message":"The system message has been sent to the user"}', NULL, '2026-10-20 12:42:17', '2026-10-20 12:42:17'),
	('26a76d6a-76a4-404b-a9a1-84eb67a33099', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 2, '{"title":"hello","message":"hello vasya"}', NULL, '2026-11-03 11:28:29', '2026-11-03 11:28:29'),
	('59ee5e8b-0dc1-4885-89c4-173dd234a9fa', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 3, '{"title":"test real subject","message":"test real message"}', NULL, '2026-10-20 12:51:03', '2026-10-20 12:51:03'),
	('5e5cf0cc-812e-49f4-b254-ea3d41e4282c', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 1, '{"title":"new template","message":"new template message"}', NULL, '2026-10-20 19:19:33', '2026-10-20 19:19:33'),
	('663e31e1-b3c9-4c67-a2e9-f55861845444', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 3, '{"title":"Administrator\'s newslettertest subject for 3 users","message":"The system message has baan sent to the user"}', NULL, '2026-10-20 12:37:56', '2026-10-20 12:37:56'),
	('68f5bfae-a0c1-4805-a36b-d3fc23f5a8c3', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 2, '{"title":"Administrator\'s newslettertest subject all users","message":"The system message has been sent to the user"}', NULL, '2026-10-20 12:42:17', '2026-10-20 12:42:17'),
	('70c83493-3c80-45fa-8beb-63e89049c061', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 3, '{"title":"test 2","message":"test 2 message"}', NULL, '2026-10-20 16:29:58', '2026-10-20 16:29:58'),
	('832b55a0-4670-460e-8511-ca764cce360f', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 3, '{"title":"new template","message":"new template message"}', NULL, '2026-10-20 19:19:33', '2026-10-20 19:19:33'),
	('88b7f47c-0a2b-4848-ad76-5d15ca17b4a5', 'App\\Notifications\\WelcomeNotification', 'App\\Models\\User', 6, '{"subject":"Welcome to MyHobbyArts!","message":"UserVladregister.","user_id":6}', NULL, '2026-10-30 11:23:51', '2026-10-30 11:23:51'),
	('906b56b0-3be4-4080-bd8e-07c2155aaffb', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 1, '{"title":"Administrator\'s newslettertest subject all users","message":"The system message has been sent to the user"}', NULL, '2026-10-20 12:42:17', '2026-10-20 12:42:17'),
	('92e684bb-9ab3-48d5-9c67-f7d76c0b7853', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 4, '{"title":"Administrator\'s newslettertest subject all users","message":"The system message has been sent to the user"}', NULL, '2026-10-20 12:42:17', '2026-10-20 12:42:17'),
	('969bf60c-77d6-4ee6-82a0-db2ba73ad187', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 6, '{"title":"response to Vlad","message":"response to Vlad"}', NULL, '2026-10-30 11:29:10', '2026-10-30 11:29:10'),
	('9f8fe67c-81bf-4c1c-864a-ae54be9ac3b1', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 4, '{"title":"test editor","message":"<p>hi vanya<\\/p><p>the test for editor here<\\/p><p>me<\\/p>"}', NULL, '2026-11-15 19:03:51', '2026-11-15 19:03:51'),
	('bc204ec7-d051-4c74-8eb7-3a6bd2552198', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 5, '{"title":"new template","message":"new template message"}', NULL, '2026-10-20 19:19:33', '2026-10-20 19:19:33'),
	('e38ec8fe-8ee3-4eff-a60e-4ed28a7722c3', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 4, '{"title":"test 2","message":"test 2 message"}', NULL, '2026-10-20 16:29:59', '2026-10-20 16:29:59'),
	('e632edd1-f6ab-47c4-859e-c87b7a56ddf5', 'App\\Notifications\\WelcomeNotification', 'App\\Models\\User', 4, '{"subject":"Welcome to MyHobbyArts!","message":"UserVanya-testregister.","user_id":4}', NULL, '2026-10-19 16:37:37', '2026-10-19 16:37:37'),
	('e82ddfbe-a8c6-4643-b7ce-eec0279c3c16', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 2, '{"title":"Administrator\'s newslettertest subject for 3 users","message":"The system message has baan sent to the user"}', NULL, '2026-10-20 12:37:56', '2026-10-20 12:37:56'),
	('ee3a9a32-9386-4f19-9cce-5d3263bf128d', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 2, '{"title":"new template","message":"new template message"}', NULL, '2026-10-20 19:19:33', '2026-10-20 19:19:33'),
	('fcfb35e2-199b-4af6-848b-ad81790d7797', 'App\\Notifications\\AdminBroadcastNotification', 'App\\Models\\User', 5, '{"title":"test 2","message":"test 2 message"}', NULL, '2026-10-20 16:29:59', '2026-10-20 16:29:59');

-- Дамп структуры для таблица epikimes.page_elements
CREATE TABLE IF NOT EXISTS `page_elements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `element_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `title_ru` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#000000',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_elements_page_element_key_unique` (`page`,`element_key`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.page_elements: ~16 rows (приблизительно)
INSERT INTO `page_elements` (`id`, `page`, `element_key`, `title`, `title_ru`, `image_path`, `color`, `is_visible`, `created_at`, `updated_at`) VALUES
	(1, 'home', 'title_link_catalog', '<p>All arts catalog</p>', '<p>Все работы</p>', NULL, '#5A0402', 1, '2026-10-15 20:36:33', '2026-11-16 15:08:42'),
	(2, 'home', 'welcome_text', '<p><strong>Greetings, dear frends!&nbsp;</strong></p><p>Come share the inspiration sparkles&nbsp;</p><p>and take a look at my arts.</p>', '<p><strong>Приветствую вас, дорогие друзья!&nbsp;</strong></p><p>Заходите поделиться искрами вдохновения&nbsp;</p><p>и посмотрите мои работы.</p>', NULL, '#453B3A', 1, '2026-10-15 20:39:44', '2026-11-16 15:05:30'),
	(3, 'home', 'collage_img', NULL, NULL, 'collage.png', '#000000', 1, '2026-10-15 20:44:15', '2026-10-16 17:19:23'),
	(4, 'home', 'title_news', '<p>New arts</p>', '<p>Новые работы</p>', NULL, '#5A0402', 1, '2026-10-15 20:46:39', '2026-11-16 14:42:14'),
	(5, 'catalog', 'title_catalog', '<p>Arts catalog</p>', '<p>Каталог работ</p>', NULL, '#5A0402', 1, '2026-10-15 20:49:13', '2026-11-19 11:38:09'),
	(6, 'about', 'left_top_img', NULL, NULL, 'left-top.png', '#000000', 1, '2026-10-15 20:53:08', '2026-10-30 11:41:57'),
	(7, 'about', 'right_bottom_img', NULL, NULL, 'right-bottom.png', '#000000', 1, '2026-10-15 20:54:32', '2026-10-15 20:54:33'),
	(8, 'about', 'title_top', '<p>About My Arts</p>', '<p>О моих работах</p>', NULL, '#5A0402', 1, '2026-10-15 20:57:58', '2026-11-16 14:50:38'),
	(9, 'about', 'title_bottom', '<p>About Me</p>', '<p>Обо мне</p>', NULL, '#5A0402', 1, '2026-10-15 20:58:49', '2026-11-16 14:50:58'),
	(10, 'about', 'text_top', '<p><i><strong>Here the text about my arts</strong></i></p><p>Lorem, ipsum dolor sit amet consectetur adipisicing elit.&nbsp;</p><p>Dicta maxime voluptatum possimus, sunt eveniet atque ipsam saepe. Aut autem hic ea harum, sint vel repellendus necessitatibus sequi accusamus consequatur, ut alias est ipsam rerum qui cupiditate fuga reprehenderit dolor voluptas molestiae laborum?&nbsp;</p><p>Nostrum, error ipsa a expedita cum ullam dignissimos corporis deserunt, suscipit deleniti rem optio sapiente reiciendis incidunt sed natus laborum.&nbsp;</p><p>Quod consequatur cum neque dolorem eos magni distinctio est eveniet cumque, soluta repellendus. Nam dolorum itaque rem ipsa.</p><p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nostrum, error ipsa a expedita cum ullam dignissimos corporis deserunt, suscipit deleniti rem optio sapiente reiciendis incidunt sed natus laborum.&nbsp;</p><p>Dicta maxime voluptatum possimus.</p>', '<p><i><strong>Здесь текст о моих хобби</strong></i></p><p>Lorem, ipsum dolor sit amet consectetur adipisicing elit.&nbsp;</p><p>Dicta maxime voluptatum possimus, sunt eveniet atque ipsam saepe. Aut autem hic ea harum, sint vel repellendus necessitatibus sequi accusamus consequatur, ut alias est ipsam rerum qui cupiditate fuga reprehenderit dolor voluptas molestiae laborum?&nbsp;</p><p>Nostrum, error ipsa a expedita cum ullam dignissimos corporis deserunt, suscipit deleniti rem optio sapiente reiciendis incidunt sed natus laborum.&nbsp;</p><p>Quod consequatur cum neque dolorem eos magni distinctio est eveniet cumque, soluta repellendus. Nam dolorum itaque rem ipsa.</p><p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nostrum, error ipsa a expedita cum ullam dignissimos corporis deserunt, suscipit deleniti rem optio sapiente reiciendis incidunt sed natus laborum.&nbsp;</p><p>Dicta maxime voluptatum possimus.</p>', NULL, '#453B3A', 1, '2026-10-15 21:01:54', '2026-11-19 12:55:08'),
	(11, 'about', 'text_bottom', '<p><i><strong>Here the text about me&nbsp;</strong></i></p><p>Lorem ipsum, dolor sit amet consectetur adipisicing elit.&nbsp;</p><p>Quidem rem quasi fugit nam! Officiis itaque adipisci natus reprehenderit corporis ad debitis necessitatibus quibusdam nisi?</p><p>Quae, iusto. Modi officia nemo obcaecati qui optio tempore rem sed dignissimos id suscipit eius quaerat quia pariatur quisquam, itaque iste autem atque ullam excepturi vero tenetur.&nbsp;</p><p>Facere quibusdam quam architecto quidem est sunt nisi. Commodi alias ad iste.&nbsp;</p><p>Accusamus incidunt quidem eveniet, cum autem mollitia!</p><p>Modi officia nemo obcaecati qui optio tempore rem sed dignissimos id suscipit eius quaerat quia pariatur quisquam, itaque iste autem atque ullam excepturi vero tenetur.&nbsp;</p>', '<p><i><strong>Здесь текст обо мне</strong></i></p><p>Lorem ipsum, dolor sit amet consectetur adipisicing elit.&nbsp;</p><p>Quidem rem quasi fugit nam! Officiis itaque adipisci natus reprehenderit corporis ad debitis necessitatibus quibusdam nisi?</p><p>Quae, iusto. Modi officia nemo obcaecati qui optio tempore rem sed dignissimos id suscipit eius quaerat quia pariatur quisquam, itaque iste autem atque ullam excepturi vero tenetur.&nbsp;</p><p>Facere quibusdam quam architecto quidem est sunt nisi. Commodi alias ad iste.&nbsp;</p><p>Accusamus incidunt quidem eveniet, cum autem mollitia!</p><p>Modi officia nemo obcaecati qui optio tempore rem sed dignissimos id suscipit eius quaerat quia pariatur quisquam, itaque iste autem atque ullam excepturi vero tenetur.</p>', NULL, '#453B3A', 1, '2026-10-15 21:05:47', '2026-11-19 12:03:55'),
	(12, 'header', 'title_site', 'My Hobby Arts', NULL, NULL, '#5A0402', 1, '2026-10-15 21:24:10', '2026-11-15 09:18:44'),
	(13, 'footer', 'copyrights_owner', '<p>Owner</p>', '<p>Владелец</p>', NULL, '#453B3A', 1, '2026-10-15 21:29:51', '2026-11-16 14:51:55'),
	(14, 'footer', 'copyrights_years', '2026', NULL, NULL, '#453B3A', 1, '2026-10-15 21:30:38', '2026-10-15 21:30:38'),
	(15, 'footer', 'signature_img', NULL, NULL, 'signature.png', '#000000', 1, '2026-10-15 21:31:57', '2026-10-15 21:31:58'),
	(16, 'catalog', 'cost_field', '<p>Cost</p>', '<p>Цена</p>', NULL, '#c0271e', 1, '2026-11-15 13:01:53', '2026-12-05 11:23:02');

-- Дамп структуры для таблица epikimes.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.password_reset_tokens: ~0 rows (приблизительно)

-- Дамп структуры для таблица epikimes.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.personal_access_tokens: ~0 rows (приблизительно)

-- Дамп структуры для таблица epikimes.site_visits
CREATE TABLE IF NOT EXISTS `site_visits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `visit_date` date NOT NULL,
  `visit_count` bigint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_visits_visit_date_unique` (`visit_date`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.site_visits: ~0 rows (приблизительно)
INSERT INTO `site_visits` (`id`, `visit_date`, `visit_count`) VALUES
	(1, '2026-12-09', 1),
	(2, '2026-12-10', 1);

-- Дамп структуры для таблица epikimes.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `is_admin` enum('guest','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'guest',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Дамп данных таблицы epikimes.users: ~8 rows (приблизительно)
INSERT INTO `users` (`id`, `is_admin`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`, `last_login_at`) VALUES
	(1, 'admin', 'avbmoons', 'avb_2@mail.ru', NULL, '$2y$10$8sEopIzZLtoFW1uiKHgkyedk8laI6sR7Hw44d9piniQ2XTX8vOPxC', NULL, NULL, NULL, 'FaQkQNldlRkeJPJtkcAs3CaPqwlLomIqgIwGmcJ2XkXk7X50voMaXGduMOOq', '2026-10-18 13:50:10', '2026-12-10 09:05:33', '2026-12-10 09:05:33'),
	(2, 'guest', 'Vasya-test', 'vasya.test@test.co', NULL, '$2y$10$2vVSIJsibT7Towfi58mnAOsFPTyKO9aGusEjHQjThM36ToHrZLWYW', NULL, NULL, NULL, NULL, '2026-10-19 16:09:03', '2026-12-05 11:10:07', '2026-10-19 16:09:04'),
	(3, 'guest', 'Manya', 'manya.test@test.co', NULL, '$2y$10$AhVvRHtjzVBrc4fTAm8PKuZXoVGIAIOu2leBBYOn98v6r0GvzJnyC', NULL, NULL, NULL, NULL, '2026-10-19 16:17:50', '2026-11-28 09:48:12', '2026-11-28 09:48:12'),
	(4, 'guest', 'Vanya-test', 'vanya.test@test.co', NULL, '$2y$10$4bBTt4/KN1JR66DmQDgb1O7HCDcl4uGR6xns2a0rHyB7rBTJ.GFn2', NULL, NULL, NULL, NULL, '2026-10-19 16:37:35', '2026-10-19 16:37:37', '2026-10-19 16:37:37'),
	(5, 'guest', 'Kolya-test', 'kolya.test@test.co', NULL, '$2y$10$nVhvMyJ.FSZowmQK00CN9.p.t.nTcnhe5.HU4QDDlcVCg6ruNPD2i', NULL, NULL, NULL, NULL, '2026-10-20 11:34:56', '2026-10-20 11:34:58', '2026-10-20 11:34:58'),
	(6, 'guest', 'Vlad', 'vlad.test@test.co', NULL, '$2y$10$KZKRCCQdBAYobjoD8jqpvezFYUWqf912qHVv83unH06jJEOvK9Gxy', NULL, NULL, NULL, NULL, '2026-10-30 11:23:41', '2026-10-30 11:34:02', '2026-10-30 11:34:02'),
	(7, 'guest', 'Bonya', 'bonya.test@test.co', NULL, '$2y$10$lg1sNOCwDPYJjIktRtgynOgtV96YXli8oxIQJMzJCUABKVvljeSL.', NULL, NULL, NULL, 'LdA63TVdgSfaNgY4CP8AMfE53YfLBX4N6mmdGFfAuLy7OcWtq6YRHiJlhXgE', '2026-11-28 10:24:25', '2026-11-28 15:12:32', '2026-11-28 15:12:32'),
	(8, 'admin', 'Sonya', 'sonya.test@test.co', NULL, '$2y$10$PMtx2tB0.bqGTO5qmp0SVe.VN2r.Jn0JRAHAgwAvLg.gprsDquJvW', NULL, NULL, NULL, 'T4Y7q8hIscSNPK9NbDnqB9mouDNNW3uErkyNXnyi3uXjIdB76DIUzVhhqJu6', '2026-11-28 10:29:39', '2026-11-28 16:05:22', '2026-11-28 16:05:22');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
