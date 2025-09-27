-- Create database
CREATE DATABASE IF NOT EXISTS todo_meme_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE todo_meme_app;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    password VARCHAR(255), -- nullable if login is only via social
    twitter_id VARCHAR(100) UNIQUE, -- store Twitter user ID if OAuth
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tasks table
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    task_text TEXT NOT NULL,
    deadline DATETIME NOT NULL,
    status ENUM('pending','completed','failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Relationships
    CONSTRAINT fk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

ALTER TABLE users 
    ADD COLUMN access_token TEXT,
    ADD COLUMN refresh_token TEXT,
    ADD COLUMN token_expires_at DATETIME;
