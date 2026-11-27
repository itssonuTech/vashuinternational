-- VashuInternationalhotel Phase 2 — MySQL schema
-- Engine: InnoDB, charset utf8mb4

CREATE DATABASE IF NOT EXISTS `vashuinternational`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `vashuinternational`;

CREATE TABLE IF NOT EXISTS admin_users (
  id VARCHAR(40) NOT NULL,
  email VARCHAR(190) NOT NULL,
  name VARCHAR(120) NOT NULL,
  role ENUM('owner','editor') NOT NULL DEFAULT 'editor',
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

CREATE TABLE IF NOT EXISTS blogs (
  id VARCHAR(40) NOT NULL,
  title VARCHAR(160) NOT NULL,
  slug VARCHAR(180) NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  published_at DATE NULL,
  short_desc VARCHAR(300) NOT NULL,
  body_html MEDIUMTEXT NOT NULL,
  featured_image VARCHAR(1024) NULL,
  image_alt VARCHAR(255) NULL,
  meta_description VARCHAR(300) NULL,
  source VARCHAR(40) NULL,
  source_image_url VARCHAR(1024) NULL,
  version INT NOT NULL DEFAULT 1,
  created_by VARCHAR(40) NULL,
  updated_by VARCHAR(40) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_blogs_slug (slug),
  KEY idx_blogs_status_pub (status, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rooms (
  id VARCHAR(40) NOT NULL,
  name VARCHAR(160) NOT NULL,
  description VARCHAR(400) NOT NULL,
  display_price INT NOT NULL DEFAULT 0,
  main_image VARCHAR(500) NOT NULL,
  is_visible TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  source VARCHAR(40) NULL,
  source_image_url VARCHAR(1024) NULL,
  version INT NOT NULL DEFAULT 1,
  created_by VARCHAR(40) NULL,
  updated_by VARCHAR(40) NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY idx_rooms_visible_sort (is_visible, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS media_assets (
  id VARCHAR(40) NOT NULL,
  path VARCHAR(255) NOT NULL,
  thumb_path VARCHAR(255) NULL,
  mime VARCHAR(100) NOT NULL,
  bytes INT NOT NULL DEFAULT 0,
  width INT NULL,
  height INT NULL,
  alt VARCHAR(255) NULL,
  folder VARCHAR(40) NOT NULL DEFAULT 'site',
  original_name VARCHAR(255) NULL,
  sha256 CHAR(64) NULL,
  created_by VARCHAR(40) NULL,
  created_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_media_path (path),
  KEY idx_media_folder (folder),
  KEY idx_media_sha (sha256)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(100) NOT NULL,
  setting_value JSON NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  actor_id VARCHAR(40) NULL,
  action VARCHAR(80) NOT NULL,
  entity_type VARCHAR(40) NOT NULL,
  entity_id VARCHAR(40) NULL,
  meta_json JSON NULL,
  ip_hash CHAR(64) NULL,
  created_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY idx_audit_entity (entity_type, entity_id),
  KEY idx_audit_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
