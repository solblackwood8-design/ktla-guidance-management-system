CREATE DATABASE IF NOT EXISTS ktla_guidance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ktla_guidance;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'counselor') NOT NULL DEFAULT 'counselor',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL UNIQUE,
    first_name VARCHAR(60) NOT NULL,
    last_name VARCHAR(60) NOT NULL,
    grade_level VARCHAR(20) NOT NULL,
    section VARCHAR(30) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Other',
    birth_date DATE DEFAULT NULL,
    guardian_name VARCHAR(100) DEFAULT NULL,
    contact_number VARCHAR(30) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS counseling_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    counselor_id INT NOT NULL,
    session_date DATE NOT NULL,
    session_type ENUM('Academic', 'Behavioral', 'Career', 'Personal', 'Referral') NOT NULL,
    concern TEXT NOT NULL,
    action_taken TEXT DEFAULT NULL,
    status ENUM('Open', 'Ongoing', 'Resolved') NOT NULL DEFAULT 'Open',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_session_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_session_counselor FOREIGN KEY (counselor_id) REFERENCES users(id)
) ENGINE=InnoDB;
