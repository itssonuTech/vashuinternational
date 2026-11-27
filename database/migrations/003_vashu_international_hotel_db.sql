-- Vashu International Hotel Schema
-- Database: vashu_international_hotel_db

CREATE DATABASE IF NOT EXISTS `vashu_international_hotel_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `vashu_international_hotel_db`;

CREATE TABLE IF NOT EXISTS admin_users (
  id VARCHAR(40) NOT NULL,
  email VARCHAR(190) NOT NULL,
  name VARCHAR(120) NOT NULL,
  role ENUM('owner','editor','super_admin') NOT NULL DEFAULT 'super_admin',
  password_hash VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  failed_logins INT NOT NULL DEFAULT 0,
  locked_until DATETIME NULL,
  must_change_password TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_throttle (
  email VARCHAR(190) NOT NULL,
  attempt_count INT NOT NULL DEFAULT 0,
  locked_until DATETIME NULL,
  last_attempt_at DATETIME NULL,
  PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(32) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(160) NOT NULL,
  checkin_date DATE NOT NULL,
  checkout_date DATE NOT NULL,
  room_type VARCHAR(80) NOT NULL,
  guests INT NOT NULL DEFAULT 1,
  notes TEXT NULL,
  status ENUM('pending','approved','cancelled') NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rooms (
  id VARCHAR(40) NOT NULL,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  display_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  main_image VARCHAR(512) NULL,
  is_visible TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS slider_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  place_name VARCHAR(160) NOT NULL,
  location_tag VARCHAR(120) NOT NULL,
  description TEXT NULL,
  image_url VARCHAR(1024) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default authentic Bihar & Luxury Hotel slider records
INSERT INTO slider_images (id, place_name, location_tag, description, image_url, sort_order, is_active, created_at)
VALUES 
(1, 'Great Buddha Statue, Bodh Gaya', 'Bodh Gaya, Bihar', 'Experience Spiritual Bihar at the iconic 80-foot Great Buddha statue, a serene monument of meditation and peace.', 'assets/images/slider/bodhgaya.jpg', 10, 1, NOW()),
(2, 'Ancient Nalanda University', 'Nalanda, Bihar', 'One of the world\'s greatest ancient centers of learning and monastic excellence in historic Bihar.', 'assets/images/slider/nalanda.jpg', 20, 1, NOW()),
(3, 'Vishwa Shanti Stupa, Rajgir', 'Rajgir, Bihar', 'A monument of universal peace atop the Ratnagiri Hills, reached by the picturesque Rajgir ropeway.', 'assets/images/slider/rajgir.jpg', 30, 1, NOW()),
(4, 'Kakolat Waterfall, Nawada', 'Nawada, Bihar', 'Picturesque natural cascade surrounded by lush green hills—Nawada\'s most celebrated scenic retreat.', 'assets/images/slider/kakolat.jpg', 40, 1, NOW())
ON DUPLICATE KEY UPDATE 
  place_name = VALUES(place_name),
  location_tag = VALUES(location_tag),
  description = VALUES(description),
  image_url = VALUES(image_url);

CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(60) NOT NULL,
  setting_value LONGTEXT NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default super admin
INSERT INTO admin_users (id, email, name, role, password_hash, is_active, created_at, updated_at)
VALUES (
  'usr_admin_1',
  'Vashuinternational97@gmail.com',
  'Vashu Admin',
  'super_admin',
  '$2y$12$El2qdAqgi.klJpXpU4ggj.tOHXklRHsejR6NIUj4ka32697PkTYu.',
  1,
  NOW(),
  NOW()
) ON DUPLICATE KEY UPDATE name=VALUES(name);
