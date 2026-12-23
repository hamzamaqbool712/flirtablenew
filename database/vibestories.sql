-- MySQL dump 10.13  Distrib 26.10.0, for macos27.0 (arm64)
--
-- Host: 127.0.0.1    Database: vibestories
-- ------------------------------------------------------
-- Server version	9.7.4

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup 
--

SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ 'f5b193a4-1d56-11f1-b531-bfc8ac071e81:1-99740';

--
-- Table structure for table `admin_audit_logs`
--

DROP TABLE IF EXISTS `admin_audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `auditable_id` bigint unsigned DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_audit_logs_admin_id_foreign` (`admin_id`),
  KEY `admin_audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`),
  CONSTRAINT `admin_audit_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_audit_logs`
--

LOCK TABLES `admin_audit_logs` WRITE;
/*!40000 ALTER TABLE `admin_audit_logs` DISABLE KEYS */;
INSERT INTO `admin_audit_logs` VALUES (1,10,'settings.updated',NULL,NULL,'{\"keys\": [\"general_site_name\", \"general_contact_email\", \"general_site_url\", \"general_timezone\", \"general_currency\", \"general_date_format\", \"email_smtp_host\", \"email_smtp_port\", \"email_smtp_username\", \"email_smtp_password\", \"email_smtp_encryption\", \"email_sender_name\", \"email_sender_email\", \"stripe_publishable_key\", \"stripe_secret_key\", \"stripe_webhook_secret\", \"stripe_environment\", \"stripe_webhook_url\", \"security_registration\", \"security_session_timeout\", \"security_password_length\", \"security_login_protection\", \"security_2fa\", \"security_rate_limiting\", \"legal_terms\", \"legal_privacy\", \"legal_guidelines\", \"legal_age_restriction\", \"legal_content_warning\"]}','127.0.0.1','2026-12-23 11:46:53','2026-12-23 11:46:53'),(2,10,'settings.updated',NULL,NULL,'{\"keys\": [\"general_site_name\", \"general_contact_email\", \"general_site_url\", \"general_timezone\", \"general_currency\", \"general_date_format\", \"email_smtp_host\", \"email_smtp_port\", \"email_smtp_username\", \"email_smtp_password\", \"email_smtp_encryption\", \"email_sender_name\", \"email_sender_email\", \"stripe_publishable_key\", \"stripe_secret_key\", \"stripe_webhook_secret\", \"stripe_environment\", \"stripe_webhook_url\", \"security_registration\", \"security_session_timeout\", \"security_password_length\", \"security_login_protection\", \"security_2fa\", \"security_rate_limiting\", \"legal_terms\", \"legal_privacy\", \"legal_guidelines\", \"legal_age_restriction\", \"legal_content_warning\"]}','127.0.0.1','2026-12-23 12:03:59','2026-12-23 12:03:59'),(3,10,'settings.updated',NULL,NULL,'{\"keys\": [\"general_site_name\", \"general_contact_email\", \"general_site_url\", \"general_timezone\", \"general_currency\", \"general_date_format\", \"email_smtp_host\", \"email_smtp_port\", \"email_smtp_username\", \"email_smtp_password\", \"email_smtp_encryption\", \"email_sender_name\", \"email_sender_email\", \"stripe_publishable_key\", \"stripe_secret_key\", \"stripe_webhook_secret\", \"stripe_environment\", \"stripe_webhook_url\", \"security_registration\", \"security_session_timeout\", \"security_password_length\", \"security_login_protection\", \"security_2fa\", \"security_rate_limiting\", \"legal_terms\", \"legal_privacy\", \"legal_guidelines\", \"legal_age_restriction\", \"legal_content_warning\"]}','127.0.0.1','2026-12-23 12:04:30','2026-12-23 12:04:30'),(4,10,'settings.updated',NULL,NULL,'{\"keys\": [\"general_site_name\", \"general_contact_email\", \"general_site_url\", \"general_timezone\", \"general_currency\", \"general_date_format\", \"email_smtp_host\", \"email_smtp_port\", \"email_smtp_username\", \"email_smtp_password\", \"email_smtp_encryption\", \"email_sender_name\", \"email_sender_email\", \"stripe_publishable_key\", \"stripe_secret_key\", \"stripe_webhook_secret\", \"stripe_environment\", \"stripe_webhook_url\", \"security_registration\", \"security_session_timeout\", \"security_password_length\", \"security_login_protection\", \"security_2fa\", \"security_rate_limiting\", \"legal_terms\", \"legal_privacy\", \"legal_guidelines\", \"legal_age_restriction\", \"legal_content_warning\"]}','127.0.0.1','2026-12-23 12:07:04','2026-12-23 12:07:04'),(5,10,'settings.updated',NULL,NULL,'{\"keys\": [\"general_site_name\", \"general_contact_email\", \"general_site_url\", \"general_timezone\", \"general_currency\", \"general_date_format\", \"image_library_max_file_size_mb\", \"image_library_max_batch_count\", \"email_smtp_host\", \"email_smtp_port\", \"email_smtp_username\", \"email_smtp_password\", \"email_smtp_encryption\", \"email_sender_name\", \"email_sender_email\", \"stripe_publishable_key\", \"stripe_secret_key\", \"stripe_webhook_secret\", \"stripe_environment\", \"stripe_webhook_url\", \"security_registration\", \"security_session_timeout\", \"security_password_length\", \"security_login_protection\", \"security_2fa\", \"security_rate_limiting\", \"legal_terms\", \"legal_privacy\", \"legal_guidelines\", \"legal_age_restriction\", \"legal_content_warning\"]}','127.0.0.1','2026-12-23 14:12:14','2026-12-23 14:12:14'),(6,10,'settings.updated',NULL,NULL,'{\"keys\": [\"general_site_name\", \"general_contact_email\", \"general_site_url\", \"general_timezone\", \"general_currency\", \"general_date_format\", \"image_library_max_file_size_mb\", \"image_library_max_batch_count\", \"email_smtp_host\", \"email_smtp_port\", \"email_smtp_username\", \"email_smtp_password\", \"email_smtp_encryption\", \"email_sender_name\", \"email_sender_email\", \"stripe_publishable_key\", \"stripe_secret_key\", \"stripe_webhook_secret\", \"stripe_environment\", \"stripe_webhook_url\", \"security_registration\", \"security_session_timeout\", \"security_password_length\", \"security_login_protection\", \"security_2fa\", \"security_rate_limiting\", \"legal_terms\", \"legal_privacy\", \"legal_guidelines\", \"legal_age_restriction\", \"legal_content_warning\"]}','127.0.0.1','2026-12-23 15:14:53','2026-12-23 15:14:53');
/*!40000 ALTER TABLE `admin_audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `analytics_events`
--

DROP TABLE IF EXISTS `analytics_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `analytics_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `profile_user_id` bigint unsigned DEFAULT NULL,
  `story_id` bigint unsigned DEFAULT NULL,
  `event_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `session_id` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `analytics_events_user_id_foreign` (`user_id`),
  KEY `analytics_events_event_type_created_at_index` (`event_type`,`created_at`),
  KEY `analytics_events_profile_user_id_created_at_index` (`profile_user_id`,`created_at`),
  KEY `analytics_events_story_id_created_at_index` (`story_id`,`created_at`),
  KEY `analytics_events_event_type_index` (`event_type`),
  KEY `analytics_events_session_id_index` (`session_id`),
  KEY `analytics_events_country_index` (`country`),
  KEY `analytics_events_country_code_index` (`country_code`),
  CONSTRAINT `analytics_events_profile_user_id_foreign` FOREIGN KEY (`profile_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `analytics_events_story_id_foreign` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `analytics_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=204 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `analytics_events`
--

LOCK TABLES `analytics_events` WRITE;
/*!40000 ALTER TABLE `analytics_events` DISABLE KEYS */;
INSERT INTO `analytics_events` VALUES (1,10,13,NULL,'profile_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 09:38:28','2026-12-23 09:38:28'),(2,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/discover/13','127.0.0.1','2026-12-23 09:38:28','2026-12-23 09:38:28'),(3,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/chat/13','127.0.0.1','2026-12-23 09:38:30','2026-12-23 09:38:30'),(4,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/profile','127.0.0.1','2026-12-23 09:38:39','2026-12-23 09:38:39'),(5,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/settings','127.0.0.1','2026-12-23 09:38:41','2026-12-23 09:38:41'),(6,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/','127.0.0.1','2026-12-23 09:38:50','2026-12-23 09:38:50'),(7,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/premium','127.0.0.1','2026-12-23 09:39:03','2026-12-23 09:39:03'),(8,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/discover','127.0.0.1','2026-12-23 09:40:11','2026-12-23 09:40:11'),(9,10,13,NULL,'profile_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 09:40:12','2026-12-23 09:40:12'),(10,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/discover/13','127.0.0.1','2026-12-23 09:40:12','2026-12-23 09:40:12'),(11,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/profile','127.0.0.1','2026-12-23 09:40:19','2026-12-23 09:40:19'),(12,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/settings','127.0.0.1','2026-12-23 09:40:26','2026-12-23 09:40:26'),(13,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/','127.0.0.1','2026-12-23 09:41:53','2026-12-23 09:41:53'),(14,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/stories/building-a-deeper-us','127.0.0.1','2026-12-23 09:41:55','2026-12-23 09:41:55'),(15,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/submit-story','127.0.0.1','2026-12-23 09:42:00','2026-12-23 09:42:00'),(16,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/','127.0.0.1','2026-12-23 09:44:05','2026-12-23 09:44:05'),(17,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/','127.0.0.1','2026-12-23 09:49:40','2026-12-23 09:49:40'),(18,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/video-calls','127.0.0.1','2026-12-23 09:49:42','2026-12-23 09:49:42'),(19,10,13,NULL,'profile_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 09:49:44','2026-12-23 09:49:44'),(20,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/video-calls/13','127.0.0.1','2026-12-23 09:49:44','2026-12-23 09:49:44'),(21,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/chat/13','127.0.0.1','2026-12-23 09:49:46','2026-12-23 09:49:46'),(22,10,13,NULL,'profile_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 09:49:50','2026-12-23 09:49:50'),(23,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'desktop','/discover/13','127.0.0.1','2026-12-23 09:49:50','2026-12-23 09:49:50'),(24,10,13,NULL,'profile_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 10:05:30','2026-12-23 10:05:30'),(25,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/discover/13','127.0.0.1','2026-12-23 10:05:30','2026-12-23 10:05:30'),(26,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:05:32','2026-12-23 10:05:32'),(27,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 10:05:35','2026-12-23 10:05:35'),(28,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/premium','127.0.0.1','2026-12-23 10:05:36','2026-12-23 10:05:36'),(29,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:05:38','2026-12-23 10:05:38'),(30,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/premium','127.0.0.1','2026-12-23 10:05:39','2026-12-23 10:05:39'),(31,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:06:10','2026-12-23 10:06:10'),(32,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/premium','127.0.0.1','2026-12-23 10:06:16','2026-12-23 10:06:16'),(33,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 10:06:17','2026-12-23 10:06:17'),(34,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 10:16:50','2026-12-23 10:16:50'),(35,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 10:17:51','2026-12-23 10:17:51'),(36,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/settings','127.0.0.1','2026-12-23 10:17:53','2026-12-23 10:17:53'),(37,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/settings','127.0.0.1','2026-12-23 10:18:06','2026-12-23 10:18:06'),(38,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:18:08','2026-12-23 10:18:08'),(39,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:18:10','2026-12-23 10:18:10'),(40,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 10:18:11','2026-12-23 10:18:11'),(41,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:18:47','2026-12-23 10:18:47'),(42,10,NULL,NULL,'chat_click','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:18:52','2026-12-23 10:18:52'),(43,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/chat/13','127.0.0.1','2026-12-23 10:18:52','2026-12-23 10:18:52'),(44,10,13,NULL,'profile_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 10:19:29','2026-12-23 10:19:29'),(45,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/discover/13','127.0.0.1','2026-12-23 10:19:29','2026-12-23 10:19:29'),(46,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 10:20:58','2026-12-23 10:20:58'),(47,10,13,NULL,'profile_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 10:21:23','2026-12-23 10:21:23'),(48,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/discover/13','127.0.0.1','2026-12-23 10:21:23','2026-12-23 10:21:23'),(49,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 10:21:28','2026-12-23 10:21:28'),(50,10,NULL,NULL,'chat_click','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 10:22:02','2026-12-23 10:22:02'),(51,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/chat/13','127.0.0.1','2026-12-23 10:22:02','2026-12-23 10:22:02'),(52,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/chat/13','127.0.0.1','2026-12-23 10:22:45','2026-12-23 10:22:45'),(53,10,13,NULL,'profile_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 10:22:47','2026-12-23 10:22:47'),(54,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/discover/13','127.0.0.1','2026-12-23 10:22:47','2026-12-23 10:22:47'),(55,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/admin/submit-story','127.0.0.1','2026-12-23 10:29:14','2026-12-23 10:29:14'),(56,10,NULL,NULL,'page_view','Nhx5IYdUfNkZNWB3OF8XgGatCHzX8LGcOQ4kLEeI',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:34:22','2026-12-23 10:34:22'),(57,NULL,NULL,NULL,'page_view','sltKGpdHChljVsuoYAg9QlPuC47PDey1wfoVgI7t',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:40:01','2026-12-23 10:40:01'),(58,NULL,NULL,NULL,'page_view','sltKGpdHChljVsuoYAg9QlPuC47PDey1wfoVgI7t',NULL,'','desktop','/register','127.0.0.1','2026-12-23 10:40:06','2026-12-23 10:40:06'),(59,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/complete-profile','127.0.0.1','2026-12-23 10:40:24','2026-12-23 10:40:24'),(60,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/admin/login','127.0.0.1','2026-12-23 10:48:00','2026-12-23 10:48:00'),(61,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/complete-profile','127.0.0.1','2026-12-23 10:48:05','2026-12-23 10:48:05'),(62,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/','127.0.0.1','2026-12-23 10:49:00','2026-12-23 10:49:00'),(63,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/submissions','127.0.0.1','2026-12-23 10:50:19','2026-12-23 10:50:19'),(64,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 10:50:27','2026-12-23 10:50:27'),(65,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 10:50:30','2026-12-23 10:50:30'),(66,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/premium','127.0.0.1','2026-12-23 10:50:33','2026-12-23 10:50:33'),(67,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/submissions','127.0.0.1','2026-12-23 10:50:36','2026-12-23 10:50:36'),(68,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/submissions','127.0.0.1','2026-12-23 10:57:23','2026-12-23 10:57:23'),(69,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 10:57:25','2026-12-23 10:57:25'),(70,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 10:57:29','2026-12-23 10:57:29'),(71,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 10:57:31','2026-12-23 10:57:31'),(72,14,NULL,NULL,'video_call_click','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 10:57:35','2026-12-23 10:57:35'),(73,14,13,NULL,'profile_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 10:57:35','2026-12-23 10:57:35'),(74,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls/13','127.0.0.1','2026-12-23 10:57:35','2026-12-23 10:57:35'),(75,14,13,NULL,'profile_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 10:58:27','2026-12-23 10:58:27'),(76,14,NULL,NULL,'video_call_click','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 10:58:27','2026-12-23 10:58:27'),(77,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls/13','127.0.0.1','2026-12-23 10:58:27','2026-12-23 10:58:27'),(78,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/chat','127.0.0.1','2026-12-23 10:58:48','2026-12-23 10:58:48'),(79,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 10:58:52','2026-12-23 10:58:52'),(80,14,NULL,NULL,'video_call_click','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 10:58:54','2026-12-23 10:58:54'),(81,14,13,NULL,'profile_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 10:58:54','2026-12-23 10:58:54'),(82,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls/13','127.0.0.1','2026-12-23 10:58:54','2026-12-23 10:58:54'),(83,14,NULL,NULL,'chat_click','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls/13','127.0.0.1','2026-12-23 10:58:55','2026-12-23 10:58:55'),(84,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/chat/13','127.0.0.1','2026-12-23 10:58:56','2026-12-23 10:58:56'),(85,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/','127.0.0.1','2026-12-23 11:17:15','2026-12-23 11:17:15'),(86,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/','127.0.0.1','2026-12-23 11:17:16','2026-12-23 11:17:16'),(87,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/categories/discovery','127.0.0.1','2026-12-23 11:18:50','2026-12-23 11:18:50'),(88,14,NULL,9,'story_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,NULL,'web','stories/unspoken-signals','127.0.0.1','2026-12-23 11:18:55','2026-12-23 11:18:55'),(89,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/stories/unspoken-signals','127.0.0.1','2026-12-23 11:18:56','2026-12-23 11:18:56'),(90,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/categories/relationships','127.0.0.1','2026-12-23 11:18:58','2026-12-23 11:18:58'),(91,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/categories/relationships','127.0.0.1','2026-12-23 11:20:36','2026-12-23 11:20:36'),(92,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/','127.0.0.1','2026-12-23 11:20:53','2026-12-23 11:20:53'),(93,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 11:20:58','2026-12-23 11:20:58'),(94,14,13,NULL,'profile_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 11:21:43','2026-12-23 11:21:43'),(95,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/discover/13','127.0.0.1','2026-12-23 11:21:44','2026-12-23 11:21:44'),(96,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 11:22:08','2026-12-23 11:22:08'),(97,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 11:23:11','2026-12-23 11:23:11'),(98,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:23:21','2026-12-23 11:23:21'),(99,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 11:27:14','2026-12-23 11:27:14'),(100,14,13,NULL,'profile_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 11:27:15','2026-12-23 11:27:15'),(101,14,NULL,NULL,'video_call_click','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 11:27:16','2026-12-23 11:27:16'),(102,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls/13','127.0.0.1','2026-12-23 11:27:16','2026-12-23 11:27:16'),(103,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 11:27:54','2026-12-23 11:27:54'),(104,14,NULL,NULL,'video_call_click','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 11:28:00','2026-12-23 11:28:00'),(105,14,13,NULL,'profile_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 11:28:00','2026-12-23 11:28:00'),(106,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/video-calls/13','127.0.0.1','2026-12-23 11:28:00','2026-12-23 11:28:00'),(107,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:28:10','2026-12-23 11:28:10'),(108,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:28:21','2026-12-23 11:28:21'),(109,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:29:22','2026-12-23 11:29:22'),(110,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:29:31','2026-12-23 11:29:31'),(111,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:33:50','2026-12-23 11:33:50'),(112,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:35:59','2026-12-23 11:35:59'),(113,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:36:06','2026-12-23 11:36:06'),(114,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:36:13','2026-12-23 11:36:13'),(115,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:36:22','2026-12-23 11:36:22'),(116,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:36:26','2026-12-23 11:36:26'),(117,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:37:35','2026-12-23 11:37:35'),(118,14,13,NULL,'profile_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 11:37:55','2026-12-23 11:37:55'),(119,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/discover/13','127.0.0.1','2026-12-23 11:37:55','2026-12-23 11:37:55'),(120,14,NULL,NULL,'page_view','8LHTrNkGI1f77m4ftXWWQvuAxpHgSTCqHq7DbFCV',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:40:56','2026-12-23 11:40:56'),(121,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 11:46:59','2026-12-23 11:46:59'),(122,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 11:47:01','2026-12-23 11:47:01'),(123,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/admin/submit-story','127.0.0.1','2026-12-23 11:48:07','2026-12-23 11:48:07'),(124,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/premium','127.0.0.1','2026-12-23 11:58:27','2026-12-23 11:58:27'),(125,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 11:58:28','2026-12-23 11:58:28'),(126,10,NULL,NULL,'video_call_click','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 11:58:30','2026-12-23 11:58:30'),(127,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 11:58:30','2026-12-23 11:58:30'),(128,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls/14','127.0.0.1','2026-12-23 11:58:30','2026-12-23 11:58:30'),(129,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 11:58:47','2026-12-23 11:58:47'),(130,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 12:01:13','2026-12-23 12:01:13'),(131,10,NULL,NULL,'video_call_click','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 12:01:18','2026-12-23 12:01:18'),(132,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 12:01:19','2026-12-23 12:01:19'),(133,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls/14','127.0.0.1','2026-12-23 12:01:19','2026-12-23 12:01:19'),(134,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 12:03:28','2026-12-23 12:03:28'),(135,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls/14','127.0.0.1','2026-12-23 12:03:28','2026-12-23 12:03:28'),(136,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 12:03:32','2026-12-23 12:03:32'),(137,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/admin/submit-story','127.0.0.1','2026-12-23 12:03:45','2026-12-23 12:03:45'),(138,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls','127.0.0.1','2026-12-23 12:04:04','2026-12-23 12:04:04'),(139,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:04:05','2026-12-23 12:04:05'),(140,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:04:34','2026-12-23 12:04:34'),(141,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:06:59','2026-12-23 12:06:59'),(142,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:07:08','2026-12-23 12:07:08'),(143,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:07:21','2026-12-23 12:07:21'),(144,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:23:47','2026-12-23 12:23:47'),(145,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/premium','127.0.0.1','2026-12-23 12:24:00','2026-12-23 12:24:00'),(146,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 12:24:11','2026-12-23 12:24:11'),(147,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 12:24:41','2026-12-23 12:24:41'),(148,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover/14','127.0.0.1','2026-12-23 12:24:41','2026-12-23 12:24:41'),(149,10,NULL,NULL,'video_call_click','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover/14','127.0.0.1','2026-12-23 12:24:46','2026-12-23 12:24:46'),(150,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 12:24:46','2026-12-23 12:24:46'),(151,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls/14','127.0.0.1','2026-12-23 12:24:47','2026-12-23 12:24:47'),(152,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 12:31:02','2026-12-23 12:31:02'),(153,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/video-calls/14','127.0.0.1','2026-12-23 12:31:03','2026-12-23 12:31:03'),(154,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/premium','127.0.0.1','2026-12-23 12:31:53','2026-12-23 12:31:53'),(155,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:31:54','2026-12-23 12:31:54'),(156,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 12:42:50','2026-12-23 12:42:50'),(157,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover/14','127.0.0.1','2026-12-23 12:42:50','2026-12-23 12:42:50'),(158,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 12:42:53','2026-12-23 12:42:53'),(159,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:54:09','2026-12-23 12:54:09'),(160,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 12:54:20','2026-12-23 12:54:20'),(161,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/profile','127.0.0.1','2026-12-23 12:54:23','2026-12-23 12:54:23'),(162,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 12:54:37','2026-12-23 12:54:37'),(163,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/chat','127.0.0.1','2026-12-23 12:54:42','2026-12-23 12:54:42'),(164,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/chat','127.0.0.1','2026-12-23 12:54:52','2026-12-23 12:54:52'),(165,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/chat','127.0.0.1','2026-12-23 13:07:35','2026-12-23 13:07:35'),(166,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 13:07:39','2026-12-23 13:07:39'),(167,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 13:13:47','2026-12-23 13:13:47'),(168,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 13:13:51','2026-12-23 13:13:51'),(169,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover/14','127.0.0.1','2026-12-23 13:13:52','2026-12-23 13:13:52'),(170,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 13:33:25','2026-12-23 13:33:25'),(171,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover/14','127.0.0.1','2026-12-23 13:33:25','2026-12-23 13:33:25'),(172,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/chat','127.0.0.1','2026-12-23 13:42:07','2026-12-23 13:42:07'),(173,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 13:42:11','2026-12-23 13:42:11'),(174,10,NULL,NULL,'chat_click','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 13:42:13','2026-12-23 13:42:13'),(175,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/chat/14','127.0.0.1','2026-12-23 13:42:13','2026-12-23 13:42:13'),(176,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 13:43:02','2026-12-23 13:43:02'),(177,10,NULL,1,'story_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web','stories/the-weekend-that-changed-everything','127.0.0.1','2026-12-23 13:53:07','2026-12-23 13:53:07'),(178,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/stories/the-weekend-that-changed-everything','127.0.0.1','2026-12-23 13:53:07','2026-12-23 13:53:07'),(179,10,NULL,18,'story_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web','stories/the-trip-that-brought-us-closer','127.0.0.1','2026-12-23 13:53:09','2026-12-23 13:53:09'),(180,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/stories/the-trip-that-brought-us-closer','127.0.0.1','2026-12-23 13:53:09','2026-12-23 13:53:09'),(181,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 13:53:16','2026-12-23 13:53:16'),(182,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/admin/submit-story','127.0.0.1','2026-12-23 14:20:46','2026-12-23 14:20:46'),(183,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 14:34:21','2026-12-23 14:34:21'),(184,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 14:46:08','2026-12-23 14:46:08'),(185,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 14:46:27','2026-12-23 14:46:27'),(186,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 15:03:14','2026-12-23 15:03:14'),(187,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 15:03:38','2026-12-23 15:03:38'),(188,10,14,NULL,'profile_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,NULL,'web',NULL,'127.0.0.1','2026-12-23 15:03:39','2026-12-23 15:03:39'),(189,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover/14','127.0.0.1','2026-12-23 15:03:40','2026-12-23 15:03:40'),(190,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/discover','127.0.0.1','2026-12-23 15:04:13','2026-12-23 15:04:13'),(191,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 15:07:24','2026-12-23 15:07:24'),(192,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 15:07:46','2026-12-23 15:07:46'),(193,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/submit-story','127.0.0.1','2026-12-23 15:07:54','2026-12-23 15:07:54'),(194,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 15:10:42','2026-12-23 15:10:42'),(195,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/stories','127.0.0.1','2026-12-23 15:11:53','2026-12-23 15:11:53'),(196,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 15:11:57','2026-12-23 15:11:57'),(197,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/categories/marriage','127.0.0.1','2026-12-23 15:12:03','2026-12-23 15:12:03'),(198,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 15:12:06','2026-12-23 15:12:06'),(199,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/info/privacy','127.0.0.1','2026-12-23 15:14:40','2026-12-23 15:14:40'),(200,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 15:14:58','2026-12-23 15:14:58'),(201,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/info/privacy','127.0.0.1','2026-12-23 15:15:00','2026-12-23 15:15:00'),(202,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/info/privacy','127.0.0.1','2026-12-23 15:27:24','2026-12-23 15:27:24'),(203,10,NULL,NULL,'page_view','dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',NULL,'','desktop','/','127.0.0.1','2026-12-23 15:27:34','2026-12-23 15:27:34');
/*!40000 ALTER TABLE `analytics_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('vibestories-cache-5c785c036466adea360111aa28563bfd556b5fba','i:3;',1798040461),('vibestories-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1798040461;',1798040461),('vibestories-cache-b1d5781111d84f7b3fe45a0852e59758cd7a87e5','i:2;',1798057704),('vibestories-cache-b1d5781111d84f7b3fe45a0852e59758cd7a87e5:timer','i:1798057704;',1798057704),('vibestories-cache-bd307a3ec329e10a2cff8fb87480823da114f8f4','i:1;',1798028290),('vibestories-cache-bd307a3ec329e10a2cff8fb87480823da114f8f4:timer','i:1798028290;',1798028290),('vibestories-cache-fa35e192121eabf3dabf9f5ea6abdbcbc107ac3b','i:1;',1798044226),('vibestories-cache-fa35e192121eabf3dabf9f5ea6abdbcbc107ac3b:timer','i:1798044226;',1798044226);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Romance','romance','Heartfelt stories about love, attraction, and unforgettable moments.','c1','2026-12-22 10:44:01','2026-12-22 10:44:01'),(2,'Dating','dating','Real experiences, first dates, and everything that comes with getting to know someone.','c2','2026-12-22 10:44:01','2026-12-22 10:44:01'),(3,'Confessions','confessions','Honest, personal confessions people rarely say out loud.','c3','2026-12-22 10:44:01','2026-12-22 10:44:01'),(4,'Relationships','relationships','The ups, downs, and real-life lessons from modern relationships.','c4','2026-12-22 10:44:01','2026-12-22 10:44:01'),(5,'Adult Advice','adult-advice','Open, judgment-free advice on love, dating, intimacy, and personal life.','c5','2026-12-22 10:44:01','2026-12-22 10:44:01'),(6,'Long-Distance Love','long-distance-love','Stories of love, trust, and keeping the connection strong across the miles.','c6','2026-12-22 10:44:01','2026-12-22 10:44:01'),(7,'Marriage','marriage','Long-term love, intimacy, and rediscovery.','marriage','2026-12-22 10:44:01','2026-12-22 10:44:01'),(8,'Encounters','encounters','Memorable meetings that leave a lasting impression.','encounters','2026-12-22 10:44:01','2026-12-22 10:44:01'),(9,'Discovery','discovery','Exploring curiosity and self-awareness.','discovery','2026-12-22 10:44:01','2026-12-22 10:44:01'),(10,'Connection','connection','Stories about chemistry, trust, and deepening bonds.','connection','2026-12-22 10:44:01','2026-12-22 10:44:01'),(11,'travel','travel','travel','lake','2026-12-23 14:12:12','2026-12-23 14:12:12');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_access_logs`
--

DROP TABLE IF EXISTS `contact_access_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_access_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `owner_id` bigint unsigned NOT NULL,
  `viewer_id` bigint unsigned NOT NULL,
  `method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_access_logs_viewer_id_foreign` (`viewer_id`),
  KEY `contact_access_logs_owner_id_viewer_id_index` (`owner_id`,`viewer_id`),
  CONSTRAINT `contact_access_logs_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `contact_access_logs_viewer_id_foreign` FOREIGN KEY (`viewer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_access_logs`
--

LOCK TABLES `contact_access_logs` WRITE;
/*!40000 ALTER TABLE `contact_access_logs` DISABLE KEYS */;
INSERT INTO `contact_access_logs` VALUES (1,13,10,'whatsapp','2026-12-23 08:28:30','2026-12-23 08:28:30');
/*!40000 ALTER TABLE `contact_access_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_blocks`
--

DROP TABLE IF EXISTS `contact_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_blocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `blocker_id` bigint unsigned NOT NULL,
  `blocked_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contact_blocks_blocker_id_blocked_id_unique` (`blocker_id`,`blocked_id`),
  KEY `contact_blocks_blocked_id_foreign` (`blocked_id`),
  CONSTRAINT `contact_blocks_blocked_id_foreign` FOREIGN KEY (`blocked_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `contact_blocks_blocker_id_foreign` FOREIGN KEY (`blocker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_blocks`
--

LOCK TABLES `contact_blocks` WRITE;
/*!40000 ALTER TABLE `contact_blocks` DISABLE KEYS */;
INSERT INTO `contact_blocks` VALUES (1,3,5,'2026-12-22 12:09:31','2026-12-22 12:09:31'),(2,3,4,'2026-12-22 12:30:35','2026-12-22 12:30:35'),(3,10,13,'2026-12-23 12:13:51','2026-12-23 12:13:51');
/*!40000 ALTER TABLE `contact_blocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_profiles`
--

DROP TABLE IF EXISTS `contact_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `phone_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `whatsapp_number` text COLLATE utf8mb4_unicode_ci,
  `phone_number` text COLLATE utf8mb4_unicode_ci,
  `availability_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'offline',
  `show_in_directory` tinyint(1) NOT NULL DEFAULT '0',
  `consent_given_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contact_profiles_user_id_unique` (`user_id`),
  KEY `contact_profiles_country_index` (`country`),
  KEY `contact_profiles_country_code_index` (`country_code`),
  KEY `contact_profiles_whatsapp_enabled_index` (`whatsapp_enabled`),
  KEY `contact_profiles_phone_enabled_index` (`phone_enabled`),
  KEY `contact_profiles_availability_status_index` (`availability_status`),
  KEY `contact_profiles_show_in_directory_index` (`show_in_directory`),
  CONSTRAINT `contact_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_profiles`
--

LOCK TABLES `contact_profiles` WRITE;
/*!40000 ALTER TABLE `contact_profiles` DISABLE KEYS */;
INSERT INTO `contact_profiles` VALUES (1,4,'Emily Carter','United States','US',NULL,'Story lover, good conversations and new friends.','photos/contact-1.webp',1,1,'eyJpdiI6Ikx4eVNCS05RekMxNDlRYlNiN01aQWc9PSIsInZhbHVlIjoiam1ESGhSNi9CNnMrR0VodjZ0MEE4QT09IiwibWFjIjoiYjIzNjFjZDk2ODY5NjljZDVmYWJhMGI0ZWJiOTlkZmUwOWM4MjM4MWJhMDRlMjBmYmFjNmRiMzkzNjFlZDhlZCIsInRhZyI6IiJ9','eyJpdiI6IjBhckFpcGN3RVU2WlJhVDB2NXR0RHc9PSIsInZhbHVlIjoiTHBiZnRab1dOblZBaDBLM3pqRUVVUT09IiwibWFjIjoiNmNmMmY4NjE4NmI3OTAyZTJjN2VhMGE2MDg1YWZiZTlmNzQwMDVjOTIxMGJlYzdmMGQyZDkzNjllZjhkYmU4MyIsInRhZyI6IiJ9','online',1,'2026-12-22 13:25:46','2026-12-22 11:26:01','2026-12-22 13:25:46'),(2,5,'James Wilson','United Kingdom','GB',NULL,'Curious, open-minded and always up for a chat.','photos/contact-2.webp',1,1,'eyJpdiI6IkRtdzBEeFp4aklWbjF4aFlXZzhDdnc9PSIsInZhbHVlIjoiMDN6TFBCM3dLR2krNm82cTNLZGdzdz09IiwibWFjIjoiYTM4MTBmMWIwYTNiNTdiMTQ5MTY2NjkyMDRlMjJjZGQ0Y2RlYzUyMTAwMDk4OTY1ZmMwMTE3YTAyM2M4YWUyMCIsInRhZyI6IiJ9','eyJpdiI6Ikd5RjNWK1ZYUDc5TkRBMHBTNTRqTFE9PSIsInZhbHVlIjoiZTQycG45dmY0Q1BFRnlRWFlpUzBMUT09IiwibWFjIjoiOTllZGU1ZjgzOTM1YWE1YjhiNTk4MmJjODcyZDJmNzljNWY0OGYzOWYwNWJlZjUzYjI4NjcyMzdkMmJmNWUzYiIsInRhZyI6IiJ9','online',1,'2026-12-22 13:25:46','2026-12-22 11:26:01','2026-12-22 13:25:46'),(3,6,'Sophie Miller','Canada','CA',NULL,'Creative soul who enjoys meaningful chats.','photos/contact-3.webp',1,1,'eyJpdiI6IjJaRk1wc3ZZR0wrWjFCcEtaR09kOVE9PSIsInZhbHVlIjoia0xUVmJBdlhxNHVtYlNBYWxxbytwUT09IiwibWFjIjoiNThlMGI2ZTNiZTQxMzBhNjRjZGZhM2Q5ZDJiMTliMWFkNTYzOTk3MDM1YTJiZDczYzY3NWIzYmJhYmYxZDVkNSIsInRhZyI6IiJ9','eyJpdiI6IjFZZUc1eFdzeS9CUjJKN0xxdWlabmc9PSIsInZhbHVlIjoiWkVTaGVKK0llRTUrOW8rM1NSSVJCUT09IiwibWFjIjoiYmFhZTNjMzQ1YWMwYzc0ZTgwMTI3N2I2OWJmNTIxZGQ4ZGNjMWI2NzZkZmIwOGM1OGMzNjA4Y2ZiYjQxNTk4MSIsInRhZyI6IiJ9','online',1,'2026-12-22 13:25:46','2026-12-22 11:26:01','2026-12-22 13:25:46'),(4,7,'Daniel Brooks','United States','US',NULL,'Avid reader, traveler and great conversationalist.','photos/contact-4.webp',1,1,'eyJpdiI6IlVzZEc5TTBwL2dGSTJuOE1WSThPNFE9PSIsInZhbHVlIjoibWhiQzlZL01kNm1Tc3NNbnlyWk5mZz09IiwibWFjIjoiNmUwN2FkNmFjZDc1NTM3NGZlMjFhZDI3ZGQ4NDdlOWY0NGZiMzZiYTc2Njk3NWM4ZGIyYTAzZmQ2ZWNiYjE4MiIsInRhZyI6IiJ9','eyJpdiI6InhPZTlFT2V1L28zMm9DN3dTL2hXMXc9PSIsInZhbHVlIjoiYTBIRjY2ZlgxY0dJREFEbWUrVHZaQT09IiwibWFjIjoiY2ZmMzA3OTExOGY2OTdmNDdlNzFjMTU1OGYzN2QwYTkwMzY1ODI2OWZhMWQwMTRkYjZlYWE5NDQ4OTZiNDc5MSIsInRhZyI6IiJ9','online',1,'2026-12-22 13:25:46','2026-12-22 11:26:02','2026-12-22 13:25:46'),(5,8,'Olivia Reed','Canada','CA',NULL,'Friendly, positive and always up for new stories.','photos/contact-5.webp',1,1,'eyJpdiI6InN0a25oNUtUbVpQaE5UQk9JVzVqWXc9PSIsInZhbHVlIjoid21NZVlkLzluSDE5RWlvT2pMcUt3dz09IiwibWFjIjoiZjQ2OGUxM2JkMTBiMTZhZjhmYmMxNzE2ZTEwOGUxZTAyNzNmMGFmOTMwZjZhZmZiYTc4Y2I3NjQ0NmU0N2QwNyIsInRhZyI6IiJ9','eyJpdiI6ImN5c1Z2QXVqZTFqYkxpa1M2VE5hWUE9PSIsInZhbHVlIjoiRFVKZG9HQ2dHOTVINEFXMGYweDBlZz09IiwibWFjIjoiYjgzYmIxZjViOWQzYWIzNmYyMTcwYThjNGFiMmNlNmUyMmQ1OTk0YTA1YmVmZTc0MjExYjJiZWZkNmVlMmYyMSIsInRhZyI6IiJ9','online',1,'2026-12-22 13:25:46','2026-12-22 11:26:02','2026-12-22 13:25:46'),(6,9,'Liam Harris','United Kingdom','GB',NULL,'Here to meet like-minded people and share stories.','photos/contact-6.webp',1,1,'eyJpdiI6ImZIMkhWck5JMXlHQWRKaVJRYTJ1Y1E9PSIsInZhbHVlIjoickUwbENGT1I1ZjNES0xHRkxYaE5DZz09IiwibWFjIjoiNTdiM2UxNjBmMDYyNWVmMTI2NThmYmRmNDAzNzJkNWE1MjM4ZDQ1MTE3OGU1OGMzMTg1OWYwOTAzNTJjNzI4YSIsInRhZyI6IiJ9','eyJpdiI6Ikx1YzJzdHZ1T2dzb2VQV0tKYlNQenc9PSIsInZhbHVlIjoidGVnVXJ4eldOcmF2TmZBZUkzZUJ6dz09IiwibWFjIjoiODgyNTg5ZDk0YTQ4ODBlMTI5NjRiZTVlNWVmMmQzNTMzYTRiZGJhOTVlYTliYjg3YmJjOTEzZGZjNzJmNGVkZCIsInRhZyI6IiJ9','online',1,'2026-12-22 13:25:46','2026-12-22 11:26:02','2026-12-22 13:25:46'),(7,11,'Hamza',NULL,NULL,NULL,NULL,NULL,1,1,'eyJpdiI6IjNjaHNQUEoxdW8rQjVmSENVVWZjUEE9PSIsInZhbHVlIjoiQ1FkVWt1Ynl2U3A2eC8wbGE2RS9OQT09IiwibWFjIjoiNWNkYjQ2NzRhNzUxMGY4MjkwNjM5YWNjMDQ4NzM5YzE4ZmVkZjMwNTk1ZGFhZGU5OTk1NzU3OTE3ZjI1MDAyNyIsInRhZyI6IiJ9','eyJpdiI6InVicVFEaEVhWGZkY2U4bkxqMmhiVnc9PSIsInZhbHVlIjoiaDF3U0FZWmZVR1NkVWExa3NhdlNzdz09IiwibWFjIjoiZjgzNjQ4ZTQzNWY3NDU2YjJmMzhmODNiZDM3YjQ4ZjI1Zjg2M2EwMjQyY2FmYTljYjBiZWY3ODNlYzBmMmM0MCIsInRhZyI6IiJ9','offline',0,NULL,'2026-12-22 13:32:06','2026-12-22 13:32:06'),(8,12,'Hamza Maqbool',NULL,NULL,NULL,NULL,NULL,0,0,NULL,NULL,'offline',0,NULL,'2026-12-23 04:18:42','2026-12-23 04:18:42'),(9,13,'Ali','United Kingdom',NULL,NULL,'Hamza\nBusy','http://127.0.0.1:8018/storage/onboarding-photos/p65JEDxTsC8MPgLuQy9jVjg5FLdfNV9kVssGiI4K.png',1,0,'eyJpdiI6IlhPVGN5RG8zRnpSci9BTHlQOHM5V1E9PSIsInZhbHVlIjoiaFNCVTQ3cmhQNUR5RTFsMXVEcU5wUT09IiwibWFjIjoiMjFkODMyNDBmZWE4ZDhiM2M2MmU3NTI1ODdlMzJlNTczZGY3OTM3M2IxZGEyYzRlYjgxZWM0MTNhODMwOGI5OSIsInRhZyI6IiJ9',NULL,'online',1,NULL,'2026-12-23 06:37:31','2026-12-23 06:38:42'),(10,10,'VibeStories Admin','United Kingdom',NULL,NULL,NULL,NULL,0,0,NULL,NULL,'online',1,NULL,'2026-12-23 10:18:06','2026-12-23 10:18:06'),(11,14,'Ali','Canada',NULL,NULL,'sadsadasdasd','http://127.0.0.1:8018/storage/onboarding-photos/0X6nZtKRDP7vWxuvLULbeRAkKXTEKjxQ350j7UMR.png',0,0,NULL,NULL,'online',1,NULL,'2026-12-23 10:40:24','2026-12-23 10:41:44');
/*!40000 ALTER TABLE `contact_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_reports`
--

DROP TABLE IF EXISTS `contact_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reporter_id` bigint unsigned NOT NULL,
  `reported_id` bigint unsigned NOT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_reports_reporter_id_foreign` (`reporter_id`),
  KEY `contact_reports_reported_id_foreign` (`reported_id`),
  CONSTRAINT `contact_reports_reported_id_foreign` FOREIGN KEY (`reported_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `contact_reports_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_reports`
--

LOCK TABLES `contact_reports` WRITE;
/*!40000 ALTER TABLE `contact_reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conversations`
--

DROP TABLE IF EXISTS `conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `conversations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_one_id` bigint unsigned NOT NULL,
  `user_two_id` bigint unsigned NOT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `conversations_user_one_id_user_two_id_unique` (`user_one_id`,`user_two_id`),
  KEY `conversations_user_two_id_foreign` (`user_two_id`),
  KEY `conversations_last_message_at_index` (`last_message_at`),
  CONSTRAINT `conversations_user_one_id_foreign` FOREIGN KEY (`user_one_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `conversations_user_two_id_foreign` FOREIGN KEY (`user_two_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conversations`
--

LOCK TABLES `conversations` WRITE;
/*!40000 ALTER TABLE `conversations` DISABLE KEYS */;
INSERT INTO `conversations` VALUES (1,10,13,'2026-12-23 10:19:00',NULL,'2026-12-23 09:38:30','2026-12-23 10:19:00'),(2,13,14,'2026-12-23 11:06:40',NULL,'2026-12-23 10:58:56','2026-12-23 11:06:40'),(3,10,14,'2026-12-23 13:42:26',NULL,'2026-12-23 13:42:13','2026-12-23 13:42:26');
/*!40000 ALTER TABLE `conversations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discover_contact_methods`
--

DROP TABLE IF EXISTS `discover_contact_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discover_contact_methods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_profile_id` bigint unsigned NOT NULL,
  `method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `discover_contact_methods_user_profile_id_method_unique` (`user_profile_id`,`method`),
  CONSTRAINT `discover_contact_methods_user_profile_id_foreign` FOREIGN KEY (`user_profile_id`) REFERENCES `user_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discover_contact_methods`
--

LOCK TABLES `discover_contact_methods` WRITE;
/*!40000 ALTER TABLE `discover_contact_methods` DISABLE KEYS */;
INSERT INTO `discover_contact_methods` VALUES (1,3,'whatsapp','eyJpdiI6IlE2TG8wNmJ0QUFZaUwrSnRDS1JWUGc9PSIsInZhbHVlIjoiZHNySTZJbGJVTVBadXpyS091UnNjZz09IiwibWFjIjoiZWFhZjc0OTQyMDUzZmU5NzUyM2EyNTgyNTljOTQ3MTg0ZmUzMGUxZjg0MmVkNTZiY2I3ODkyNTM4ZTliYWY0ZSIsInRhZyI6IiJ9',1,'2026-12-23 06:38:24','2026-12-23 06:38:24'),(2,3,'phone','eyJpdiI6InROeXhoUThzZEhtUkFhOWhucmYyMXc9PSIsInZhbHVlIjoienY3aWZGdEZMdTNEdUF2YmJPbVBBdz09IiwibWFjIjoiNjQ3NjY2NmZiNmMzZTE3NmVlZTA0ZjBkOGRhYzRhZjEyNGY2MzNmNmY2M2QxNzk5Y2E5Mjg1N2U3YzI3M2IwMiIsInRhZyI6IiJ9',0,'2026-12-23 06:38:24','2026-12-23 06:38:24'),(3,3,'telegram','eyJpdiI6Ink1N2ZLZ0hBd1RGWGdGbDl3ZFc2Z2c9PSIsInZhbHVlIjoibmdLNzU2citGaCtMTlgxZCtsMGpMZz09IiwibWFjIjoiYzc1ZTNjNjFhOTE0MDUyZWJhNzcwYjI3ZDU1ZWQzYWZhZTg1ZmIxMmI3YzE1NmUwZmFmZGIyOTY4NWQwZjBjOSIsInRhZyI6IiJ9',0,'2026-12-23 06:38:24','2026-12-23 06:38:24'),(4,3,'discord','eyJpdiI6IlNDaFFiNDlmczF4NEpST0FSeXZZbnc9PSIsInZhbHVlIjoiZlF1NTQ2Tm9Hc2J1MHlWczZaTnFldz09IiwibWFjIjoiN2FlNzU4NGQ4NzE3MzUwYmYyNmQwMTA0MDQxZjFjZTAxYWYyM2IzYWZiNjc0ZjYwMWEyNTA1NjdjZmQ5ZTdkMCIsInRhZyI6IiJ9',0,'2026-12-23 06:38:24','2026-12-23 06:38:24'),(5,3,'instagram','eyJpdiI6IllVMkhZWmdTZGtCSzJmU3FZRUQrRFE9PSIsInZhbHVlIjoiRXhiVjVjc3ViKy8wWmdwaWJpTDBEdz09IiwibWFjIjoiZGExOTFiYjA4OGFiYjFlZDk1NjIxM2VhYmFmYjBjODBhNmMwMDVlMTk3YmM2NDMyNzY2MWNmZTljZTUxOWM4NCIsInRhZyI6IiJ9',0,'2026-12-23 06:38:24','2026-12-23 06:38:24'),(6,3,'snapchat','eyJpdiI6IjRzTGtDdDBEUnlPUUQ0U1QwQVRDYnc9PSIsInZhbHVlIjoiZEJyeVR0ZW5odC91clF0MlVKTHdDUT09IiwibWFjIjoiYTE5MWQ5MjgwZGExYmI4OTdiMDgyNmVjNzNjZGNlY2UyM2RkOWQ3YzMxYTY4ZjRkNTU2Zjc5OWQxMzIzODU1ZCIsInRhZyI6IiJ9',0,'2026-12-23 06:38:24','2026-12-23 06:38:24');
/*!40000 ALTER TABLE `discover_contact_methods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discover_interests`
--

DROP TABLE IF EXISTS `discover_interests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discover_interests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_profile_id` bigint unsigned NOT NULL,
  `interest_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `discover_interests_user_profile_id_interest_id_unique` (`user_profile_id`,`interest_id`),
  KEY `discover_interests_interest_id_foreign` (`interest_id`),
  CONSTRAINT `discover_interests_interest_id_foreign` FOREIGN KEY (`interest_id`) REFERENCES `interests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `discover_interests_user_profile_id_foreign` FOREIGN KEY (`user_profile_id`) REFERENCES `user_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discover_interests`
--

LOCK TABLES `discover_interests` WRITE;
/*!40000 ALTER TABLE `discover_interests` DISABLE KEYS */;
INSERT INTO `discover_interests` VALUES (3,1,6),(1,1,8),(2,1,9),(4,2,1),(6,2,6),(5,2,7),(8,3,8),(9,3,9),(7,3,12),(10,4,1),(11,4,6),(12,4,9);
/*!40000 ALTER TABLE `discover_interests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `follows`
--

DROP TABLE IF EXISTS `follows`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `follows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `follower_id` bigint unsigned NOT NULL,
  `followed_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `follows_follower_id_followed_id_unique` (`follower_id`,`followed_id`),
  KEY `follows_followed_id_index` (`followed_id`),
  CONSTRAINT `follows_followed_id_foreign` FOREIGN KEY (`followed_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `follows_follower_id_foreign` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `follows`
--

LOCK TABLES `follows` WRITE;
/*!40000 ALTER TABLE `follows` DISABLE KEYS */;
INSERT INTO `follows` VALUES (11,14,13,'2026-12-23 11:27:59','2026-12-23 11:27:59'),(16,10,14,'2026-12-23 12:03:30','2026-12-23 12:03:30');
/*!40000 ALTER TABLE `follows` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `image_library_image_category`
--

DROP TABLE IF EXISTS `image_library_image_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `image_library_image_category` (
  `image_library_image_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`image_library_image_id`,`category_id`),
  KEY `image_library_image_category_category_id_foreign` (`category_id`),
  CONSTRAINT `image_library_image_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `image_library_image_category_image_library_image_id_foreign` FOREIGN KEY (`image_library_image_id`) REFERENCES `image_library_images` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `image_library_image_category`
--

LOCK TABLES `image_library_image_category` WRITE;
/*!40000 ALTER TABLE `image_library_image_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `image_library_image_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `image_library_images`
--

DROP TABLE IF EXISTS `image_library_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `image_library_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uploaded_by` bigint unsigned DEFAULT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsive_paths` json DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `source_credit` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'gallery',
  `moderation_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `general` tinyint(1) NOT NULL DEFAULT '1',
  `premium_only` tinyint(1) NOT NULL DEFAULT '0',
  `adult_only` tinyint(1) NOT NULL DEFAULT '0',
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `display_order` int unsigned NOT NULL DEFAULT '0',
  `width` int unsigned DEFAULT NULL,
  `height` int unsigned DEFAULT NULL,
  `file_size` bigint unsigned DEFAULT NULL,
  `content_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `image_library_images_content_hash_unique` (`content_hash`),
  KEY `image_library_images_uploaded_by_foreign` (`uploaded_by`),
  KEY `img_lib_active_status_type_idx` (`is_active`,`moderation_status`,`image_type`),
  KEY `image_library_images_image_type_index` (`image_type`),
  KEY `image_library_images_moderation_status_index` (`moderation_status`),
  KEY `image_library_images_featured_index` (`featured`),
  KEY `image_library_images_is_active_index` (`is_active`),
  CONSTRAINT `image_library_images_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `image_library_images`
--

LOCK TABLES `image_library_images` WRITE;
/*!40000 ALTER TABLE `image_library_images` DISABLE KEYS */;
INSERT INTO `image_library_images` VALUES (2,10,'30516407_2150977751677106_2203022316781174784_n',NULL,'30516407_2150977751677106_2203022316781174784_n','storage/image-library/9ShdQI5ZQYewGsf62yRSkxXdQjUznf1MCLjVq4jw.jpg','storage/image-library/9ShdQI5ZQYewGsf62yRSkxXdQjUznf1MCLjVq4jw.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,960,540,82318,'aaf8c37abd526617e575a804fd124395fe33d38c257ce8b1781f4e42368eefd7','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(3,10,'43022177_1743966749064491_538351992817319936_n',NULL,'43022177_1743966749064491_538351992817319936_n','storage/image-library/bbHdJmBDV2P04djHiXI6W14GlZqzBBhZJ56EZnpg.jpg','storage/image-library/bbHdJmBDV2P04djHiXI6W14GlZqzBBhZJ56EZnpg.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1440,810,124212,'7b60e22fc14a2c1d1696cbe8dcef625a4859ed4a5cb0b3cce636b265856d5c7f','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(4,10,'49574339_1876588215802343_1850511849464791040_n',NULL,'49574339_1876588215802343_1850511849464791040_n','storage/image-library/b6jLQkY8vG6az4t7lOp5wne5AewhBecB1CIDTEc1.jpg','storage/image-library/b6jLQkY8vG6az4t7lOp5wne5AewhBecB1CIDTEc1.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,922,922,89383,'92c3c5e49705288c673e923d13ea0c895783e44a8cb5096d794c9299ac6c1bfb','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(5,10,'54278367_1982174968577000_1383453504852459520_n',NULL,'54278367_1982174968577000_1383453504852459520_n','storage/image-library/4p8Q9OQIT74AyrZwOmQWD61AIXcPOJ2PqKLDVQzF.jpg','storage/image-library/4p8Q9OQIT74AyrZwOmQWD61AIXcPOJ2PqKLDVQzF.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,954,2015,77204,'31797016cc91814db4fd294ec282eb2b56fe189d94834174e6172f8abffc9563','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(6,10,'71809281_2326700904124403_7727510059520884736_n',NULL,'71809281_2326700904124403_7727510059520884736_n','storage/image-library/B5pAbdNoVGAvODH8auGYnhGXznUbCvXCeAxiYK6v.jpg','storage/image-library/B5pAbdNoVGAvODH8auGYnhGXznUbCvXCeAxiYK6v.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,2048,1365,397715,'e75603ee33f7d6d9a209e682ad76e73f4384acbff3c4648dcedfea49e50a1ec2','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(7,10,'72079438_2324873954307098_8265962326939664384_n',NULL,'72079438_2324873954307098_8265962326939664384_n','storage/image-library/cCg66mMsvvaFeq3SFB6doUJ3AGlqPR7DRDgObkNt.jpg','storage/image-library/cCg66mMsvvaFeq3SFB6doUJ3AGlqPR7DRDgObkNt.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,768,768,127322,'5e5eae692195dbae964426710007dc4c65779e98edf465e8d3a23ce921f9d7b0','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(8,10,'91377796_2688587417935748_7285369130885054464_n',NULL,'91377796_2688587417935748_7285369130885054464_n','storage/image-library/rdMvRuse8azYThG7i0J2eGXzDJqRFGhZW2Kk9ODJ.jpg','storage/image-library/rdMvRuse8azYThG7i0J2eGXzDJqRFGhZW2Kk9ODJ.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,768,1024,106163,'0ada77984ef0ff8716d5d1975babaada3ea31bdb4128e5069656e4d4c8b79424','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(9,10,'461838552_8162833380511097_6474675126030911428_n',NULL,'461838552_8162833380511097_6474675126030911428_n','storage/image-library/DFW1H3nzhX1YNZAvhISumgjKfrtDstuaPWrp97aQ.jpg','storage/image-library/DFW1H3nzhX1YNZAvhISumgjKfrtDstuaPWrp97aQ.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1200,1600,437474,'91a8a6da61c6f65cc4581b27b96cba055cdbf2641494855fb7119df2070f7347','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(10,10,'645725703_25689085544125943_5668731492414294327_n',NULL,'645725703_25689085544125943_5668731492414294327_n','storage/image-library/mL3t3czcWSU7o8oGFs3ECQWvYvclGbOkjJRgcv7v.jpg','storage/image-library/mL3t3czcWSU7o8oGFs3ECQWvYvclGbOkjJRgcv7v.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1200,1600,197094,'1f05177ecc87a3851e10c5bed69f22ca5a6a38acedeb06d04332865047626adb','2026-12-23 14:59:42','2026-12-23 14:59:42',NULL),(11,10,'910628051_28821134267587706_4154131809985001308_n',NULL,'910628051_28821134267587706_4154131809985001308_n','storage/image-library/UlR1ZYy1AiTQYcgMKZu63ZFjMhD5MVoTVVI20ifx.jpg','storage/image-library/UlR1ZYy1AiTQYcgMKZu63ZFjMhD5MVoTVVI20ifx.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1079,1079,84041,'76e5e00c6ee6247ce8f1fbfd9edbca6b01a5800c50e56af79c23751526275025','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(12,10,'12b4f609-6c40-43dd-bacc-7b2f54087ec8',NULL,'12b4f609-6c40-43dd-bacc-7b2f54087ec8','storage/image-library/TBXHKO9JOE2wBYjz3Jzh87xZzWZMRuqpWwlYbdMa.png','storage/image-library/TBXHKO9JOE2wBYjz3Jzh87xZzWZMRuqpWwlYbdMa.png',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1199,1312,1971647,'1a422b30f48e3ae85d89246d291678c9f0955f866814a5832740d282fb61be3a','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(13,10,'913410373_28854294074271725_6556066699602898790_n',NULL,'913410373_28854294074271725_6556066699602898790_n','storage/image-library/AYoCyD1AxsguE7vD3N2u6woossUuJ1R3pq1ShkzP.jpg','storage/image-library/AYoCyD1AxsguE7vD3N2u6woossUuJ1R3pq1ShkzP.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,480,480,24144,'3bc5e6095058bdf0f74b36639718acdc4d34c72061f5051109443c50344671fc','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(14,10,'914435953_28860511183650014_7010428832751275954_n',NULL,'914435953_28860511183650014_7010428832751275954_n','storage/image-library/Rt1BfK0tlQErMmiXTW2OBS7rxSMVP3ioMg0VnrxP.jpg','storage/image-library/Rt1BfK0tlQErMmiXTW2OBS7rxSMVP3ioMg0VnrxP.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,450,600,24378,'f37ff6328b208c1c2a5fc4df9235d0ebe6772cc9a58d75c7c4bb7e29e75fdd84','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(15,10,'913891793_28826157827085350_1975029288610635234_n',NULL,'913891793_28826157827085350_1975029288610635234_n','storage/image-library/oTcILM9PKOeS0repCPAI3dUOKXTYNLMlw7H96PLc.jpg','storage/image-library/oTcILM9PKOeS0repCPAI3dUOKXTYNLMlw7H96PLc.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1280,720,82518,'b715e90c50d2fc18753cb71e927e114ec7647bfb83093ea63dc9b98f1fb19e6d','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(16,10,'914892921_28860950170272782_6300211508126125484_n',NULL,'914892921_28860950170272782_6300211508126125484_n','storage/image-library/oIfESMrQmpC3slzDSU7axXYTbtv1DiqWKTg5UfM4.jpg','storage/image-library/oIfESMrQmpC3slzDSU7axXYTbtv1DiqWKTg5UfM4.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,480,360,19348,'a796930b7de7637a6a98bdbba1169a2b3e438f89b7728f62192ab28bfdf231c5','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(17,10,'915716279_28903669022667563_2571513762853589381_n',NULL,'915716279_28903669022667563_2571513762853589381_n','storage/image-library/F5CU2HRBcvdi8MHTUoHVfHthhPXJhrWCEsef4mJ0.jpg','storage/image-library/F5CU2HRBcvdi8MHTUoHVfHthhPXJhrWCEsef4mJ0.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,600,574,54311,'e2581ca7aa4835ce6403e7c7537a725249f2044b375bf1c8e899c8188f7479d0','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(18,10,'916149560_28889852667382532_1645999590154603925_n',NULL,'916149560_28889852667382532_1645999590154603925_n','storage/image-library/QS49Qi9lO8cF9WiL1olOwApmiTysK6QlrQerhIrJ.jpg','storage/image-library/QS49Qi9lO8cF9WiL1olOwApmiTysK6QlrQerhIrJ.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,480,480,30071,'24771f5cc2d400ae8eed7fa567a129371810222ea96b41d86a70eda2f9acac3d','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(19,10,'916579742_4148128331990226_8537740397715143803_n',NULL,'916579742_4148128331990226_8537740397715143803_n','storage/image-library/CSwqMVzX72d7eo31IfQZw7ZlvQLsYWiMrs0DrTSS.jpg','storage/image-library/CSwqMVzX72d7eo31IfQZw7ZlvQLsYWiMrs0DrTSS.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,480,640,39646,'dea32099b1a7e4e98531e1d26c7d31db969e59b971d6de5ec954bb0ad1a377b8','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(20,10,'916647751_28889850037382795_3189644000474982021_n',NULL,'916647751_28889850037382795_3189644000474982021_n','storage/image-library/5JgzjHk1bCidpNj55obArRibnx2artXLs42b8W5r.jpg','storage/image-library/5JgzjHk1bCidpNj55obArRibnx2artXLs42b8W5r.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,960,1279,65472,'1b2379c24d731c84dc8134344bfba20771b221f4661d18a7c5273d6838c3c958','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(21,10,'917134914_28898231809877951_9010284042999196504_n',NULL,'917134914_28898231809877951_9010284042999196504_n','storage/image-library/RF6837BgAWIlqj8UXhehcQ2KGtbJAayinyznpepE.jpg','storage/image-library/RF6837BgAWIlqj8UXhehcQ2KGtbJAayinyznpepE.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,399,532,36059,'adc957dc994a839e6478760ed5ae9c8b9f6d6640583a70f0eedd05cf84f2cf39','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(22,10,'920848270_28884400341261098_2659628785528151292_n',NULL,'920848270_28884400341261098_2659628785528151292_n','storage/image-library/JkuJSImygFgqaUnSG8jARIW6NL3LRabwKDJe9P78.jpg','storage/image-library/JkuJSImygFgqaUnSG8jARIW6NL3LRabwKDJe9P78.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,480,480,14992,'7000c1d9d2c1ea770cf6d3406102454c955ca557c65cd9cb861430b7df57bd4d','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(23,10,'921957737_28935384939495971_6791112467658523870_n',NULL,'921957737_28935384939495971_6791112467658523870_n','storage/image-library/oqlKT6oSN7GQJCuaw4JZoCDHOr9nbC2t7sjMfVmx.jpg','storage/image-library/oqlKT6oSN7GQJCuaw4JZoCDHOr9nbC2t7sjMfVmx.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,640,1280,52118,'526afd4f0b0ea0cfe1272f75cceef7da20284d79daf897bd3eab16106d9ab1a4','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(24,10,'923850738_28942373198797145_112633898656129706_n',NULL,'923850738_28942373198797145_112633898656129706_n','storage/image-library/oeZmga68D65nsdNjOc9dDrqPwQs1Wxg3SwxTxEgG.jpg','storage/image-library/oeZmga68D65nsdNjOc9dDrqPwQs1Wxg3SwxTxEgG.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,870,1600,67315,'f7e3c7c8e59856330cbca0d11476488c281b6dac2ce4785dbd88cc07217ca6b9','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(25,10,'922110260_28891176847250114_9060033062784177290_n',NULL,'922110260_28891176847250114_9060033062784177290_n','storage/image-library/rNNXf3hR9d9omVINNiFE6GFfVE5W0ay9I3w0Ge03.jpg','storage/image-library/rNNXf3hR9d9omVINNiFE6GFfVE5W0ay9I3w0Ge03.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,2048,1536,187544,'6a82e6d987661fd6dcb1865b159415029f416503a2ee386be000bf56193d91e8','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(26,10,'925879533_28935385086162623_5833621307541033649_n',NULL,'925879533_28935385086162623_5833621307541033649_n','storage/image-library/bIL0egF34tUCkV547IFERMSEMCFckp8j7yVanPMM.jpg','storage/image-library/bIL0egF34tUCkV547IFERMSEMCFckp8j7yVanPMM.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,640,1280,59503,'a98e59888d059c9f5ff7a17ae76b706bf3b341967cd4c8eda740e539ee586058','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(27,10,'926567629_28933719336329198_7719118592115906264_n',NULL,'926567629_28933719336329198_7719118592115906264_n','storage/image-library/ahzLi5B7JIZYkRV0qsYtOUXWJ933VPjeCrRXH0hD.jpg','storage/image-library/ahzLi5B7JIZYkRV0qsYtOUXWJ933VPjeCrRXH0hD.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,960,960,47923,'8c37ece50cecfe377a642053e3fb86344f86598a015c1017c0f321baa965381f','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(28,10,'928178467_28945022931865505_8269206009187475615_n',NULL,'928178467_28945022931865505_8269206009187475615_n','storage/image-library/NPF5HNwkePQlkAOtflmpmMvJlUOCvhwrUDRdwMdA.jpg','storage/image-library/NPF5HNwkePQlkAOtflmpmMvJlUOCvhwrUDRdwMdA.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,720,1280,59875,'7666db6228a7d02f0dd81731524f026d8f604183a9d4a94d1558916cf82077bf','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(29,10,'1797611423420',NULL,'1797611423420','storage/image-library/H3IMOqbfsCRov6qEwwzhtBxdDejvICX2p8pYjG5N.jpg','storage/image-library/H3IMOqbfsCRov6qEwwzhtBxdDejvICX2p8pYjG5N.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1280,718,180412,'69bec221ed706e94e218a15e7ed9143bf521ea50f877fa2d57c50d4981708ecf','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(30,10,'a0e95c18-e591-4433-840b-f74145b8ebd2',NULL,'a0e95c18-e591-4433-840b-f74145b8ebd2','storage/image-library/3ukutmnm5DVpfS14amlVdOQyQemNsILW8vtFucsH.png','storage/image-library/3ukutmnm5DVpfS14amlVdOQyQemNsILW8vtFucsH.png',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,2172,724,1933360,'7603b5c3eb5d605bad1e0d11f52d11e3fd060dc3e21ff4d9e4a0a4acb7ce3ece','2026-12-23 14:59:43','2026-12-23 14:59:43',NULL),(31,10,'Professional Navy Suit Cutout',NULL,'Professional Navy Suit Cutout','storage/image-library/F43edivLCCdsz1HjgpDQGO6wPU8YCnfhNzz57T1B.png','storage/image-library/F43edivLCCdsz1HjgpDQGO6wPU8YCnfhNzz57T1B.png',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1024,1536,1385782,'ed1ffd8515402102c30171d1768e56fd0809aa6451a2aac4cbe851bc0fe94728','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(32,10,'Matching stone trim around lawn window',NULL,'Matching stone trim around lawn window','storage/image-library/X8iy7F1dp7gtJIWwynrHOuIqOyC4AxzhzMEblhQM.png','storage/image-library/X8iy7F1dp7gtJIWwynrHOuIqOyC4AxzhzMEblhQM.png',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1448,1086,2046542,'477e8cd7c9bc5d1bed2eb2c536b5c35b297cc9138722a3542fc1dfeac3b96c7f','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(33,10,'WhatsApp Image 2026-12-04 at 9.26.36 PM',NULL,'WhatsApp Image 2026-12-04 at 9.26.36 PM','storage/image-library/Y6dpWS8mLcZmKlgnkNTUkeGYrg1qmseuHyfk3OIT.jpg','storage/image-library/Y6dpWS8mLcZmKlgnkNTUkeGYrg1qmseuHyfk3OIT.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,899,1599,105472,'f21f4bb5161fd9e6b6cc59bcb6e0f2d203ebe94ce1ea3a8e38fcfeb0f0bf5778','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(34,10,'WhatsApp Image 2026-12-04 at 9.27.07 PM',NULL,'WhatsApp Image 2026-12-04 at 9.27.07 PM','storage/image-library/K1Zf4XuD1WgaoOlROjiwvt34zmvUDpoSJkJnVOkc.jpg','storage/image-library/K1Zf4XuD1WgaoOlROjiwvt34zmvUDpoSJkJnVOkc.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,899,1599,85885,'c8864875a0746cedd8bdb89f741e03fd3a8cda44b263db76b2423e5f3f4ea8e0','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(35,10,'WhatsApp Image 2026-12-06 at 6.48.46 PM',NULL,'WhatsApp Image 2026-12-06 at 6.48.46 PM','storage/image-library/GoTPBJjhUh86NaI5GLnYoKV0JaUhzYeAB94sYtKH.jpg','storage/image-library/GoTPBJjhUh86NaI5GLnYoKV0JaUhzYeAB94sYtKH.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,900,1600,233223,'ff1e632ec951165223db06ad86b932695239d120ddfa37bd5d0c688ee5e6a9a2','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(36,10,'WhatsApp Image 2026-12-07 at 6.35.45 PM',NULL,'WhatsApp Image 2026-12-07 at 6.35.45 PM','storage/image-library/5qxwIl5edPdpFs27S2YUHi9jWBycrohhbhc8VEM3.jpg','storage/image-library/5qxwIl5edPdpFs27S2YUHi9jWBycrohhbhc8VEM3.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,899,1599,255093,'1ce6133c84bb452bfc87690fdf800b8bcff0e3bb4af0a77549c1e7222e26c9ab','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(37,10,'WhatsApp Image 2026-12-07 at 7.35.32 PM',NULL,'WhatsApp Image 2026-12-07 at 7.35.32 PM','storage/image-library/vWVgFAVTXOngSXZcALud8zWhRFA3LhTQvboOTiOV.jpg','storage/image-library/vWVgFAVTXOngSXZcALud8zWhRFA3LhTQvboOTiOV.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,899,1599,200491,'3188b00a41e706f8cd2ff762627fbf1e9314a76f525515add39d726b5cd2ca8d','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(38,10,'WhatsApp Image 2026-12-08 at 2.27.15 PM',NULL,'WhatsApp Image 2026-12-08 at 2.27.15 PM','storage/image-library/GYEm0GqCV8kD9bRaby22LRY2AcgEshNKh4eCsIW0.jpg','storage/image-library/GYEm0GqCV8kD9bRaby22LRY2AcgEshNKh4eCsIW0.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,899,1599,132642,'d71b67f7cf0df569ca5c42fc86f68cbcb161165529075ea94364e47541ca2254','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(39,10,'WhatsApp Image 2026-12-08 at 2.33.34 PM',NULL,'WhatsApp Image 2026-12-08 at 2.33.34 PM','storage/image-library/OYG3xiWlK2tvEEgkNvtrub8A8pMYFV6kec6A7vr6.jpg','storage/image-library/OYG3xiWlK2tvEEgkNvtrub8A8pMYFV6kec6A7vr6.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,896,1592,231617,'e7fd602cec6b4a7fa7e34b097b0ba2ae01ebb0876299b0ef4730134398a67077','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(40,10,'WhatsApp Image 2026-12-10 at 2.30.49 PM (1)',NULL,'WhatsApp Image 2026-12-10 at 2.30.49 PM (1)','storage/image-library/lxKZfBKRMFnsD0VQETUEaf6yfYV0DDRKxomdQNHU.jpg','storage/image-library/lxKZfBKRMFnsD0VQETUEaf6yfYV0DDRKxomdQNHU.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,900,1600,140175,'d88e3adf3d43be0f47df5a4183f0f96b91bcc45be1d8ed5865849f61b811e42e','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(41,10,'WhatsApp Image 2026-12-10 at 2.30.54 PM (1)',NULL,'WhatsApp Image 2026-12-10 at 2.30.54 PM (1)','storage/image-library/bEgvgiIqjSdlCPRV33o898rfWQD99EXd9kSPqDM8.jpg','storage/image-library/bEgvgiIqjSdlCPRV33o898rfWQD99EXd9kSPqDM8.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,900,1600,162994,'46dde056ea97991b23294dd8472a90b8659a4de044ad9329628cb12edfd6a87d','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(42,10,'WhatsApp Image 2026-12-10 at 2.31.01 PM (1)',NULL,'WhatsApp Image 2026-12-10 at 2.31.01 PM (1)','storage/image-library/wTyddJQIj28ljQ5onbvNhxMdT9I9NaP4CMnlukTs.jpg','storage/image-library/wTyddJQIj28ljQ5onbvNhxMdT9I9NaP4CMnlukTs.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,900,1600,145671,'37f74c9c98b16188fc3b27d3bf12cbc1de2b07380aae92e7a00dc3edb8fa2f38','2026-12-23 14:59:44','2026-12-23 14:59:44',NULL),(43,10,'WhatsApp Image 2026-12-10 at 2.31.16 PM (1)',NULL,'WhatsApp Image 2026-12-10 at 2.31.16 PM (1)','storage/image-library/9pe73xTs5OA7upMqK8wriL8Hm6gYBbQWt4YQ4Bz0.jpg','storage/image-library/9pe73xTs5OA7upMqK8wriL8Hm6gYBbQWt4YQ4Bz0.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,900,1600,182622,'b2c7feaaf6739a56adcee5717f78cfde40d0691c1e5822cf9e695f5e7ddce517','2026-12-23 14:59:45','2026-12-23 14:59:45',NULL),(44,10,'WhatsApp Image 2026-12-10 at 2.31.26 PM (1)',NULL,'WhatsApp Image 2026-12-10 at 2.31.26 PM (1)','storage/image-library/PBbNWwbOu6MzfiIeqUoaZpIzgIKBBdhoqLNuBbVW.jpg','storage/image-library/PBbNWwbOu6MzfiIeqUoaZpIzgIKBBdhoqLNuBbVW.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,900,1600,223940,'6bcd2cacce0456411fa497842d854db63d1df42bfd386793fc2ea324a63203e2','2026-12-23 14:59:45','2026-12-23 14:59:45',NULL),(45,10,'WhatsApp Image 2026-12-10 at 2.31.31 PM (1)',NULL,'WhatsApp Image 2026-12-10 at 2.31.31 PM (1)','storage/image-library/PmNv5URqn8ic5RCTtf8CrmYfbvQDnuQsvDgUQsS6.jpg','storage/image-library/PmNv5URqn8ic5RCTtf8CrmYfbvQDnuQsvDgUQsS6.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,900,1600,204606,'cc7b048cc59054e99c163d5c51a3dc823200b41137066fa328c058d5f238fae1','2026-12-23 14:59:45','2026-12-23 14:59:45',NULL),(46,10,'WhatsApp Image 2026-12-10 at 2.31.36 PM (1)',NULL,'WhatsApp Image 2026-12-10 at 2.31.36 PM (1)','storage/image-library/OMkhucosM6RLIa0RThoXgILRq7yKnwvnyGBEzMON.jpg','storage/image-library/OMkhucosM6RLIa0RThoXgILRq7yKnwvnyGBEzMON.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,900,1600,198062,'1897aa3f63f0ca083cc30e079eb029ac45b5863444b207bd8d96396d8310cc65','2026-12-23 14:59:45','2026-12-23 14:59:45',NULL),(47,10,'WhatsApp Image 2026-12-13 at 11.58.06 PM',NULL,'WhatsApp Image 2026-12-13 at 11.58.06 PM','storage/image-library/ewbPQ72fx62EMnZP6KD0lOOdeqj1FrFJ0QaToMlV.jpg','storage/image-library/ewbPQ72fx62EMnZP6KD0lOOdeqj1FrFJ0QaToMlV.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,720,1280,50629,'5bbbc16622b9336749277644758a8ba086a466081f9871d38c6c3a3b8443ce20','2026-12-23 14:59:45','2026-12-23 14:59:45',NULL),(48,10,'WhatsApp Image 2026-12-18 at 4.46.29 PM',NULL,'WhatsApp Image 2026-12-18 at 4.46.29 PM','storage/image-library/XnLx2aUWGqIuF6NYprpJwxpXqldjBN8uyqbRbdnk.jpg','storage/image-library/XnLx2aUWGqIuF6NYprpJwxpXqldjBN8uyqbRbdnk.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,640,640,76143,'dd6ac5784c84ca121381126b294121405aa29988f082ddce78e1d914f065c7a4','2026-12-23 14:59:45','2026-12-23 14:59:45',NULL),(49,10,'WhatsApp Image 2026-12-18 at 12.26.23 PM (1)',NULL,'WhatsApp Image 2026-12-18 at 12.26.23 PM (1)','storage/image-library/RF3I5VF2DbwlU2mPIwmjpaylGyJQxpsW5JAtCMBH.jpg','storage/image-library/RF3I5VF2DbwlU2mPIwmjpaylGyJQxpsW5JAtCMBH.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1067,1600,169804,'579f8868c0bc135f5746e3d1ee72d2d19898a3ded41de7d831dbb4dd94c7a90c','2026-12-23 14:59:45','2026-12-23 15:11:18','2026-12-23 15:11:18'),(50,10,'WhatsApp Image 2026-12-18 at 12.26.23 PM',NULL,'WhatsApp Image 2026-12-18 at 12.26.23 PM','storage/image-library/exUzHCbG4NvkoAApdJwch5giEtnGh24U3cuAPc7j.jpg','storage/image-library/exUzHCbG4NvkoAApdJwch5giEtnGh24U3cuAPc7j.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1067,1600,152429,'66200e027f2caa20bd5c2011a94dd666c7987d64b6a66cfb3906b45113e8f75c','2026-12-23 14:59:45','2026-12-23 14:59:45',NULL),(51,10,'WhatsApp Image 2026-12-19 at 2.46.28 PM (1)',NULL,'WhatsApp Image 2026-12-19 at 2.46.28 PM (1)','storage/image-library/1RO2zrmBk618p0CC9g9WQZMlJNgd5zNPm2uq0F6p.jpg','storage/image-library/1RO2zrmBk618p0CC9g9WQZMlJNgd5zNPm2uq0F6p.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,854,1280,80040,'41eaaefd5f58b449c3ccb7de6fe617677ef767ce531b790970507db23e5e056b','2026-12-23 14:59:45','2026-12-23 14:59:45',NULL),(52,10,'WhatsApp Image 2026-12-19 at 2.46.28 PM',NULL,'WhatsApp Image 2026-12-19 at 2.46.28 PM','storage/image-library/PWipdDOcI775IVFsw5af4wb2wnuQaj4qZRCWD36m.jpg','storage/image-library/PWipdDOcI775IVFsw5af4wb2wnuQaj4qZRCWD36m.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,854,1280,80775,'137545a1105b4fbee46519387dba0b583b2b2a1e1986147fb8f903582e8a6d52','2026-12-23 14:59:46','2026-12-23 14:59:46',NULL),(53,10,'WhatsApp Image 2026-12-19 at 2.46.29 PM',NULL,'WhatsApp Image 2026-12-19 at 2.46.29 PM','storage/image-library/Hrn63ghCbGxB4bYV3hpRd3I2UjxuLqRV0vGmT1nF.jpg','storage/image-library/Hrn63ghCbGxB4bYV3hpRd3I2UjxuLqRV0vGmT1nF.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,854,1280,69172,'b44051945c60ff245c288811f067f9ec55c1ab5c6370c02c1569e67898c21d6b','2026-12-23 14:59:46','2026-12-23 14:59:46',NULL),(54,10,'WhatsApp Image 2026-12-22 at 7.31.53 PM (1)',NULL,'WhatsApp Image 2026-12-22 at 7.31.53 PM (1)','storage/image-library/gjXtEsFagof4dfJrlLhsdJ5CTbGpCnXc8dvoKQRV.jpg','storage/image-library/gjXtEsFagof4dfJrlLhsdJ5CTbGpCnXc8dvoKQRV.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,1080,1920,109209,'4452195c4952da01a7acf4942dd5bc6e0d857e67539683296099e93458e4ab3f','2026-12-23 14:59:46','2026-12-23 14:59:46',NULL),(55,10,'WhatsApp Image 2026-12-22 at 7.31.53 PM',NULL,'WhatsApp Image 2026-12-22 at 7.31.53 PM','storage/image-library/zYk8xpGukjbVQ80WMP1iI41JzzXD5gcSyiO5gXKV.jpg','storage/image-library/zYk8xpGukjbVQ80WMP1iI41JzzXD5gcSyiO5gXKV.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,867,1156,112357,'ed17e830a0c92668027d749bb136282dd8466e9e0b9afe636dd8abbe2477b48a','2026-12-23 14:59:46','2026-12-23 14:59:46',NULL),(56,10,'WhatsApp Image 2026-12-23 at 11.29.45 PM',NULL,'WhatsApp Image 2026-12-23 at 11.29.45 PM','storage/image-library/IzW6qK1RSpB1E8jLbPcl5DS9f9ubDCKmhKsJshAk.jpg','storage/image-library/IzW6qK1RSpB1E8jLbPcl5DS9f9ubDCKmhKsJshAk.jpg',NULL,'[]',NULL,'gallery','approved',1,0,0,0,1,0,899,1600,98236,'5fdfa47b66aad2ca78dac5d5466c5e38d4f82969ceaa58a54c6d87aff021595a','2026-12-23 14:59:46','2026-12-23 14:59:46',NULL);
/*!40000 ALTER TABLE `image_library_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `interests`
--

DROP TABLE IF EXISTS `interests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `interests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `interests_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `interests`
--

LOCK TABLES `interests` WRITE;
/*!40000 ALTER TABLE `interests` DISABLE KEYS */;
INSERT INTO `interests` VALUES (1,'Romance','romance',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(2,'Relationships','relationships',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(3,'Dating','dating',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(4,'Meaningful conversations','meaningful-conversations',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(5,'Travel','travel',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(6,'Movies','movies',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(7,'Music','music',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(8,'Books','books',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(9,'Lifestyle','lifestyle',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(10,'Friendship','friendship',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(11,'Long-distance connection','long-distance-connection',1,'2026-12-22 13:25:46','2026-12-22 13:25:46'),(12,'Advice','advice',1,'2026-12-22 13:25:46','2026-12-22 13:25:46');
/*!40000 ALTER TABLE `interests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `legal_pages`
--

DROP TABLE IF EXISTS `legal_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `legal_pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `legal_pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `legal_pages`
--

LOCK TABLES `legal_pages` WRITE;
/*!40000 ALTER TABLE `legal_pages` DISABLE KEYS */;
INSERT INTO `legal_pages` VALUES (1,'guidelines','Community Guidelines','Only share original, non-explicit stories about consenting adults. Remove identifying details, including workplaces, addresses and contact information. We review submissions before publication.','2026-12-22 10:44:01','2026-12-20 10:44:01'),(2,'terms','Terms of Use','You must be at least 18. You retain ownership of your writing and grant VibeStories permission to display approved submissions. Respect the privacy and copyright of other people.','2026-12-22 10:44:01','2026-12-19 10:44:01'),(3,'privacy','Privacy Policy','We store your email, account preferences, submissions, reading history and purchase records. Anonymous posting hides your public byline. Editors can still associate a submission with its account. Manage your information under Account settings.','2026-12-22 10:44:01','2026-12-18 10:44:01'),(4,'age','18+ Policy','VibeStories is for adults aged 18 or older. Age confirmation is required to read stories or create an account.','2026-12-22 10:44:01','2026-12-17 10:44:01'),(5,'safety','Report a safety concern','Email hello@vibestories.com with the story link and a brief description of the issue. Please leave out private personal information. Individual blocking is not available yet.','2026-12-22 10:44:01','2026-12-16 10:44:01'),(6,'video','Join Video Calls','Community calls are for adults only. Ask before sharing personal experiences and never record another participant. There are no open sessions at the moment.','2026-12-22 10:44:01','2026-12-15 10:44:01'),(7,'updates','Community updates','From the editorial desk','2026-12-22 10:44:01','2026-12-14 10:44:01'),(8,'news-guidelines','New Story Submission Guidelines and Tips','Before you submit, read your story aloud. Replace real names and identifying places. Check that everyone in the story is an adult and has consented to their experience being shared.','2026-12-22 10:44:01','2026-12-20 10:44:01'),(9,'news-writing','How to Write Authentic, Engaging Relationship Stories','Begin with a small decision. Who put down the phone first? Who moved the spare chair closer? Give your reader one physical detail that shows how the conversation changed.','2026-12-22 10:44:01','2026-12-19 10:44:01'),(10,'news-favorites','Reader Favorites: The Most-Loved Stories This Month','This month we return to A Trip for Two and Unspoken Signals. Both stories find a turning point in a small gesture between two people who know each other well.','2026-12-22 10:44:01','2026-12-18 10:44:01'),(11,'news-writers','Meet Our Writers: A Conversation with Elena M.','Elena keeps a notebook by the kettle. “When I write a reunion, I start with what they remember differently. That’s where the conversation begins.”','2026-12-22 10:44:01','2026-12-17 10:44:01');
/*!40000 ALTER TABLE `legal_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `message_reports`
--

DROP TABLE IF EXISTS `message_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `message_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `message_id` bigint unsigned NOT NULL,
  `reporter_id` bigint unsigned NOT NULL,
  `reason` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `message_reports_message_id_foreign` (`message_id`),
  KEY `message_reports_reporter_id_foreign` (`reporter_id`),
  CONSTRAINT `message_reports_message_id_foreign` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `message_reports_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `message_reports`
--

LOCK TABLES `message_reports` WRITE;
/*!40000 ALTER TABLE `message_reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `message_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `messages_sender_id_foreign` (`sender_id`),
  KEY `messages_conversation_id_created_at_index` (`conversation_id`,`created_at`),
  CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,1,10,'hi','2026-12-23 10:18:56',NULL,'2026-12-23 10:18:56','2026-12-23 10:18:56',NULL),(2,1,10,'how r u','2026-12-23 10:19:00',NULL,'2026-12-23 10:19:00','2026-12-23 10:19:00',NULL),(3,2,14,'hi','2026-12-23 11:06:32','2026-12-23 11:58:06','2026-12-23 11:06:32','2026-12-23 11:58:06',NULL),(4,2,14,'how r u','2026-12-23 11:06:40','2026-12-23 11:58:06','2026-12-23 11:06:40','2026-12-23 11:58:06',NULL),(5,3,10,'hi','2026-12-23 13:42:16',NULL,'2026-12-23 13:42:16','2026-12-23 13:42:16',NULL),(6,3,10,'how r u','2026-12-23 13:42:19',NULL,'2026-12-23 13:42:19','2026-12-23 13:42:19',NULL),(7,3,10,'i m fine','2026-12-23 13:42:26',NULL,'2026-12-23 13:42:26','2026-12-23 13:42:26',NULL);
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_22_152814_create_notifications_table',1),(5,'2026_12_22_152815_create_editorial_tables',1),(6,'2026_12_22_160000_create_contact_profiles_tables',2),(7,'2026_12_22_170000_add_admin_flag_to_users_table',3),(8,'2026_12_22_170001_add_package_metadata',3),(9,'2026_12_22_180000_create_profile_onboarding_tables',4),(10,'2026_12_23_092452_create_promo_codes_table',5),(11,'2026_12_23_092512_create_promo_redemptions_table',5),(12,'2026_12_23_102646_add_admin_detail_and_seo_fields',6),(13,'2026_12_23_120000_create_saved_profiles_table',7),(14,'2026_12_23_190000_create_community_features_tables',8),(15,'2026_12_23_200000_remove_country_analytics_package_feature',9),(16,'2026_12_23_210000_remove_member_analytics_package_features',10),(17,'2026_12_23_152707_create_follows_table',11),(18,'2026_12_23_171013_create_story_image_library_tables',12),(19,'2026_12_24_000001_expand_package_features',12),(20,'2026_12_23_172345_restore_complete_package_features',13),(21,'2026_12_24_000002_restore_complete_package_features',14),(22,'2026_12_23_181306_add_content_hash_to_image_library_images_table',15),(23,'2026_12_23_185059_add_thumbnail_image_id_to_stories_table',16),(24,'2026_12_23_191601_add_soft_deletes_to_image_library_images_table',16);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `package_feature_assignments`
--

DROP TABLE IF EXISTS `package_feature_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `package_feature_assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `premium_package_id` bigint unsigned NOT NULL,
  `package_feature_id` bigint unsigned NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT '1',
  `limit_value` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pkg_feature_assignment_unique` (`premium_package_id`,`package_feature_id`),
  KEY `package_feature_assignments_package_feature_id_foreign` (`package_feature_id`),
  CONSTRAINT `package_feature_assignments_package_feature_id_foreign` FOREIGN KEY (`package_feature_id`) REFERENCES `package_features` (`id`) ON DELETE CASCADE,
  CONSTRAINT `package_feature_assignments_premium_package_id_foreign` FOREIGN KEY (`premium_package_id`) REFERENCES `premium_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `package_feature_assignments`
--

LOCK TABLES `package_feature_assignments` WRITE;
/*!40000 ALTER TABLE `package_feature_assignments` DISABLE KEYS */;
/*!40000 ALTER TABLE `package_feature_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `package_features`
--

DROP TABLE IF EXISTS `package_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `package_features` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `limit_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `package_features_key_unique` (`key`),
  KEY `package_features_enabled_index` (`enabled`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `package_features`
--

LOCK TABLES `package_features` WRITE;
/*!40000 ALTER TABLE `package_features` DISABLE KEYS */;
INSERT INTO `package_features` VALUES (1,'live_chat','Live chat','Send and receive direct messages.','message-circle',NULL,1,0,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(2,'phone_calls','Phone calls','Share contact details for phone calls.','phone',NULL,1,1,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(3,'video_calls','Video calls','Start private video calls.','video',NULL,1,2,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(4,'profile_visibility','Profile visibility','Control who can discover the profile.','eye',NULL,1,3,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(5,'discover_visibility','Discover directory visibility','Appear in Discover People.','users-round',NULL,1,4,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(6,'submit_stories','Submit stories','Submit stories for review.','pen-line','count',1,5,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(7,'publish_stories','Publish stories','Publish approved stories.','book-open',NULL,1,6,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(8,'premium_stories','Premium stories','Access premium stories.','crown',NULL,1,7,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(9,'multiple_profile_photos','Upload multiple profile photos','Add more than one profile image.','images','count',1,8,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(10,'photo_gallery','Photo gallery','Display an approved profile gallery.','image',NULL,1,9,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(11,'bookmark_profiles','Bookmark profiles','Save profiles for later.','bookmark',NULL,1,10,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(12,'save_stories','Save stories','Bookmark stories to read later.','bookmark',NULL,1,11,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(16,'priority_listing','Priority listing','Appear higher in directory results.','sparkles',NULL,1,124,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(17,'verified_badge','Verified badge','Display verified profile status.','badge-check',NULL,1,125,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(18,'hide_online_status','Hide online status','Hide online availability.','eye-off',NULL,1,123,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(19,'read_receipts','Read receipts','Show when messages are read.','check-check',NULL,1,18,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(20,'typing_indicator','Typing indicator','Show when someone is typing.','ellipsis',NULL,1,19,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(21,'unlimited_messages','Unlimited messages','Remove daily message limits.','infinity',NULL,1,20,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(22,'message_history','Message history','Keep conversation history.','history',NULL,1,21,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(23,'no_advertisements','No advertisements','Remove member advertisements.','ban',NULL,1,126,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(24,'premium_support','Premium support','Get priority support.','headphones',NULL,1,23,'2026-12-23 09:13:46','2026-12-23 09:13:46'),(25,'send_images_chat','Send images in chat','Send image attachments in messages.','image',NULL,1,100,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(26,'emoji_picker','Emoji picker','Use emojis in messages.','smile',NULL,1,101,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(27,'send_gifts','Send gifts','Send gifts to other members.','gift','count',1,102,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(28,'receive_gifts','Receive gifts','Receive gifts from other members.','gift',NULL,1,103,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(29,'video_call_minutes','Video-call minutes','Monthly video-call allowance.','video','minutes',1,104,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(30,'story_image_uploads','Story image uploads','Upload images to stories.','images','count',1,105,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(31,'followers_following','Followers and following','Follow other members.','users',NULL,1,106,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(32,'social_links','Social links','Show approved social links.','link','count',1,107,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(33,'profile_analytics','Profile analytics','View profile engagement statistics.','chart-no-axes-combined',NULL,1,108,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(34,'story_analytics','Story analytics','View story engagement statistics.','bar-chart-3',NULL,1,109,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(35,'profile_views','Profile views','See profile view totals.','eye',NULL,1,110,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(36,'profile_impressions','Profile impressions','See profile impression totals.','scan-eye',NULL,1,111,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(37,'gift_history','Gift history','View sent and received gifts.','history',NULL,1,112,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(38,'advanced_profile_customization','Advanced profile customization','Unlock profile customization controls.','sliders-horizontal',NULL,1,113,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(39,'phone_call_minutes','Phone-call minutes','Monthly phone-call allowance.','phone','minutes',1,114,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(40,'daily_message_limit','Daily message limit','Maximum messages per day.','message-circle','count',1,115,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(41,'monthly_message_limit','Monthly message limit','Maximum messages per month.','message-circle','count',1,116,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(42,'onlyfans_fansly_links','OnlyFans/Fansly links','Show approved creator links.','link','count',1,117,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(43,'story_image_limit','Maximum story images','Maximum images per story.','images','count',1,118,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(44,'report_block_tools','Report/block tools','Report and block other members.','shield-alert',NULL,1,119,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(45,'eighteen_plus_content','18+ content access','Access age-restricted content.','shield-check',NULL,1,120,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(46,'package_expiry_grace','Package expiry grace period','Grace period after package expiry.','clock','days',1,121,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(47,'early_access_features','Early access features','Access selected beta features early.','sparkles',NULL,1,122,'2026-12-23 12:18:59','2026-12-23 12:18:59'),(48,'send_messages','Send text messages','Send text messages in live chat.','message-circle',NULL,1,300,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(49,'multiple_image_messages','Multiple image messages','Send multiple images in one message.','images','count',1,301,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(50,'message_attachments','Message attachments','Attach supported files to messages.','paperclip','count',1,302,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(51,'cam_to_cam_video_calls','Cam-to-cam video calls','Start two-way video calls.','video','minutes',1,303,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(52,'daily_gift_limit','Daily gift limit','Maximum gifts sent per day.','gift','count',1,304,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(53,'profile_visitor_count','Profile visitor count','See the number of profile visitors.','users',NULL,1,305,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(54,'maximum_profile_photos','Maximum profile photo limit','Maximum photos in the profile gallery.','images','count',1,306,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(55,'image_lightbox_gallery','Image lightbox/gallery','View profile images in a lightbox gallery.','scan',NULL,1,307,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(56,'monthly_story_submission_limit','Monthly story submission limit','Maximum stories submitted each month.','book-open','count',1,308,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(57,'premium_story_access','Premium story access','Read premium stories.','crown',NULL,1,309,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(58,'story_gallery','Story gallery','Add a gallery of images to stories.','images','count',1,310,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(59,'story_bookmarks','Story bookmarks','Bookmark stories for later.','bookmark',NULL,1,311,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(60,'early_access_stories','Early access to stories','Read selected stories before public release.','clock',NULL,1,312,'2026-12-23 12:28:15','2026-12-23 12:28:15'),(61,'engagement_statistics','Engagement statistics','View engagement performance summaries.','chart-no-axes-combined',NULL,1,313,'2026-12-23 12:28:15','2026-12-23 12:28:15');
/*!40000 ALTER TABLE `package_features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `premium_package_id` bigint unsigned NOT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cents` int unsigned NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_reference_unique` (`reference`),
  KEY `payments_user_id_foreign` (`user_id`),
  KEY `payments_premium_package_id_foreign` (`premium_package_id`),
  KEY `payments_status_index` (`status`),
  CONSTRAINT `payments_premium_package_id_foreign` FOREIGN KEY (`premium_package_id`) REFERENCES `premium_packages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,3,1,'mock-d87c66be-29a9-4734-9d60-66df5fddbbce',499,'paid','2026-12-22 11:32:59','2026-12-22 11:32:59',NULL,NULL,NULL,'USD'),(2,9,2,'seed-payment-9',999,'paid','2026-12-22 11:58:05','2026-12-22 11:58:05',NULL,NULL,NULL,'USD'),(3,8,2,'seed-payment-8',999,'paid','2026-12-22 11:58:05','2026-12-22 11:58:05',NULL,NULL,NULL,'USD'),(4,7,2,'seed-payment-7',999,'pending','2026-12-22 11:58:05','2026-12-22 11:58:05',NULL,NULL,NULL,'USD'),(5,6,2,'seed-payment-6',999,'paid','2026-12-22 11:58:05','2026-12-22 11:58:05',NULL,NULL,NULL,'USD'),(6,5,2,'seed-payment-5',999,'paid','2026-12-22 11:58:05','2026-12-22 11:58:05',NULL,NULL,NULL,'USD'),(7,4,2,'seed-payment-4',999,'paid','2026-12-22 11:58:05','2026-12-22 11:58:05',NULL,NULL,NULL,'USD'),(8,10,2,'seed-payment-10',999,'paid','2026-12-22 12:36:43','2026-12-22 12:36:43',NULL,NULL,NULL,'USD'),(9,11,2,'mock-7ca3ed7e-1751-4ef1-a248-fa929f1b4ee0',1299,'paid','2026-12-22 13:56:13','2026-12-22 13:56:13',NULL,NULL,NULL,'USD');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `premium_packages`
--

DROP TABLE IF EXISTS `premium_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `premium_packages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cents` int unsigned NOT NULL DEFAULT '0',
  `days` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `benefits` json DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `popular` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `premium_packages_name_unique` (`name`),
  KEY `premium_packages_active_index` (`active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `premium_packages`
--

LOCK TABLES `premium_packages` WRITE;
/*!40000 ALTER TABLE `premium_packages` DISABLE KEYS */;
INSERT INTO `premium_packages` VALUES (1,'Starter',499,7,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,1,0),(2,'Reader',1299,30,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,1,0),(3,'Lifetime',9900,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,1,0);
/*!40000 ALTER TABLE `premium_packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profile_onboarding_progress`
--

DROP TABLE IF EXISTS `profile_onboarding_progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profile_onboarding_progress` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `current_step` tinyint unsigned NOT NULL DEFAULT '1',
  `payload` json DEFAULT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `profile_onboarding_progress_user_id_unique` (`user_id`),
  CONSTRAINT `profile_onboarding_progress_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profile_onboarding_progress`
--

LOCK TABLES `profile_onboarding_progress` WRITE;
/*!40000 ALTER TABLE `profile_onboarding_progress` DISABLE KEYS */;
INSERT INTO `profile_onboarding_progress` VALUES (1,11,6,'{\"bio\": null, \"gender\": \"man\", \"country\": \"United Kingdom\", \"username\": null, \"interests\": [8, 9, 6], \"city_region\": null, \"age_confirmed\": true, \"contact_methods\": [{\"method\": \"phone\", \"visible\": true}, {\"method\": \"instagram\", \"visible\": true}, {\"method\": \"telegram\", \"visible\": true}, {\"method\": \"snapchat\", \"visible\": true}], \"show_in_discover\": true, \"gender_preference\": \"women\", \"available_to_connect\": true}',0,'2026-12-22 13:32:06','2026-12-22 13:40:42'),(2,10,3,'{\"age\": 18, \"bio\": null, \"gender\": \"man\", \"country\": \"United Kingdom\", \"username\": null, \"interests\": [1, 6, 7], \"city_region\": null, \"age_confirmed\": true, \"contact_methods\": [], \"show_in_discover\": true, \"gender_preference\": \"everyone\", \"available_to_connect\": true}',0,'2026-12-22 13:33:34','2026-12-22 14:25:04'),(3,13,6,'{\"age\": 18, \"bio\": \"Hamza\\nBusy\", \"terms\": true, \"gender\": \"man\", \"country\": \"United Kingdom\", \"username\": \"Hamza\", \"interests\": [12, 8, 9], \"city_region\": null, \"age_confirmed\": true, \"contact_methods\": [{\"value\": \"07473792008\", \"method\": \"whatsapp\", \"visible\": true}, {\"value\": \"03074471879\", \"method\": \"phone\", \"visible\": false}, {\"value\": \"@hamza\", \"method\": \"telegram\", \"visible\": false}, {\"value\": \"hamza\", \"method\": \"discord\", \"visible\": false}, {\"value\": \"@hamz\", \"method\": \"instagram\", \"visible\": false}, {\"value\": \"hamza\", \"method\": \"snapchat\", \"visible\": false}], \"show_in_discover\": true, \"gender_preference\": \"women\", \"available_to_connect\": true}',1,'2026-12-23 06:37:31','2026-12-23 06:38:42'),(4,14,6,'{\"age\": 27, \"bio\": \"sadsadasdasd\", \"terms\": true, \"gender\": \"man\", \"country\": \"Canada\", \"username\": \"sadas\", \"interests\": [1, 6, 9], \"city_region\": null, \"age_confirmed\": true, \"contact_methods\": [], \"show_in_discover\": true, \"gender_preference\": \"women\", \"available_to_connect\": true}',1,'2026-12-23 10:40:24','2026-12-23 10:41:44');
/*!40000 ALTER TABLE `profile_onboarding_progress` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profile_photos`
--

DROP TABLE IF EXISTS `profile_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profile_photos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `moderation_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `profile_photos_user_id_sort_order_index` (`user_id`,`sort_order`),
  KEY `profile_photos_is_primary_index` (`is_primary`),
  KEY `profile_photos_moderation_status_index` (`moderation_status`),
  CONSTRAINT `profile_photos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profile_photos`
--

LOCK TABLES `profile_photos` WRITE;
/*!40000 ALTER TABLE `profile_photos` DISABLE KEYS */;
INSERT INTO `profile_photos` VALUES (1,14,'profile-photos/0QRhv8vwvNtiTCSSIDqahXheo9D5JSIwlWRDCM6I.jpg',0,1,'approved',NULL,'2026-12-23 11:28:20','2026-12-23 11:35:59','2026-12-23 11:35:59'),(2,14,'profile-photos/ysON1bDGJRT7nflvNU2xEhpeGl10qqhRsFa19x2V.png',0,1,'approved',NULL,'2026-12-23 11:36:06','2026-12-23 11:36:06',NULL),(3,14,'profile-photos/w1lzAA64pakU3DFYCsz2L6oQlVurlDK4iPabs4eB.jpg',1,0,'approved',NULL,'2026-12-23 11:36:12','2026-12-23 11:36:12',NULL),(4,14,'profile-photos/6tNURRpmOOYW8Odzh5ObUibAlNWu3BOKFvsdo4EB.jpg',2,0,'approved',NULL,'2026-12-23 11:36:21','2026-12-23 11:36:21',NULL),(5,14,'profile-photos/cOyw09KeKna6SATR1t0Y1u9apfH6wzbAuDuv5jqV.jpg',3,0,'approved',NULL,'2026-12-23 11:36:26','2026-12-23 11:36:26',NULL);
/*!40000 ALTER TABLE `profile_photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profiles`
--

DROP TABLE IF EXISTS `profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anonymous` tinyint(1) NOT NULL DEFAULT '1',
  `updates` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `profiles_user_id_unique` (`user_id`),
  UNIQUE KEY `profiles_username_unique` (`username`),
  CONSTRAINT `profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles`
--

LOCK TABLES `profiles` WRITE;
/*!40000 ALTER TABLE `profiles` DISABLE KEYS */;
INSERT INTO `profiles` VALUES (2,3,NULL,NULL,NULL,1,0,'2026-12-22 11:03:24','2026-12-22 11:03:24'),(3,10,NULL,NULL,'avatars/7LFL8c6oLNAJh01QyZUPMjFOPEbabDJ1yWFr0rWF.jpg',1,0,'2026-12-22 13:29:40','2026-12-23 10:18:06'),(4,11,NULL,NULL,NULL,1,0,'2026-12-22 13:55:54','2026-12-22 13:55:59'),(5,12,NULL,NULL,NULL,1,0,'2026-12-23 04:18:44','2026-12-23 04:18:44'),(6,13,NULL,NULL,NULL,1,0,'2026-12-23 06:50:52','2026-12-23 06:50:52'),(7,14,NULL,NULL,NULL,1,0,'2026-12-23 10:57:25','2026-12-23 10:57:25');
/*!40000 ALTER TABLE `profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promo_codes`
--

DROP TABLE IF EXISTS `promo_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promo_codes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `percent_off` tinyint unsigned DEFAULT NULL,
  `amount_off_cents` int unsigned DEFAULT NULL,
  `max_redemptions` int unsigned DEFAULT NULL,
  `redemptions` int unsigned NOT NULL DEFAULT '0',
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promo_codes_code_unique` (`code`),
  KEY `promo_codes_active_index` (`active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promo_codes`
--

LOCK TABLES `promo_codes` WRITE;
/*!40000 ALTER TABLE `promo_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `promo_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promo_redemptions`
--

DROP TABLE IF EXISTS `promo_redemptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promo_redemptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `promo_code_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `payment_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promo_redemptions_promo_code_id_user_id_unique` (`promo_code_id`,`user_id`),
  KEY `promo_redemptions_user_id_foreign` (`user_id`),
  KEY `promo_redemptions_payment_id_foreign` (`payment_id`),
  CONSTRAINT `promo_redemptions_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `promo_redemptions_promo_code_id_foreign` FOREIGN KEY (`promo_code_id`) REFERENCES `promo_codes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `promo_redemptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promo_redemptions`
--

LOCK TABLES `promo_redemptions` WRITE;
/*!40000 ALTER TABLE `promo_redemptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `promo_redemptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `saved_profiles`
--

DROP TABLE IF EXISTS `saved_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `saved_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `profile_user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `saved_profiles_user_id_profile_user_id_unique` (`user_id`,`profile_user_id`),
  KEY `saved_profiles_profile_user_id_foreign` (`profile_user_id`),
  CONSTRAINT `saved_profiles_profile_user_id_foreign` FOREIGN KEY (`profile_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `saved_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `saved_profiles`
--

LOCK TABLES `saved_profiles` WRITE;
/*!40000 ALTER TABLE `saved_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `saved_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `saved_stories`
--

DROP TABLE IF EXISTS `saved_stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `saved_stories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `story_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `saved_stories_story_id_user_id_unique` (`story_id`,`user_id`),
  KEY `saved_stories_user_id_foreign` (`user_id`),
  CONSTRAINT `saved_stories_story_id_foreign` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `saved_stories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `saved_stories`
--

LOCK TABLES `saved_stories` WRITE;
/*!40000 ALTER TABLE `saved_stories` DISABLE KEYS */;
INSERT INTO `saved_stories` VALUES (1,6,3,'2026-12-22 11:18:26','2026-12-22 11:18:26'),(2,6,10,'2026-12-22 14:19:49','2026-12-22 14:19:49'),(4,3,10,'2026-12-23 06:36:48','2026-12-23 06:36:48');
/*!40000 ALTER TABLE `saved_stories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('0hfvsTwNvLiZjHAH2V9nVSmo3Z7VWgcyxFRIGgak',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbmsyUWtKQlYyVXlkV3QyUVdwRmNVaHdSMVJ0YTBFOVBTSXNJblpoYkhWbElqb2lPVkJUVjNsVlZWSjVXalZJUlhGUlVrcEhTMHRETTNGU05HY3pURzE1Tmsxa1YwOXRLMVJUWmxkTmNESnhLelJJYjJoRmFVTnVVRE5uZWxwQk5EQk5RV3BqWTNSVU0xVndVa1JHTW1WWFZGSlFZVFozWmk5alVscDFXSEJpV0VkVGNISTRUMFJGV0hGeWVrRkthWGRqTkVWeFRuRnNWRkoyY0N0TVdua3JSSEY1ZFc1SmJ5OVNVSFZrY1VGUVEya3hTR2x5U1dSVVpsTkdjazB5UTBwQkwxWlZZWGRDWWpSdVNWY3dhazFUTDFKNWR6TjJRVWhXUnpaTFFVeFdjbWR4TUhoNE1XdHNXWE5CVEVnd1JscDRPR1V2Wmtwc2JqWjRNVkVyVjNWSmJ6UTNVbkY1V0dOVGJVWlZiejBpTENKdFlXTWlPaUptTlRnNFlUSXhOVEptWWpnM09ETmhaak5tWldWaFlqSXhObU0wWm1RelptVTRNREZoTVRneVpUQTFPRFJsWTJZd016STNaR1ZrTWpZeU56WmtOR0k0SWl3aWRHRm5Jam9pSW4wPQ==',1798018639),('1844KgQqaQqIEf1H9WJDyc3vZ6V3Ou5arQ6dr49j',10,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJazE0Tms0dlRVbDNkRFI1WTNKWlZtYzVXa3REVlhjOVBTSXNJblpoYkhWbElqb2lRVzU2UzNSMmREUnFWeTloUmxGUFUySTBVMlZWYURKbE4wWlJja0pyWkhaUE1YbEVjMHRIY21ScFMwTnJhbEpMU2xJM04zVjBURE5VZEZKUWFrd3JNR2w0WW1KVlVqWkNSRFZLWkVseGJEWkVTWGhaSzNBNFMyOVdaRzFGWnpKS2RubGpaM000YWxwc0szTm1ZMkZWUjNSVlFqbEdTMjlRUm5ocWFFTXZaV3B4VlVRcmNGZFRkekEwVFZOamFHVjZNa3B5TkdoNmFEbGpUVlZvYmpkeVZURXhUbkY1U0VsM1QxUmFkbkZYU0RCTFdYbEtNbnAxU0c5S05GcFJNMVJCVFVFd2VVMWpTV0ZUY0c1eFZtUm9Wa3BzV2tNeGVreHlWMlp5V2pCaU5HaFJRMWRHT0hkaVoxbFVkRXBTU1VvMmFYUkRWSG95VWxWRVZ6UlhOU3RIY0ZWYU1uRmlaMWQyZEZZMGFsQXJUazVvVVhwR1YzSkVTSEl2U25rM1luRmtPVmh3WW1FNGNsWnpOWEJ2YTJkSUx6TnlTRnBWWkRCRFNreDVjMUpoTlZoUlNUWTVTMDlPYkZFemNWWXZXRXBvTlZKaVNVWXZUamxvTTBoaFVHZEVjbUpJUkVWaVpYQXdkWE5RYlRGalZpOXNWbGx6VVdKdU5HdGphMDh3TXpoUlJITktWeTgzVUU5NFpqUkNSVWg1UkVoeGJsWlNObFF4TUN0U2FUQlVRMDlTVldSNmEwRnRSMFp6Y2tSTVJVeGtTV0owUVdoVmFGUTVPR2wxYjBKeVFpSXNJbTFoWXlJNklqWXlZbUkzWVRnNU1ESTNPR0poWkdabFpUVTNOV0UzWm1Kak5EbG1PV0k1WW1ZMFpUazJNV1V5TlRkbE5UVm1ZbU5oT1RjMlptRXhOVEJoWldFeVltSWlMQ0owWVdjaU9pSWlmUT09',1798025815),('1UNDHv1v14KcGK2bIuG60hKQfhPNohQkmsBbSGbs',10,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbEZwVjJJM2MwMXNUazlNWlVwcmFIWmhXakkyUzFFOVBTSXNJblpoYkhWbElqb2lSblZXY0daVmJqUlZiemhaUjNaVVJWVkZTakJpTmtwQ1lqRnVVelJWVG1GTmFYSkRlR0ZWVkZSWVQzWk1ha0U1WWtseFdsSmpVREJWT1hZMk5FbG9iM3BMU1ZGTU1qRkRXRWhOSzBaa05VazNOamRtYUM5VGFqRmFNM3BaWWl0M1FreDJNbGhaTDJoU1REWmpkbTVvYjBoc1psWjBPR3RDV1ZKc1FWVkNNVE5qUmtndk5XVmFUQzlYUkhGU09YSnFlVVV4VVRkVE0zZ3ZUMmwxWjJaNkwyazJhbTVPUlN0T1NUUXplamhtTW01bFZuTnljRkpGVmtodVVYUjNaR1kxVW00dlExaHRiMVJoVVd4S1dHRmpORUowTkRBNFpXZDJPWEJKTWxsTloyc3llWFpuTjNaNmJFZGFNekJzY2t0T1JIbGlVa3RRYVVkTGIwRlViMGxuVlZWT2FUbFNWM3AwWm5RdmVsVTBjQ3RuVjBkRk1IUXJja2huYlZGSGRUUjFjelpWTWpCMWRXd3hNVWRXY1Vwa2JHWlhSbWswU1V0S1F6QnBSVkkxWVhCaU9EbDBiR0l4YWpCM2NWSkhMMFpHYUhOTFQxbzFZMDlSV1dvMk9HVlVjRmhaVGpGNmVqbHJiQ3RLWldWVE9ESnVORWRFZUhSNVoxQmhhWFJLVjJ0SGQzbEdWRkEwV2xKVFNqYzRhVFowVDNabkszTmpNbWRyZFVoa1dHZGtTRkYyVXk5U1lrcGhTVVF4VlQwaUxDSnRZV01pT2lJM05EWTNZbU5tWVRVd04ySTFPREJsWlRBNFpUVTBOalJtTjJSbU9HRTRNR1JtWW1Oa1ltRTJOemN4TkdNeE4yVmhZelUwWXpBeE5HVTVaR1kzT0dRM0lpd2lkR0ZuSWpvaUluMD0=',1798020735),('251Fnae8qNOUP3r0GPmM0qHpZAjYi6MaCNyIbPWw',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbVU1ZFUxRlNFbFBiRkJuZDNsTk9UTkhlRk5DUkZFOVBTSXNJblpoYkhWbElqb2lTa1p5TkcxbU1qUmpVRkp2Y2pOSGVUTllORmR6Um5CM2FFaG9MMlpIZGpOemVVZEhPSFo2TVhkak4xaEdia1Z0TkRsVGVYZDNNa0pQY2pkT1JVbGhNMUE0UkZNeWIyZERiM2Q2Y2poVFVXUk9WR0pUVm5ST01FVXJkbU14Y0ZsaVJFbEhlblprWlhabGRFeE1VbGRIVVhkUlkwZE5jWGRuUTNKa2N6Wk9aR3RXYlVWdGQyRm1NMjFDYzJSemNHcFhOa3BUSzJwTFFYRndOWEF3UWt0NmQyd3dRbTR6ZW5GUk9UWXJWRWRNZUVoU09HeHllREJsYlU1bmNqQlhWWFkzVnpWWVVuVjJiVFpQV2t0SVJEbFhUV2h2TjJ0blpVeHVLemR2Tm5BdmFXNXBkbGRKYm1SU04wUlRTMGM1Y0dGV0wzcEdTVE5zVGxReFIzVnhWQzlCZWtwbmJEaFJaR0V4WVd4R2FIQXlaRGRCWm5Jd1JsZ3hkMnd4Y2pFd2RsSXdlV1Y2U0dGb1JYTlBjVTA5SWl3aWJXRmpJam9pTmpObFpEa3dNREV5T0RsaU56YzRNekJoTURBMk9URXdZamcyTjJJd1pERmpaVFJpTTJRNVpUQm1aVEF4WldObFpqTTBZelpqTVRZeU5XTmpZVEV5TVNJc0luUmhaeUk2SWlKOQ==',1798035316),('2inAmnykwtDjvlFlJ4bd88huyUudtcrLLLTwsl7u',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbnBoWlU1Q1VYbHdaVWxoY0M5aVZHZGliWGxaTkdjOVBTSXNJblpoYkhWbElqb2lPRVJ2ZFdzeVR6STBRa0ZRZGpWNlNFZGxVMU5sZG5Rd0swMU1ZbXR2YlZWQmIwTnVia0phUkhsRFJGUmhkSGdyU1dnMVdWWm1NMkUzVjJabVlYSnVjME5NUlRoNlptSjBibkZYY0d4c0wxbGliV2N6VG1WVmIycDJVVFpzZFhockwxVTVkVWczVDNKaWJrVXJMM2hZUzBGVWJVTm1NamQxYTJaTlZEZHBlV3RaVFdWcFRqWjRXa3BOVlZKWVFsaGlVa3RZWVhWQ1JGWTVhREl4ZFRkeFQxTllRelJhU1dWMVlraHNUREIxVFhFeVZpdGxlbXhFUjJ0elpXZFRiR2wzUW5GeU0zbFhZMHdyWWk5VFZ6TnZVMGw2TkdFNFdubFpUMGt2UVVVNVVETnZTbVo1VTFkeGFrODRZejBpTENKdFlXTWlPaUl4TUdaaE5UZzRZbVE0TTJRek1tRXdOVE0yWVdKak5UUmhObUZpWW1Jd09UVmtOall6TVROa05qZGxZMlJtWW1Fek0yVXpOelk1T0ROak5tUmxZalptSWl3aWRHRm5Jam9pSW4wPQ==',1798020700),('3UCBvnsTH8W8cPi6BzL9pCiY65SmUSfN0ly0hml7',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbmwzVjJsRFMyWmxWMjlQU1dkQ05VWnpWVEE0UmtFOVBTSXNJblpoYkhWbElqb2llR2h3VDFndlZURTRjR3huTWxoRGR5OHJXSE5TWlVONmVIZEtUR3RFSzBwdGQweEJNMlY0ZUdWa1ZYSndPWFpKYXpOaE9XTmFTVTE0TDFKeFUwbGhPVVZpTW5selFVcDZTM05qYTNkV1JuSlhlREpRVldkc1pYVmhhblpXT0dOSFYzSXdWR3hTYzNKaE5GbE9abTB4WVdGUVJXSk1iRWQ2UW5OS1FsZEVORGxEYzIxV2JETTRXWHBtY0RKNVREVjZlR2d2WW10c1FsTXpiSFJDTms1QlkwcFJhbmN4YlZWYVNrazRaVzh3VERsNlNVRlNRbFpLTmtkVFdVaGpjMng0V0N0NlpUZFVORnBoUTAxNGVtWTJaV1JUVkZkV1ZuWkNNbmhRV2tnNVdUbDNSRzFQTkhBeFdWWlplVzF2UmpOa1pqVkJiV2RJY0VGM00waHlWM1JFVlZZdlZtMU5NRFZDWW0xM1pGWlNSRkJPYkdWSk9WaDBZWGRDUldGUlkxSlZWVFpoYXk5R2NEZGFXVFE5SWl3aWJXRmpJam9pTW1JNE9XTmlPR0V6WmpNNVlqWTBaV1V3WkRZeVl6YzRPRGMyWVdSa056YzJORFEyWTJNd1ptVmpPVE5pTlRKa1ltUmhNREpqTURjd05EQTROV0l3T0NJc0luUmhaeUk2SWlKOQ==',1798022645),('6K2hs1vp58A0KVduVRMPNhRwwfLbRuPiQM7Oq7pe',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJblZYYVZVNWJrNWxkMFkyV25kbVNVeHVaMU5FZGtFOVBTSXNJblpoYkhWbElqb2lPREZTWm5WcVEzTjVjWGd3TmtVNFlrdE1XR0pCUkhKaE5XdHlNakZLWlU1MU5VOXVUVkJvV1ZGT1JreFpORFJRY0VGd2FsWjVZblpxZUZCVU5rNXZhbWRGUjA1UmJITkpWMEpZTlhKeWJFOVZUV0kxZEVWVVdXMW5VbkE1U1VSVmQzWm1RbkYwU2pnMlJpdHRjMXAxU1VGYVVVRlBTbUZEUnpOMFltbEpZM0JOTjFkR1ZreHRjMGRIY0hSWlZVbEdNMUZVWVdsd1RXSlRNVlpFVEdSeGVXSXJObXgxZFZaall5c3pkVTVhVkhKT2JVSkVSbWtyVFVKWUwwZHhOMnREVTFKSmNGUTJaVEV3UnpaM1dWVkZVRFozY1ZKM1VUMDlJaXdpYldGaklqb2laR0kxWkdRME1tVTRPR1pqTXpVNE5tRTNOMkkwTkRKbU9UWTVZams1TkROaU1qaGtNREZoWkdNMVpqWTRPREZpTVRnd01XTm1aalEyWVRVNVl6WTVOaUlzSW5SaFp5STZJaUo5',1798023146),('AMNBBRUKFO9G57HlIqR3h1KA3Ct7zFuLCDIXxKBT',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJa0UwVXpkSVEwTklNbmM0T1ZBNFdHTlRhRTVpYUdjOVBTSXNJblpoYkhWbElqb2lkM0ZDYjBsNU4wNUdTVXAwY3pCUVpXRTJWWE52ZUhBd1VFaHJSelozUkdvM0sycEZSME5YWVM5amNXdHlVa2x0ZGpkRlZGTnZXR014UWxCSVRFdzVSV1YxZWtOTlRpdGxXWGQ0V25Wa2FqQk1aM0U0WjFJek56QTNTVzlrTm1RNWNHbGxhamxGUWsxUE1HTTFZVmh0WXl0ME4wcFhORFZQZUd0RU9UQTBTek5JUkdrNEsyNDBWeXR3YmtJM01qSm9lR1J3T0dZek9HSjZhelp4ZWxsaVdsVjBSRkJXVmpBMFdtWnBUMk00Vm1wVk9WUk1RekZrT1ZBeFdrcENiVFo0V21OV1JqTlBhbEphZWpRNVpraDRiSE5EVDBadFNGZG5iMU5tWW5wWWVsRlVZMmxhTVZONlEweDFjejBpTENKdFlXTWlPaUpoTURNeFl6RTVZekpoTVRNNFpERmpaREZoT1Rrd01UVXlZV1JqWVdNd016RTFaalExWVdRMVlqSmxPR0UwWkdWbE0yWmhPR1kzT1RBeVpqRTFZamt5SWl3aWRHRm5Jam9pSW4wPQ==',1798024751),('auJU9iZjmQbWZNwMEHHbaGkJ3UKPFy1irpDPAwye',10,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJblpWTTBaTmNVMUZVRzlVTVRGME9VZDROaTlyYldjOVBTSXNJblpoYkhWbElqb2labXM1VjBacGQwOW1iRFI0YzFOdU5XTkVLMGxQTjFkNFZHdHZVRGRSTm1WTlJrZDZiMXBLUWxjeGEzSmhWV3hKYVhCeGNEUnZMMEZKUVc5emFUWnhjMDlLUTBZeFlUVjNabEJGWjAxcmFERmhVM1ZaWmxsRloyTkhZVEl3ZGpaTlNDOWxVM0JPWmpNeE1UTmlTWGt2Uld0U1YzTjZhR0l4YjJac1dUQXpVWGhyY25oWmMyRkhVMWRGWlc1U2RuWkpTRVY1T0dJNGNrbDZiRkl6ZEZGYWJpdEtlVkJPTWxBM05rVkRXR1ZTVGk5b0wzTllkekZ6U25Cck4wWk5PVE5hYm5oWFEzWkRVbGh1VlRBcmQydHFRMjV6ZFVFelZFbEtPR1IzUkVwTE1YTm1iMmQxVW5Sa1luRkpTa1JqVG1OMFMweDRRMGh6YWt0eU4wMXVVVmQ2V0V4RE5FcENiazFUYjJKQ00yVjJhblpVWmpaR1MxUlRaamR2VUVGd1RUWlJkR1pNUm1GVGFEbE5kR3B4U0VsaWNVSTBiVTVSVm5seVlWWmxLM1pqYm5aUmR6VjFWblIzYzBoV1RVTnBjREJ3VFdkWGRHOU1kRUpsVFVKWk5EQklOMnQzVTNoTlFWRTNaMjFqWlV0RVNFMVJla3RaVEhCUlVEUm5NMGRZUkhWNFN6WnBlakJpWjJGdWJFaHFiRUZZWldJd1NWTkdOSGRYUkUxMFltaEZNek5MVVZkaWNXSkJkRWwwZFM4eVRtdENTRTl5ZVdoSU9XMUNRV3RMTTBwTk1YSlJUM0YzYTFGS05UWjFVR2Q2TW05RWJreDNhSGM5UFNJc0ltMWhZeUk2SWpFNE5tVXdZV1E1T1dJME4yWTFNbVl5TVRrM1ltTmpNRGMzWVRBM01qVTVaR0kxTWpnNE5qazRZbVJqWVRZNFpqUXdZalJrTXpBMU0yUmpNMkV4WlRZaUxDSjBZV2NpT2lJaWZRPT0=',1798026369),('BzmJl8fVJeo4Ei4Cndw2zXHizr6HviFrypjv3Fwk',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbTlLUVZsbFEyUmFLM2QxVDBka1ZrUkVXbkZFU0VFOVBTSXNJblpoYkhWbElqb2lLMk16ZG1OR1ZGcGtZVFF3WVhodFZHTmxNVTA0UkdZeWMwRm9OSGQwY1ZONlZVRmpaakJoUW5Nd1JVdFFZVmhSZEcxWmFWVmpiMWx0Vm1Ob1lWTmpiVUpPZVVwSlJYTlFhbWtyWmxKUWJHSkJkR05OZUZZcmRIQkRaelZzVW5kb2FXeDJVa1puVDI1RFNtSnphRkJwWlhsdFJsRXdkMVJaZWxST2FWUkxSbkFpTENKdFlXTWlPaUl3Tm1ZNE56Z3lOVFU1TlRaaVpUY3lOV1ZtWXpjMVpXTTRNamMwWW1Zek0yUTBaVFJqTW1ZMlpqWmtZems0TVRrd056UmhZMlUzTXpBNFpEVmhNVEEzSWl3aWRHRm5Jam9pSW4wPQ==',1798026357),('cSaEMcdcdzc8Pe3J0y6zlqCNYfuptNYOHHBecU6C',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJaTlMTUVaVWVFOWFSWFpaUVc1Sk15OXRVMWxHWmtFOVBTSXNJblpoYkhWbElqb2lZVlY2UkV3dlRESkNaMEV5VGswNFNEWnhRWE5OWkc1SmJpOUhkRkpsYkVVeGJFMXhMMjlYTjIxRlVWTlNhWGREZVhWTmJ6TlZaRVl5WlZsR2FsbFlhVXhVUTBWdVJsRlhSVlkxVTFvMk1Fc3pkR0pMWTJsWlRuaFpjMjlHVEhOT1lVRnpiWE5aVW5OTVVXUkhkV2h6WkhFMmRFUlFNWGxrTXpCcGVHdHRjRmRHVmxjeWFFbHdaWEJpVkZRNGVGQm5heXR1YTJKbFVVRXhhbU5oY1VkM1NIWkhORFVyTTNoak9IQlJVMUJ2YkdFeWQwWk9WbFpCY1Rob1FXeEdWemxtVjB4NmQzcHhaWGg0UTFaWU9WVlVaV2RLYTBKMFJEUkpWVEY2VDFCWFRubEpkMVZxZEU1a2RrZDVWVDBpTENKdFlXTWlPaUkwWVRReE5XRm1OakU1WTJKaFl6VXhOamRpTVRaak1UbG1aRFEzWmpSbVpXTm1NamhoWkRBM1lqTTBNVEJpTWpSaE5qRmxaR0kyWVRZeE5HTXpOMlF6SWl3aWRHRm5Jam9pSW4wPQ==',1798020700),('d9UsAopBGsR0ChIHES6zAhoo9EGZult1yztcovLQ',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbUZUUkdOTFJIbEplREZXVG5saFVrSklORkExYjBFOVBTSXNJblpoYkhWbElqb2lOMWMwWjNFd1ZVNUlVblZVY1ZwQlRVWTBMMU50TlV4TGVrcGFVWFZKVTJaalZEZHlUVGd6Y0RGQ2NVMTFSVUV4V0RkWFJYVlZVVkZRVlZscGIxTndNMGRCTlV4V05YaDJSWFV4V0d0YWREQmFSek5zTm1RdlYwUXpSV05HTW05M05FZEpNMUpsUTNaRk5FSmhPVWN5VjFKVGJpOVdaRlJ3VlVKWGQyZ3lXSGhaYzFjemJVOTVhR2ROVG0xalVuQlNVR2RIUVhKc1ExRTVNWGhEZFZaTE4waElSRk14WTFaWVNUVmtOV1YxVlRFclRXeHRla3BQS3k4MVlVbEpiRVl3YmxKa1dGUmlRMDAxTmt4TUsxTTJaM2RZU0VoUFp6MDlJaXdpYldGaklqb2lOekpqTm1KaU9UWTFOalF5TkdWalpUSTVZVEF5TXpneE9XVTFOVFF4TVRGa01tUm1Nelk0TkRkbU56YzNZVEExTjJJeVl6a3pZVGd3TXpkbE5UWXpNU0lzSW5SaFp5STZJaUo5',1798024751),('DCjXk6CvfEquGmJkAYaU831D1sTtIwN7zjPUbD56',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJazFtVVdGblZqTlBORkpDYkRCSWVXUnhjV3N5UmxFOVBTSXNJblpoYkhWbElqb2liVFkwU1VKc2NsUnVUVTFsUWtFNUwycFZUVXhRUjJsQmJVVjFlblJrWW04clNuRXZhbUpuVm5waVRtdGtaVk5PUjFWcGJubFBZV2hVUjNsTVNFaFBPRXhuVUdJcmFFVkRWMVl3VW1KUVJuZEtkM2xsYlZFNVMyaGpXbEprV1dkQ2NuZHNiMmxJTTBaTk1IUmFOMWxhTlZWQmRsUlNVbEpHY1ZCck9TOUpiRVZwTlZGTFZWWmtMekE1WkhSeFlWRklaWGw1YkhKaWNraDVWRlYxYzNkS2RrNDFWRWs1TVZwUFlqQkZkalZoZGs1d1NTOTBOR05MV0M5T2FrNXpjMUJEUVZKMGRtUlhZemhXUVhWT0syaGFLMVJaTldoUFFUMDlJaXdpYldGaklqb2lNVEE1TnpJNE16Y3dNemN6WldaaFpEYzRZbUkyWlRnM1pqYzFNemRtWlRGaVpESmlPV05rWVdJeFpqQTFOMkk0T1daallUSTRNVFE0T0dZeE9EYzRZaUlzSW5SaFp5STZJaUo5',1798035316),('dNbRSxBlMVh21HEyMV7IH4BIBQRArBtiL3eugCUA',10,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJa2hMUmxsNWFVTmpZMmdyWW5OaE56QXhiMkpqV2tFOVBTSXNJblpoYkhWbElqb2lTVXBHVTBSdFdrSkJiazkyUzBFdmNrNUZTR2xtU1dwS1ZESlJVMUkzZFVaTk0wNTBTVkpJUjBaT1N6ZFlkMjVtVjNONU0yZENlR3gzTmtoUFJHOVJVVXg2Y2xSTVYyNWxOM1pvZUhWaVFXcHhRbmRNWjJKRFlWbFBhbHBvT0RScWVqSm1ORmhEY0d4NlpFdFdOSEJzTldGUGRteHNjeXRQV25WdFFtRXdOemN2UVRSTlNHeFlVM2hJYVhvMGRYSTVZVFJQUlRSamFWYzRlazVhYUVVNWRrNWlSVzlIWnpoNVlYZDFZWEIyUTI1d1l6aHlhQzlpWW0wcloxSm5VVlpqSzJkSWJYUTJXa1ZNV1Zwd2MwRkVjVmhQZDJzcmQxbEpjbXhYVG1Jd1FXZExUMHQ2VUVKU1ZtSTJSRzVrVVVsR1ZFaGlhVmhLWm5wQ1dGSkRTR014UldOSGNFNWtPVGxMUm1oaFVHVkxPSFZIV0RsWlQwUkJiRmxEYlRJNVVrdFFVbFpxUnpCMGJYWTFUVGxPWjNKRlVUVlRkakk1TVZVek5XbDNRWEUyUlRkbU5GRXJhV1YyTkRoNFVFcEVUa1JMZGxkd1MzQlZWRkJaVXpCaGF6WlJVVEJJTVRSSmRuQTRZVVpEYWxvdlVIZGtlbnBYYm1Nd1ZIbDJUa3h3VjNWc1NIQjBPWEprUTNRMk1uVlBkazFPYkdKR1IweHpjRGhHV2xFM1YweHJlVWwwZEhSd1lVOW9ZbU5xVlQwaUxDSnRZV01pT2lKak9URmxNV0l4TURKaE4yUTJPRGd5WlRka056QmhNREl5Tm1WbVltVXdaVEV4WVRNeVpEbGpObUk0TldVM1pqSTVaR0ppTkRoa05XSmpPV013T1RJMUlpd2lkR0ZuSWpvaUluMD0=',1798022645),('dRLJiDS4kgUwJlNuVYzxzB3QxbNwvKdPAqUnJN3O',10,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','ZXlKcGRpSTZJa3MxY1VOaWFVWkxUa1pYVTFFeVVFWlFUVWRNUTBFOVBTSXNJblpoYkhWbElqb2lOVFJXT0d4UFVVVllhRGN4WTJWRGJsUkdTMlZvU2xaSk16ZHBkRGRGVjB0eFV6Tm1TVTB2UWxOTE5FazNhekV5V1hZMWNrdE9aSFJZYkRoUlUxWTJiM1ZGUlVJd1MxWmpiamhxVDBsaloxWmlSbk50UWxoc1lYaExWRWRNV25CeFFYTkdWelJzYTNsUFJsQjRPV2xyYlZwMk0wWlZaRVkzUm01bGFXdE1ZVkpQTWpaVmRuQnpiRnBUUnpGMGEzTnNWMHRsVWtFMk5HOHpTbVpNYUhSVEwzbzFVRUZtZFhSMlNISkdTaXRTUTJoMGNYaFVSMXB2UXl0RFpXWnNOeko1UkVwc1prZzBhMVJDVDNWd1MyNUlVbGxzZVhoSFdrcHdSV0pIZUdWeVl6VkZlVTloVG5KNkwxTTNjbmN6WlV0WU5UWnhVRzl0V0dOQ2JYZDZXVGc0YlZWUVlWTlpZMU56YlRsRFpuaHpSMDVPYmpWaFdHWmlLemRPTVhoRFF6aHdhVzB4ZFZFMFdEWlNXRVY1S3pOVWFreHFaR3hITjBaaVNtdGhVemgyTHk4cldVMW5VeTlEVkdZNWJtcEtkWHBCT1ZoeVdXVktUbTFpVlRCMWNra3pVbWxXZGpReFJWazFOMjVESzJSbWVVeHNkMFJuUjBKU01tbExUWEJUVHpkUU5HbGpVazl4Vld0RFdYWXJNMlJGUnk5bk1FbHZVVlJNYUVacFNEVjBTa2h4Ymtka2VYZzFlVmxSVEZKdlUzcFpMMUI1TVcwNWQzUXZMelY1U2s4dlFTSXNJbTFoWXlJNklqbGlPR1pqT1dJMU1ESTRZamhpWkRNNFlUQmxOelpsTTJOa01XVXpOakZtTXpVd01EbGhaRGxsTURNMU5qVmtZalJpWTJNelpEbGxOamd5WmpJM05EQWlMQ0owWVdjaU9pSWlmUT09',1798058643),('EaeAS3uuez3f1VO3akNN7BM0L4aqQTA7EL7YT8tL',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbkZVVTFWUWN5dDFhSHA0Tm5SVFRUUXZPVGhUWjBFOVBTSXNJblpoYkhWbElqb2lkRGd4ZG1wWk1GaENiSEZDZVUxSE4wdEZkRGRYZGpZMlVWWldhR2RIYm5sMk1ubE5VVTAwVEUxR04ycEdUMWQyY0dVNFJrRkhNakJHVjFSSmJHMUxjMDVwZDJaTWRTOXhhbGwwV0hSSFVtWkhkRTUxZW1NMFNsWk9SMkZKVldaVGJrNW5TR1ZETTFRM2NtZGlMMlpUZFU0NWIzRmFWSGREU2pKbWNsRmlVelZNUzJjd2NXc3pTRFZxT1ZaVEszRnFRMlZCS3l0NWFFdERSR280UTJOdFJtMVZaMDFCVERkSk9VY3ZhelZWY1RSaE5UVkVVRTlUT0RrNVFqTkVTMHByUlZKM1pHbFFXV1p1UkdSWFNITnhlV3hOWTJWUFQzaFFZamQzUTJjd00xVjNiMFYzWmtsS05WbERkejBpTENKdFlXTWlPaUl6TjJVMVlqbG1NelJoT0RJNVlUUTJNbUZoTkRJM016ZzNZekk0WXpRNFlqbGhaamczT0dKa1pXVmlaRGd6TkdSaVpUWXpNV1JqTlRFMVptUTFNR1V4SWl3aWRHRm5Jam9pSW4wPQ==',1798023390),('ebcZyyMhWmK8BKI2a5pO92lGb5fRO0uprr5LLl8p',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbWxaZDFsc05XOW5jVkZGUjJwaWFGQjJVbWs1UVdjOVBTSXNJblpoYkhWbElqb2lZMGRqVGxGR01reFZWblZIWWtwdGFXdzRjRU5VWjJseWRFRnJRVWMwWjFvNWJIcGFXbk5UVGxWMVozZHdaR05oTjJJd09WUjFjVzV0VnprcmRFTm1OSGc1TldFd1JYcENhMmRIYlhsNVIyUnlVVGxPTURKaVlVWlRhMDlNWldsT1ZraEdlVXROVTBSalFtRllhMlJrU0dkWmFFbHJOWHBYT1hwSlFXUmpZazAwWkU0eFYxaERlR3h3VlZWb05GaGxTRGxMZUVsWmEwaGlOVGxtU21KcGJsQXdOMUZ2T0dnMVJUVldZM2xOYzNkclFYVTJkWGhUTm1KaWJrNUpXVllyU21wT1RWbHJkM2RFUzJjeWRtOW9Za0YxZGpCNlFWSXZPR1pVYmtsaVVIcEthVkF5WjFCWU9HWldhejBpTENKdFlXTWlPaUkwWWpOa1pEUmxNMkU1TmpJMlptUTRaalV4TUdWaVpEWmhaREJpTURZeU1XTXlZMkkzWVRKbE1UUTFZbUZoTVRBeU1HUmtZMkkzTlRCaU5UVmtaak5tSWl3aWRHRm5Jam9pSW4wPQ==',1798022469),('F6Sh5qmiaifijq3Lwmp1lC2SV6yD6qK5xE1pOfWv',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbmROU2xKS2VIUkVjR1J1VmxKSlExaG5ORVZuUlhjOVBTSXNJblpoYkhWbElqb2lObmRwV2todFNsUXliR0Z5VkhSaGJEQTBUMWwxTTBkQlIwbHRNWGgwUkU1T1pFVnVPWGhzWmtWQlpXWmlVemw0ZFZkV2FqTlhNMWN2ZEdObVlrdG5NWEZHTmxGdmFURm5iR0ZwWlV4SVpsaDJSR0ppVkVkbkwxUjNWSEJrTWxGVGNWUndiM0pVWnpnclRsbEpRMjVHUkRCdGEzZG9SbXBFVTJoTlNFODRhblZ4V2xkMFJXaFlWSGhaTUVWblNGZHRXRTlSV210NlQwZE9aR2czYUVvclJrMTFWMmx6U0VndlZFaENiRko2Y1ZFcllqTkRUbkoxVGpKa2VuSlhjMk52VjBZek56UnRiVU5RVUdkMmFtNHJjR0pwYTBRNFkybDZTMEZvVlc0elNqaFFlRzB4TUVjMU4zaGxUazh3VDNnMGJGb3pOSFpHVVROUFkwaGlhRGRyUkRWbVYyRTJXSFZwVVUxT1FYaEJSSE50UWtKbldFZ3hWSElyVUZKbloyNWthM0JDVmpOa2JFRmtLekpoZGpGTmJVOUVZbWhhU25jNVJXcHhNMnRpTUc4aUxDSnRZV01pT2lJeU5UUXpNak5tTTJabVl6Y3hPVGcyWXpnNU0yRmxZV1V5Tm1Fek5tRXdORFl3TURCa01URmpaV00zTWpJNE1tSTRZVE0wTkdGaU9ESmlZMk0yTWpnNUlpd2lkR0ZuSWpvaUluMD0=',1798035316),('FTQ58cSEhHxMKs3cowXHl2m4K8aBXzASS5EKNgHR',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJa1ZIWlZwc01qQTJibkphY0hKbk1FRkJOVlJpVDFFOVBTSXNJblpoYkhWbElqb2lRMWxZU0M5Mll6aHVSR1ZyZDNSQmIyTjROV28yV1c5WGFHNHJUVk1yYlVOa0wxQTJiVTVrWW1GV00wSlpWME5NV2xKc04zUkpjRkppYnpWWmRVUlBhbU5uYVZGRFNuY3dTMmxFUkM4MVZHNVFSWEo0UjBsQk1uQnZVVGhPUnpWdVFYbDNVVlJSU2pGMUsxUlRNM2xVUVVOMlRrOU5NRXAyUkhCSlNTdEJTa2hpYm5KbWIxaEJWbk54T0RobFdFaERUMnhqUzFGS2RWTnFWakpQUkdoUFdUaGtTbUp5V0RoYWExRnBNa3B3UlhKTlUwRnJSRFpXWkhadlRreHplV1ZHZUd0eFNFdGFOMHRIYUZjMVFuTkJhbGhuTUhkd2JqTmtkRll6ZEhCM2JGRjBhR0pqU21wMk5VRlpZejBpTENKdFlXTWlPaUk0WXpsaE1EZGtPR0UyTW1KbE5qZGxaakJpTlRRNFltUm1ZakJqTkdFM01qY3dNak5pWkdSak16a3pOak0xTkRjek5EQm1PVGRoTm1NNFlqSmhNR0V5SWl3aWRHRm5Jam9pSW4wPQ==',1798035316),('fuJMO8SlfACq57qEsXH75td9dgeinltDpBVF7Ukh',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJa3hXUmpkeWNtZzNTRE12VkcweVJqY3pOV1pvYlhjOVBTSXNJblpoYkhWbElqb2lNV2t3SzNrelVrVkZhRUpEVVZwMmJuSjRjbmxZYTFOYVdHMDFORVJuTkc1SWJGRTRiVWRNTDJsbU9XbHNURnAyYjI1WlNISktUa05LVG5sNGNqbDBjVmhhUTJRNFMyUTRiMGN2VG5KSmRXSkNORFIxVUhOUlEyWlpUVFJIUldSNVprMUpaMUp2V2xWRU0yNXJXRGhwYjFWaWQzcEplamRXZFc4MVdXUTRha2RKY1daQ2JIRldSbmRLTkRBMVMyWXlkQzkxYm5WS1MwZGFNRGRYVTBKMU5HeExkakZuYkd4M1IxVm1abk5vUjJ0RmEyOU9hV013ZGswd1YyRktjV00xUkZWWmNIWmpibEZyVFZoVVFWTXpjSGsyTjBwc1F6Qk1Rak5hUzJNdmN6RlhMMHQ0U0VsSmVETjJaejBpTENKdFlXTWlPaUprWVdVeE9UYzRaVFV6Wm1VeFl6VXhPVGxpTW1VMU1HWmxaVE15T0dZME1XUTBaamxsWVdWaU9UUmhZMlUyT0RRNFpUVTFaV1EyTlRrd1lUWTNORGMySWl3aWRHRm5Jam9pSW4wPQ==',1798023147),('HPd6agHKDmIN9P4VD8E5MSLmkTelbRFWMZcIbi32',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbE5RYlc1SFpqY3ljVEY1V0hWbmRHMDFhbWR5Y0VFOVBTSXNJblpoYkhWbElqb2lZbk5ZTVhoWFQwUXlNRkJqSzB3M1VqVmxSa1I0ZUdFMVoxTkZiVTVwUzA5b2RuVTVZMmx0UVdsYWMwaEVZbUZaVTFOSlRUZEplVmNyZG1wS01FWlNSblJhVG05emQyNTJPWEpuTWxsRlEyd3JaVVF2VFdab1RWUTRMMGxxVFdNdmFtWkdhbTFQY25CaFIxaFRPV0pPTjNGaE1GWk1kREJrYlZKMVowNHpaMGRaYmxoa1pUSnRPUzhyTlVodlEyRnNNRE5yTVU1aWRYQnpWbEk1Wm5oSVduRkZkbFpOT0hKamFIUmtNMDA1ZWxGNlVVcG1lV2gxYlV4TFNWSnpkbnB6UW5GaWNtcDJUbFZCSzA1R1VYTk9SVEJIWVZsT1JWRnZiMlJZT1hsU1ZsRTJUM1ZXT0RoMEwxRkZWVDBpTENKdFlXTWlPaUpsTXpoak1XRXdaalE0Wm1JMllqY3hZVGc0WXpJNE56UTRNakptWXpZM056VTFNV1E0TnpRd1lqWXhZbVJqWVRrMVlXRXhOMk00WTJVd1lXRTVNelk0SWl3aWRHRm5Jam9pSW4wPQ==',1798018639),('HY5l8HjeU47xmjoKLrM4zdXkSVtjsuIselUXxTEK',10,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJalk1VkZSYVVFRnlSR0Z5Y0hKbVFsRmtTRkF6Tm5jOVBTSXNJblpoYkhWbElqb2lLelJyV1dOcU1FVlVSVmw2YkVzelVHMHhWRXhCWWtWQ1JXbDNka05ZVUdsU1UzTklheTlUWlZwU1UyMHJWbmRZYURKMlZHdzJjVWxsUkRoVWJUTTBhR0lyYW00NVJIRkxZV2x6WjB4aFkxaGphR3RZZVdjeGJVdG1ZbGh6WWt4c1YzWndSRkZSUTFSQlNsRXJkbUZqZFVsUk5sSnpaa0p5UjJoeldWcHFZVFYzVTJOV1QweEtkemRtTmxFdmVUVnRTRmRLTTFGRVkwNUxhRWxFVm1aak9GSllkbmhhWkhRcldtSkVia2x4UlhRemFqa3pSRlZrVTB4SmVVdDBielpxVWxoU2RYVlFNVXRZVTFFMVZXWnVaelp3S3k5dlN6bGplVVV2YUV0c2RqWjVUekF6Um1GM01WWnpNa1IyZUhSeFZqSlNWRkp4WVVGWU5uWktXR05oVG0xTVlUVXJheTluYjJGRk1TOWlNbmx3WlZocmRtWjNSQ3RZWTBJMEwyODJRM1pLYTJSRFVtSnlka2hOVGxobVlXSXllSEZEY21KTFoxWjNXV2xWVEM5TU1reGFTVkpyU0dGaWNYUnROREE1TlRGUmExZHVXbTlYTm01eE1YcGpObGcyYW1Wb1puYzBhM0pCWTBFMFVXTXJhMngzTldKWVdIWlZiRlUwWjI1aU1FRXlNSEZzVDNoTWEwTk1VR3BKUkVZek0zbGpWMWRqTUVSVlJuRXpja2RDUlVwc1NVTkRLMDVqY2pOcFMzQmhaMHBGY2s5U2RrWkNOREJMVkRncmIzQTRiVUpQYW5wVE15dDVhVEZwVUhVcmEwSkhiWGM5UFNJc0ltMWhZeUk2SWpBek1EY3dNekV6WW1NNE1HSTRNak5tTTJKaU0yUmlNR0kyTURjeE9UVTVaRFJqTXpZd1pqWTJNemMzWW1FNU9XVTRNMlZrWWpFMU5HVXlPRE13WlRNaUxDSjBZV2NpT2lJaWZRPT0=',1798023429),('K6RzvkdaxQtRP01zTV2CO1AJAiT4Tx9ovd2fqJUX',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJazUzVFhaV2F6SkROWFp0YzJZemVXZEVlRm80ZUhjOVBTSXNJblpoYkhWbElqb2laVzFLSzFsUU0weEVWWFZJTkRSb1JYSjZSV05MVm1GcmNTdFNTMk0xVW1OSlNuWXhRVEJoWkhsbWQyWmFlSHBYUjJFd1owdG5PV0pQT0dOcE1uZE5hblZPSzNCSVZVaFdlRFpGZERkTU4zUnNhRnBPVW5wUmVtdzVkSEJrZEhoS1ZYRnVhMkY2VVUweFVFMURjbmw0V1N0NFZWWm1TMjB2V1ZRd09IbFpSRTV3WVVsWFMwVlRNRGgzWkhCRFJFZDFNbE5xY1ROSFprbG5NVlptWkRaelozTlRVbkY2VlhSTFExcE1ia3BFUW04MGNrOHpVR2c1ZW1rdk9FaEtWa3Q2YUVjelNtZDFMMWN6YzFSSmF6RnFZVE5JTmxocVpVVlJWRmxsUVROa2VsUnhaM0I2T0d4S015dE5OSGw0TTJKVWRWSkVaV1ZRVGpablJYUnpSVWR2YWxRM04wZGlRblVyT1RCRVJXdzFRbnBNY1dneGJFaHZhRkY0YkN0VFEybHFZMjVETnpGWlVsQlVOakE5SWl3aWJXRmpJam9pT1dFMFpHRmlOakE1TmpnM09URm1OelpqTTJVNVptWmlNbVpqTVRjeE1tUmhaVGM1WVROaFlqTmlaR0l3TTJNek5qSTNNV1F5Tm1NNVpEVmpNVFJsT1NJc0luUmhaeUk2SWlKOQ==',1798035316),('KVVrpVyaQMORxkR6ZULOSNGeGpWqDyQxSJq946Ts',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbkZQZEhVMmFYSnFlWEJtU1ZFemEzcDRZazFOVjFFOVBTSXNJblpoYkhWbElqb2lRa0pvVXpJMk1HaDBNMHg0YlhWemEySkVLM3ByYVhKb1YweFZNMndyUm1GU1RtaEJVbXBOVUM5YVpqZFBhV3hDWmtwek9HbG5OVEZsTHpGUU9TOW5VWHBpVG1WU016ZzNjV1JDWmk4NVkwSTNlSFZ2Y25NMVNETnNielEwY1djd1FUaFBkV2sxWVhKMVJUZE5XbGRqY2t0dVNrcDBTelZ0YTFSck5WSjBkM1o2ZDBGS05tUjZhMjlyYUZwTlVsazBibEpuTXpWNllYVmpWRTVXVGt4RGRHaFdkVlp4YkRGRk9WUjRTR1YzV0UxaVlYSnVaSEIwVTFObFRrdG9kVVZTTkZrclJsVm9TRXhZTURGWFJXeEVUMHhtZFZjelp6MDlJaXdpYldGaklqb2lZbVU0WW1ReFptTmhPV1EwWVRaaE9EUmpPR1U0TURCbU0yRmlNMkUwWTJZM1ptUXpaV1k0TWpVd016VXlZbUl6WVRGa00yWXlZbU01T1ROaE5qTmlPQ0lzSW5SaFp5STZJaUo5',1798022469),('LYDjPTAoG3YwCTeZ9o7jIn4GmnPYY1baEOypzH4V',10,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbWRoTjFKM2J6aGpjMk5hZW1oM09GbEZjWFJpZUdjOVBTSXNJblpoYkhWbElqb2llVWtyVDNkNFVsQlVSek0xYjJwVldtWjViRXQ1TWpKeFlsSkJObkp3VVhaSFNVcFNiRGxvZDFSelVsWnJlbXQyVW5rMVkzbDNTVzVZY3prd2MzZHZUMDlRTTFCR1kzSkdRWGxsZVRZNFpYUlViVXBpTjBWemQwRjFRMDl1ZUdzM04wbDRURE52TmtKaWF6TmtiamRPT0VkT2QweDVRMGh5UmpjNE9FSlJTazEyYVhaRlFWSktOREpPTlhscGEwZ3pSbVF4TkVac2NUZGpZVUlyUWtOTGFUbDRVSEo0YlZScGVWTTJiQ3RxWVZSeVlqZEVkRkZSY3pkSU5tNVNWV1pQYnpsRGRrRkVNbFpPZFhveUswY3hOMWhGU1VRM1NWWllUMWhRV1RKbmVtOTRVR3gySzA1M1kyeDZVamhvWTFWUE0yeEphV1JxYTFWVlEyNTNTMnh1UkdwclQwd3JkR1JsVlVJM1kwNXdhRUpKV1RSRk1IVXZUVEp3U2tOR1dHazROMVJhY0dSeVQyaE5SRGxSZVdWT1NsUnBSRWdyVGtGNVpVbEVkaXRvT0Zsbk4zVTBabk5SWkZkUFQzWmlaa1JyV25BMlQyNDFNV3MzWm1kTVdGcGpXbVZqUW5SQ1YwdGlTSFV3YURadUwzbE9hWFl5V1RGVGRqVTBkREpuUlRZelNGbFdTVEprWWs4d04yVlNSV1ZXWjIxRlpVeEViVlUxYjJrd2RWRkVlRUpHWkd4TVluQjNiRUZFVVQwaUxDSnRZV01pT2lKbE5EWmxZMkkzWkRaa01qWmpaVEk1TVdZNFpEUTVPVFE0WTJRMU9UQTBZalZrTkRCaU5qazJPV05rT1dKak9HUmtNMkV4TkRFME16TXhZbUpqWlRBNUlpd2lkR0ZuSWpvaUluMD0=',1798018772),('mgnSYkWg74Cnr8szdBBJBJ0J75alzPBFmIRdQBrJ',10,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbEV5Um1kS2RtWldSVWczUmxScmVEbGhiM2hXUkVFOVBTSXNJblpoYkhWbElqb2laVTFxUlRVNVJqVlJZWE5ITmt3Mk9HbFRaMmQzTjB4QlJteEdaVTVxWmt0V1owZ3ZlQ3RTYkZSTGRVWkJTWEZPVGxOeVJqRjRhVVZUTTNrNWMzVkRPVTVrZEVGaE0yUkpSMVpDTkZVeU0yUmxjVUY1WjNad2RUVnNZemRVUlVSdlZVRmFaRGQwZEd4UlJsVTFVelp6T1VOMlpYTnFibk00VWs0eGVGZFFabXN3VUdaTmEwZHNkbGxxYURCRFlWaE9OakYzZEc5MVJFY3lRa05JUm5saGFYTTFNMkY2ZVhWNE0zbFVMMEl3VjFKTWJUQnhVa1p3WkRVemMxVnVXWFUwVFZKNE1HTmxWbmhSV1dWak9XTnlTMkYzT1VKUmRsVjZTRFJvY2pOaWFHVldVVlJrVEdZMFZHMUlhbWxHV2t4UlMyMDVNRkY1ZEhka2NUaFVObHBFZFVVdk0yeHZORVkwVlZCbllYWnlhVlpMY1VaQk1DODJaVzAwYkVnek4zRnRiRWR4SzNvNVVpODBVbGxPWmxOblRtZERMMlZCUzI5d1UyZDRSMkpTVVRJd2NHMWtSRGwxV1ZWUU5qazNNMGhqWTJWSmRucFhjVWxrSzFSNFRWUm5SMGwyV0ZGTEwzWkhZa2MxVlc1UVkwdGxZVTFITW00eVpsUm9VbTVMYVhWcVUwRXlSWE5CVTFSRWFuaDNkMWN3UTFwdFUwUm5jVWxJYjA5Q05WRjBTM1V2THpSTGMyUktXVTh5UmxoNWEzSXdiblJ6Y0ZKMFpHUktabVp5Wlc1MlUxbGtOMGRRVjBKWFVITXllVE5VY0hCdWJXbDNZMmM5UFNJc0ltMWhZeUk2SWpjM016ZzJPVGxtTlRreU16RmlNekZrTURCa05ESTBOakF3TURBNU9XRm1PR0pqTW1VNVpEQXhPRGt4WlRJMlpUQTNNek01WTJaaVlqWTVObVkxWVRVaUxDSjBZV2NpT2lJaWZRPT0=',1798023253),('mR030j2kqHx59eJvwDWsp2VLnzt1SyL5J4nqCOEn',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJa0ZQVkZNNFRWZ3ZaSG94TWtGRVdWWnlaaXRXU1VFOVBTSXNJblpoYkhWbElqb2liWEJSY214U2VuVXZja0V5VldaalZIQjRlbU5TY1ZwWVdHeEJUbGRrY0ZoNWRFeHNiRXhCVlUxMFNEQTJMelpPTW05TVprUkNSamRJVkVWcWJuSnFSSGxOWkVGa2FGaDNObEIzS3k5aE1qQm5NV0l2UmpaSlFtUmpSSGg0UjNkRU1IUlFTemxEZURKM1JWUm9XbVZGTjBsRFNXWkNWbU5HZVhVMlNFOXJVRnBQZEZKRVdTdGpjMWxHUVZKWGFGcDVZVlpyYURSd05uY3ZPRmcxVWxBMWNtazNUM0JUT0ZGc2RIQndaR05IUnpOS1J6TjFXVmR3WmtNeGNEVnZOV0V6YWpJdmVFZE9jV3RVVVc5Sk5UZ3lTekV3WlVkT1ZVcHNhRzFKU201c1JXNVJjMHczUjFobU5ESndkejBpTENKdFlXTWlPaUkyTXpobVlXVTFNamcyWVRObVpXTXdNalZoTVRFd04yVmhOell4TlRnNFlqTTJPRGMzTVRrNFlUbGlaR0ZsWkdabVpqZzVNR1F6WlRWa05qZGhNelpsSWl3aWRHRm5Jam9pSW4wPQ==',1798035293),('OD4yy1it2sr8LpLALxdwOaNO2ZMtfonHiZXjedC4',10,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJalZHTVV0RU1IQnBaRXBHU21sVlpXazFRV3RSVGxFOVBTSXNJblpoYkhWbElqb2lhVmxJVjA5SmRXWkxMMFYwWTFORlIwOU5iVWxETDJkd1kxaFhZVU5XSzJRMVREQm9WQ3RVYlZNdmVHRmxSVEkyZFZJMVQwNWhhRWQyYkRZNFRqWjBWMHcyTTBaUWJVWkdUbEU0VW5sMWVERklTbTUwY3prcmVreGlaMXB4ZEdKNFdEWTVOMlZNTUhwWGJYaDVaemhzVXpSMmVHMTRiRGRJVEU1UFZuaExjWFpyTTFwT00wNVJjREV5YnpadlpFVldlVlY1ZWtvdlN6STNWazFVYWxKUVMxUkROMjlaVkU5NFZWQkVNMWRETVROVGJGUkhZbUpWVDNJNFNuZDZRbXhhUmtaUGFXOHhTR0ZxUW1sSVZGZEpWVXRoY0U5SUwxSjBMMWswWmsxVEswMUZibFpEVWxocFpHOXhhVkpaUVdVdmRpdHlNbXhMT0hnclFqZHdZMVZoTkZSQlpXSnJaekJoUVRSeVRsaDVNblk0VVZSVlVXcGthMlZFTVdkVFMxRnpVMG8wUkVGMlZEQlNURmRFY2tWV2VIUlNVRTUwVG1wUGVYbG1SVW9yY0VOWFJFTnpWV1ZMVVdOak9IVlhNMmd5VEdOa01tRmlReTlwU0N0b1ZVZE1LM0JOVWxNek5ucHdZMk40V0cxNE0xQnpWbFZCVW5SUU1ETjNiVGxNYUV3d1YxRnRlVTFhV21wd1ZVNTFPVkYzTVhSdVEyMTRVRElyTVZoR2VuZGFObFpSVEZoS2QxSlpSRTByU1QwaUxDSnRZV01pT2lKa1lUQTRZek13TkdNMVl6QXdPV0kzTkdZM05XSmtOVEl4TnpJek5EUXpNelV3TWpBM056UTRNalV4TXpoaVkyUXdNemc1WXpoaFlqWTRNRFptWkRsbElpd2lkR0ZuSWpvaUluMD0=',1798022996),('OiTTkORY43pFi7ceTc0y08FIWM89S0v3tfKy63tp',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJa3RqYWtFM1IzRjBUVGd4WVZCUmJtVk9lV05XTm1jOVBTSXNJblpoYkhWbElqb2laMHhsT0ZKdVZXZFRNMkpDU1hkNlJWQlliRnBzZWxGNVNGaHVhWEZWZG5GRE1HbEJRa2czTkd4clkxWlpjVEo1Wm5KWE4zRkRVRlZIYms1NVYxZzNVWFZCVVRKWE1USlBjV1JXUnpkbWJEQnNiRXd4V25Jd1pXSkpSamxvT0hSSWIwNVJRbkZwZEV4aVpYa3ZTSE5DTldoTlYwZFJaVEpUWW5SUlkxZzFiVzl2Y3pGQ1ZXZEtabFZTYVVabVdXOTZkbGhJWTBSVGR6UlBTbTlZVEVOSFJITTFXR0ZXVUdoR2VFMUVWbGhwUldWTWEwbHNObEpKVVZGWU9GQmxVbFZ2TjFjNFpIVlFObmsxVmtKMWRITnVZakF2WlZKVWR6MDlJaXdpYldGaklqb2lZemxrWmpjMlpEQmhZekU0TkdKbFlUSmpNVE5tT0daallXSmtZamt4T1dRME5EUm1OekV6T0dWaFpHTXdOek01WkRVNFltSmhORFkxTldNNFl6TXdZaUlzSW5SaFp5STZJaUo5',1798023390),('On3XspZXdCU2W74Q6k0a6LVFayCQF9EprmgIWI1N',10,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','ZXlKcGRpSTZJazVuY0VOVFdUY3liRE5XYmpNeFJqWllNR2cyTUhjOVBTSXNJblpoYkhWbElqb2lXREV3TUUxMmNHdDNOM0l3VkhsRlZ6Tmphazl3UzBGV0x6ZEdkSFIzUWl0UVpFMVhhbVJXVW5WcE5sWnZaVzhyU21GUGFXVmhhMGh6V2xkcVRraE9kRTlrVUN0WU1GbFRaalozTjJjelJEazBlR2d4ZDFGb1VVUXJOSEZTT1d0RFVVUk9Ta3huYmpSblRWQkNaM3AwY0RKUGJHcEpSRlJHYVROM1ZXeDNjMkZWTml0QlVFNWpSbWhPZUVRd01FVlBXVEZJZG05dFZXdEhUMU5pVGpJcmFuQnBSVUpzYW5FNFVYZHBRWE4xU2taR05pdDVVbEpWYmxWb01WbDFUMHhsYUZKVVpHWnRWR2hQVlRBMlZuSnhORVF5TTJaaVEwTnphU3RZYXpjM1ltWmlTekZyVGt4TmVrdGhUblp3VUZSNk5FZGtPSEppTlU4d05tMXpNaTluUXpGT1ZpdHhXREZTTDJOMlpXMU9jMnhTYzBVd01tNW9VM1ZZZURocVUyOTBOVk5KY0ROdVJEbHBjbXhIVm5kdWNGWk1aMWxCVEhaR1RWVnJRMnRzVm5kcVpGRjNabk0xUzB0SFV6RjZkbE50VEVVcldIWkpLelp0YlhkbU5raEVTVGRsVVNzNVNrUmtZV3BTYlU5VmFWUTJXVUl5VlRsNk9XRlRTRnBIWTJjNGNITTNTbGxMYTFjNE5qVkhVa3REZGpCQldHVnJLM1YxV0ZCbWRGRjFOV1pMZWpWelRIcGhWV1ZSVFQwaUxDSnRZV01pT2lKbFl6ZzJNR0ZoTlRsbVpHVXlNMkV5T1RBMk9XRXlaVGxoT1dKbVlqQXpNVGxoWW1ZMk0ySXhabUUwTURGbFpURm1Oekk1WXpJeVpqVXlaRFppTTJRd0lpd2lkR0ZuSWpvaUluMD0=',1798023579),('PgkOomgdEtklH0wHmyleVKFdSgfMIdI7i2UGQ4qG',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbFpDVWtZNFQyRlhiRWR6TkVob1EwbEZZemxUZEdjOVBTSXNJblpoYkhWbElqb2lMelJuYTA1RllYZFpWa1E0ZW05NkswMTZObFpqY1cxNk0xcGFhVmwzSzNsT1RHOUJVRVZyUlVsS1VtVTNUQzlEWnpKSVEzVkJZak4xTlU5R2VqaHNlazlDUlc1bllYZ3ZZbWN2VW1aalQyNWphRmt4WTBwT1VVRTJVemR1ZGxJNFNIUm9aRXd6Y2xWTlptYzJNbFlyUVVwbmF6RkZOa2QwVkVreVQyWm9NVkZyVlZkeU4za3dOakpvWjFRellsUjZWMk5SYjJwYVlUSnpSRkoyZUhZeFNXRm1WRWhUV2tsWU5IQnlkVkpZYTNZeGVrMHZhMnR2Y1dSM09FdDZiVVpSZVRoU1RXYzFhRVozYkRZMGVHeFNjM28wTkVGWlNFMWpkRmQwVlhvNGIzQllVVVU1ZDAxVFJHUlFPRDBpTENKdFlXTWlPaUl5WW1ReFl6VmlNRFUxTldNelpEa3lObVl3T1RRd1pHSTNOakkxTlRrd1kyVmlNekEyT1RobU0yUXhZV1ZpWm1FeFpqTXhZemMzWVdaaU9HWmlaakF3SWl3aWRHRm5Jam9pSW4wPQ==',1798018835),('Pvwv9VR8ghId9hxzkZRPOGL9UvKwqhH5WMRIdjms',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbFJFYVdwcWVEY3ZNVUpRVUcxa1FrVkhkelpaYW5jOVBTSXNJblpoYkhWbElqb2lUSEp4VkVKNVkySnJhR1JIVGt4eGVrWkhTM0ZJWW1aWlVVRnZNVFpJVUVreGRtNWpiVEl6YVd4VGRWbHhMM0kyYVRSbFUzRlFUMHRtVnpSSk5tbFhXbWxMVkhSd1FqUm9RazlOTWxwTmJrbGhielZXZVZCTFlqUkpaMkpJUW1OMFFtYzFNMmN2TkRocldUTkJNVU5RTm5Jd2RXRm1jVXRVVWtFMVNFVlhhbTB3UzBWU1VYVXhUbEJDVld4eGNESlhaR1ZoYURKaVRTdEhibUZJTVU1Wk5FeFJWR055TDJOc05XUmFVamx5TUZOTFNVMU5iMFV6VmtWSlduRnNRMDFMV0VaUVRsaE1TMGhTWmtkbVVYbFZRVzVJVlc4MFVUMDlJaXdpYldGaklqb2lOak5rWlRabU5HUmlOV0UwTVRjNU5HWmxNVEZrTWpKak4yTmxPV0UxTnpoaE1HWXhOekk0TWpneE16VXhNR1E0WTJObE16QTBOemczWTJVd1l6WTROQ0lzSW5SaFp5STZJaUo5',1798035308),('QcHWUHUrabjiiwip6q3yr1hx3ob9RH85RZl82UJn',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbEo0Y1dodlQxSk5XR0oxYzJSV2NHWnplWFZZTkVFOVBTSXNJblpoYkhWbElqb2lUR3RoWW1jeU0wdEphRWhYUVVab1ZFNDBSRU5TUTBJMGJDOHlUMUl3TmxWS2RscGlZWFl3YkdOR1prVkhMMjFxVjJ4U2IyMVVSamRqVUhGdVMxRnNhRzFCTUdjeVIzcFFTVlkzT1V0ak1ETkdNMDVLZEhORWNFNTFOMk5DVFRSSFdsSlNNalpJYTNaclN6TktjbWRHVmtOeGRHbGhVME5TWVZKdVRtNDFhM1ZOVUhOeFpWazNUWFI1UmxCU01tUlRSbmhrVFcwdlZFaDNVbU0zYVhKM09VeHZkWFJIV0ZkamFqSjRiMFZuUTBWbVVVRkxNMFpqT0RCUU9EVldNVkJaVUU0eFR6aHRRWEJuZGt0UGRUZFJVMGszU0hjMFZWWk5aRFpoTDNJNGNuZG1OR2QyVnpkWlFWZFhSVDBpTENKdFlXTWlPaUptTnpBNE5UVmxObVZpWVRSa01XRmlOV1F3TURReU9HSXlNV0V4TkRZMk9HVTJObU5oWm1FeFkyRmtNbVU0WkdZMU5ETTNNamMzWldOaE56STJOemd5SWl3aWRHRm5Jam9pSW4wPQ==',1798018299),('sC6ND9Yz1GkMBj2587u1GLGukFJbrQfZH8REKOXl',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbGhOUTFKbVlTdFFSbkJwTTI1QlN6bFJkamhFU25jOVBTSXNJblpoYkhWbElqb2lVRlJNTDFSYWJYQnNTMUZPUmtGV1UwcHVUbkZIV21sdWRGQmlkVzAyZUVORFRsbEtSRVpGUTI1aWNFeENUMUpzTjNSMWFHNXpaV0pVU21OaVFXUlFVVXBLWlhVemJ6VkhVbWczVTBGTFFtRXpNREZYZUhvd1J6RnBWa0ZxVmpONVZrUXhjbTgyWjJwdlZXOXVNRmxRYldadE1HOVZNalUzYmxRd0x6QTJTakZ6U1d0c2RYY3pUVXhDTWs4emJsZFBOVlZoWkVGd2FrbzJiRFJyZDFaTWRtbEZVRlpCVTFSblVTOTNTM2hYVmtWVU5YQnRkbWRhYkhoQ2MycHFja3RQVFZkVWJVWmpkVGw2Tkc5VFRHVklkM2R2TjBZM1RqZE5SV3RHV1RGcWRHczJXV04zTWpOSFF5dEZVVDBpTENKdFlXTWlPaUkwT1Rnek1tUTBPR05qTkRObU16ZzVZV1U1WVRSaU5XWXdaR0V6TkRjNE9HWm1ZamRtWm1NMlpXTXhPV1U0TldKaFl6VmpaVGRpTnpVeU1qZGpNakJoSWl3aWRHRm5Jam9pSW4wPQ==',1798023390),('SJV1VxjdFCJC3m0XNOW2NGMa6W7lNPZIKIAdNEUj',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbFZxVG14Nk4xcFFURXcwVldoME5qSlZlVUZGYTBFOVBTSXNJblpoYkhWbElqb2lkREExUkRGeGJXeFllVkY0UVd0dVFYVTNlRE5LVDB0c2VHcHVObXB0V1VrME1IZHNVM1JsWWpSVmJsaFBUbGR5YjNaMVFURlFNSFJJU2pGU2EyaGhPV0UzYlhaUU56QkZLMnRJTDAxMFpsbENabmRJTjBabE1FMXlOM0ZPVTJSVlptdGpTMFF6T0hJeEt6QnJTVWhaYXpGcUt6SlhUSFkwVmtWemMzcDZZV2hPYm1oVVZ6UkxlVVZxZUhsRFRuSklTMU5ITTBaRFRuQTRNVmRNTkZFd2VrOTVPRlkxVjNKSWRsaDRkMDlLYkZaUGRIY3ZZWFJCWTB4UGJTOHJVbU5JUm5CWFZETkxXbGcyYUhCc2FrTnhjMDFRYlhOT1NWUk1XbXRYZDBSaVNTczBTR2h2UlVweFZteGtVVDBpTENKdFlXTWlPaUkxTlRJNFltRTRNVFExTTJOa1l6Tm1NVFE1WlRKbE5qWmxPR1l4TUdRd09XWTJaamMxTm1NMlpESXlObVV5TXpGa1lUZ3lORFEzTURobFpEYzJaV0UySWl3aWRHRm5Jam9pSW4wPQ==',1798022469),('soOwkZRKS4R7LE72l3UzytdD3wekqNqN4QQD7rjB',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJa2RHZFVsVmRYRkxTbTlpT1VOWWEzSTFjRVE0ZUdjOVBTSXNJblpoYkhWbElqb2lXSEl6Y21Fdk1sTTVlbEpxTUU0NVkwczNPVmxaV0ZaV2VrTnNZVk5vY214RlNtUlphbmhySzBVMFVFaDBjRlpXU1dnNWRqZEJUV3RxTjA5S1dXbEZTVEIxUXpKWFZrSlViRzVvWTJ0aVJEWk1Ra3h2V20xUVQwWlFaak5YZW5oc1FqTlplVXN5ZGxwVmQzSkRiRXBvWVhCWlQwOXhWa0pvYW0xRmJUZ3ZRamRZWW5GTU9XcG9ZMlZNY2tGWGVsbFJOME5uUlRkMVdrb3JPWGRrVVRaS1pIaEhjVFJpYzNGaWNDdENaRVY2TjBsQmFFNDFTRVV3U1hOdGJFMHJhMVpRTUZremRscDJjamR1YmxoQmEwWnRPRUZsWlhoMlZHb3lXSEJLUWtSUFZYaDJjVmRUZEVGdk9WcG5ORDBpTENKdFlXTWlPaUprTkdZMU1tVXlNelF3WlRabE1qZ3hOV1UwTkRrNFl6RXhPVGN5TUdOaU1qVmpZbUpqTlRObU5UUmtZV1JrWVdVMVltUXdaVGczWXpjMFlqUXpNVGRrSWl3aWRHRm5Jam9pSW4wPQ==',1798018242),('T73xFx8aWd5gzeiv5yEDnT3ZKxpnHYzPdvgMepoC',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbk5KZW5wMVpWRkJhaXRuTVVsQ1lWTnRaa1pIWm1jOVBTSXNJblpoYkhWbElqb2lMMGgzUms1bFlrVmFSbGx0VUhBNFp6UTBVbVJRTUVKNlYwZHBVRkZSWjNKdE5uZE1hRFpzWVV4WlVqZHhOVGRQVXk5RE5IaFRTRTVJZVZOVWVrVlBZMlIyWW0xNk5YcHdSMWN3Vkd0Q1ZVMXlTWGRoZWt4RlZFMUpWekV3TjBGWFJXUnhkbTRyZVVKWmFVeGxXUzl4U2swMVRHOTVjblJzSzFSalptTXJjRE5GZVZsV1dYaEdhV05OWjFCeE5WSkdRMDlxUmtKbVNVMHZNMVpZY0Vsa0sxbHhOR0phUjJ4WE5FMDJOa2MwTkcxdGNtRTVSV2gwUmpGUlNsTm9Xa0ZqTVd4M2RGaEZVM1JTU3pSR1ZFRnVaMlJOVlRsNFVIVnBlbTFqZDFCT1RFNTNORWhXU1ZwWGIyVnVWRlpTTVZBMlRWTjVSemh0VWtkeGJrRlVUMjVQYm05RmFXOHdabEpWUkVWeFpVeDRiV2hXTlVSUk1UTkJNakZzYUhsTlFWZEpMMDl1WkZNMmJHbENObFpxUldOSFRtRkRNamxuYmtwTFNrd3hObGxtVkVoS1IwWk1kMHBHTTJSdk1sSlRjRnBvU0VNd01sbFJQVDBpTENKdFlXTWlPaUptT1RBME5qbGpOek0zTlRnd05EQXlaRGMwTWpRMFpEYzRZekkxTVRobFptTmlaamcyTmpBeU1UVXdabVV5TURFMU1UVmpaR015TVRKalpUUTVaR1ZoSWl3aWRHRm5Jam9pSW4wPQ==',1798018242),('TBNQqtkWeei4bdxNfRPqrFfCVoUMahkcxYnvmmq6',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbTFYUkU1amVUWk9TVzl6ZGxSU2QyRTBhV2RUVUZFOVBTSXNJblpoYkhWbElqb2lZaXR3WjJaalFrNXpNakF3UlhwRmNUVXdNMlpGZG5veGQwSXJXVFpVWkRSdlEwOTFVVE55VlVKT1dXTldUM0JhWm5wcGFHaEpja0ZET1VSMU0yWklRMUpsUTFOTlNsZDVPRlV4WWprMFRrUnpTVkU0Um01amJHVnJRM3BFYUd4RlNFdGFWRmw0TTFkeGFHUjBWa3d6YzJZMmJ6QTBiemhpVUhaeGN5OWxSMWxRYmprNWIxcG9OVXhSZFVoRGRWUnVWamhuY2tsVFduZDNibnBqY0N0UVJXdFRaVGRoZFZCQlozVllhSGg1TUZSVVpISnhha2hHYUROQlRHMXlXQzlxYWxKbVdrMHJNWHBXYW01SE1UbDVSVWhFVFdSd01FZFJUV2xZWkU1YVlURjFNVzl6TUN0S1dXNW5kM1UyTUcxc1dsaGtja05pVEZSSE1Yb3hMemRZVnpaUlFWTkhVbGwxUTFodFlpdEhRMlp5TVZNMlUyeENabU5KV1Vwd01YUjVWMU5ETVdGWk9GTmhiREZIUmxoaWVrRjJTbmxxTW14VVZUUkJPVkZGZG1VaUxDSnRZV01pT2lKaU5EazFZVEUyWmpOa1pHWmhPVGxoWXpOa1pqYzJOR00wTVdSa05UUTJaak00WkRKaFpESmhNR1pqTjJWalpXTTRNV0ptWlRrek5UaG1OR1l4WlRZMElpd2lkR0ZuSWpvaUluMD0=',1798035316),('uVnDeeOwxRbqSFll1SyenFJX3drzw2Svp0p4euNQ',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJblo1YUUxb1pIWnlOblJOTlVsR1dVNWxWall6ZGxFOVBTSXNJblpoYkhWbElqb2lZamRFYjNaVVVrMVhObHBqU1V3NVRFZzNXbEIxYmxaR2VUbFpSVVV5ZURCME1WTllMMlF5SzI0clEzUkxWMGRYZUhSeGRXc3dZbHBGVWtGRFJVVlFUVlJQTUdjeFRUWmhUa0kwU0RSV1JrZE1ja0oyYjBGTVVrMU9lV0pVUWpOaWRFbzNPVEZNU0dNdmRIcFZVR05NZUZGbVJHRk5XRUpNT0U5aFVWQmhlRkpOYjA5NWFsQldhREJHVjBsRGJsbE5iSEpHVUV4VmNFOW1NQzlRUTBOdVNFUTFhbEp2VDBscGRqRjRZMDEyVGxCQlVYQnViREV5Y0M4ck9EaHpOV1JJVVZZemVtY3daRWRYUlUxbVFYWldZM0JHYTNwdVFrazNOR0ZXT0ZWalNFcDJPRmNyU3k5UmNtNUhUbXdyTlRZelpGQjVabXRTTWtVM1QwMUxOVWRMYW1SNVlVTnVOMk5hU1Uxb2RFVklRVkpvU1hGRVduUm1iVXBWWVZacE1WRm5kM0IwTjFvemVYUXlka04yTVhnMldFaE5VVFpVS3paaVRqTTFOVmxETkVSTGRGRk9WVmwxUjIxdGFrUTBiM3BvZFhCNlpGZEJQVDBpTENKdFlXTWlPaUkwTmpNeE9EQmlObUZoWVRkaU16YzFOakprTkdKalkyUmlaakl4TWpWbE1EUTNPV0l3TURJd01EQmlZV0l5TkRNMFpXRm1aV1kwT1RZeE5XVTJaakE0SWl3aWRHRm5Jam9pSW4wPQ==',1798023390),('VErVoks6Y53U0LUYp2kI5M2wevD8rwBF9QTlaAd8',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbU5MYkcwemFESlhha1pLYm5kdllWZHlURWRNZFhjOVBTSXNJblpoYkhWbElqb2lUMk5RVVZKMmRsWktSMWRSVkRrMGNHdERabFZ4TDBRM1IwUldTbUUwVERKd2NtdDFXRk54YUdoNU0wdEhWSGRNZVN0TFZHWm5iV296YWtwUU9IQTFVVmR1ZUZWT05VcGpZbUZNZW5oWFQyMXdiMm80U1VoM1NtVkJaa2hGTkVJMFJVVlJWVFZxTUhOVVRUaDVjbVZzYkdwNUt6WnNXRElyTjJnelVWTkJMMW9pTENKdFlXTWlPaUk1TVRGa1lUWXdPR1JpT1RCbU5UQmtNR1kwTnpBeVlUaGxOVE01WlRNek9UaGpOamd3TXpZNVlUVTRZV0UwTm1WbE1ETTRZV1l5WVRCalpUaGtOMlE1SWl3aWRHRm5Jam9pSW4wPQ==',1798018629),('Wbm3Zqgb36fNElbrGLh4Fz0dEcbCrp6t2LDjuoda',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJbEU1ZDNaMlRGTXJZV2R1U0cxM2VsUjJNRkJZWkhjOVBTSXNJblpoYkhWbElqb2lXVzFxZW5OaldWSklXa0o0UTFKWFJtVlhVMmgxWVVwdlRYWm1aM2gyU1VoU2IySkRSMmhtTlZCcWExa3lUVkJVUXpZdlZUY3JTRWM0WW5ZMU5UbG9SMjFWVTI5MU5qZERURzB5WlhreU1qSXdkMFIwUkZGYVVrcFVXbVJqYkRncmVuQlZLemxrV0N0c1JVdE9SVTl3WlVkb1RsVllRbEFyTmxscE1IRlplVTFXVlU1MEswZFlWMlJuYTFNeEt6TkpPRlppYTNobVFrTlFhV1J6T1hOV2VYaG1SVWhCWVVsdllrcHZTVTkxT1VKNFJIaExhVVZtZEdWUVJHeEpNVXBRUXpkU2VVeExPRXRDU0ZSdU9WTlNSRzlFTjNGYWNYbEhiM1ZVZEM5dGNVMTNlV1ZIYjBvdmVHZGtUMjVWYTNVdlZXMWtURlJCYm5sMFpIcFdNR1JQWnlJc0ltMWhZeUk2SW1NME9HRmtOV016TmpZMk1HWmhOV1k0TWpSa1l6a3lPV001TURJeVpUSm1NV0kxWkdJeE5HVmtOemxsTnpSaU5EZzVNMlV4T1dWa09URTRNekkyWVRraUxDSjBZV2NpT2lJaWZRPT0=',1798022786),('Y0ITToY4cyHqMxsbOl9hPJxcIDbjL4oWqzKXUcHS',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJa0ZUZDBWTFoxb3hhMjVXZUc1T1VERlpLM1ZQVW1jOVBTSXNJblpoYkhWbElqb2lhSFo2TmtOVllVMWFabEJrYUhoVU4zUkZVMlkzVldsU2QyWjZhVXB0VUhwT2ExZHpOa2RFSzFwbE5tOXNSVE52WVdwdlVtOXZVSFZzU1hwb1RVeENVMUpFTURaNloxQTRRMmgyZDNWQ09FbDJOa0l3YjNWRGMweHBaR1JqYjJaTmFXZEhNMU4xWWxwbGVHbFRiSEZFTTNRMFVFNHlWRTFLV2twTlNXUlliRlJ6WWs1blZrVm9hVWQ0THpkU2VFTnZaVEo1TUVjMFoyWnRPVGR6T1VOaWVuSkVOSEJGU1d0WmIyTXJiVzlzZVdkQ2VVZEVkR3N6ZEVWT2RuY3hTMUZ3T1dZeFVsZEVVVFZ3T0cxd1dsaE9TVUphUmxaNE9VZFdlV2RpUjBGMlJtVlNNa2RTVGtOUGEzWlpUVDBpTENKdFlXTWlPaUkxTmpnM1pHTXpOelV3WW1FeE1EVTVaak5tT0dVMU56WXlNR0ZoTVdJelpUQTRaV0ZrT1RNeVkySXhabVk1TlRVMVpqRmtNVEkyWXpJMlpXRTNOREZsSWl3aWRHRm5Jam9pSW4wPQ==',1798018760),('Y41NPq4k177apGg2h1oX6si4szS4lownHDKSCUPy',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJazlxZEZvNGVIZFJSWHAyVVhodVdDOUlWRWwxZFVFOVBTSXNJblpoYkhWbElqb2lUVTl3TVhCNU1IaGtVbHBJUkdWVWVFNW5PU3RMZUM5NU9IRkJTeXRuVEhGNk0wUldXR2hSUm1relVsaE9Ua0pDZW1FeVNXaEZXVk5XZDB4YWRHUTJkMVZSUVdWc2N6bDJPVWswV1RkU1VqaE5PWFZCU1RWUmNGcElOV0pwTUVGc2VFNXRRMU5TU2tGUmJqWk1SblpzVTNsSWFGUk9TbVZIYmtwR1RHVm9WSEZOZVVkR1Z6QmtZa1JtY0RoNVp6Wk1aRXhqVVdwVWJqQkNaMVkwUlc4emMwdzJkR2huU201a1N6aDZhSE5MYUhodVVHTjJiazVCTTJGT0x6UmFSM0J6TUM5Vk1FeG9SRTF0VmxCNVdsWnZTRmgyV0VwNFp6Sk5WMVZJV1ZWbk9FNUhlRnBqT0RoTEwzZHNSVDBpTENKdFlXTWlPaUkzT0ROak5qWXhOMlpqT1ROa09HRTNPVFkwWVdVNU9XVm1aV1UzTUdOak9HUmlOV0ppTmpZNE5qTXdZVFZoTUdVeVl6UmtaVGMxWlRBNU1qbG1PVFZoSWl3aWRHRm5Jam9pSW4wPQ==',1798018760),('Yv2Si3bjMfUmqigh8KFUxXwN7wDYUFFHQInHfgi0',NULL,'127.0.0.1','curl/8.7.1','ZXlKcGRpSTZJalJVVUZWSlpWRnZTa2RKVUZSTFIwOXdLekJpWkVFOVBTSXNJblpoYkhWbElqb2lSM2hDTTI5SmNYQlVhRTh2ZEN0clVqZzFjMUU0YzJ4a1JYUk9PRE5TTWxGdVRFTXlUV2R4TW1GR2RESndOMDlTY2xseldYbG5jVlpSTHl0U2VFMWpZMmhYT0cxc2VVcE5aRWcyVEhKT1NXWkRTVmxaZDBoaGRVNURiV1pyTjFsSVprMDJXbGhpWTJabGNIbGxSVkV3YjB0dmMxSlFWbnBuUkVoeVJGbzNVRzA1Tm1SSGJIVldkRzVsYldoNkszbFFjV0pZY0U0ek5XUXJPV3gxVVN0RVIxaEVPRXBXWVRabVQzbFNRMVJOYzNkdmIyMXlXV0p0WVV3dldGRjNNV3hOWm1SMVJFWnljMmRrTDJKamFFRm5hVTU2UkdSNlEwdFFjekZTZDNwbVR6Z3haa2RMTWxjdkswNUJNVE5YVGxOUWJtSjNOVVZWTWtSTGEyZG9aRUpKUVdWMmRXeHhTVzF1VFZONU0ySmhiR1V6ZW1ocFVUQTFRMVJ5Wm13eVJtOURRalpHTWtSNk5pOXVRVlZPY25KM1MxQmpObTB3TlV4dUwyWjJaa040YkhRaUxDSnRZV01pT2lJNFlUaGxaVEpqWm1NeFkyWTNPVEE0WWpVM01tWTNOemM1TWpjeE9EY3lNMk16TjJSbE1HRm1OelZsTVRJeE5XWmlOak5pT0dZek9EQmtOVGs1TWpZMElpd2lkR0ZuSWpvaUluMD0=',1798035316);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'video_url','','2026-12-22 10:44:01','2026-12-22 10:44:01'),(2,'general_site_name','Flirtable','2026-12-23 11:44:37','2026-12-23 12:04:30'),(3,'general_contact_email','hello@vibestories.com','2026-12-23 11:44:37','2026-12-23 11:44:37'),(4,'general_site_url','http://127.0.0.1:8018','2026-12-23 11:44:37','2026-12-23 11:44:37'),(5,'general_timezone','UTC','2026-12-23 11:44:37','2026-12-23 11:44:37'),(6,'general_currency','USD','2026-12-23 11:44:37','2026-12-23 11:44:37'),(7,'general_date_format','M d, Y','2026-12-23 11:44:37','2026-12-23 11:44:37'),(8,'email_smtp_host','','2026-12-23 11:46:53','2026-12-23 11:46:53'),(9,'email_smtp_port','587','2026-12-23 11:46:53','2026-12-23 11:46:53'),(10,'email_smtp_username','','2026-12-23 11:46:53','2026-12-23 11:46:53'),(11,'email_smtp_encryption','','2026-12-23 11:46:53','2026-12-23 11:46:53'),(12,'email_sender_name','VibeStories','2026-12-23 11:46:53','2026-12-23 11:46:53'),(13,'email_sender_email','hello@vibestories.com','2026-12-23 11:46:53','2026-12-23 11:46:53'),(14,'stripe_publishable_key','','2026-12-23 11:46:53','2026-12-23 11:46:53'),(15,'stripe_environment','test','2026-12-23 11:46:53','2026-12-23 11:46:53'),(16,'stripe_webhook_url','http://127.0.0.1:8018/stripe/webhook','2026-12-23 11:46:53','2026-12-23 11:46:53'),(17,'security_registration','enabled','2026-12-23 11:46:53','2026-12-23 11:46:53'),(18,'security_session_timeout','120','2026-12-23 11:46:53','2026-12-23 11:46:53'),(19,'security_password_length','10','2026-12-23 11:46:53','2026-12-23 11:46:53'),(20,'security_login_protection','6 attempts / minute','2026-12-23 11:46:53','2026-12-23 11:46:53'),(21,'security_2fa','ready','2026-12-23 11:46:53','2026-12-23 11:46:53'),(22,'security_rate_limiting','Enabled','2026-12-23 11:46:53','2026-12-23 11:46:53'),(23,'legal_terms','','2026-12-23 11:46:53','2026-12-23 11:46:53'),(24,'legal_privacy','asdsadsa','2026-12-23 11:46:53','2026-12-23 15:14:53'),(25,'legal_guidelines','','2026-12-23 11:46:53','2026-12-23 11:46:53'),(26,'legal_age_restriction','18+','2026-12-23 11:46:53','2026-12-23 11:46:53'),(27,'legal_content_warning','Required','2026-12-23 11:46:53','2026-12-23 11:46:53'),(29,'image_library_max_file_size_mb','10','2026-12-23 14:12:14','2026-12-23 14:12:14'),(30,'image_library_max_batch_count','500','2026-12-23 14:12:14','2026-12-23 14:12:14');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stories`
--

DROP TABLE IF EXISTS `stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_image_id` bigint unsigned DEFAULT NULL,
  `thumbnail_image_id` bigint unsigned DEFAULT NULL,
  `gallery_image_ids` json DEFAULT NULL,
  `alias` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anonymous` tinyint(1) NOT NULL DEFAULT '1',
  `premium` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `revision` int unsigned NOT NULL DEFAULT '0',
  `reviewed` tinyint(1) NOT NULL DEFAULT '0',
  `minutes` smallint unsigned NOT NULL DEFAULT '0',
  `slot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `popularity` int unsigned NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stories_slug_unique` (`slug`),
  UNIQUE KEY `stories_slot_unique` (`slot`),
  KEY `stories_category_id_foreign` (`category_id`),
  KEY `stories_status_published_at_index` (`status`,`published_at`),
  KEY `stories_user_id_status_index` (`user_id`,`status`),
  KEY `stories_status_index` (`status`),
  KEY `stories_published_at_index` (`published_at`),
  KEY `stories_cover_image_id_foreign` (`cover_image_id`),
  KEY `stories_thumbnail_image_id_foreign` (`thumbnail_image_id`),
  CONSTRAINT `stories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `stories_cover_image_id_foreign` FOREIGN KEY (`cover_image_id`) REFERENCES `image_library_images` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stories_thumbnail_image_id_foreign` FOREIGN KEY (`thumbnail_image_id`) REFERENCES `image_library_images` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stories`
--

LOCK TABLES `stories` WRITE;
/*!40000 ALTER TABLE `stories` DISABLE KEYS */;
INSERT INTO `stories` VALUES (1,1,1,'The Weekend That Changed Everything','the-weekend-that-changed-everything','Sometimes an unexpected conversation becomes the beginning of something real.','<p>I didn’t think much of it at first — just a weekend away with someone I’d grown comfortable with. We’d been friends for years, the kind of friends who could talk about anything, laugh for hours, and always pick up right where we left off.</p><p>But something felt different this time. Maybe it was the change of scenery, the slower pace, or the way the conversations started to feel a little more honest, a little more open. By the end of the first night, I realized we were both feeling a shift — a quiet, unmistakable pull toward something more.</p><blockquote>“It wasn’t a grand gesture or a perfect moment — just two people finally saying out loud what they’d both been feeling for a long time.”</blockquote><p>The next day, we spent hours talking — really talking. Not just about the easy things, but about what we wanted, what made us happy, and what we’d both been too hesitant to say before. It felt vulnerable, a little scary, and incredibly freeing all at once.</p><p>That weekend didn’t just bring us closer. It changed the way we saw each other. What started as a simple getaway became the beginning of a deeper, more honest connection.</p><p>We drove home with a shared understanding that this wasn’t just a passing moment. It was a new chapter — one we were both excited to explore, together.</p>','lake',NULL,NULL,NULL,'Elena Brooks',0,0,'published','2026-12-22 09:44:01',0,0,12,'hero',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(2,1,1,'A Second Chance at More','a-second-chance-at-more','Years after drifting apart, a chance reunion reminds us that some connections never really fade.','<p>He was in the same aisle, comparing two tins of tomatoes with the concentration he used to reserve for exams.</p><p>I asked whether he still burned the garlic. He handed me a tin and said there was only one way to find out.</p><blockquote>“This time I wrote my number on the receipt.”</blockquote>','1',NULL,NULL,NULL,'Elena M.',0,0,'published','2026-12-22 08:44:01',0,0,11,NULL,0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(3,1,4,'Building a Deeper Us','building-a-deeper-us','A real look at how openness, trust, and curiosity brought new energy into our long-term relationship.','<p>We knew each other’s coffee orders by heart. I had no idea she wanted to learn to sail.</p><p>On Sunday we took the early bus to the harbor and spent two hours watching the boats come in.</p><blockquote>“Every week since, we’ve asked each other what we’d learn if we had a free day.”</blockquote>','2',NULL,NULL,NULL,'Marcus T.',0,0,'published','2026-12-22 07:44:01',0,0,14,NULL,0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(4,1,8,'The Dinner Conversation','the-dinner-conversation','What started as a casual dinner turned into an unexpectedly intimate connection that stayed with me.','<p>We were the last two guests at a wedding table and neither of us could dance.</p><p>We traded stories about the songs our parents played on long drives. He hummed one I had forgotten.</p><blockquote>“When the band packed up, we were still singing.”</blockquote>','3',NULL,NULL,NULL,'Sophia R.',0,0,'published','2026-12-22 06:44:01',0,0,9,NULL,0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(5,1,7,'Rekindling the Spark','rekindling-the-spark','An honest and uplifting story about finding new closeness, even after years together.','<p>For our twentieth anniversary we took the bus back to our first flat.</p><p>The bakery below it was still there. We bought two buns and sat on the steps, laughing about the impossible rent.</p><blockquote>“She asked me to walk her home the long way.”</blockquote>','4',NULL,NULL,NULL,'Daniel K.',0,0,'published','2026-12-22 05:44:01',0,0,13,NULL,0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(6,1,9,'Curiosity, At Last','curiosity-at-last','Sometimes it takes time, trust, and the right moment to explore a side of yourself you’ve always wondered about.','<p>For years I walked past the pottery studio without going inside.</p><p>One morning I went in alone and made a cup so crooked that the teacher laughed with me.</p><blockquote>“It’s the only cup I use now.”</blockquote>','5',NULL,NULL,NULL,'Natalie B.',0,0,'published','2026-12-22 04:44:01',0,0,10,NULL,0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(7,1,10,'More Than I Expected','more-than-i-expected','A simple getaway, a shift in perspective, and a connection that grew in the most natural way.','<p>We missed the last ferry and found ourselves sharing a map on a windy bench.</p><p>She traced the coast with her finger and suggested we walk to the next village.</p><blockquote>“At the harbor there we let the first boat leave without us.”</blockquote>','6',NULL,NULL,NULL,'James L.',0,0,'published','2026-12-22 03:44:01',0,0,12,NULL,0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(8,1,1,'A Trip for Two','a-trip-for-two','A wrong turn brought us to a familiar shore.','<p>My father had drawn the map years ago. Half of the roads were gone.</p><p>We found the beach at dusk and sent him a photo of our footprints.</p><blockquote>“His reply came at midnight. That was where he had proposed to Mum.”</blockquote>','7',NULL,NULL,NULL,'Mia S.',0,0,'published','2026-12-22 02:44:01',0,0,10,'trend1',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(9,1,8,'Unspoken Signals','unspoken-signals','A quiet table and an unexpected invitation.','<p>I tapped out the rhythm of the piano on the table.</p><p>Across the room a stranger tapped the next bar. We both laughed.</p><blockquote>“At the next song I asked him to dance.”</blockquote>','8',NULL,NULL,NULL,'Ana C.',0,0,'published','2026-12-22 01:44:01',0,0,8,'trend2',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(10,1,9,'The Unexpected Guest','the-unexpected-guest','A visitor brought back a forgotten promise.','<p>He carried a small cardboard box marked summer.</p><p>Inside were twenty postcards I had written to him abroad. He had replied to each one without knowing where to send them.</p><blockquote>“We spent the afternoon reading both sides of the conversation.”</blockquote>','9',NULL,NULL,NULL,'Sam L.',0,0,'published','2026-12-22 00:44:01',0,0,12,'trend3',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(11,1,4,'One More Night','one-more-night','Our last evening in Florence stretched into morning.','<p>We packed our bags too early and suddenly had a whole night left.</p><p>We followed the sound of a violin over the river, stopping for lemon ice on the way.</p><blockquote>“I remember the music better than any museum.”</blockquote>','10',NULL,NULL,NULL,'Ada V.',0,0,'published','2026-12-21 23:44:01',0,0,9,'trend4',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(12,1,4,'How We Rebuilt Our Connection After a Rough Patch','how-we-rebuilt-our-connection-after-a-rough-patch','A real story about communication, patience, and finding our way back.','<p>We agreed to take one walk together each evening.</p><p>At first we talked about the neighbors’ gardens. By Friday we were ready to talk about us.</p><blockquote>“We still take the same route.”</blockquote>','11',NULL,NULL,NULL,'Lee P.',0,0,'published','2026-12-21 22:44:01',0,0,6,NULL,489,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(13,1,2,'I Went on a Date Outside My Comfort Zone','i-went-on-a-date-outside-my-comfort-zone','It wasn’t what I expected — it was better.','<p>I usually choose quiet restaurants. This time I suggested a dance class.</p><p>We stumbled through every step and ended up facing the mirror instead of each other.</p><blockquote>“It was the easiest first date I’ve ever had.”</blockquote>','12',NULL,NULL,NULL,'Nora J.',0,0,'published','2026-12-21 21:44:01',0,0,7,NULL,488,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(14,1,6,'The Little Things That Keep Us Close, Even Miles Apart','the-little-things-that-keep-us-close-even-miles-apart','Simple habits that have made our long-distance relationship stronger.','<p>I send him a picture of the sky every morning. He sends one back at night.</p><p>Some days that is all the conversation we have time for.</p><blockquote>“I printed the whole year in blue and gold for his birthday.”</blockquote>','13',NULL,NULL,NULL,'Maya F.',0,0,'published','2026-12-21 20:44:01',0,0,5,NULL,487,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(15,1,1,'A Cabin, a Storm, and New Feelings','a-cabin-a-storm-and-new-feelings','When the lights went out, we stayed up talking.','<p>The storm took the power out just before dinner.</p><p>We ate cold pie by candlelight and watched the trees bend toward the lake.</p><blockquote>“For once we forgot to check the forecast.”</blockquote>','14',NULL,NULL,NULL,'Rae G.',0,0,'published','2026-12-21 19:44:01',0,0,7,'related14',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(16,1,1,'The Vacation Confession','the-vacation-confession','One secret finally came out at the lake.','<p>I told her I had kept every ticket from our train rides.</p><p>She reached for her wallet and showed me the first one.</p><blockquote>“Neither of us had thought to call those trips dates.”</blockquote>','15',NULL,NULL,NULL,'Mira H.',0,0,'published','2026-12-21 18:44:01',0,0,6,'related15',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(17,1,4,'More Than Friends','more-than-friends','A familiar friendship takes a new turn.','<p>I knew the minute he asked whether I was free on Friday.</p><p>We always met on Fridays. This time he had picked a restaurant and bought flowers.</p><blockquote>“I bought him flowers too.”</blockquote>','16',NULL,NULL,NULL,'Ari K.',0,0,'published','2026-12-21 17:44:01',0,0,9,'related16',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(18,1,1,'The Trip That Brought Us Closer','the-trip-that-brought-us-closer','A spontaneous getaway, a few honest conversations, and a connection that felt impossible to ignore.','<p>We drove until the road turned to sand.</p><p>I finally told him how scared I was of moving to the city. He admitted he felt the same.</p><blockquote>“We signed a shorter lease and kept our weekends free.”</blockquote>','17',NULL,NULL,NULL,'Elise T.',0,0,'published','2026-12-21 16:44:01',0,0,8,'related17',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(19,1,4,'The Night We Finally Talked','the-night-we-finally-talked','What started as a casual catch-up turned into a late-night conversation that changed everything between us.','<p>I called to ask about a book I had left behind.</p><p>We talked until my tea went cold and the streetlights went out.</p><blockquote>“In the morning we agreed to meet halfway.”</blockquote>','18',NULL,NULL,NULL,'Tara W.',0,0,'published','2026-12-21 15:44:01',0,0,7,'related18',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(20,1,1,'A Second Chance Weekend','a-second-chance-weekend','Years after drifting apart, a chance reunion over a weekend leads to a surprising and unforgettable reconnection.','<p>We arrived at the reunion through opposite doors.</p><p>In a room full of old friends I recognized his laugh first.</p><blockquote>“We left through the same door.”</blockquote>','19',NULL,NULL,NULL,'Eva D.',0,0,'published','2026-12-21 14:44:01',0,0,10,'related19',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(21,1,1,'When Comfort Turns to Something More','when-comfort-turns-to-something-more','What happens when the easy friendship you’ve always counted on starts to feel like something deeper? A warm, honest story about risk, timing, and the kind of connection that can change everything.','<p>Every Thursday he saved the seat beside him on the bus. Then his office moved across town.</p><p>On the first Thursday without him, I got off two stops early and walked past our old café. He was already there with two cups and a nervous smile.</p><blockquote>“We could keep the good part, he said. We could skip the bus.”</blockquote>','editor',NULL,NULL,NULL,'Elena M.',0,1,'published','2026-12-21 13:44:01',0,0,15,'editor',0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(22,1,3,'The Letter I Never Sent','the-letter-i-never-sent','An unfinished letter found its reader.','<p>I kept the envelope in a cookbook for seven years.</p><p>When we moved, I read the letter aloud to my partner for the first time.</p><blockquote>“We wrote the ending together.”</blockquote>','c3',NULL,NULL,NULL,'Anonymous',1,0,'published','2026-12-21 12:44:01',0,0,2,NULL,0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(23,1,5,'Making Room for Quiet','making-room-for-quiet','How we learned to ask for time alone.','<p>I once took a closed door personally. We talked about it one morning over toast.</p><p>We now ask each other how much quiet we need after work.</p><blockquote>“Giving ourselves that hour has made dinner our favorite time of day.”</blockquote>','c5',NULL,NULL,NULL,'Jo W.',0,0,'published','2026-12-21 11:44:01',0,0,3,NULL,0,NULL,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(25,3,3,'romance & ilite','romance-ilite','njnnnmnmnnnmnmnmnmnmnmnmnmnmmnmnmnmnnmmnmnnmnmmnmnn','<p>njnnnmnmnnnmnmnmnmnmnmnmnmnmmnmnmnmnnmmnmnnmnmmnmnn</p>','c3',NULL,NULL,NULL,'Hamza',1,0,'published','2026-12-23 14:07:28',7,0,1,NULL,0,NULL,'2026-12-22 11:01:57','2026-12-23 14:07:28'),(26,10,9,'Untitled draft','untitled-draft','','<p></p>','c3',NULL,NULL,NULL,'VibeStories Admin',1,0,'draft',NULL,2,0,1,NULL,0,NULL,'2026-12-22 13:29:19','2026-12-22 13:29:21'),(27,11,1,'Untitled draft','untitled-draft-c8wka9eb','','<p></p><p></p>','c1',NULL,NULL,NULL,'Hamza',1,0,'draft',NULL,1,0,1,NULL,0,NULL,'2026-12-22 13:49:42','2026-12-22 13:49:42'),(28,10,1,'Untitled draft','untitled-draft-twyjvlmj','','<p></p>','c1',NULL,NULL,'[]','VibeStories Admin',1,0,'draft',NULL,1,0,1,NULL,0,NULL,'2026-12-23 14:34:28','2026-12-23 14:34:28');
/*!40000 ALTER TABLE `stories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `story_access`
--

DROP TABLE IF EXISTS `story_access`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `story_access` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_purchase_id` bigint unsigned NOT NULL,
  `story_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `story_access_user_purchase_id_story_id_unique` (`user_purchase_id`,`story_id`),
  KEY `story_access_story_id_foreign` (`story_id`),
  CONSTRAINT `story_access_story_id_foreign` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `story_access_user_purchase_id_foreign` FOREIGN KEY (`user_purchase_id`) REFERENCES `user_purchases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `story_access`
--

LOCK TABLES `story_access` WRITE;
/*!40000 ALTER TABLE `story_access` DISABLE KEYS */;
/*!40000 ALTER TABLE `story_access` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `story_categories`
--

DROP TABLE IF EXISTS `story_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `story_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `story_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `story_categories_story_id_category_id_unique` (`story_id`,`category_id`),
  KEY `story_categories_category_id_foreign` (`category_id`),
  CONSTRAINT `story_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `story_categories_story_id_foreign` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `story_categories`
--

LOCK TABLES `story_categories` WRITE;
/*!40000 ALTER TABLE `story_categories` DISABLE KEYS */;
INSERT INTO `story_categories` VALUES (1,1,1,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(2,2,1,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(3,3,4,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(4,4,8,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(5,5,7,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(6,6,9,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(7,7,10,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(8,8,1,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(9,9,8,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(10,10,9,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(11,11,4,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(12,12,4,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(13,13,2,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(14,14,6,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(15,15,1,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(16,16,1,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(17,17,4,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(18,18,1,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(19,19,4,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(20,20,1,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(21,21,1,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(22,22,3,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(23,23,5,'2026-12-22 10:44:01','2026-12-22 10:44:01'),(32,25,3,'2026-12-22 11:03:08','2026-12-22 11:03:08'),(34,26,9,'2026-12-22 13:29:21','2026-12-22 13:29:21'),(35,27,1,'2026-12-22 13:49:42','2026-12-22 13:49:42'),(36,28,1,'2026-12-23 14:34:28','2026-12-23 14:34:28');
/*!40000 ALTER TABLE `story_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `story_seo`
--

DROP TABLE IF EXISTS `story_seo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `story_seo` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `story_id` bigint unsigned NOT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `keyword` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `score` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_description` text COLLATE utf8mb4_unicode_ci,
  `twitter_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `robots` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'index,follow',
  `schema_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Article',
  `sitemap_included` tinyint(1) NOT NULL DEFAULT '1',
  `image_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `story_seo_story_id_unique` (`story_id`),
  CONSTRAINT `story_seo_story_id_foreign` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `story_seo`
--

LOCK TABLES `story_seo` WRITE;
/*!40000 ALTER TABLE `story_seo` DISABLE KEYS */;
INSERT INTO `story_seo` VALUES (1,1,'The Weekend That Changed Everything','Sometimes an unexpected conversation becomes the beginning of something real.','Romance',NULL,37,'2026-12-22 10:44:01','2026-12-23 05:41:41',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(2,2,'A Second Chance at More','Years after drifting apart, a chance reunion reminds us that some connections never really fade.','Romance',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(3,3,'Building a Deeper Us','A real look at how openness, trust, and curiosity brought new energy into our long-term relationship.','Relationships',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(4,4,'The Dinner Conversation','What started as a casual dinner turned into an unexpectedly intimate connection that stayed with me.','Encounters',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(5,5,'Rekindling the Spark','An honest and uplifting story about finding new closeness, even after years together.','Marriage',NULL,17,'2026-12-22 10:44:01','2026-12-23 05:41:32',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(6,6,'Curiosity, At Last','Sometimes it takes time, trust, and the right moment to explore a side of yourself you’ve always wondered about.','Discovery',NULL,17,'2026-12-22 10:44:01','2026-12-23 05:41:32',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(7,7,'More Than I Expected','A simple getaway, a shift in perspective, and a connection that grew in the most natural way.','Connection',NULL,17,'2026-12-22 10:44:01','2026-12-23 05:41:32',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(8,8,'A Trip for Two','A wrong turn brought us to a familiar shore.','Romance',NULL,17,'2026-12-22 10:44:01','2026-12-23 05:41:32',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(9,9,'Unspoken Signals','A quiet table and an unexpected invitation.','Encounters',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(10,10,'The Unexpected Guest','A visitor brought back a forgotten promise.','Discovery',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(11,11,'One More Night','Our last evening in Florence stretched into morning.','Relationships',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(12,12,'How We Rebuilt Our Connection After a Rough Patch','A real story about communication, patience, and finding our way back.','Relationships',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(13,13,'I Went on a Date Outside My Comfort Zone','It wasn’t what I expected — it was better.','Dating',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(14,14,'The Little Things That Keep Us Close, Even Miles Apart','Simple habits that have made our long-distance relationship stronger.','Long-Distance Love',NULL,22,'2026-12-22 10:44:01','2026-12-23 05:41:32',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(15,15,'A Cabin, a Storm, and New Feelings','When the lights went out, we stayed up talking.','Romance',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(16,16,'The Vacation Confession','One secret finally came out at the lake.','Romance',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(17,17,'More Than Friends','A familiar friendship takes a new turn.','Relationships',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(18,18,'The Trip That Brought Us Closer','A spontaneous getaway, a few honest conversations, and a connection that felt impossible to ignore.','Romance',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(19,19,'The Night We Finally Talked','What started as a casual catch-up turned into a late-night conversation that changed everything between us.','Relationships',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(20,20,'A Second Chance Weekend','Years after drifting apart, a chance reunion over a weekend leads to a surprising and unforgettable reconnection.','Romance',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(21,21,'When Comfort Turns to Something More','What happens when the easy friendship you’ve always counted on starts to feel like something deeper? A warm, honest story about risk, timing, and the kind of connection that can change everything.','Romance',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(22,22,'The Letter I Never Sent','An unfinished letter found its reader.','Confessions',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(23,23,'Making Room for Quiet','How we learned to ask for time alone.','Adult Advice',NULL,80,'2026-12-22 10:44:01','2026-12-22 10:44:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(25,25,'romance & ilite','njnnnmnmnnnmnmnmnmnmnmnmnmnmmnmnmnmnnmmnmnnmnmmnmnn','jnjn,nnjnj,njjnn,nknkn,',NULL,17,'2026-12-22 11:01:57','2026-12-23 05:41:32',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(26,26,'Untitled draft','','',NULL,12,'2026-12-22 13:29:19','2026-12-23 05:41:32',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(27,27,'Untitled draft','','',NULL,12,'2026-12-22 13:49:42','2026-12-23 05:41:32',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL),(28,28,'Untitled draft','','',NULL,20,'2026-12-23 14:34:28','2026-12-23 14:34:28',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'index,follow','Article',1,NULL);
/*!40000 ALTER TABLE `story_seo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `story_views`
--

DROP TABLE IF EXISTS `story_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `story_views` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `story_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `story_views_story_id_user_id_unique` (`story_id`,`user_id`),
  KEY `story_views_user_id_foreign` (`user_id`),
  CONSTRAINT `story_views_story_id_foreign` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `story_views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `story_views`
--

LOCK TABLES `story_views` WRITE;
/*!40000 ALTER TABLE `story_views` DISABLE KEYS */;
INSERT INTO `story_views` VALUES (1,6,3,'2026-12-22 11:18:23','2026-12-22 11:18:26'),(3,9,3,'2026-12-22 11:23:04','2026-12-22 11:23:04'),(4,2,3,'2026-12-22 12:06:50','2026-12-22 12:06:50'),(5,3,3,'2026-12-22 12:15:40','2026-12-22 12:15:40'),(6,1,3,'2026-12-22 12:23:47','2026-12-22 13:15:37'),(9,3,11,'2026-12-22 13:44:11','2026-12-22 13:44:11'),(10,2,11,'2026-12-22 13:49:15','2026-12-22 13:49:15'),(11,6,10,'2026-12-22 14:19:46','2026-12-22 14:25:34'),(14,1,11,'2026-12-22 14:26:06','2026-12-22 14:32:19'),(18,1,10,'2026-12-22 14:34:14','2026-12-23 13:53:07'),(22,2,10,'2026-12-22 14:38:55','2026-12-22 14:38:55'),(23,10,10,'2026-12-22 14:39:01','2026-12-22 14:39:01'),(24,6,12,'2026-12-23 04:29:56','2026-12-23 04:29:56'),(25,3,10,'2026-12-23 06:06:55','2026-12-23 09:41:55'),(29,9,14,'2026-12-23 11:18:55','2026-12-23 11:18:55'),(31,18,10,'2026-12-23 13:53:09','2026-12-23 13:53:09');
/*!40000 ALTER TABLE `story_views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `submissions`
--

DROP TABLE IF EXISTS `submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `story_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revision` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `review_notes` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `submissions_story_id_foreign` (`story_id`),
  KEY `submissions_status_index` (`status`),
  CONSTRAINT `submissions_story_id_foreign` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submissions`
--

LOCK TABLES `submissions` WRITE;
/*!40000 ALTER TABLE `submissions` DISABLE KEYS */;
INSERT INTO `submissions` VALUES (2,25,'approved',7,'2026-12-22 11:03:15','2026-12-23 14:07:28',NULL),(3,23,'approved',1,'2026-12-22 11:58:05','2026-12-23 14:07:28',NULL),(4,22,'approved',1,'2026-12-22 11:58:05','2026-12-23 14:07:28',NULL),(5,21,'approved',1,'2026-12-22 11:58:05','2026-12-22 11:58:05',NULL),(6,20,'approved',1,'2026-12-22 11:58:05','2026-12-22 11:58:05',NULL),(7,19,'approved',1,'2026-12-22 11:58:05','2026-12-22 11:58:05',NULL),(8,18,'approved',1,'2026-12-22 11:58:05','2026-12-22 11:58:05',NULL),(9,17,'approved',1,'2026-12-22 11:58:05','2026-12-22 11:58:05',NULL);
/*!40000 ALTER TABLE `submissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscribers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscribers`
--

LOCK TABLES `subscribers` WRITE;
/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_profiles`
--

DROP TABLE IF EXISTS `user_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender_preference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `age` tinyint unsigned DEFAULT NULL,
  `age_confirmed` tinyint(1) NOT NULL DEFAULT '0',
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city_region` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `available_to_connect` tinyint(1) NOT NULL DEFAULT '1',
  `show_in_discover` tinyint(1) NOT NULL DEFAULT '1',
  `completed` tinyint(1) NOT NULL DEFAULT '0',
  `profile_visibility` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'members',
  `notification_preferences` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_profiles_user_id_unique` (`user_id`),
  UNIQUE KEY `user_profiles_username_unique` (`username`),
  KEY `user_profiles_country_index` (`country`),
  KEY `user_profiles_show_in_discover_index` (`show_in_discover`),
  CONSTRAINT `user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_profiles`
--

LOCK TABLES `user_profiles` WRITE;
/*!40000 ALTER TABLE `user_profiles` DISABLE KEYS */;
INSERT INTO `user_profiles` VALUES (1,11,'man','women',NULL,1,'United Kingdom',NULL,NULL,NULL,NULL,1,1,0,'members',NULL,'2026-12-22 13:39:10','2026-12-22 13:39:16'),(2,10,'man','everyone',18,1,'United Kingdom',NULL,'onboarding-photos/mWLTk5J0CJIa3uneFDOqEQzCKwplOpHnwFHhKEua.webp',NULL,NULL,1,1,0,'members',NULL,'2026-12-22 13:45:23','2026-12-22 14:27:42'),(3,13,'man','women',18,1,'United Kingdom',NULL,'onboarding-photos/p65JEDxTsC8MPgLuQy9jVjg5FLdfNV9kVssGiI4K.png','Hamza','Hamza\nBusy',1,1,1,'members',NULL,'2026-12-23 06:37:35','2026-12-23 06:38:42'),(4,14,'man','women',27,1,'Canada',NULL,'onboarding-photos/0X6nZtKRDP7vWxuvLULbeRAkKXTEKjxQ350j7UMR.png','sadas','sadsadasdasd',1,1,1,'members',NULL,'2026-12-23 10:40:29','2026-12-23 10:41:44');
/*!40000 ALTER TABLE `user_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_purchases`
--

DROP TABLE IF EXISTS `user_purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_purchases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payment_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `premium_package_id` bigint unsigned NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_purchases_payment_id_unique` (`payment_id`),
  KEY `user_purchases_user_id_foreign` (`user_id`),
  KEY `user_purchases_premium_package_id_foreign` (`premium_package_id`),
  KEY `user_purchases_expires_at_index` (`expires_at`),
  CONSTRAINT `user_purchases_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_purchases_premium_package_id_foreign` FOREIGN KEY (`premium_package_id`) REFERENCES `premium_packages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `user_purchases_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_purchases`
--

LOCK TABLES `user_purchases` WRITE;
/*!40000 ALTER TABLE `user_purchases` DISABLE KEYS */;
INSERT INTO `user_purchases` VALUES (1,1,3,1,'2026-12-29 11:32:59','2026-12-22 11:32:59','2026-12-22 11:32:59'),(2,2,9,2,'2027-01-21 11:58:05','2026-12-22 11:58:05','2026-12-22 11:58:05'),(3,3,8,2,'2027-01-21 11:58:05','2026-12-22 11:58:05','2026-12-22 11:58:05'),(4,4,7,2,'2027-01-21 11:58:05','2026-12-22 11:58:05','2026-12-22 11:58:05'),(5,5,6,2,'2027-01-21 11:58:05','2026-12-22 11:58:05','2026-12-22 11:58:05'),(6,6,5,2,'2027-01-21 11:58:05','2026-12-22 11:58:05','2026-12-22 11:58:05'),(7,7,4,2,'2027-01-21 11:58:05','2026-12-22 11:58:05','2026-12-22 11:58:05'),(8,8,10,2,'2027-01-21 12:36:43','2026-12-22 12:36:43','2026-12-22 12:36:43'),(9,9,11,2,'2027-01-21 13:56:13','2026-12-22 13:56:13','2026-12-22 13:56:13');
/*!40000 ALTER TABLE `user_purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_is_admin_index` (`is_admin`),
  KEY `users_status_index` (`status`),
  KEY `users_last_login_at_index` (`last_login_at`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Editorial Desk','editorial@example.invalid',NULL,NULL,'$2y$12$RrxPRVYb3PgGRO5TFEb6tOicWgmL4bqWi3MvUbClaikZYRjEUNbjS',1,'active',NULL,'2026-12-22 10:44:01','2026-12-22 12:36:43',NULL),(3,'Hamza','hamza@gmail.com',NULL,NULL,'$2y$12$z6DzctAupOunbb1cR1TpT.bUsBONlCWsPl8fK2MSbeBh./iZRJxY.',0,'active','xzBelIubc0YrUrV9Ba2IMjmJRKqxdvasN3zXRLOu8K5KrpEDF9jhiQEftLxo','2026-12-22 11:01:41','2026-12-22 11:01:41',NULL),(4,'Emily Carter','emily-carter@directory.example.invalid',NULL,NULL,'$2y$12$KvMBZIfGa5Hf8y1myi82KOaHC.ergh.ppkKAR3hg9jCqME6UjFlni',0,'active',NULL,'2026-12-22 11:26:01','2026-12-22 11:26:01',NULL),(5,'James Wilson','james-wilson@directory.example.invalid',NULL,NULL,'$2y$12$endrzxIj3wQjcxDJ7D1.qu356PW8o5yStSLrPWXqp1SY7RCglVxja',0,'active',NULL,'2026-12-22 11:26:01','2026-12-22 11:26:01',NULL),(6,'Sophie Miller','sophie-miller@directory.example.invalid',NULL,NULL,'$2y$12$6vw/ZTBP3yNftInUtJs1E.JQEnSJn3IuGnXUqOHD4Iui2iQ5eDMbS',0,'active',NULL,'2026-12-22 11:26:01','2026-12-22 11:26:01',NULL),(7,'Daniel Brooks','daniel-brooks@directory.example.invalid',NULL,NULL,'$2y$12$ODAL5Nvbta61PRBvnruO.OYG3RsC49ozE1JjMkKQXvquqPiyP8efq',0,'active',NULL,'2026-12-22 11:26:02','2026-12-22 11:26:02',NULL),(8,'Olivia Reed','olivia-reed@directory.example.invalid',NULL,NULL,'$2y$12$fu8ooheyoKgffSWFUg8etu3CN83mUCQ3GtTArZYmYAQetuGZdUjs.',0,'active',NULL,'2026-12-22 11:26:02','2026-12-22 11:26:02',NULL),(9,'Liam Harris','liam-harris@directory.example.invalid',NULL,NULL,'$2y$12$yjjJQgZtvyv8dTHY8rjcG.SnBX22hElBG3B.pUP4joIaDXnyFTgNe',0,'active',NULL,'2026-12-22 11:26:02','2026-12-22 11:26:02',NULL),(10,'VibeStories Admin','admin@vibestories.test',NULL,NULL,'$2y$12$Z4CUbX5vwhvzzRbHzejgOObJZHVt2vT5A1BSL.9K3a528op8o2KmK',1,'active','ybNR4BJkFLkyxCEsWS2wnM72A7336IrlHdy6kRUy1ZcqUdQQHKyLPYJEJ2jb','2026-12-22 12:36:43','2026-12-23 11:42:46','2026-12-23 11:42:46'),(11,'Hamza','Hamza12@gmail.com',NULL,NULL,'$2y$12$MNM2s.qnEEnJQ7A7KJFkw.Ca2JkBNOHf/m8ZbGuZSfb7/WMxNy8Z6',0,'active',NULL,'2026-12-22 13:32:06','2026-12-22 13:32:06',NULL),(12,'Hamza Maqbool','hamzamaqbool.live@gmail.com',NULL,NULL,'$2y$12$Z6agRiOc5ifbnPhWelcIpuEDx2wUqOhysvaztj1cAmUqDejo964ye',0,'active',NULL,'2026-12-23 04:18:42','2026-12-23 04:18:42',NULL),(13,'Ali','ali@gmail.com',NULL,NULL,'$2y$12$hnWSglF.zaMxsDON8CqcieMRle6CB4/ylIXHG4AQ9nPld.qWi9TMe',0,'active',NULL,'2026-12-23 06:37:31','2026-12-23 06:37:31','2026-12-23 06:37:31'),(14,'Ali','hamzaali@gmail.com',NULL,NULL,'$2y$12$HGPxSAlW9PkawXf/HHCodOPOEolhT9aB47zWweHZwvEH6QzzzYVty',0,'active','prBNFJAZZndMvYeQsB1kOgdESsYJKBvuJyrnHDlPshRCEnLaEBCPmiZHLxwm','2026-12-23 10:40:24','2026-12-23 10:40:24','2026-12-23 10:40:24');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-24  1:44:10
