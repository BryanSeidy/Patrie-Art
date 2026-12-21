-- Médiathèque : métadonnées éditoriales, droits, albums
ALTER TABLE media MODIFY rights_status ENUM('unverified','owned','licensed','permission','third_party') NOT NULL DEFAULT 'unverified';
ALTER TABLE media ADD COLUMN caption VARCHAR(300) NULL AFTER alt_text;
ALTER TABLE media ADD COLUMN taken_on DATE NULL AFTER credit;
ALTER TABLE media ADD COLUMN place VARCHAR(160) NULL AFTER taken_on;
ALTER TABLE media ADD COLUMN people_consent ENUM('unknown','not_applicable','obtained','missing') NOT NULL DEFAULT 'unknown' AFTER rights_status;
ALTER TABLE media ADD COLUMN variants JSON NULL AFTER height;
ALTER TABLE media ADD COLUMN original_name VARCHAR(190) NULL AFTER variants;
ALTER TABLE media ADD COLUMN visible TINYINT(1) NOT NULL DEFAULT 1 AFTER original_name;
ALTER TABLE media ADD UNIQUE KEY uq_media_hash (content_hash);

CREATE TABLE albums (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  cover_media_id INT UNSIGNED NULL,
  content_id INT UNSIGNED NULL,
  event_date DATE NULL,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  INDEX idx_album_status (status, position),
  CONSTRAINT fk_album_cover FOREIGN KEY (cover_media_id) REFERENCES media(id) ON DELETE SET NULL,
  CONSTRAINT fk_album_content FOREIGN KEY (content_id) REFERENCES content_items(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE album_media (
  album_id INT UNSIGNED NOT NULL,
  media_id INT UNSIGNED NOT NULL,
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (album_id, media_id),
  CONSTRAINT fk_am_album FOREIGN KEY (album_id) REFERENCES albums(id) ON DELETE CASCADE,
  CONSTRAINT fk_am_media FOREIGN KEY (media_id) REFERENCES media(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
