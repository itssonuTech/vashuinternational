-- VashuInternationalhotel — roles and module assignments
-- Applied on top of 001_schema.sql

CREATE TABLE IF NOT EXISTS admin_roles (
  id VARCHAR(40) NOT NULL,
  slug VARCHAR(60) NOT NULL,
  name VARCHAR(80) NOT NULL,
  description VARCHAR(255) NULL,
  is_system TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_roles_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_role_modules (
  role_id VARCHAR(40) NOT NULL,
  module_key VARCHAR(40) NOT NULL,
  PRIMARY KEY (role_id, module_key),
  KEY idx_role_modules_key (module_key),
  CONSTRAINT fk_role_modules_role FOREIGN KEY (role_id) REFERENCES admin_roles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_user_modules (
  user_id VARCHAR(40) NOT NULL,
  module_key VARCHAR(40) NOT NULL,
  PRIMARY KEY (user_id, module_key),
  KEY idx_user_modules_key (module_key),
  CONSTRAINT fk_user_modules_user FOREIGN KEY (user_id) REFERENCES admin_users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
