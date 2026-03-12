-- =============================================
-- Database Setup Script for Debian Server
-- Run this on your MySQL server
-- =============================================

-- Create the database
CREATE DATABASE IF NOT EXISTS my_database;
USE my_database;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data (optional)
INSERT INTO users (name, email) VALUES 
    ('John Doe', 'john@example.com'),
    ('Jane Smith', 'jane@example.com'),
    ('Bob Wilson', 'bob@example.com');

-- Create a dedicated user for the application (recommended for security)
-- Replace 'app_user' and 'secure_password' with your own values
-- CREATE USER 'app_user'@'%' IDENTIFIED BY 'secure_password';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON my_database.* TO 'app_user'@'%';
-- FLUSH PRIVILEGES;
