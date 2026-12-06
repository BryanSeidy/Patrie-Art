-- PATRIE ART — schéma initial (MySQL/MariaDB, utf8mb4)
CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(254) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','editor','contributor') NOT NULL DEFAULT 'contributor',
  active TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE media (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  path VARCHAR(255) NOT NULL,
  mime VARCHAR(80) NOT NULL,
  size_bytes INT UNSIGNED NOT NULL,
  width SMALLINT UNSIGNED NULL,
  height SMALLINT UNSIGNED NULL,
  alt_text VARCHAR(255) NULL,
  credit VARCHAR(160) NULL,
  rights_status ENUM('unverified','owned','licensed','permission') NOT NULL DEFAULT 'unverified',
  content_hash CHAR(64) NOT NULL,
  source VARCHAR(40) NOT NULL DEFAULT 'admin',
  created_at DATETIME NOT NULL,
  INDEX idx_media_hash (content_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE content_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type ENUM('page','project','event','article','announcement') NOT NULL,
  slug VARCHAR(160) NOT NULL,
  title VARCHAR(200) NOT NULL,
  summary VARCHAR(500) NULL,
  body MEDIUMTEXT NULL,
  status ENUM('draft','pending_review','published','archived') NOT NULL DEFAULT 'draft',
  published_at DATETIME NULL,
  cover_media_id INT UNSIGNED NULL,
  author_id INT UNSIGNED NULL,
  created_via ENUM('admin','api','telegram','whatsapp') NOT NULL DEFAULT 'admin',
  source_platform VARCHAR(20) NULL,
  source_external_id VARCHAR(120) NULL,
  content_hash CHAR(64) NULL,
  meta JSON NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  UNIQUE KEY uq_type_slug (type, slug),
  UNIQUE KEY uq_source (source_platform, source_external_id),
  INDEX idx_status_pub (status, published_at),
  CONSTRAINT fk_ci_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ci_cover FOREIGN KEY (cover_media_id) REFERENCES media(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE event_details (
  content_id INT UNSIGNED PRIMARY KEY,
  starts_at DATETIME NULL,
  ends_at DATETIME NULL,
  venue VARCHAR(200) NULL,
  price_note VARCHAR(120) NULL,
  registration_url VARCHAR(255) NULL,
  capacity INT UNSIGNED NULL,
  CONSTRAINT fk_ev_content FOREIGN KEY (content_id) REFERENCES content_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE project_details (
  content_id INT UNSIGNED PRIMARY KEY,
  axis ENUM('education','formation','creation','social','cooperation') NULL,
  project_status ENUM('announced','ongoing','completed') NOT NULL DEFAULT 'ongoing',
  starts_on DATE NULL,
  ends_on DATE NULL,
  CONSTRAINT fk_pr_content FOREIGN KEY (content_id) REFERENCES content_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE content_revisions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  content_id INT UNSIGNED NOT NULL,
  version INT UNSIGNED NOT NULL,
  snapshot JSON NOT NULL,
  author_id INT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  UNIQUE KEY uq_rev (content_id, version),
  CONSTRAINT fk_rev_content FOREIGN KEY (content_id) REFERENCES content_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE content_media (
  content_id INT UNSIGNED NOT NULL,
  media_id INT UNSIGNED NOT NULL,
  role ENUM('cover','gallery','attachment') NOT NULL DEFAULT 'gallery',
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (content_id, media_id, role),
  CONSTRAINT fk_cm_content FOREIGN KEY (content_id) REFERENCES content_items(id) ON DELETE CASCADE,
  CONSTRAINT fk_cm_media FOREIGN KEY (media_id) REFERENCES media(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE team_members (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  role_title VARCHAR(160) NULL,
  bio TEXT NULL,
  photo_media_id INT UNSIGNED NULL,
  consent_publication TINYINT(1) NOT NULL DEFAULT 0,
  consent_date DATE NULL,
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  visible TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE partners (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  logo_media_id INT UNSIGNED NULL,
  url VARCHAR(255) NULL,
  relation ENUM('active','past','announced') NOT NULL DEFAULT 'active',
  confirmed TINYINT(1) NOT NULL DEFAULT 0,
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  visible TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE impact_indicators (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(80) NOT NULL UNIQUE,
  label VARCHAR(200) NOT NULL,
  value_text VARCHAR(40) NOT NULL,
  source VARCHAR(200) NOT NULL,
  source_date DATE NULL,
  verification ENUM('declared','verified') NOT NULL DEFAULT 'declared',
  visible TINYINT(1) NOT NULL DEFAULT 0,
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE submissions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  form_type VARCHAR(30) NOT NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(254) NOT NULL,
  subject VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('received','notified','mail_failed','in_progress','answered','archived') NOT NULL DEFAULT 'received',
  assigned_to INT UNSIGNED NULL,
  ip_hash CHAR(64) NULL,
  created_at DATETIME NOT NULL,
  INDEX idx_sub_status (status, created_at),
  CONSTRAINT fk_sub_user FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dons : système propre de suivi, en complément de HelloAsso (aucune donnée de carte bancaire n'est traitée par le site)
CREATE TABLE donations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  donor_name VARCHAR(120) NOT NULL,
  donor_email VARCHAR(254) NOT NULL,
  donor_phone VARCHAR(40) NULL,
  amount DECIMAL(12,2) NULL,
  currency CHAR(3) NOT NULL DEFAULT 'XAF',
  method ENUM('helloasso','mobile_money','bank_transfer','cash','other') NOT NULL,
  reference VARCHAR(120) NULL,
  purpose VARCHAR(160) NULL,
  message TEXT NULL,
  status ENUM('declared','confirmed','rejected') NOT NULL DEFAULT 'declared',
  receipt_sent_at DATETIME NULL,
  confirmed_by INT UNSIGNED NULL,
  consent TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  INDEX idx_don_status (status, created_at),
  CONSTRAINT fk_don_user FOREIGN KEY (confirmed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE settings (
  skey VARCHAR(80) PRIMARY KEY,
  svalue TEXT NOT NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE integrations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  platform ENUM('telegram','whatsapp','other') NOT NULL,
  active TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE integration_tokens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  integration_id INT UNSIGNED NOT NULL,
  token_hash CHAR(64) NOT NULL UNIQUE,
  scopes VARCHAR(255) NOT NULL,
  expires_at DATETIME NULL,
  revoked_at DATETIME NULL,
  last_used_at DATETIME NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_tok_int FOREIGN KEY (integration_id) REFERENCES integrations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE authorized_senders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  platform ENUM('telegram','whatsapp') NOT NULL,
  external_id VARCHAR(80) NOT NULL,
  user_id INT UNSIGNED NULL,
  validation_mode ENUM('always_review','review_sensitive','auto_publish_news') NOT NULL DEFAULT 'always_review',
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL,
  UNIQUE KEY uq_sender (platform, external_id),
  CONSTRAINT fk_snd_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ingestion_jobs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  source_platform VARCHAR(20) NOT NULL,
  external_id VARCHAR(120) NOT NULL,
  idempotency_key VARCHAR(160) NOT NULL UNIQUE,
  payload JSON NOT NULL,
  status ENUM('received','processing','done','retry','failed','duplicate') NOT NULL DEFAULT 'received',
  attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  next_attempt_at DATETIME NULL,
  last_error VARCHAR(255) NULL,
  content_id INT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  INDEX idx_job_status (status, next_attempt_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE audit_log (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  actor_type ENUM('user','integration','system') NOT NULL,
  actor_id VARCHAR(80) NULL,
  action VARCHAR(60) NOT NULL,
  object_type VARCHAR(40) NULL,
  object_id VARCHAR(40) NULL,
  details JSON NULL,
  ip_hash CHAR(64) NULL,
  created_at DATETIME NOT NULL,
  INDEX idx_audit_obj (object_type, object_id),
  INDEX idx_audit_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rate_limits (
  key_hash CHAR(64) PRIMARY KEY,
  window_start INT UNSIGNED NOT NULL,
  hits INT UNSIGNED NOT NULL DEFAULT 1,
  INDEX idx_rl_window (window_start)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE login_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email_hash CHAR(64) NOT NULL,
  ip_hash CHAR(64) NOT NULL,
  success TINYINT(1) NOT NULL,
  created_at DATETIME NOT NULL,
  INDEX idx_login (email_hash, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
