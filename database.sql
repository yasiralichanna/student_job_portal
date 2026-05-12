-- ============================================================
-- Student Job Portal — Full Database Schema
-- Database: student_job_portal
-- ============================================================

CREATE DATABASE IF NOT EXISTS student_job_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_job_portal;

-- Drop existing tables (in order due to foreign keys)
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS users;

-- USERS TABLE (All roles in one table)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','employer','admin') NOT NULL DEFAULT 'student',
    company_name VARCHAR(150) DEFAULT NULL,
    profile_picture VARCHAR(255) DEFAULT NULL,
    is_banned TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- JOB LISTINGS TABLE
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employer_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('part-time','internship','full-time') NOT NULL,
    location VARCHAR(150) NOT NULL,
    deadline DATE NOT NULL,
    is_deleted TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- APPLICATIONS TABLE
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    student_id INT NOT NULL,
    cover_note TEXT NOT NULL,
    status ENUM('pending','accepted','rejected') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (job_id, student_id)
);

-- DEFAULT ADMIN ACCOUNT (password: admin123)
INSERT INTO users (full_name, email, password, role)
VALUES ('Admin', 'admin@jobportal.com', '$2y$10$bqseHZOWV9.85oLdYp8mheEfoiAZ/yViYuIaFBv0qjLl.PGWnOKzq', 'admin');
