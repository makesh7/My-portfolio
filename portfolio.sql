-- ============================================================
--  Portfolio Website Database Schema
--  Import this in phpMyAdmin or run: mysql -u root < portfolio.sql
-- ============================================================



-- Feedback / Contact submissions
CREATE TABLE IF NOT EXISTS portfolio_feedback (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100)  NOT NULL,
  email        VARCHAR(150)  NOT NULL,
  subject      VARCHAR(200)  DEFAULT '',
  message      TEXT          NOT NULL,
  rating       TINYINT       DEFAULT 5 COMMENT '1-5 star rating',
  submitted_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_submitted (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
