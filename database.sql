-- ═══════════════════════════════════════════════════
--  CLOCKR PRO — MySQL Database Schema  (corrected)
--  Run once: phpMyAdmin → Import → select this file
-- ═══════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS clockr_pro
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE clockr_pro;

-- ── Settings (key-value store for all config) ────────
CREATE TABLE IF NOT EXISTS settings (
  cfg_key   VARCHAR(100) PRIMARY KEY,
  cfg_value LONGTEXT     NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default values (INSERT IGNORE = skip if key already exists)
INSERT IGNORE INTO settings (cfg_key, cfg_value) VALUES
  ('setup_complete',     '0'),
  ('admin_name',         ''),
  ('admin_pass',         ''),
  ('company_name',       ''),
  ('company_logo',       ''),
  ('overtime_hours',     '8'),
  ('auto_logout_mins',   '5'),
  ('open_registration',  '1'),
  ('late_on',            '0'),
  ('late_time',          '09:00'),
  ('late_grace',         '10'),
  ('late_days',          '{}'),
  ('departments',        '["General","Sales","Operations","Warehouse"]'),
  ('admin_email',        ''),
  ('emailjs_key',        ''),
  ('emailjs_svc',        ''),
  ('emailjs_tpl',        ''),
  ('security_questions', '[]'),
  ('security_answers',   '[]');

-- ── Workers ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS workers (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(150) NOT NULL,
  role_title VARCHAR(150) NOT NULL DEFAULT '',
  dept       VARCHAR(100) NOT NULL DEFAULT 'General',
  phone      VARCHAR(60)  NOT NULL DEFAULT '',
  email      VARCHAR(200) NOT NULL DEFAULT '',
  face_data  LONGTEXT     NOT NULL DEFAULT '',
  status     ENUM('active','disabled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Clock Logs ───────────────────────────────────────
--   log_ts = Unix milliseconds (same as JS Date.now())
CREATE TABLE IF NOT EXISTS clock_logs (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  worker_name VARCHAR(150) NOT NULL,
  log_type    ENUM('in','out','break','resume') NOT NULL,
  log_ts      BIGINT UNSIGNED NOT NULL,
  dept        VARCHAR(100) NOT NULL DEFAULT '',
  note        TEXT         NOT NULL DEFAULT '',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_worker (worker_name),
  INDEX idx_ts     (log_ts DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Email Notification Log ───────────────────────────
CREATE TABLE IF NOT EXISTS notif_log (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  worker_name VARCHAR(150) NOT NULL,
  event_type  VARCHAR(60)  NOT NULL,
  sent        TINYINT(1)   NOT NULL DEFAULT 0,
  log_ts      BIGINT UNSIGNED NOT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ts (log_ts DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
