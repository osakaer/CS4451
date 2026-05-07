-- ============================================================
-- SocialNet — Database Initialisation Script
-- Usage:  mysql -u root -p < db.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS socialnet
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE socialnet;

CREATE TABLE IF NOT EXISTS account (
    id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    username    VARCHAR(50)      NOT NULL,
    fullname    VARCHAR(100)     NOT NULL,
    password    VARCHAR(255)     NOT NULL,   -- bcrypt hash (password_hash / password_verify)
    description TEXT             DEFAULT NULL,
    created_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_username (username)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
