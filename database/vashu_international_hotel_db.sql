/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: vashu_international_hotel_db
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `vashu_international_hotel_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `vashu_international_hotel_db` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;

USE `vashu_international_hotel_db`;

--
-- Table structure for table `admin_role_modules`
--

DROP TABLE IF EXISTS `admin_role_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_role_modules` (
  `role_id` varchar(40) NOT NULL,
  `module_key` varchar(40) NOT NULL,
  PRIMARY KEY (`role_id`,`module_key`),
  KEY `idx_role_modules_key` (`module_key`),
  CONSTRAINT `fk_role_modules_role` FOREIGN KEY (`role_id`) REFERENCES `admin_roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_role_modules`
--

LOCK TABLES `admin_role_modules` WRITE;
/*!40000 ALTER TABLE `admin_role_modules` DISABLE KEYS */;
INSERT INTO `admin_role_modules` VALUES
('role_admin','about_cms'),
('role_admin','blogs'),
('role_admin','contact_cms'),
('role_admin','dashboard'),
('role_admin','gallery_cms'),
('role_admin','home_cms'),
('role_admin','import'),
('role_admin','media'),
('role_admin','restaurant_cms'),
('role_admin','roles'),
('role_admin','rooms'),
('role_admin','settings'),
('role_admin','system'),
('role_admin','users'),
('role_super_admin','about_cms'),
('role_super_admin','blogs'),
('role_super_admin','contact_cms'),
('role_super_admin','dashboard'),
('role_super_admin','gallery_cms'),
('role_super_admin','home_cms'),
('role_super_admin','import'),
('role_super_admin','media'),
('role_super_admin','restaurant_cms'),
('role_super_admin','roles'),
('role_super_admin','rooms'),
('role_super_admin','settings'),
('role_super_admin','system'),
('role_super_admin','users');
/*!40000 ALTER TABLE `admin_role_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin_roles`
--

DROP TABLE IF EXISTS `admin_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_roles` (
  `id` varchar(40) NOT NULL,
  `slug` varchar(60) NOT NULL,
  `name` varchar(80) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_roles`
--

LOCK TABLES `admin_roles` WRITE;
/*!40000 ALTER TABLE `admin_roles` DISABLE KEYS */;
INSERT INTO `admin_roles` VALUES
('role_admin','admin','Admin','Full access. Manages users, roles, and every module.',1,'2026-11-27 19:56:16','2026-11-27 19:56:16'),
('role_super_admin','super_admin','Super admin','Full access. Manages users, roles, and every module.',1,'2026-11-27 19:56:16','2026-11-27 19:56:16');
/*!40000 ALTER TABLE `admin_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin_user_modules`
--

DROP TABLE IF EXISTS `admin_user_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_user_modules` (
  `user_id` varchar(40) NOT NULL,
  `module_key` varchar(40) NOT NULL,
  PRIMARY KEY (`user_id`,`module_key`),
  KEY `idx_user_modules_key` (`module_key`),
  CONSTRAINT `fk_user_modules_user` FOREIGN KEY (`user_id`) REFERENCES `admin_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_user_modules`
--

LOCK TABLES `admin_user_modules` WRITE;
/*!40000 ALTER TABLE `admin_user_modules` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_user_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_users` (
  `id` varchar(40) NOT NULL,
  `email` varchar(190) NOT NULL,
  `name` varchar(120) NOT NULL,
  `role` varchar(60) NOT NULL DEFAULT 'editor',
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `failed_logins` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_users`
--

LOCK TABLES `admin_users` WRITE;
/*!40000 ALTER TABLE `admin_users` DISABLE KEYS */;
INSERT INTO `admin_users` VALUES
('usr_admin_1','Vashuinternational97@gmail.com','Vashu Admin','super_admin','$2y$12$El2qdAqgi.klJpXpU4ggj.tOHXklRHsejR6NIUj4ka32697PkTYu.',1,0,NULL,0,'2026-11-27 14:25:42','2026-11-27 21:31:47');
/*!40000 ALTER TABLE `admin_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(32) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(160) NOT NULL,
  `checkin_date` date NOT NULL,
  `checkout_date` date NOT NULL,
  `room_type` varchar(80) NOT NULL,
  `guests` int(11) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `status` enum('pending','approved','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_booking_code` (`booking_code`),
  KEY `idx_checkin` (`checkin_date`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES
(1,'VIH-EC7C4E','Sonu Kumar','89898998989','sk9985@gmail.com','2026-11-25','2026-11-26','Deluxe Room',2,'Welcome booking inquiry','pending','2026-11-27 14:25:44');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery`
--

DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(160) NOT NULL,
  `category` enum('rooms','restaurant','banquet','exterior','heritage') NOT NULL DEFAULT 'rooms',
  `image_url` varchar(512) NOT NULL,
  `alt_text` varchar(255) NOT NULL DEFAULT '',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery`
--

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
INSERT INTO `gallery` VALUES
(1,'Grand Reception & Lobby','exterior','assets/images/gallery/lobby.jpg','Vashu International Hotel Front Desk',10,1,'2026-11-27 14:25:44'),
(2,'Fine Dining Restaurant','restaurant','assets/images/gallery/restaurant.jpg','Authentic Indian and Continental Dishes',20,1,'2026-11-27 14:25:44'),
(3,'Celebration & Banquet Hall','banquet','assets/images/gallery/conference.jpg','Spacious Banquet Hall for Events and Weddings',30,1,'2026-11-27 14:25:44'),
(4,'Evening Hotel Exterior','exterior','assets/images/gallery/exterior.jpg','Vashu International Hotel Building View',40,1,'2026-11-27 14:25:44'),
(5,'Deluxe Bed & Living Space','rooms','assets/images/rooms/deluxe-room.jpg','Deluxe Guest Accommodation',50,1,'2026-11-27 14:25:44'),
(6,'Kakolat Natural Waterfall','heritage','assets/images/slider/kakolat.jpg','Kakolat Scenic Retreat in Nawada',60,1,'2026-11-27 14:25:44');
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_throttle`
--

DROP TABLE IF EXISTS `login_throttle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `login_throttle` (
  `email` varchar(190) NOT NULL,
  `attempt_count` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `last_attempt_at` datetime DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_throttle`
--

LOCK TABLES `login_throttle` WRITE;
/*!40000 ALTER TABLE `login_throttle` DISABLE KEYS */;
/*!40000 ALTER TABLE `login_throttle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_assets`
--

DROP TABLE IF EXISTS `media_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `media_assets` (
  `id` varchar(40) NOT NULL,
  `path` varchar(255) NOT NULL,
  `thumb_path` varchar(255) DEFAULT NULL,
  `mime` varchar(100) NOT NULL,
  `bytes` int(11) NOT NULL DEFAULT 0,
  `width` int(11) DEFAULT NULL,
  `height` int(11) DEFAULT NULL,
  `alt` varchar(255) NOT NULL DEFAULT '',
  `folder` varchar(40) NOT NULL DEFAULT 'site',
  `original_name` varchar(255) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_media_path` (`path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_assets`
--

LOCK TABLES `media_assets` WRITE;
/*!40000 ALTER TABLE `media_assets` DISABLE KEYS */;
INSERT INTO `media_assets` VALUES
('med_0mvakp9hyaf8850c25e','uploads/blogs/2026/10/med_0mvakp9hyaf8850c25e.jpg',NULL,'image/jpeg',51952,750,430,'Why Pardih Highway is Becoming Jamshedpur\'s New Hospitality Hub ?','blogs','-932298.jpg','2026-10-16 11:44:55','2026-11-27 19:50:10'),
('med_0mvakp9xw24e58d4d0c','uploads/blogs/2026/10/med_0mvakp9xw24e58d4d0c.jpg',NULL,'image/jpeg',59451,750,430,'Relax, Recharge & Enjoy Comfortable Getaways at VashuInternationalhotel','blogs','-388658.jpg','2026-10-16 11:44:55','2026-11-27 19:50:10'),
('med_0mvakpadoe2a777b7ab','uploads/blogs/2026/10/med_0mvakpadoe2a777b7ab.jpg',NULL,'image/jpeg',53641,750,430,'Experience Comfort, Relaxation & Affordable Luxury at VashuInternationalhotel','blogs','-194967.jpg','2026-10-16 11:44:56','2026-11-27 19:50:10'),
('med_0mvakpas4703541f611','uploads/blogs/2026/10/med_0mvakpas4703541f611.jpg',NULL,'image/jpeg',75426,750,430,'Celebrate Special Moments in Style at VashuInternationalhotel','blogs','-370427.jpg','2026-10-16 11:44:57','2026-11-27 19:50:10'),
('med_0mvakpb7f2baae5573e','uploads/blogs/2026/10/med_0mvakpb7f2baae5573e.jpg',NULL,'image/jpeg',64441,750,430,'Discover Delicious Flavors & Memorable Dining at VashuInternationalhotel','blogs','-686747.jpg','2026-10-16 11:44:57','2026-11-27 19:50:10'),
('med_0mvakpbl5a3cc8fcb8f','uploads/blogs/2026/10/med_0mvakpbl5a3cc8fcb8f.jpg',NULL,'image/jpeg',50953,750,430,'Experience Romance, Comfort & Relaxation at VashuInternationalhotel','blogs','-244476.jpg','2026-10-16 11:44:58','2026-11-27 19:50:10'),
('med_0mvakpbzof8d11aa404','uploads/blogs/2026/10/med_0mvakpbzof8d11aa404.jpg',NULL,'image/jpeg',76384,750,430,'Monsoon Magic: Experiencing Resort Life During Rainy Season','blogs','-106671.jpg','2026-10-16 11:44:58','2026-11-27 19:50:10'),
('med_0mvakpcce208cca9adf','uploads/blogs/2026/10/med_0mvakpcce208cca9adf.jpg',NULL,'image/jpeg',58491,750,430,'The Perfect Corporate Retreat Destination Near Jamshedpur','blogs','-372412.jpg','2026-10-16 11:44:59','2026-11-27 19:50:10'),
('med_0mvakpcql449eb961ce','uploads/blogs/2026/10/med_0mvakpcql449eb961ce.jpg',NULL,'image/jpeg',68091,750,430,'Experience Relaxation & Peace at VashuInternationalhotel','blogs','-693803.jpg','2026-10-16 11:44:59','2026-11-27 19:50:10'),
('med_0mvakpd7n6f68e3a9d9','uploads/blogs/2026/10/med_0mvakpd7n6f68e3a9d9.jpg',NULL,'image/jpeg',223675,750,430,'Your Ideal Weekend Escape Near Jamshedpur','blogs','-505546.jpg','2026-10-16 11:45:00','2026-11-27 19:50:10'),
('med_0mvakpdnz29472e0373','uploads/blogs/2026/10/med_0mvakpdnz29472e0373.jpg',NULL,'image/jpeg',211238,750,430,'Modern Amenities That Elevate Your Stay Experience','blogs','-435443.jpg','2026-10-16 11:45:00','2026-11-27 19:50:10'),
('med_0mvakpe50ec4fa10fc2','uploads/blogs/2026/10/med_0mvakpe50ec4fa10fc2.jpg',NULL,'image/jpeg',282935,750,430,'Explore Jamshedpur While Enjoying a Comfortable Stay','blogs','-479409.jpg','2026-10-16 11:45:01','2026-11-27 19:50:10'),
('med_0mvakpepcd3e4771ca8','uploads/blogs/2026/10/med_0mvakpepcd3e4771ca8.jpg',NULL,'image/jpeg',253213,750,430,'Corporate Events and Business Meetings Made Seamless','blogs','-455046.jpg','2026-10-16 11:45:02','2026-11-27 19:50:10'),
('med_0mvakpf74693b0ac2ac','uploads/blogs/2026/10/med_0mvakpf74693b0ac2ac.jpg',NULL,'image/jpeg',218047,750,430,'A Culinary Experience That Complements Your Stay','blogs','-817796.jpg','2026-10-16 11:45:02','2026-11-27 19:50:10'),
('med_0mvakpfozbd362fc1a7','uploads/blogs/2026/10/med_0mvakpfozbd362fc1a7.jpg',NULL,'image/jpeg',142749,750,430,'Family Getaways Redefined: Comfort, Fun, and Relaxation','blogs','-264724.jpg','2026-10-16 11:45:03','2026-11-27 19:50:10'),
('med_0mvakpg83e4160a22a5','uploads/blogs/2026/10/med_0mvakpg83e4160a22a5.jpg',NULL,'image/jpeg',221114,750,430,'A Perfect Wedding Destination for Memorable Celebrations','blogs','-519857.jpg','2026-10-16 11:45:04','2026-11-27 19:50:10'),
('med_0mvakpgo29027309a81','uploads/blogs/2026/10/med_0mvakpgo29027309a81.jpg',NULL,'image/jpeg',65055,750,430,'Luxury Meets Nature: A Premium Resort Experience in Jamshedpur','blogs','-253997.jpg','2026-10-16 11:45:04','2026-11-27 19:50:10'),
('med_0mvakph173f27248c83','uploads/blogs/2026/10/med_0mvakph173f27248c83.jpg',NULL,'image/jpeg',44307,750,430,'Rejuvenate Your Senses at the Spa of VashuInternationalhotel Jamshedpur','blogs','-337904.jpg','2026-10-16 11:45:05','2026-11-27 19:50:10'),
('med_0mvakphf253631a769d','uploads/blogs/2026/10/med_0mvakphf253631a769d.jpg',NULL,'image/jpeg',73880,750,430,'Indulge in a Delightful Dining Experience at VashuInternationalhotel Jamshedpur','blogs','-865186.jpg','2026-10-16 11:45:05','2026-11-27 19:50:10'),
('med_0mvakphrxcc97dbf916','uploads/blogs/2026/10/med_0mvakphrxcc97dbf916.jpg',NULL,'image/jpeg',55642,750,430,'Enjoy a Perfect Summer Vacation at VashuInternationalhotel Jamshedpur','blogs','-915106.jpg','2026-10-16 11:45:06','2026-11-27 19:50:10'),
('med_0mvakpi5lcd0ede50a3','uploads/blogs/2026/10/med_0mvakpi5lcd0ede50a3.jpg',NULL,'image/jpeg',58265,750,430,'Host Successful Corporate Events at VashuInternationalhotel Jamshedpur','blogs','-169977.jpg','2026-10-16 11:45:06','2026-11-27 19:50:10'),
('med_0mvakpil55e933de7d2','uploads/blogs/2026/10/med_0mvakpil55e933de7d2.jpg',NULL,'image/jpeg',61428,750,430,'Celebrate Your Dream Marriage Event at VashuInternationalhotel Jamshedpur','blogs','-106203.jpg','2026-10-16 11:45:07','2026-11-27 19:50:10'),
('med_0mvakpiz5587359a243','uploads/blogs/2026/10/med_0mvakpiz5587359a243.jpg',NULL,'image/jpeg',65070,750,430,'Relax and Rejuvenate at the Swimming Pool of VashuInternationalhotel Jamshedpur','blogs','-208587.jpg','2026-10-16 11:45:07','2026-11-27 19:50:10'),
('med_0mvakpjdj7ccd86706c','uploads/blogs/2026/10/med_0mvakpjdj7ccd86706c.jpg',NULL,'image/jpeg',44847,750,430,'Discover a Premium Bar Experience at VashuInternationalhotel Jamshedpur','blogs','-393597.jpg','2026-10-16 11:45:08','2026-11-27 19:50:10'),
('med_0mvakpjsm093ac8d7cf','uploads/blogs/2026/10/med_0mvakpjsm093ac8d7cf.jpg',NULL,'image/jpeg',61112,750,430,'Experience Premium Comfort at VashuInternationalhotel in Jamshedpur','blogs','-902971.jpg','2026-10-16 11:45:08','2026-11-27 19:50:10'),
('med_0mvakpk8fb2c286ace1','uploads/blogs/2026/10/med_0mvakpk8fb2c286ace1.jpg',NULL,'image/jpeg',59798,750,430,'From Intimate Gatherings to Grand Celebrations One Destination','blogs','-710116.jpeg','2026-10-16 11:45:09','2026-11-27 19:50:10'),
('med_0mvakpknycafeaf9424','uploads/blogs/2026/10/med_0mvakpknycafeaf9424.jpg',NULL,'image/jpeg',57869,750,430,'Inside the Vision of VashuInternationalhotel: Where Comfort Meets Class','blogs','-737089.jpg','2026-10-16 11:45:09','2026-11-27 19:50:10'),
('med_0mvakpl1w0a4b8ebd60','uploads/blogs/2026/10/med_0mvakpl1w0a4b8ebd60.jpg',NULL,'image/jpeg',50564,750,430,'The Address of Elegance in Jamshedpur: VashuInternationalhotel','blogs','-186842.jpg','2026-10-16 11:45:10','2026-11-27 19:50:10'),
('med_0mvakplgi1375549152','uploads/blogs/2026/10/med_0mvakplgi1375549152.jpg',NULL,'image/jpeg',70163,750,430,'Designed for Comfort, Curated for Experience: VashuInternationalhotel','blogs','-342869.jpg','2026-10-16 11:45:10','2026-11-27 19:50:10'),
('med_0mvakpluj103b2072ef','uploads/blogs/2026/10/med_0mvakpluj103b2072ef.jpg',NULL,'image/jpeg',64395,750,430,'A Day in the Life of a Guest at VashuInternationalhotel','blogs','-377014.jpg','2026-10-16 11:45:11','2026-11-27 19:50:10'),
('med_0mvakpm8ve560ed4a28','uploads/blogs/2026/10/med_0mvakpm8ve560ed4a28.jpg',NULL,'image/jpeg',65455,750,430,'The Rise of Boutique Luxury in Industrial Cities','blogs','-197692.jpg','2026-10-16 11:45:11','2026-11-27 19:50:10'),
('med_0mvakpmoi68926c6bc1','uploads/blogs/2026/10/med_0mvakpmoi68926c6bc1.jpg',NULL,'image/jpeg',54324,750,430,'Why Modern Travelers Expect More Than Just a Hotel Room','blogs','-107487.jpg','2026-10-16 11:45:12','2026-11-27 19:50:10'),
('med_0mvakpn371c49032bfe','uploads/blogs/2026/10/med_0mvakpn371c49032bfe.jpg',NULL,'image/jpeg',52538,750,430,'Inside the VashuInternationalhotel Experience: From Check-In to Check-Out','blogs','-197587.jpg','2026-10-16 11:45:12','2026-11-27 19:50:10'),
('med_0mvakpnjx16fa2f3fa1','uploads/blogs/2026/10/med_0mvakpnjx16fa2f3fa1.jpg',NULL,'image/jpeg',39122,750,430,'A Peaceful Escape Close to Nature at VashuInternationalhotel','blogs','-693340.jpg','2026-10-16 11:45:13','2026-11-27 19:50:10'),
('med_0mvakpo1ma4a7defe19','uploads/blogs/2026/10/med_0mvakpo1ma4a7defe19.jpg',NULL,'image/jpeg',54221,750,430,'Recreational Facilities for All Ages at VashuInternationalhotel','blogs','-446522.jpg','2026-10-16 11:45:14','2026-11-27 19:50:10'),
('med_0mvakpogvf4d13ef4fc','uploads/blogs/2026/10/med_0mvakpogvf4d13ef4fc.jpg',NULL,'image/jpeg',65788,750,430,'Easy Access to Jamshedpur’s Top Attractions – Stay at VashuInternationalhotel','blogs','-488629.jpg','2026-10-16 11:45:14','2026-11-27 19:50:10'),
('med_0mvakpoxec4b0e62c84','uploads/blogs/2026/10/med_0mvakpoxec4b0e62c84.jpg',NULL,'image/jpeg',60668,750,430,'Perfect Venue for Weddings, Events & Corporate Functions at VashuInternationalhotel','blogs','-133981.jpg','2026-10-16 11:45:15','2026-11-27 19:50:10'),
('med_0mvakppcpc866e0f0ce','uploads/blogs/2026/10/med_0mvakppcpc866e0f0ce.jpg',NULL,'image/jpeg',70940,750,430,'Culinary Experiences at The Woods Restaurant – VashuInternationalhotel','blogs','-619965.jpg','2026-10-16 11:45:15','2026-11-27 19:50:10'),
('med_0mvakppu2f91119b286','uploads/blogs/2026/10/med_0mvakppu2f91119b286.jpg',NULL,'image/jpeg',55550,750,430,'World-Class Spa and Wellness Centre at VashuInternationalhotel','blogs','-182878.jpg','2026-10-16 11:45:16','2026-11-27 19:50:10'),
('med_0mvakpq8e1c556dad7d','uploads/blogs/2026/10/med_0mvakpq8e1c556dad7d.jpg',NULL,'image/jpeg',74547,750,430,'Luxury Accommodations Designed for Relaxation at VashuInternationalhotel','blogs','-470291.jpg','2026-10-16 11:45:17','2026-11-27 19:50:10'),
('med_0mvakpqmv7e825d9ae0','uploads/blogs/2026/10/med_0mvakpqmv7e825d9ae0.jpg',NULL,'image/jpeg',67497,750,430,'Discover the Serenity of VashuInternationalhotel in Jamshedpur','blogs','-911951.jpg','2026-10-16 11:45:17','2026-11-27 19:50:10'),
('med_0mvakprap7dfd220cfa','uploads/blogs/2026/10/med_0mvakprap7dfd220cfa.jpg',NULL,'image/jpeg',496984,770,523,'Secret Hideaways: Discovering Hidden Gems at VashuInternationalhotel','blogs','-261838.jpg','2026-10-16 11:45:18','2026-11-27 19:50:10'),
('med_0mvakprtnaf6ef70c69','uploads/blogs/2026/10/med_0mvakprtnaf6ef70c69.jpg',NULL,'image/jpeg',184151,940,788,'A Day of Relaxation: Bhatia Park and VashuInternationalhotel','blogs','-177061.jpg','2026-10-16 11:45:19','2026-11-27 19:50:10'),
('med_0mvakpsff6f2ce74e20','uploads/blogs/2026/10/med_0mvakpsff6f2ce74e20.jpg',NULL,'image/jpeg',430189,1280,851,'Sacred Serenity: Golpahari Temple and VashuInternationalhotel Resor','blogs','-785876.jpg','2026-10-16 11:45:19','2026-11-27 19:50:10'),
('med_0mvakpswre052e35854','uploads/blogs/2026/10/med_0mvakpswre052e35854.jpg',NULL,'image/jpeg',155103,940,788,'A Culinary Escape Amidst Nature: The Woods at VashuInternationalhotel','blogs','-297615.jpg','2026-10-16 11:45:20','2026-11-27 19:50:10'),
('med_0mvakptcw5ea3d7d9f8','uploads/blogs/2026/10/med_0mvakptcw5ea3d7d9f8.jpg',NULL,'image/jpeg',101650,650,550,'Legacy of Excellence: Exploring Russi Modi Centre of Excellence\',','blogs','-638124.jpg','2026-10-16 11:45:21','2026-11-27 19:50:09'),
('med_0mvakptrhf9f1c3adac','uploads/blogs/2026/10/med_0mvakptrhf9f1c3adac.jpg',NULL,'image/jpeg',103445,650,550,'Nature Retreat: Chandil Dam and VashuInternationalhotel','blogs','-988451.jpg','2026-10-16 11:45:21','2026-11-27 19:50:09'),
('med_0mvakpu8871d27b10b6','uploads/blogs/2026/10/med_0mvakpu8871d27b10b6.jpg',NULL,'image/jpeg',77236,890,528,'Tranquility Meets Luxury: Jayanti Sarovar and VashuInternationalhotel\'','blogs','-335264.jpg','2026-10-16 11:45:22','2026-11-27 19:50:09'),
('med_0mvakpupe629527a01b','uploads/blogs/2026/10/med_0mvakpupe629527a01b.jpg',NULL,'image/jpeg',137480,1024,1024,'Discover the Vibrant Tribal Culture at Kalamandir: The Village of Eternal Rhythm','blogs','-204620.jpg','2026-10-16 11:45:22','2026-11-27 19:50:09'),
('med_0mvakpv46e9e2ceef28','uploads/blogs/2026/10/med_0mvakpv46e9e2ceef28.jpg',NULL,'image/jpeg',60825,694,547,'Tagore Hill: A Tranquil Retreat in Ranchi','blogs','-606400.jpg','2026-10-16 11:45:23','2026-11-27 19:50:09'),
('med_0mvakpvhr371d60894d','uploads/blogs/2026/10/med_0mvakpvhr371d60894d.jpg',NULL,'image/jpeg',20313,371,292,'Explore the Sacred Beauty of Jayda Shiv Mandir: A Spiritual Journey at VashuInternationalhotel, Jamshedpur\'','blogs','-258669.jpg','2026-10-16 11:45:23','2026-11-27 19:50:09'),
('med_0mvakpw2jf8ef6a22d8','uploads/blogs/2026/10/med_0mvakpw2jf8ef6a22d8.jpg',NULL,'image/jpeg',20083,497,280,'\'Discovering the Beauty of Chandil Dam, Jamshedpur: A Tranquil Retreat','blogs','-789805.jpg','2026-10-16 11:45:24','2026-11-27 19:50:09'),
('med_0mvakpwfaa925530fe6','uploads/blogs/2026/10/med_0mvakpwfaa925530fe6.jpg',NULL,'image/jpeg',19812,369,369,'Exploring the Jamshedpur Coin Museum: A Hidden Gem of History','blogs','-675384.jpg','2026-10-16 11:45:25','2026-11-27 19:50:09'),
('med_0mvakpwzh381a8e7b61','uploads/blogs/2026/10/med_0mvakpwzh381a8e7b61.jpg',NULL,'image/jpeg',313321,1080,1080,'Jamshedpur Diaries: Stories of Steel City','blogs','-582918.jpg','2026-10-16 11:45:25','2026-11-27 19:50:09'),
('med_0mvakpxfp961ab01fa6','uploads/blogs/2026/10/med_0mvakpxfp961ab01fa6.jpg',NULL,'image/jpeg',178202,1414,2000,'Hidden Gems of Jharkhand: Unveiling the Untouched Beauty of India’s Heartland','blogs','-169436.jpg','2026-10-16 11:45:26','2026-11-27 19:50:09'),
('med_0mvakpxzad0c571aaca','uploads/blogs/2026/10/med_0mvakpxzad0c571aaca.jpg',NULL,'image/jpeg',252117,1080,1080,'Exploring Pardih: Temple, Trails, and Traditions','blogs','-146417.jpg','2026-10-16 11:45:27','2026-11-27 19:50:09'),
('med_0mvakpyhz33a1fb3794','uploads/blogs/2026/10/med_0mvakpyhz33a1fb3794.jpg',NULL,'image/jpeg',256565,1080,1080,'Guest Experience at VashuInternationalhotel: Samruddhi Patadiya Shares Her Stay','blogs','-130137.jpg','2026-10-16 11:45:27','2026-11-27 19:50:09'),
('med_0mvakpz00644ecbe9df','uploads/blogs/2026/10/med_0mvakpz00644ecbe9df.jpg',NULL,'image/jpeg',349535,1080,1080,'\'Celebrating Diwali at VashuInternationalhotel: A Festival of Lights and Luxury','blogs','-191045.jpg','2026-10-16 11:45:28','2026-11-27 19:50:09'),
('med_0mvakpzl4caa57c3c9d','uploads/blogs/2026/10/med_0mvakpzl4caa57c3c9d.jpg',NULL,'image/jpeg',167366,890,1110,'\'Maa Bhuvaneshwari Temple: Divine Grace in the Heart of Jamshedpur','blogs','-240328.jpg','2026-10-16 11:45:29','2026-11-27 19:50:09'),
('med_0mvakq03pe8b0500f85','uploads/blogs/2026/10/med_0mvakq03pe8b0500f85.jpg',NULL,'image/jpeg',141693,890,1110,'JRT Tata Sport: Play the Jamshedpur Way, Feel the Spirit!\'','blogs','-949520.jpg','2026-10-16 11:45:29','2026-11-27 19:50:09'),
('med_0mvakq0hu251191549c','uploads/blogs/2026/10/med_0mvakq0hu251191549c.jpg',NULL,'image/jpeg',78531,890,1110,'Celebrate Diwali in luxury at VashuInternationalhotel—joy awaits\'','blogs','-310193.jpg','2026-10-16 11:45:30','2026-11-27 19:50:09'),
('med_0mvakq0zc74dddad2af','uploads/blogs/2026/10/med_0mvakq0zc74dddad2af.jpg',NULL,'image/jpeg',126117,890,1110,'Experience Tranquility and Natural Beauty at Every Window\'','blogs','-123360.jpg','2026-10-16 11:45:30','2026-11-27 19:50:09'),
('med_0mvakq1g459ffce6fd6','uploads/blogs/2026/10/med_0mvakq1g459ffce6fd6.jpg',NULL,'image/jpeg',124577,890,1110,'Jamshedpur’s Street Food Paradise: A Gastronomic Journey You Won’t Want to Miss\'','blogs','-140667.jpg','2026-10-16 11:45:31','2026-11-27 19:50:09'),
('med_0mvakq1wi48f0638e3a','uploads/blogs/2026/10/med_0mvakq1wi48f0638e3a.jpg',NULL,'image/jpeg',135348,890,1110,'Embrace Nature is Wonders and Wildlife Bliss at Tata Steel Zoological Park','blogs','-986864.jpg','2026-10-16 11:45:32','2026-11-27 19:50:09'),
('med_0mvakq2gye129d8a66f','uploads/blogs/2026/10/med_0mvakq2gye129d8a66f.jpg',NULL,'image/jpeg',245184,890,1110,'\'VashuInternationalhotel Celebrates Dussehra: A Festival of Victory and Light\'','blogs','-857237.jpg','2026-10-16 11:45:32','2026-11-27 19:50:09'),
('med_0mvakq31hd0b9068dd4','uploads/blogs/2026/10/med_0mvakq31hd0b9068dd4.jpg',NULL,'image/jpeg',253977,890,1110,'Discover Spiritual Tranquility at Rankini Mandir and Retreat to VashuInternationalhotel','blogs','-828603.jpg','2026-10-16 11:45:33','2026-11-27 19:50:09'),
('med_0mvakq3hxe53627038f','uploads/blogs/2026/10/med_0mvakq3hxe53627038f.jpg',NULL,'image/jpeg',51308,640,480,'Discover the Serenity of Dimna Lake: Jamshedpur s Hidden Gem\'','blogs','-374860.jpg','2026-10-16 11:45:34','2026-11-27 19:50:09'),
('med_0mvakq42aa8552d1db3','uploads/blogs/2026/10/med_0mvakq42aa8552d1db3.jpg',NULL,'image/jpeg',285830,1080,1350,'Spiritual Jamshedpur: Temples, Traditions, and Culture\'','blogs','-486471.jpg','2026-10-16 11:45:34','2026-11-27 19:50:09'),
('med_0mvakq4lp2f6af0e27c','uploads/blogs/2026/10/med_0mvakq4lp2f6af0e27c.jpg',NULL,'image/jpeg',131949,1080,1350,'Celebrate the Season: Why VashuInternationalhotel is Your Ultimate Holiday Destination\'','blogs','-701852.jpg','2026-10-16 11:45:35','2026-11-27 19:50:09'),
('med_0mvakq58088284e2f46','uploads/blogs/2026/10/med_0mvakq58088284e2f46.jpg',NULL,'image/jpeg',297989,1080,1350,'A Decade of Excellence: Celebrating 10 Years of Unforgettable Moments','blogs','-574907.jpg','2026-10-16 11:45:36','2026-11-27 19:50:09'),
('med_0mvakq5s5ff0a3ec8ff','uploads/blogs/2026/10/med_0mvakq5s5ff0a3ec8ff.jpg',NULL,'image/jpeg',339812,1080,1350,'\'Celebrate Victory with Golden Deals-Dussehra Specials Await!\'','blogs','-717976.jpg','2026-10-16 11:45:37','2026-11-27 19:50:09'),
('med_0mvakq6g4363d920834','uploads/blogs/2026/10/med_0mvakq6g4363d920834.jpg',NULL,'image/jpeg',254250,940,788,'Discover Adventure and Serenity in Jamshedpur: TSAF and VashuInternationalhotel','blogs','-569094.jpg','2026-10-16 11:45:38','2026-11-27 19:50:09'),
('med_0mvakq72d6abf34ba3d','uploads/blogs/2026/10/med_0mvakq72d6abf34ba3d.jpg',NULL,'image/jpeg',236896,940,788,'The Wood Restaurant: A VashuInternationalhotel of Flavors in Chicken and Mutton Delights\'','blogs','-351122.jpg','2026-10-16 11:45:38','2026-11-27 19:50:09'),
('med_0mvakq7ny507921ed98','uploads/blogs/2026/10/med_0mvakq7ny507921ed98.jpg',NULL,'image/jpeg',244396,1080,1080,'vashuinternationalhotel Haven: Your Premier Stay in Jamshedpur\'','blogs','-960142.jpg','2026-10-16 11:45:39','2026-11-27 19:50:09'),
('med_0mvakq88p18c2924939','uploads/blogs/2026/10/med_0mvakq88p18c2924939.jpg',NULL,'image/jpeg',312952,1080,1080,'VashuInternationalhotel: Your Dream Wedding Destination','blogs','-818016.jpg','2026-10-16 11:45:40','2026-11-27 19:50:09'),
('med_0mvakq8sx469ad6661d','uploads/blogs/2026/10/med_0mvakq8sx469ad6661d.jpg',NULL,'image/jpeg',181977,940,788,'VashuInternationalhotel Adventures: Discovering Jamshedpur’s Hidden Gems','blogs','-829800.jpg','2026-10-16 11:45:41','2026-11-27 19:50:09'),
('med_0mvakq9eq81736ea49d','uploads/blogs/2026/10/med_0mvakq9eq81736ea49d.jpg',NULL,'image/jpeg',217928,1080,1080,'Sizzler Festival at VashuInternationalhotel Restaurant: A Culinary Extravaganza','blogs','-173763.jpeg','2026-10-16 11:45:41','2026-11-27 19:50:09'),
('med_0mvakq9xzaf9607ccd5','uploads/blogs/2026/10/med_0mvakq9xzaf9607ccd5.jpg',NULL,'image/jpeg',302947,1080,1080,'Beyond the Guidebook: Jamshedpur’s Hidden Wonders','blogs','-123101.jpg','2026-10-16 11:45:42','2026-11-27 19:50:09'),
('med_0mvakqai4f56d6ab775','uploads/blogs/2026/10/med_0mvakqai4f56d6ab775.jpg',NULL,'image/jpeg',252575,1080,1080,'Dalma Diaries: Jamshedpur’s Gateway to Nature','blogs','-786330.jpg','2026-10-16 11:45:43','2026-11-27 19:50:09'),
('med_0mvakqb1q31f2b623d8','uploads/blogs/2026/10/med_0mvakqb1q31f2b623d8.jpg',NULL,'image/jpeg',487459,1766,2208,'VashuInternationalhotel: Jamshedpur s Best-Kept Secret\'','blogs','-194420.jpg','2026-10-16 11:45:44','2026-11-27 19:50:09'),
('med_0mvakqbn67455267ef0','uploads/blogs/2026/10/med_0mvakqbn67455267ef0.jpg',NULL,'image/jpeg',424643,1280,1600,'Experience Elegance: VashuInternationalhotel, Your 3-Star Retreat in Jamshedpur, Jharkhand\'','blogs','-650260.jpg','2026-10-16 11:45:44','2026-11-27 19:50:09'),
('med_0mvakqccv5a5e2323ea','uploads/blogs/2026/10/med_0mvakqccv5a5e2323ea.jpg',NULL,'image/jpeg',383697,1280,1600,'Celebrating Sravana with Pure Sattvic Food at VashuInternationalhotel, Jamshedpur','blogs','-131720.jpeg','2026-10-16 11:45:45','2026-11-27 19:50:09'),
('med_0mvakqcylab43f3e4e4','uploads/blogs/2026/10/med_0mvakqcylab43f3e4e4.jpg',NULL,'image/jpeg',285005,1080,1080,'VashuInternationalhotel Through the Seasons: How Our Resort Transforms Year-Round\'','blogs','-898409.jpg','2026-10-16 11:45:46','2026-11-27 19:50:09'),
('med_0mvakqdj38ebb81674b','uploads/blogs/2026/10/med_0mvakqdj38ebb81674b.jpg',NULL,'image/jpeg',191569,1080,1080,'Top 5 Amenities at VashuInternationalhotel You Don’t Want to Miss','blogs','-739709.jpg','2026-10-16 11:45:47','2026-11-27 19:50:09'),
('med_0mvakqe5e565086427a','uploads/blogs/2026/10/med_0mvakqe5e565086427a.jpg',NULL,'image/jpeg',232817,1080,1080,'Top 10 Tips for a Memorable Stay at VashuInternationalhotel','blogs','-102940.jpg','2026-10-16 11:45:48','2026-11-27 19:50:09'),
('med_0mvakqeqf909e3086ef','uploads/blogs/2026/10/med_0mvakqeqf909e3086ef.jpg',NULL,'image/jpeg',245014,1080,1080,'VashuInternationalhotel’s Secret Garden: A Tour of Our Hidden Green Spaces\'','blogs','-982930.jpg','2026-10-16 11:45:48','2026-11-27 19:50:09'),
('med_0mvakqfcb9379915b87','uploads/blogs/2026/10/med_0mvakqfcb9379915b87.jpg',NULL,'image/jpeg',335616,1080,1080,'Unforgettable Picnic Packages at VashuInternationalhotel\'','blogs','-383367.jpg','2026-10-16 11:45:49','2026-11-27 19:50:09'),
('med_0mvakqfw0007ccce7c8','uploads/blogs/2026/10/med_0mvakqfw0007ccce7c8.jpg',NULL,'image/jpeg',343206,1080,1080,'The Ultimate Guide to Planning a Destination Wedding at VashuInternationalhotel\',','blogs','-410489.jpg','2026-10-16 11:45:50','2026-11-27 19:50:09'),
('med_0mvakqgfg1b6de454f3','uploads/blogs/2026/10/med_0mvakqgfg1b6de454f3.jpg',NULL,'image/jpeg',239536,1080,1080,'The Magic of Monsoon: Enjoying VashuInternationalhotel During the Rainy Season\'','blogs','-623820.jpg','2026-10-16 11:45:50','2026-11-27 19:50:09'),
('med_0mvakqgzk3560ce7aa3','uploads/blogs/2026/10/med_0mvakqgzk3560ce7aa3.jpg',NULL,'image/jpeg',186305,1080,1080,'\'Photography Paradise: Capture Stunning Shots at VashuInternationalhotel','blogs','-986913.jpg','2026-10-16 11:45:51','2026-11-27 19:50:09'),
('med_0mvakqhiba0fc39f3d8','uploads/blogs/2026/10/med_0mvakqhiba0fc39f3d8.jpg',NULL,'image/jpeg',195800,1080,1080,'Top 5 Reasons to Stay at VashuInternationalhotel\'','blogs','-586510.jpg','2026-10-16 11:45:52','2026-11-27 19:50:09'),
('med_0mvakqi2e3353b3ca38','uploads/blogs/2026/10/med_0mvakqi2e3353b3ca38.jpg',NULL,'image/jpeg',211098,1080,1080,'VashuInternationalhotel Celebrates International Yoga Day with Exclusive Discount','blogs','-520970.jpg','2026-10-16 11:45:53','2026-11-27 19:50:09'),
('med_0mvakqinkbae96846b4','uploads/blogs/2026/10/med_0mvakqinkbae96846b4.jpg',NULL,'image/jpeg',278564,1080,1080,'History and Heritage: Exploring Jamshedpur’s Rich Past\'','blogs','-328763.jpg','2026-10-16 11:45:53','2026-11-27 19:50:09'),
('med_0mvakqj8nf1fc0ae1f6','uploads/blogs/2026/10/med_0mvakqj8nf1fc0ae1f6.jpg',NULL,'image/jpeg',346573,1080,1080,'A Gourmet s Guide: Discover the Signature Dishes at VashuInternationalhotelResort','blogs','-850875.jpg','2026-10-16 11:45:54','2026-11-27 19:50:09'),
('med_0mvakqjuq8cc7786d8a','uploads/blogs/2026/10/med_0mvakqjuq8cc7786d8a.jpg',NULL,'image/jpeg',403299,1080,1080,'How to Make the Most of Your Stay at VashuInternationalhotel:Insider Tips','blogs','-697685.jpg','2026-10-16 11:45:55','2026-11-27 19:50:09'),
('med_0mvakqkm4f739fffae3','uploads/blogs/2026/10/med_0mvakqkm4f739fffae3.jpg',NULL,'image/jpeg',468608,1080,1080,'Seasonal Events and Festivals at VashuInternationalhotel:Celebrating Every Moment\',','blogs','-938880.jpg','2026-10-16 11:45:56','2026-11-27 19:50:09'),
('med_0mvakql4x69f721e4d6','uploads/blogs/2026/10/med_0mvakql4x69f721e4d6.jpg',NULL,'image/jpeg',265814,1080,1080,'A Day in the Life: Experience a Perfect Day at VashuInternationalhotel','blogs','-240667.jpg','2026-10-16 11:45:57','2026-11-27 19:50:09'),
('med_0mvakqlxlef448a0a35','uploads/blogs/2026/10/med_0mvakqlxlef448a0a35.jpg',NULL,'image/jpeg',219686,1080,1080,'Corporate Retreats and Meetings at VashuInternationalhotel','blogs','-704893.jpg','2026-10-16 11:45:58','2026-11-27 19:50:09'),
('med_0mvakqmjlbc1a0bc2bd','uploads/blogs/2026/10/med_0mvakqmjlbc1a0bc2bd.jpg',NULL,'image/jpeg',250308,1080,1080,'Unveiling the Magic of VashuInternationalhotel: A Rooftop Dining Experience with Scenic Views - A beautiful review by Kiran Mukhi','blogs','-823919.jpg','2026-10-16 11:45:58','2026-11-27 19:50:09'),
('med_0mvakqn3o42a9c2ebd3','uploads/blogs/2026/10/med_0mvakqn3o42a9c2ebd3.jpg',NULL,'image/jpeg',218646,1080,1080,'A Food Lover’s Paradise: Dining Options at VashuInternationalhotel','blogs','-698164.jpg','2026-10-16 11:45:59','2026-11-27 19:50:09'),
('med_0mvakqnsbbb992a8969','uploads/blogs/2026/10/med_0mvakqnsbbb992a8969.jpg',NULL,'image/jpeg',245284,1080,1080,'Romantic Getaways: Why VashuInternationalhotel is Perfect for Couples','blogs','-661100.jpg','2026-10-16 11:46:00','2026-11-27 19:50:09'),
('med_0mvakqohi6f07ceb4ae','uploads/blogs/2026/10/med_0mvakqohi6f07ceb4ae.jpg',NULL,'image/jpeg',157309,1080,1080,'Guest Testimonials: Real Stories from VashuInternationalhotel Visitors\'','blogs','-931376.jpg','2026-10-16 11:46:01','2026-11-27 19:50:09'),
('med_0mvakqp075cfebd0c39','uploads/blogs/2026/10/med_0mvakqp075cfebd0c39.jpg',NULL,'image/jpeg',198141,1080,1080,'Art and Ambiance: The Aesthetic Appeal of VashuInternationalhotel','blogs','-165859.jpg','2026-10-16 11:46:02','2026-11-27 19:50:09'),
('med_0mvakqpgc602d9f601d','uploads/blogs/2026/10/med_0mvakqpgc602d9f601d.jpg',NULL,'image/jpeg',77837,600,400,'VashuInternationalhotel A Haven of Luxury in the Heart of Jamshedpu\'','blogs','-840504.jpg','2026-10-16 11:46:02','2026-11-27 19:50:09'),
('med_0mvakqpx0fb5378ee86','uploads/blogs/2026/10/med_0mvakqpx0fb5378ee86.jpg',NULL,'image/jpeg',99422,600,400,'Indulge in Tranquility The Spa Experience at VashuInternationalhotel,Jamshedpur','blogs','-777853.jpg','2026-10-16 11:46:03','2026-11-27 19:50:09'),
('med_0mvakqqc36023bb9957','uploads/blogs/2026/10/med_0mvakqqc36023bb9957.jpg',NULL,'image/jpeg',76586,600,400,'Celebrate Mom: Special Discounts for Mothers Day at VashuInternationalhotel','blogs','-485371.jpg','2026-10-16 11:46:03','2026-11-27 19:50:09'),
('med_0mvakqqql5db7ff2388','uploads/blogs/2026/10/med_0mvakqqql5db7ff2388.jpg',NULL,'image/jpeg',70426,600,400,'Step Inside Paradise: Embark on a Virtual Journey Through the Enchanting World of VashuInternationalhotel','blogs','-436300.jpg','2026-10-16 11:46:04','2026-11-27 19:50:09'),
('med_0mvakqr4k500826455e','uploads/blogs/2026/10/med_0mvakqr4k500826455e.jpg',NULL,'image/jpeg',88607,600,400,'Unleash Your Summer Bliss Dive into Our Exciting Summer Packages at VashuInternationalhotel','blogs','-734224.jpg','2026-10-16 11:46:04','2026-11-27 19:50:09'),
('med_0mvakqrjf48a03fa1c2','uploads/blogs/2026/10/med_0mvakqrjf48a03fa1c2.jpg',NULL,'image/jpeg',50707,600,338,'Journey to Serenity Exploring the Spiritual Sanctuaries of Jamshedpur','blogs','-787571.jpg','2026-10-16 11:46:05','2026-11-27 19:50:09'),
('med_0mvakqryw6f72e33bb3','uploads/blogs/2026/10/med_0mvakqryw6f72e33bb3.jpg',NULL,'image/jpeg',64165,600,450,'Adventure Awaits: Off-the-Beaten-Path Excursions Near VashuInternationalhotelt','blogs','-117620.jpg','2026-10-16 11:46:05','2026-11-27 19:50:09'),
('med_0mvakqsb0a16a33223c','uploads/blogs/2026/10/med_0mvakqsb0a16a33223c.jpg',NULL,'image/jpeg',28850,600,399,'Beyond the Walls: VashuInternationalhotel\'s Commitment to Community Engagement','blogs','-796303.jpg','2026-10-16 11:46:06','2026-11-27 19:50:09'),
('med_0mvakqsp6043e9c381a','uploads/blogs/2026/10/med_0mvakqsp6043e9c381a.jpg',NULL,'image/jpeg',66954,600,427,'Sunset Soirees: Unforgettable Evenings at VashuInternationalhotel','blogs','-375991.jpg','2026-10-16 11:46:06','2026-11-27 19:50:09'),
('med_0mvakqt4u7f35a79785','uploads/blogs/2026/10/med_0mvakqt4u7f35a79785.jpg',NULL,'image/jpeg',77582,600,400,'Colors of Joy: Recapturing the Magic of Holi at VashuInternationalhotel\",','blogs','-588352.jpg','2026-10-16 11:46:07','2026-11-27 19:50:09'),
('med_0mvakqtl4901ec16131','uploads/blogs/2026/10/med_0mvakqtl4901ec16131.jpg',NULL,'image/jpeg',62402,600,400,'Starlit Soirees: Unveiling VashuInternationalhotel\'s Nightlife Scene\",','blogs','-886487.jpg','2026-10-16 11:46:08','2026-11-27 19:50:09'),
('med_0mvakqtzs930d8542df','uploads/blogs/2026/10/med_0mvakqtzs930d8542df.jpg',NULL,'image/jpeg',44428,600,400,'Cinematic Escapes: Recreating Iconic Movie Moments at VashuInternationalhotel','blogs','-548496.jpg','2026-10-16 11:46:08','2026-11-27 19:50:09'),
('med_0mvakqubrc7d0245705','uploads/blogs/2026/10/med_0mvakqubrc7d0245705.jpg',NULL,'image/jpeg',25630,600,400,'Unlock the Secrets: Learn from Local Experts at Our Hotel','blogs','-227598.jpg','2026-10-16 11:46:08','2026-11-27 19:50:09'),
('med_0mvakqusc4ae49cc072','uploads/blogs/2026/10/med_0mvakqusc4ae49cc072.jpg',NULL,'image/jpeg',63436,600,400,'Countdown to Color: The Suburn Party Beckons at VashuInternationalhotel','blogs','-848239.jpg','2026-10-16 11:46:09','2026-11-27 19:50:09'),
('med_0mvakqv7oc7bf51e15f','uploads/blogs/2026/10/med_0mvakqv7oc7bf51e15f.jpg',NULL,'image/jpeg',64547,600,407,'The Art of Luxury: A Visual Journey Through VashuInternationalhotel','blogs','-285003.jpg','2026-10-16 11:46:10','2026-11-27 19:50:09'),
('med_0mvakqvodcc70481e93','uploads/blogs/2026/10/med_0mvakqvodcc70481e93.jpg',NULL,'image/jpeg',84620,600,407,'Adventure Awaits: Exploring the Outdoors at VashuInternationalhotel','blogs','-101800.jpg','2026-10-16 11:46:10','2026-11-27 19:50:09'),
('med_0mvakqw2c84ee0c192a','uploads/blogs/2026/10/med_0mvakqw2c84ee0c192a.jpg',NULL,'image/jpeg',65813,600,407,'A Haven for Families: Fun and Adventure Await at VashuInternationalhotel','blogs','-783604.jpg','2026-10-16 11:46:11','2026-11-27 19:50:09'),
('med_0mvakqwmm4f87e08ffd','uploads/blogs/2026/10/med_0mvakqwmm4f87e08ffd.jpg',NULL,'image/jpeg',208965,1280,719,'VashuInternationalhotel: A Gem in Jamshedpur\'s Crown- Among the Top 10 Hotels','blogs','-800334.jpg','2026-10-16 11:46:11','2026-11-27 19:50:09'),
('med_0mvakqx6447a9e7b6f6','uploads/blogs/2026/10/med_0mvakqx6447a9e7b6f6.jpg',NULL,'image/jpeg',261674,1280,853,'Indulge in Bliss: A Guide to Spa Treatments at VashuInternationalhotel','blogs','-264290.jpg','2026-10-16 11:46:12','2026-11-27 19:50:08'),
('med_0mvakqxq565dc406092','uploads/blogs/2026/10/med_0mvakqxq565dc406092.jpg',NULL,'image/jpeg',194154,1280,848,'Unwind and Rejuvenate: A Relaxing Retreat at VashuInternationalhotel','blogs','-929252.jpg','2026-10-16 11:46:13','2026-11-27 19:50:08'),
('med_0mvakqy8ued9073b8b5','uploads/blogs/2026/10/med_0mvakqy8ued9073b8b5.jpg',NULL,'image/jpeg',278670,1280,855,'A Night to Remember: Cocktails and Entertainment at VashuInternationalhotel','blogs','-264108.jpg','2026-10-16 11:46:14','2026-11-27 19:50:08'),
('med_0mvakqys84dbba3e352','uploads/blogs/2026/10/med_0mvakqys84dbba3e352.jpg',NULL,'image/jpeg',272784,960,1280,'Say \'I Do\' in Style: Your Dream Wedding at VashuInternationalhotel Resor','blogs','-368424.jpeg','2026-10-16 11:46:14','2026-11-27 19:50:08'),
('med_0mvakqz7l9cfe1967c7','uploads/blogs/2026/10/med_0mvakqz7l9cfe1967c7.jpg',NULL,'image/jpeg',165815,1280,719,'Culinary Delights Await, Tantalize your taste buds','blogs','-163497.jpg','2026-10-16 11:46:15','2026-11-27 19:50:08'),
('med_0mvakqzpc9131da35f0','uploads/blogs/2026/10/med_0mvakqzpc9131da35f0.jpg',NULL,'image/jpeg',211354,1280,719,'A Glimpse into the Extravagant Amenities','blogs','-477240.jpg','2026-10-16 11:46:15','2026-11-27 19:50:08'),
('med_0mvakr0b3f5b0b7164e','uploads/blogs/2026/10/med_0mvakr0b3f5b0b7164e.jpg',NULL,'image/jpeg',305007,1180,800,'Explore Jamshedpur Gems\'','blogs','-704473.jpg','2026-10-16 11:46:16','2026-11-27 19:50:08'),
('med_0mvakr0pwed8f4becfd','uploads/blogs/2026/10/med_0mvakr0pwed8f4becfd.jpg',NULL,'image/jpeg',56759,750,430,'Why VashuInternationalhotel is Jamshedpur’s Preferred Destination for Celebrations','blogs','-281430.jpg','2026-10-16 11:46:17','2026-11-27 19:50:08'),
('med_0mvakr15c9b0db3f9e9','uploads/blogs/2026/10/med_0mvakr15c9b0db3f9e9.jpg',NULL,'image/jpeg',69447,750,430,'VashuInternationalhotel Diaries: Luxury & Leisure by NH-33','blogs','-563784.jpg','2026-10-16 11:46:17','2026-11-27 19:50:08'),
('med_0mvakr1lq6794d1bbc8','uploads/blogs/2026/10/med_0mvakr1lq6794d1bbc8.jpg',NULL,'image/jpeg',68165,750,430,'Host Your Events with Elegance at VashuInternationalhotel, Jamshedpur','blogs','-168198.jpg','2026-10-16 11:46:18','2026-11-27 19:50:08'),
('med_0mvakr2qr9fd1ca1b10','uploads/blogs/2026/10/med_0mvakr2qr9fd1ca1b10.jpg',NULL,'image/jpeg',71614,750,430,'Enjoy Delicious Dishes at VashuInternationalhotel Restaurant – A Perfect Stop for NH Travelers','blogs','-223570.jpg','2026-10-16 11:46:19','2026-11-27 19:50:08'),
('med_0mvakr38gd0da6c86e9','uploads/blogs/2026/10/med_0mvakr38gd0da6c86e9.jpg',NULL,'image/jpeg',60786,750,430,'Experience Luxury Rooms with Balcony Hill View at VashuInternationalhotel, Jamshedpur','blogs','-804468.jpg','2026-10-16 11:46:20','2026-11-27 19:50:08'),
('med_0mvakr3pk30a7f5318a','uploads/blogs/2026/10/med_0mvakr3pk30a7f5318a.jpg',NULL,'image/jpeg',53211,750,430,'Host Your Perfect Corporate Meeting at VashuInternationalhotel, Jamshedpur','blogs','-648293.jpg','2026-10-16 11:46:21','2026-11-27 19:50:08'),
('med_0mvakr45i146b6beaf5','uploads/blogs/2026/10/med_0mvakr45i146b6beaf5.jpg',NULL,'image/jpeg',68047,750,430,'Enjoy the Ganesh Puja Weekend at VashuInternationalhotel, Jamshedpur','blogs','-873300.jpg','2026-10-16 11:46:21','2026-11-27 19:50:08'),
('med_0mvakr4ny7a82591911','uploads/blogs/2026/10/med_0mvakr4ny7a82591911.jpg',NULL,'image/jpeg',80542,750,430,'Stay, Explore, Rejuvenate: Your Guide to VashuInternationalhotel & Top Places in Jamshedpur','blogs','-460093.jpg','2026-10-16 11:46:22','2026-11-27 19:50:08'),
('med_0mvakr53v8655512655','uploads/blogs/2026/10/med_0mvakr53v8655512655.jpg',NULL,'image/jpeg',72363,750,430,'Dine with a View: Enjoy Delicious Food Overlooking Hills at VashuInternationalhotel, Jamshedpur','blogs','-168976.jpg','2026-10-16 11:46:22','2026-11-27 19:50:08'),
('med_0mvakr5ls8a0517d2d8','uploads/blogs/2026/10/med_0mvakr5ls8a0517d2d8.jpg',NULL,'image/jpeg',51585,750,430,'Monsoon Bliss Awaits: Rejuvenate at the Spa in VashuInternationalhotel, Jamshedpur','blogs','-500471.jpg','2026-10-16 11:46:23','2026-11-27 19:50:08'),
('med_0mvakr6146600738805','uploads/blogs/2026/10/med_0mvakr6146600738805.jpg',NULL,'image/jpeg',60569,750,430,'Experience Unmatched Luxury at VashuInternationalhotel, Jamshedpur','blogs','-301951.jpg','2026-10-16 11:46:24','2026-11-27 19:50:08'),
('med_0mvakr6ho336992e414','uploads/blogs/2026/10/med_0mvakr6ho336992e414.jpg',NULL,'image/jpeg',83330,750,430,'Sip, Savor & Unwind at VashuInternationalhotel, Jamshedpur — Where Every Drink Tells a Story','blogs','-116111.jpg','2026-10-16 11:46:24','2026-11-27 19:50:08'),
('med_0mvakr6xh90e99d12a1','uploads/blogs/2026/10/med_0mvakr6xh90e99d12a1.jpg',NULL,'image/jpeg',78971,750,430,'Savor Every Bite at VashuInternationalhotel, Jamshedpur — A Culinary Experience You’ll Relish!','blogs','-671849.jpg','2026-10-16 11:46:25','2026-11-27 19:50:08'),
('med_0mvakr7cid86cf5f646','uploads/blogs/2026/10/med_0mvakr7cid86cf5f646.jpg',NULL,'image/jpeg',53547,750,430,'Dive into Monsoon Magic at VashuInternationalhotel, Jamshedpur','blogs','-138225.jpg','2026-10-16 11:46:25','2026-11-27 19:50:08'),
('med_0mvakr7rf5a7bc61220','uploads/blogs/2026/10/med_0mvakr7rf5a7bc61220.jpg',NULL,'image/jpeg',68566,750,430,'Enjoy the Monsoon Season with a Cozy Bar Experience at VashuInternationalhotel, Jamshedpur','blogs','-485738.jpg','2026-10-16 11:46:26','2026-11-27 19:50:08'),
('med_0mvakr88540341ba2eb','uploads/blogs/2026/10/med_0mvakr88540341ba2eb.jpg',NULL,'image/jpeg',69518,750,430,'Embrace Monsoon Magic: Feel Luxury & Hill Views at VashuInternationalhotel, Jamshedpur','blogs','-213437.jpg','2026-10-16 11:46:27','2026-11-27 19:50:08'),
('med_0mvakr8m60b2b0c7a8c','uploads/blogs/2026/10/med_0mvakr8m60b2b0c7a8c.jpg',NULL,'image/jpeg',72476,750,430,'Savor the Perfect Pairing: Bar & Food Delights at VashuInternationalhotel, Jamshedpur','blogs','-902322.jpg','2026-10-16 11:46:27','2026-11-27 19:50:08'),
('med_0mvakr911e9b47c8c9d','uploads/blogs/2026/10/med_0mvakr911e9b47c8c9d.jpg',NULL,'image/jpeg',72465,750,430,'Corporate Retreats at VashuInternationalhotel: Combining Business with Leisure','blogs','-950117.jpg','2026-10-16 11:46:28','2026-11-27 19:50:08'),
('med_0mvakr9hh06addb7b42','uploads/blogs/2026/10/med_0mvakr9hh06addb7b42.jpg',NULL,'image/jpeg',73396,750,430,'Discover the Best of Jamshedpur: A City Guide from VashuInternationalhotel','blogs','-844003.jpg','2026-10-16 11:46:28','2026-11-27 19:50:08'),
('med_0mvakr9vv370aaa3b16','uploads/blogs/2026/10/med_0mvakr9vv370aaa3b16.jpg',NULL,'image/jpeg',62171,750,430,'Celebrate in Style: Banquet Hall & Private Theater at VashuInternationalhotel, Jamshedpur','blogs','-916855.jpg','2026-10-16 11:46:29','2026-11-27 19:50:08'),
('med_0mvakrac1fce931a8d7','uploads/blogs/2026/10/med_0mvakrac1fce931a8d7.jpg',NULL,'image/jpeg',68676,750,430,'Dive into Luxury: Swimming Pool & Spa at VashuInternationalhotel,Jamshedpur','blogs','-748113.jpg','2026-10-16 11:46:29','2026-11-27 19:50:08'),
('med_0mvakrap9b1aed7c633','uploads/blogs/2026/10/med_0mvakrap9b1aed7c633.jpg',NULL,'image/jpeg',69868,750,430,'Sip & Savor: The Bar & Lounge Experience at VashuInternationalhotel, Jamshedpur','blogs','-271141.jpg','2026-10-16 11:46:30','2026-11-27 19:50:08'),
('med_0mvakrb3ue9af5c6552','uploads/blogs/2026/10/med_0mvakrb3ue9af5c6552.jpg',NULL,'image/jpeg',44851,750,430,'Monsoon Magic: Enjoy the Rainy Season at VashuInternationalhotel, Jamshedpur','blogs','-267223.jpg','2026-10-16 11:46:30','2026-11-27 19:50:08'),
('med_0mvakrbkr7657fa4eed','uploads/blogs/2026/10/med_0mvakrbkr7657fa4eed.jpg',NULL,'image/jpeg',49577,750,430,'Sunrise at VashuInternationalhotel: A Serene Start to Your Day','blogs','-693040.jpg','2026-10-16 11:46:31','2026-11-27 19:50:08'),
('med_0mvakrc0sc78c64b464','uploads/blogs/2026/10/med_0mvakrc0sc78c64b464.jpg',NULL,'image/jpeg',79586,750,430,'Experience Athletic Excellence: Discovering JRD Tata Sports Complex Near VashuInternationalhotel\'','blogs','-759153.jpg','2026-10-16 11:46:31','2026-11-27 19:50:08'),
('med_0mvakrchv11fa181533','uploads/blogs/2026/10/med_0mvakrchv11fa181533.jpg',NULL,'image/jpeg',42233,750,430,'\'Discover VashuInternationalhotel:Jamshedpur’s Premier Destination for Luxury and Leisure','blogs','-715183.jpg','2026-10-16 11:46:32','2026-11-27 19:50:08'),
('med_0mvakrcya98197cb35f','uploads/blogs/2026/10/med_0mvakrcya98197cb35f.jpg',NULL,'image/jpeg',65704,750,430,'Savor the Flavors: Exploring Jamshedpur Iconic Samosas Near VashuInternationalhotel\',','blogs','-233487.jpg','2026-10-16 11:46:33','2026-11-27 19:50:08'),
('med_0mvakrdeuf38f0e32f0','uploads/blogs/2026/10/med_0mvakrdeuf38f0e32f0.jpg',NULL,'image/jpeg',55399,750,430,'Savor the Flavors of Jamshedpur: Discovering Dhuska Near VashuInternationalhotel\'','blogs','-305136.jpg','2026-10-16 11:46:33','2026-11-27 19:50:08'),
('med_0mvakrdw7d15176cb51','uploads/blogs/2026/10/med_0mvakrdw7d15176cb51.jpg',NULL,'image/jpeg',89965,750,430,'Chandil Dam: A Serene Escape Near Jamshedpur','blogs','-250583.jpg','2026-10-16 11:46:34','2026-11-27 19:50:08'),
('med_0mvakreb707621a476a','uploads/blogs/2026/10/med_0mvakreb707621a476a.jpg',NULL,'image/jpeg',79161,750,430,'From Sunrise to Sunset: A Day in the Life at VashuInternationalhotel, Jamshedpur','blogs','-452502.jpg','2026-10-16 11:46:34','2026-11-27 19:50:08'),
('med_0mvakrep0b05f23755e','uploads/blogs/2026/10/med_0mvakrep0b05f23755e.jpg',NULL,'image/jpeg',58455,750,430,'Sunset Serenity at VashuInternationalhotel, Jamshedpur: A Tranquil Retreat on NH-3','blogs','-133278.jpg','2026-10-16 11:46:35','2026-11-27 19:50:07'),
('med_0mvakrf23b72be9e3b2','uploads/blogs/2026/10/med_0mvakrf23b72be9e3b2.jpg',NULL,'image/jpeg',68137,750,430,'Tranquil Escapes: Dobo Dam & Satnala Dam – Nature\'s Serenity Near VashuInternationalhotel','blogs','-716762.jpg','2026-10-16 11:46:35','2026-11-27 19:50:07'),
('med_0mvakrfek729a9c1597','uploads/blogs/2026/10/med_0mvakrfek729a9c1597.jpg',NULL,'image/jpeg',52493,750,430,'A Perfect Summer Day at VashuInternationalhotel, Jamshedpur','blogs','-327376.jpg','2026-10-16 11:46:36','2026-11-27 19:50:07'),
('med_0mvakrfrf474a561e46','uploads/blogs/2026/10/med_0mvakrfrf474a561e46.jpg',NULL,'image/jpeg',83296,750,430,'Explore the Wild: Dalma Wildlife Sanctuary Check Point – A Nature Lover’s Paradise Near VashuInternationalhotel','blogs','-105214.jpg','2026-10-16 11:46:36','2026-11-27 19:50:07'),
('med_0mvakrg3ga2641e2ec8','uploads/blogs/2026/10/med_0mvakrg3ga2641e2ec8.jpg',NULL,'image/jpeg',74681,750,430,'Explore Dalma Hill Top: A Serene Escape Near Jamshedpur','blogs','-925852.jpg','2026-10-16 11:46:37','2026-11-27 19:50:07'),
('med_0mvakrgll231f7b504f','uploads/blogs/2026/10/med_0mvakrgll231f7b504f.jpg',NULL,'image/jpeg',90943,750,430,'Discover BanTa Buru Waterfall: A Hidden Gem Near Jamshedpur','blogs','-501946.jpg','2026-10-16 11:46:37','2026-11-27 19:50:07'),
('med_0mvakrh1n6adb7b6950','uploads/blogs/2026/10/med_0mvakrh1n6adb7b6950.jpg',NULL,'image/jpeg',55144,750,430,'Dalma Mountain Trek Route: A Nature Lover’s Paradise Near VashuInternationalhotel','blogs','-289820.jpg','2026-10-16 11:46:38','2026-11-27 19:50:07'),
('med_0mvakrhgb52a4a7470c','uploads/blogs/2026/10/med_0mvakrhgb52a4a7470c.jpg',NULL,'image/jpeg',66523,750,430,'Experience Elegance at VashuInternationalhotel – Your Home Away From Home\'','blogs','-558051.jpg','2026-10-16 11:46:38','2026-11-27 19:50:07'),
('med_0mvakri516fa0dc7fc3','uploads/blogs/2026/10/med_0mvakri516fa0dc7fc3.jpg',NULL,'image/jpeg',382885,2240,1260,'Betla National Park: A Wilderness Wonderland in Jharkhand\'','blogs','-539277.jpg','2026-10-16 11:46:39','2026-11-27 19:50:07'),
('med_0mvakrioq86baa922cc','uploads/blogs/2026/10/med_0mvakrioq86baa922cc.jpg',NULL,'image/jpeg',413059,2240,1260,'\'Massanjore Dam: A Serene Getaway Amidst Nature\'','blogs','-604113.jpg','2026-10-16 11:46:40','2026-11-27 19:50:07'),
('med_0mvakrjdu2aa2db79a8','uploads/blogs/2026/10/med_0mvakrjdu2aa2db79a8.jpg',NULL,'image/jpeg',412615,2240,1260,'\'Amadubi Rural Tourism Centre: A Cultural Gem Near Jamshedpur\',','blogs','-533455.jpg','2026-10-16 11:46:41','2026-11-27 19:50:07'),
('med_0mvakrjwv4e568dff10','uploads/blogs/2026/10/med_0mvakrjwv4e568dff10.jpg',NULL,'image/jpeg',436637,2240,1260,'Thousands of Devotees Offer Prayers at Pahari Temple on Second Somvari\',','blogs','-370675.jpg','2026-10-16 11:46:42','2026-11-27 19:50:07'),
('med_0mvakrkjrb8a42c5845','uploads/blogs/2026/10/med_0mvakrkjrb8a42c5845.jpg',NULL,'image/jpeg',431412,1792,1024,'Steel City of India: Jamshedpur and the VashuInternationalhotel Hotels Experience\',','blogs','-862481.jpg','2026-10-16 11:46:42','2026-11-27 19:50:07'),
('med_0mvakrl0e583fed50d7','uploads/blogs/2026/10/med_0mvakrl0e583fed50d7.jpg',NULL,'image/jpeg',146780,1280,851,'Famous Street Food in Jamshedpur: A Taste of Tradition and Flavor','blogs','-172893.jpeg','2026-10-16 11:46:43','2026-11-27 19:50:07'),
('med_0mvakrlm91c80973392','uploads/blogs/2026/10/med_0mvakrlm91c80973392.jpg',NULL,'image/jpeg',403531,766,539,'Explore the Serene Beauty of Jubilee Lake – Stay at VashuInternationalhotel, Jamshedpur\'','blogs','-443573.jpg','2026-10-16 11:46:44','2026-11-27 19:50:07'),
('med_0mvakrm3aa9e0e4d278','uploads/blogs/2026/10/med_0mvakrm3aa9e0e4d278.jpg',NULL,'image/jpeg',127266,766,539,'Savor the Authentic Taste of Litti Chokha in Jamshedpur – Stay at VashuInternationalhotel and Enjoy This Local Delicacy\',','blogs','-311640.jpg','2026-10-16 11:46:44','2026-11-27 19:50:07'),
('med_0mvakrmlj8ebc0613b9','uploads/blogs/2026/10/med_0mvakrmlj8ebc0613b9.jpg',NULL,'image/jpeg',195915,1080,1080,'Keenan Stadium – The Pride of Jamshedpur','blogs','-653901.jpg','2026-10-16 11:46:45','2026-11-27 19:50:07'),
('med_0mvakrn3vd1a31ef10e','uploads/blogs/2026/10/med_0mvakrn3vd1a31ef10e.jpg',NULL,'image/jpeg',155334,1080,1080,'Explore the Serenity of Garga Dam & Enjoy a Luxurious Stay at VashuInternationalhotel\',','blogs','-102309.jpg','2026-10-16 11:46:46','2026-11-27 19:50:07'),
('med_0mvakrnn78eff004660','uploads/blogs/2026/10/med_0mvakrnn78eff004660.jpg',NULL,'image/jpeg',348001,1080,1080,'Explore Jubilee Park & Enjoy a Luxurious Stay at VashuInternationalhotel, Jamshedpur\',','blogs','-925978.jpg','2026-10-16 11:46:46','2026-11-27 19:50:07'),
('med_0mvakro5xe5f2b5e01e','uploads/blogs/2026/10/med_0mvakro5xe5f2b5e01e.jpg',NULL,'image/jpeg',86659,1080,1080,'\'Experience Luxury & Comfort at VashuInternationalhotel, Jamshedpur\',','blogs','-993826.jpg','2026-10-16 11:46:47','2026-11-27 19:50:07'),
('med_0mvakroosc384c94b67','uploads/blogs/2026/10/med_0mvakroosc384c94b67.jpg',NULL,'image/jpeg',180511,1080,1080,'\'Host Your Dream Wedding & Grand Celebrations with Us!','blogs','-820567.jpg','2026-10-16 11:46:48','2026-11-27 19:50:07'),
('med_0mvakrp6see1be88883','uploads/blogs/2026/10/med_0mvakrp6see1be88883.jpg',NULL,'image/jpeg',128296,1080,1080,'Explore the Birsa Munda Statue with a Comfortable Stay at VashuInternationalhotel','blogs','-105900.jpg','2026-10-16 11:46:48','2026-11-27 19:50:07'),
('med_0mvakrpu0cd29d4004a','uploads/blogs/2026/10/med_0mvakrpu0cd29d4004a.jpg',NULL,'image/jpeg',216893,1080,1080,'\'The Gateway to Amadubi-Panijiya Rural Tourism Centre\'','blogs','-921036.jpg','2026-10-16 11:46:49','2026-11-27 19:50:07'),
('med_0mvakrqco4c884a884d','uploads/blogs/2026/10/med_0mvakrqco4c884a884d.jpg',NULL,'image/jpeg',111391,1080,1080,'Relax and Rejuvenate at VashuInternationalhotel, Jamshedpur\'','blogs','-103625.jpg','2026-10-16 11:46:50','2026-11-27 19:50:07'),
('med_0mvakrra987daaaf88a','uploads/blogs/2026/10/med_0mvakrra987daaaf88a.jpg',NULL,'image/jpeg',135729,1080,1080,'\'VashuInternationalhotel: Your Perfect Getaway for Luxury & Tranquility','blogs','-320133.jpg','2026-10-16 11:46:51','2026-11-27 19:50:07'),
('med_0mvakrrqy7975cd6cb5','uploads/blogs/2026/10/med_0mvakrrqy7975cd6cb5.jpg',NULL,'image/jpeg',163291,1080,1080,'\'VashuInternationalhotel: A Tranquil Escape Amidst Nature’s Beauty','blogs','-788539.jpg','2026-10-16 11:46:52','2026-11-27 19:50:07'),
('med_0mvakrsas049566cf57','uploads/blogs/2026/10/med_0mvakrsas049566cf57.jpg',NULL,'image/jpeg',358003,1080,1080,'\'Enjoy Authentic Indian Dishes at The Wood: A Taste of Tradition in Jamshedpur','blogs','-460177.jpg','2026-10-16 11:46:53','2026-11-27 19:50:07'),
('med_0mvakrsum5417908ff3','uploads/blogs/2026/10/med_0mvakrsum5417908ff3.jpg',NULL,'image/jpeg',195138,1080,1080,'\'Savoring Delights at The Wood, Jamshedpur: A Culinary Paradise\'','blogs','-267488.jpg','2026-10-16 11:46:53','2026-11-27 19:50:07'),
('med_0mvakrtdw299b647608','uploads/blogs/2026/10/med_0mvakrtdw299b647608.jpg',NULL,'image/jpeg',121972,940,788,'Bhuiyadih Park: A Hidden Green Haven in Jamshedpur','blogs','-418131.jpg','2026-10-16 11:46:54','2026-11-27 19:50:07'),
('med_0mvakrtya07b305771b','uploads/blogs/2026/10/med_0mvakrtya07b305771b.jpg',NULL,'image/jpeg',170063,1280,851,'Discover Serenity at Sir Dorabji Tata Park: A Must-Visit Gem in Jamshedpur','blogs','-227410.jpg','2026-10-16 11:46:55','2026-11-27 19:50:07'),
('med_0mvakrugb4a1089e5dc','uploads/blogs/2026/10/med_0mvakrugb4a1089e5dc.jpg',NULL,'image/jpeg',101500,750,430,'Explore Dudra Dam, Jilinggora, Jamshedpur with a Relaxing Stay at VashuInternationalhotel','blogs','-755895.jpg','2026-10-16 11:46:55','2026-11-27 19:50:07'),
('med_0mvakruvuf7106c9e01','uploads/blogs/2026/10/med_0mvakruvuf7106c9e01.jpg',NULL,'image/jpeg',46268,750,430,'Explore the Natural Beauty of Laylam Pagda Forest Area, Jamshedpur with a Stay at VashuInternationalhotel','blogs','-511286.jpg','2026-10-16 11:46:56','2026-11-27 19:50:07'),
('med_0mvakrvbt3f824d7371','uploads/blogs/2026/10/med_0mvakrvbt3f824d7371.jpg',NULL,'image/jpeg',48288,750,430,'Discover Chardungri Picnic Spot, Jamshedpur with a Comfortable Stay at VashuInternationalhotel','blogs','-629142.jpg','2026-10-16 11:46:56','2026-11-27 19:50:07'),
('med_0mvakrvqqb33782d7c4','uploads/blogs/2026/10/med_0mvakrvqqb33782d7c4.jpg',NULL,'image/jpeg',40334,750,430,'Explore Dimna Picnic Spot, Jamshedpur While Staying at VashuInternationalhotel','blogs','-714728.jpg','2026-10-16 11:46:57','2026-11-27 19:50:07'),
('med_0mvakrw7u18b87be2bf','uploads/blogs/2026/10/med_0mvakrw7u18b87be2bf.jpg',NULL,'image/jpeg',53724,750,430,'Relax, Rejuvenate, and Unwind at the Spa with Bar at VashuInternationalhotel, Jamshedpur','blogs','-613869.jpg','2026-10-16 11:46:58','2026-11-27 19:50:07'),
('med_0mvakrwnv1f16b5d8c0','uploads/blogs/2026/10/med_0mvakrwnv1f16b5d8c0.jpg',NULL,'image/jpeg',53064,750,430,'Refresh, Relax, and Rejuvenate at the Swimming Pool of VashuInternationalhotel, Jamshedpur','blogs','-427509.jpg','2026-10-16 11:46:58','2026-11-27 19:50:07'),
('med_0mvakrx4g6151b4afb3','uploads/blogs/2026/10/med_0mvakrx4g6151b4afb3.jpg',NULL,'image/jpeg',77289,750,430,'Welcome the New Year with Celebration and Comfort at VashuInternationalhotel, Jamshedpur','blogs','-222007.jpg','2026-10-16 11:46:59','2026-11-27 19:50:07'),
('med_0mvakrxkz7607fde29f','uploads/blogs/2026/10/med_0mvakrxkz7607fde29f.jpg',NULL,'image/jpeg',78710,750,430,'Celebrate a Magical Christmas Day at VashuInternationalhotel, Jamshedpur','blogs','-166909.jpg','2026-10-16 11:46:59','2026-11-27 19:50:07'),
('med_0mvakrxzwe0f154b1a7','uploads/blogs/2026/10/med_0mvakrxzwe0f154b1a7.jpg',NULL,'image/jpeg',41778,750,430,'Where Business Meets Comfort: Corporate Meetings at VashuInternationalhotel','blogs','-323734.jpg','2026-10-16 11:47:00','2026-11-27 19:50:07'),
('med_0mvakryg17cab0f8096','uploads/blogs/2026/10/med_0mvakryg17cab0f8096.jpg',NULL,'image/jpeg',58487,750,430,'Celebrate Every Occasion in Style: Event Gatherings at VashuInternationalhotel','blogs','-522596.jpg','2026-10-16 11:47:00','2026-11-27 19:50:07'),
('med_0mvakrz0o19b2d7ead5','uploads/blogs/2026/10/med_0mvakrz0o19b2d7ead5.jpg',NULL,'image/jpeg',84800,750,430,'Where Taste Meets Tranquility: Food and Ambience at VashuInternationalhotel','blogs','-892478.jpg','2026-10-16 11:47:01','2026-11-27 19:50:07'),
('med_0mvakrzgv80038a8337','uploads/blogs/2026/10/med_0mvakrzgv80038a8337.jpg',NULL,'image/jpeg',40426,750,430,'Unwind in Style: The Premium Bar Experience at VashuInternationalhotel','blogs','-865731.jpg','2026-10-16 11:47:02','2026-11-27 19:50:07'),
('med_0mvakrzvwfc666210aa','uploads/blogs/2026/10/med_0mvakrzvwfc666210aa.jpg',NULL,'image/jpeg',48333,750,430,'Experience Ultimate Luxury in the Suite Rooms at VashuInternationalhotel, Jamshedpur','blogs','-611511.jpg','2026-10-16 11:47:02','2026-11-27 19:50:07'),
('med_0mvaks0coc677f6336d','uploads/blogs/2026/10/med_0mvaks0coc677f6336d.jpg',NULL,'image/jpeg',49079,750,430,'Discover Premium Luxury at VashuInternationalhotel, Jamshedpur','blogs','-633257.jpg','2026-10-16 11:47:03','2026-11-27 19:50:07'),
('med_0mvaks0rkea618a228e','uploads/blogs/2026/10/med_0mvaks0rkea618a228e.jpg',NULL,'image/jpeg',40237,750,430,'Experience Comfort & Elegance in the Deluxe Rooms at VashuInternationalhotel, Jamshedpur','blogs','-910024.jpg','2026-10-16 11:47:04','2026-11-27 19:50:07'),
('med_0mvaks1a3a9a2627269','uploads/blogs/2026/10/med_0mvaks1a3a9a2627269.jpg',NULL,'image/jpeg',45779,750,430,'Winter Escapes Begin at VashuInternationalhotel, Jamshedpur','blogs','-174967.jpg','2026-10-16 11:47:04','2026-11-27 19:50:07'),
('med_0mvaks1q67b2338ee9a','uploads/blogs/2026/10/med_0mvaks1q67b2338ee9a.jpg',NULL,'image/jpeg',59542,750,430,'VashuInternationalhotel Your Gateway to Comfort & Elegance in Jamshedpur.','blogs','-921782.jpg','2026-10-16 11:47:05','2026-11-27 19:50:07'),
('med_0mvaks26d33f8792464','uploads/blogs/2026/10/med_0mvaks26d33f8792464.jpg',NULL,'image/jpeg',53146,750,430,'VashuInternationalhotel Experience Comfort, Luxury, and Convenience in Jamshedpur.','blogs','-485244.jpg','2026-10-16 11:47:05','2026-11-27 19:50:07'),
('med_0mvaks2li6637733d95','uploads/blogs/2026/10/med_0mvaks2li6637733d95.jpg',NULL,'image/jpeg',72884,750,430,'VashuInternationalhotel Where Luxury Meets Tranquility in Jamshedpur','blogs','-436045.jpg','2026-10-16 11:47:06','2026-11-27 19:50:07'),
('med_0mvaks31xc19fc21baa','uploads/blogs/2026/10/med_0mvaks31xc19fc21baa.jpg',NULL,'image/jpeg',62569,750,430,'Sip the Freshness: Discover Signature Mocktails at VashuInternationalhotel.','blogs','-332183.jpg','2026-10-16 11:47:06','2026-11-27 19:50:07'),
('med_0mvaks3hg9c148ddcac','uploads/blogs/2026/10/med_0mvaks3hg9c148ddcac.jpg',NULL,'image/jpeg',48661,750,430,'The Magic of Hill Views at VashuInternationalhotel Jamshedpur.','blogs','-152241.jpg','2026-10-16 11:47:07','2026-11-27 19:50:07'),
('med_0mvaks3ux5f600df090','uploads/blogs/2026/10/med_0mvaks3ux5f600df090.jpg',NULL,'image/jpeg',42039,750,430,'Rejuvenate Your Senses at the Spa in VashuInternationalhotel.','blogs','-609260.jpg','2026-10-16 11:47:07','2026-11-27 19:50:07'),
('med_0mvaks4az9be3085b94','uploads/blogs/2026/10/med_0mvaks4az9be3085b94.jpg',NULL,'image/jpeg',57052,750,430,'Discover the Culinary Heart of VashuInternationalhotel.','blogs','-861716.jpg','2026-10-16 11:47:08','2026-11-27 19:50:07'),
('med_0mvaks4qy4e086760ba','uploads/blogs/2026/10/med_0mvaks4qy4e086760ba.jpg',NULL,'image/jpeg',57655,750,430,'Celebrate Diwali in Style at the VashuInternationalhotel','blogs','-531174.jpg','2026-10-16 11:47:09','2026-11-27 19:50:06'),
('med_0mvaks5ch6dfdef5260','uploads/blogs/2026/10/med_0mvaks5ch6dfdef5260.jpg',NULL,'image/jpeg',245403,750,430,'Discover World-Class Room Facilities at VashuInternationalhotel, Jamshedpur','blogs','-521154.jpg','2026-10-16 11:47:09','2026-11-27 19:50:07'),
('med_0mvaks5x98c00a6f8c3','uploads/blogs/2026/10/med_0mvaks5x98c00a6f8c3.jpg',NULL,'image/jpeg',221849,750,430,'Start Your Day Right with Morning Breakfast at VashuInternationalhotel, Jamshedpur','blogs','-872043.jpg','2026-10-16 11:47:10','2026-11-27 19:50:06'),
('med_0mvaks6h30d7e419180','uploads/blogs/2026/10/med_0mvaks6h30d7e419180.jpg',NULL,'image/jpeg',298459,750,430,'Experience the Amazing Ambience of VashuInternationalhotel Restaurant at VashuInternationalhotel, Jamshedpur','blogs','-581004.jpg','2026-10-16 11:47:11','2026-11-27 19:50:06'),
('med_0mvaks7202f2d9a9ece','uploads/blogs/2026/10/med_0mvaks7202f2d9a9ece.jpg',NULL,'image/jpeg',329365,750,430,'Unwind at the Bar in VashuInternationalhotel, Jamshedpur','blogs','-311397.jpg','2026-10-16 11:47:12','2026-11-27 19:50:06'),
('med_0mvaks7q5ffd6ab64ca','uploads/blogs/2026/10/med_0mvaks7q5ffd6ab64ca.jpg',NULL,'image/jpeg',295893,750,430,'Stay at VashuInternationalhotel and Explore JRD Tata Sports Complex, Jamshedpur','blogs','-890094.jpg','2026-10-16 11:47:13','2026-11-27 19:50:06'),
('med_0mvaks89j380be60c1d','uploads/blogs/2026/10/med_0mvaks89j380be60c1d.jpg',NULL,'image/jpeg',211602,750,430,'Explore the Beauty of Forest Tower, Jamshedpur with a Stay at VashuInternationalhotel','blogs','-468974.jpg','2026-10-16 11:47:13','2026-11-27 19:50:06'),
('med_0mvaks8s93318da2a6f','uploads/blogs/2026/10/med_0mvaks8s93318da2a6f.jpg',NULL,'image/jpeg',212853,750,430,'Experience Fun at Jubilee Amusement Park with a Stay at VashuInternationalhotel, Jamshedpur','blogs','-679891.jpg','2026-10-16 11:47:14','2026-11-27 19:50:06'),
('med_0mvaks99ie2c0d80035','uploads/blogs/2026/10/med_0mvaks99ie2c0d80035.jpg',NULL,'image/jpeg',96207,750,430,'Discover the Beauty of Sitarampur Dam with a Stay at VashuInternationalhotel, Jamshedpur','blogs','-821017.jpg','2026-10-16 11:47:15','2026-11-27 19:50:06'),
('med_0mvaks9rg93e1e71d7b','uploads/blogs/2026/10/med_0mvaks9rg93e1e71d7b.jpg',NULL,'image/jpeg',68937,640,480,'Exploring Jamshedpur: A City of Steel, Nature & Hospitality','blogs','-701393.jpg','2026-10-16 11:47:15','2026-11-27 19:50:06'),
('med_0mwz4kxw0ea37952e6d','uploads/rooms/2026/11/med_0mwz4kxw0ea37952e6d.jpg','uploads/rooms/2026/11/thumbs/med_0mwz4kxw0ea37952e6d.jpg','image/jpeg',322461,1920,1280,'','rooms','room1 (1).jpg','2026-11-27 20:47:39','2026-11-27 20:47:39');
/*!40000 ALTER TABLE `media_assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `slug` varchar(60) NOT NULL,
  `name` varchar(80) NOT NULL,
  `category` varchar(40) NOT NULL,
  PRIMARY KEY (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_permissions` (
  `role_slug` varchar(40) NOT NULL,
  `permission_slug` varchar(60) NOT NULL,
  PRIMARY KEY (`role_slug`,`permission_slug`),
  KEY `fk_rp_perm` (`permission_slug`),
  CONSTRAINT `fk_rp_perm` FOREIGN KEY (`permission_slug`) REFERENCES `permissions` (`slug`) ON DELETE CASCADE,
  CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_slug`) REFERENCES `roles` (`slug`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `slug` varchar(40) NOT NULL,
  `name` varchar(80) NOT NULL,
  `description` varchar(255) NOT NULL DEFAULT '',
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rooms` (
  `id` varchar(40) NOT NULL,
  `name` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `display_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `main_image` varchar(512) NOT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `source` varchar(40) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_rooms_visible_sort` (`is_visible`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES
('room_executive_king','Executive King Room','Opulent master suite with dedicated work desk, executive king bed, marble ensuite bathroom, tea-coffee maker, and personalized VIP concierge privileges.',3899.00,'assets/images/rooms/executive-suite.jpg',1,30,'local_seed','2026-11-27 14:27:02','2026-10-16 00:00:00'),
('room_luxury_family','Luxury Family Suite','Spacious interconnected family suite designed for ultimate comfort, featuring dual king beds, mini-bar, living area, and modern entertainment.',4799.00,'assets/images/rooms/family-room.jpg',1,40,'local_seed','2026-11-27 14:27:02','2026-10-16 00:00:00'),
('room_presidential','Presidential Suite','The pinnacle of luxury at Vashu International Hotel. Grand master bedroom, expansive living & dining salon, luxury jacuzzi, and bespoke royal butler service.',8999.00,'assets/images/rooms/presidential-suite.jpg',1,60,'local_seed','2026-11-27 14:27:02','2026-10-16 00:00:00'),
('room_royal_club','Royal Club Suite','Prestigious club-level accommodation boasting premium wood interiors, private balcony lounge, complimentary breakfast, and elevated luxury amenities.',5999.00,'assets/images/rooms/club-suite.jpg',1,50,'local_seed','2026-11-27 14:27:02','2026-10-16 00:00:00'),
('room_standard_deluxe','Standard Deluxe Room','Sophisticated luxury room featuring warm wooden furnishings, plush king-size bed, high-speed Wi-Fi, air conditioning, and premium ensuite amenities.',2499.00,'assets/images/rooms/deluxe-room.jpg',1,10,'local_seed','2026-11-27 14:27:02','2026-10-16 00:00:00'),
('room_super_deluxe','Super Deluxe Room','Expansive luxury comfort with panoramic city views, plush seating area, luxury linen, flat-screen smart TV, and 24/7 dedicated room service.',3199.00,'assets/images/rooms/super-deluxe.jpg',1,20,'local_seed','2026-11-27 14:27:02','2026-10-16 00:00:00');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `setting_key` varchar(60) NOT NULL,
  `setting_value` longtext NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
('booking','{\"url\":\"https://vashu-international-hotel.retrod.in/\",\"priceDisclaimer\":\"Indicative display price only. Final rate is shown on the booking engine.\"}','2026-11-27 19:50:11'),
('contact','{\"email\":\"Vashuinternational97@gmail.com\",\"phone\":\"9973886801\",\"whatsapp\":\"9973886801\",\"address1\":\"Nawada, Bihar, India 805110\",\"address2\":\"\",\"city\":\"Nawada\",\"state\":\"Bihar\",\"country\":\"India\",\"pincode\":\"805110\",\"footerDescription\":\"Welcome to VashuInternationalhotel in Nawada, Bihar. Experience luxury hospitality, premium accommodations, and unforgettable events.\"}','2026-11-27 19:50:11'),
('contentSources','{\"blogs\":\"local\",\"rooms\":\"local\"}','2026-11-27 19:50:11'),
('heroMode','\"vimeo\"','2026-11-27 19:50:10'),
('page_home','{\"heroMode\":\"vimeo\",\"vimeoId\":\"1206030231\",\"heroBanner\":\"assets/images/banners/about-banner.jpg\",\"heroHeading\":\"Vashu International Hotel\",\"heroSubheading\":\"Premier Luxury Hotel in Nawada, Bihar\",\"heroVideo\":\"\",\"aboutSubtitle\":\"About Us\",\"aboutTitle\":\"Welcome To Vashu \\r\\nInternational Hotel\",\"aboutP1\":\"Experience the pinnacle of hospitality, luxurious accommodations, and bespoke service in the scenic heart of Nawada, Bihar. Whether visiting for business retreats, family holidays, or grand celebrations, we ensure your stay is extraordinary.\",\"aboutP2\":\"From meticulously designed rooms to banquet halls and authentic fine dining, every aspect of our hotel is crafted to elevate your comfort and create timeless memories.\",\"aboutImg1\":\"assets/images/gallery/exterior.jpg\",\"aboutImg2\":\"assets/images/gallery/lobby.jpg\",\"aboutImg3\":\"assets/images/gallery/reception.jpg\",\"facilitiesTitle\":\"Our Hotel Facilities\",\"facilitiesSubtitle\":\"PREMIUM AMENITIES1\",\"facilitiesDesc\":\"Befitting our status among the city’s premier destinations, Vashu International Hotel offers a complete suite of world-class facilities for business stays, holidays, and celebrations.\"}','2026-11-27 20:42:51');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `slider_images`
--

DROP TABLE IF EXISTS `slider_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `slider_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `place_name` varchar(160) NOT NULL,
  `location_tag` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(1024) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `slider_images`
--

LOCK TABLES `slider_images` WRITE;
/*!40000 ALTER TABLE `slider_images` DISABLE KEYS */;
INSERT INTO `slider_images` VALUES
(1,'Great Buddha Statue, Bodh Gaya','Bodh Gaya, Bihar','Experience Spiritual Bihar at the iconic 80-foot Great Buddha statue, a serene monument of meditation and peace.','assets/images/slider/bodhgaya.jpg',10,1,'2026-11-27 14:25:44'),
(2,'Ancient Nalanda University','Nalanda, Bihar','One of the world\'s greatest ancient centers of learning and monastic excellence in historic Bihar.','assets/images/slider/nalanda.jpg',20,1,'2026-11-27 14:25:44'),
(3,'Vishwa Shanti Stupa, Rajgir','Rajgir, Bihar','A monument of universal peace atop the Ratnagiri Hills, reached by the picturesque Rajgir ropeway.','assets/images/slider/rajgir.jpg',30,1,'2026-11-27 14:25:44'),
(4,'Kakolat Waterfall, Nawada','Nawada, Bihar','Picturesque natural cascade surrounded by lush green hillsâ€”Nawada\'s most celebrated scenic retreat.','assets/images/slider/kakolat.jpg',40,1,'2026-11-27 14:25:44');
/*!40000 ALTER TABLE `slider_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `designation` varchar(100) NOT NULL DEFAULT 'Guest',
  `review_text` text NOT NULL,
  `avatar_url` varchar(512) NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES
(1,'Anjali Gupta','Weekend Guest','A wonderful 4-star experience in Bihar. Beautiful aesthetics, delicious complimentary breakfast, and very polite management team.','assets/images/testimonials/anjali.jpg',5,60,1,'2026-11-27 14:25:44'),
(2,'Rahul Sharma','Verified Guest','Exceptional hospitality and pristine luxury rooms in Nawada. The staff was very attentive, and the dining experience exceeded our expectations!','assets/images/testimonials/rahul.jpg',5,10,1,'2026-11-27 14:25:44'),
(3,'Priya Singh','Family Traveler','Stayed here with family while visiting Rajgir and Bodh Gaya. Super convenient location, comfortable beds, and very warm, courteous service.','assets/images/testimonials/priya.jpg',5,20,1,'2026-11-27 14:25:44'),
(4,'Amitabh Verma','Business Traveler','Best business hotel in Nawada. High-speed Wi-Fi, peaceful executive suite, and a modern ambiance that makes remote work completely seamless.','assets/images/testimonials/amitabh.jpg',5,30,1,'2026-11-27 14:25:44'),
(5,'Sneha Kumari','Event Organizer','Hosted a family reception in their banquet hall. Grand decor, mouth-watering food, and flawless event coordination. Highly recommended!','assets/images/testimonials/sneha.jpg',5,40,1,'2026-11-27 14:25:44'),
(6,'Vikash Raj','Tourist','Perfect place to stay during our Kakolat Waterfall trip. Clean sanitized rooms, safe parking, and authentic delicious regional delicacies.','assets/images/testimonials/vikash.jpg',5,50,1,'2026-11-27 14:25:44');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'vashu_international_hotel_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-27 21:33:35
