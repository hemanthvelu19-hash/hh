-- =============================================================
-- Exam Hall Seating Management System
-- Database Schema and Sample Data
-- =============================================================
-- This SQL script creates the complete database structure
-- and populates it with sample data for testing.
-- Run this in phpMyAdmin or MySQL CLI after starting XAMPP.
-- =============================================================

-- Create the database if it doesn't already exist
CREATE DATABASE IF NOT EXISTS exam_hall_seating;

-- Switch to our database
USE exam_hall_seating;

-- =============================================================
-- TABLE 1: admin
-- Stores administrator login credentials.
-- Passwords are stored as bcrypt hashes for security.
-- =============================================================
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,          -- Unique admin ID
    username VARCHAR(50) NOT NULL UNIQUE,        -- Login username (must be unique)
    password VARCHAR(255) NOT NULL,              -- Bcrypt hashed password
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- Account creation timestamp
) ENGINE=InnoDB;

-- =============================================================
-- TABLE 2: students
-- Stores student information including department and year.
-- student_id is the college roll number (e.g., CSE001).
-- =============================================================
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,          -- Internal auto-increment ID
    student_id VARCHAR(20) NOT NULL UNIQUE,     -- College roll number (e.g., CSE001)
    name VARCHAR(100) NOT NULL,                 -- Full name of the student
    department VARCHAR(50) NOT NULL,            -- Department (CSE, ECE, EEE, MECH)
    year INT NOT NULL CHECK (year BETWEEN 1 AND 4),  -- Academic year (1-4)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  -- Record creation timestamp
    INDEX idx_student_id (student_id),          -- Index for fast student_id lookups
    INDEX idx_department (department)            -- Index for department-based queries
) ENGINE=InnoDB;

-- =============================================================
-- TABLE 3: halls
-- Stores examination hall details and their seating capacity.
-- =============================================================
CREATE TABLE halls (
    id INT AUTO_INCREMENT PRIMARY KEY,          -- Unique hall ID
    hall_name VARCHAR(100) NOT NULL UNIQUE,     -- Name of the hall (must be unique)
    capacity INT NOT NULL CHECK (capacity > 0), -- Maximum seating capacity
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- Record creation timestamp
) ENGINE=InnoDB;

-- =============================================================
-- TABLE 4: subjects
-- Stores subject/exam information with scheduled dates.
-- =============================================================
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,          -- Unique subject ID
    sub_name VARCHAR(100) NOT NULL,             -- Subject/exam name
    exam_date DATE NOT NULL,                    -- Scheduled exam date
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  -- Record creation timestamp
    INDEX idx_exam_date (exam_date)             -- Index for date-based queries
) ENGINE=InnoDB;

-- =============================================================
-- TABLE 5: seating
-- Maps students to halls and seats for specific subjects/exams.
-- Enforces:
--   - A student can only have ONE seat per subject (unique_student_subject)
--   - A seat in a hall can only be assigned ONCE per subject (unique_hall_seat_subject)
--   - Cascading deletes: removing a student/hall/subject removes allocations
-- =============================================================
CREATE TABLE seating (
    id INT AUTO_INCREMENT PRIMARY KEY,          -- Unique allocation ID
    student_id INT NOT NULL,                    -- FK -> students.id
    hall_id INT NOT NULL,                       -- FK -> halls.id
    subject_id INT NOT NULL,                    -- FK -> subjects.id
    seat_number VARCHAR(10) NOT NULL,           -- Assigned seat (e.g., A1, B3)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  -- Allocation timestamp
    -- Foreign key constraints with cascade delete
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (hall_id) REFERENCES halls(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    -- A student can sit for a subject only once
    UNIQUE KEY unique_student_subject (student_id, subject_id),
    -- A seat in a hall is unique per subject/exam
    UNIQUE KEY unique_hall_seat_subject (hall_id, subject_id, seat_number)
) ENGINE=InnoDB;


-- =============================================================
-- SAMPLE DATA
-- =============================================================

-- -------------------------------------------------------------
-- Admin account
-- Username: admin | Password: admin123 (bcrypt hashed)
-- -------------------------------------------------------------
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$4HrLqfzXC.L2ksmp77G4uujUzlOCk006wWHYUpB6WvdMK40DtCfce');

-- -------------------------------------------------------------
-- Students: 20 students across 4 departments, years 1-4
-- Departments: CSE, ECE, EEE, MECH (5 students each)
-- -------------------------------------------------------------
INSERT INTO students (student_id, name, department, year) VALUES
-- Computer Science & Engineering (CSE)
('CSE001', 'Aarav Sharma',      'CSE',  1),
('CSE002', 'Priya Patel',       'CSE',  2),
('CSE003', 'Rohan Mehta',       'CSE',  3),
('CSE004', 'Sneha Iyer',        'CSE',  4),
('CSE005', 'Vikram Reddy',      'CSE',  2),

-- Electronics & Communication Engineering (ECE)
('ECE001', 'Ananya Gupta',      'ECE',  1),
('ECE002', 'Karthik Nair',      'ECE',  2),
('ECE003', 'Divya Krishnan',    'ECE',  3),
('ECE004', 'Arjun Singh',       'ECE',  4),
('ECE005', 'Meera Joshi',       'ECE',  1),

-- Electrical & Electronics Engineering (EEE)
('EEE001', 'Rahul Verma',       'EEE',  1),
('EEE002', 'Kavitha Sundaram',  'EEE',  2),
('EEE003', 'Aditya Kulkarni',   'EEE',  3),
('EEE004', 'Pooja Deshmukh',    'EEE',  4),
('EEE005', 'Suresh Menon',      'EEE',  3),

-- Mechanical Engineering (MECH)
('MECH001', 'Deepak Yadav',     'MECH', 1),
('MECH002', 'Lakshmi Rao',      'MECH', 2),
('MECH003', 'Nikhil Chauhan',   'MECH', 3),
('MECH004', 'Anjali Mishra',    'MECH', 4),
('MECH005', 'Rajesh Kumar',     'MECH', 2);

-- -------------------------------------------------------------
-- Halls: 4 examination venues with varying capacities
-- -------------------------------------------------------------
INSERT INTO halls (hall_name, capacity) VALUES
('Examination Hall A', 30),    -- Main exam hall
('Examination Hall B', 25),    -- Secondary exam hall
('Seminar Hall',       20),    -- Smaller seminar room
('Lecture Hall 101',   35);    -- Largest venue

-- -------------------------------------------------------------
-- Subjects: 5 exams scheduled in June 2026
-- -------------------------------------------------------------
INSERT INTO subjects (sub_name, exam_date) VALUES
('Mathematics',          '2026-06-15'),
('Physics',              '2026-06-18'),
('Computer Science',     '2026-06-20'),
('Electronics',          '2026-06-22'),
('Engineering Drawing',  '2026-06-25');
