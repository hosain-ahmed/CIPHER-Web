CREATE DATABASE IF NOT EXISTS cipher CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cipher;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codename VARCHAR(16) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    status ENUM('active','locked') NOT NULL DEFAULT 'active',
    xp INT UNSIGNED NOT NULL DEFAULT 0,
    coins INT UNSIGNED NOT NULL DEFAULT 100,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE missions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(120) NOT NULL,
    subtitle VARCHAR(120) NOT NULL DEFAULT '',
    category VARCHAR(60) NOT NULL,
    difficulty ENUM('easy','medium','hard') NOT NULL,
    description TEXT NOT NULL,
    payload TEXT,
    hint VARCHAR(200),
    answer VARCHAR(200) NOT NULL,
    xp INT UNSIGNED NOT NULL,
    coins INT UNSIGNED NOT NULL,
    archived_at DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE mission_solves (
    user_id INT UNSIGNED NOT NULL,
    mission_id INT UNSIGNED NOT NULL,
    xp_earned INT UNSIGNED NOT NULL,
    coins_earned INT UNSIGNED NOT NULL,
    solved_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, mission_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (mission_id) REFERENCES missions(id)
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    event VARCHAR(60) NOT NULL,
    details VARCHAR(255) NOT NULL DEFAULT '',
    xp INT NOT NULL DEFAULT 0,
    coins INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
