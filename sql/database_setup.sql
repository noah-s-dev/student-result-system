-- Student Result Management System Database Setup

-- Create database
CREATE DATABASE IF NOT EXISTS student_result_system;
USE student_result_system;

-- Create users table for authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Create classes table
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    section VARCHAR(10),
    academic_year VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create subjects table
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) UNIQUE NOT NULL,
    max_marks INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    roll_number VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    class_id INT NOT NULL,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    address TEXT,
    phone VARCHAR(15),
    email VARCHAR(100),
    admission_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE RESTRICT
);

-- Create results table
CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    exam_type VARCHAR(50) NOT NULL, -- 'midterm', 'final', 'quiz', etc.
    marks_obtained DECIMAL(5,2) NOT NULL,
    max_marks DECIMAL(5,2) NOT NULL DEFAULT 100,
    exam_date DATE,
    academic_year VARCHAR(20) NOT NULL,
    semester VARCHAR(20),
    remarks TEXT,
    created_by INT, -- admin user who created the result
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_result (student_id, subject_id, exam_type, academic_year, semester)
);

-- Create class_subjects table (many-to-many relationship)
CREATE TABLE class_subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_class_subject (class_id, subject_id)
);

-- Create indexes for better performance
CREATE INDEX idx_students_roll ON students(roll_number);
CREATE INDEX idx_students_class ON students(class_id);
CREATE INDEX idx_results_student ON results(student_id);
CREATE INDEX idx_results_subject ON results(subject_id);
CREATE INDEX idx_results_exam ON results(exam_type, academic_year);
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_role ON users(role);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, role, full_name, email) VALUES 
('admin', '$2y$10$/XyD3lZSg5vmBUzYJSl6/.Na1.5OSeAP5vDS9tIT3jV4wpBZWlHyC', 'admin', 'System Administrator', 'admin@school.edu');

-- Insert sample classes
INSERT INTO classes (class_name, section, academic_year) VALUES 
('Class 10', 'A', '2024-25'),
('Class 10', 'B', '2024-25'),
('Class 11', 'A', '2024-25'),
('Class 11', 'B', '2024-25'),
('Class 12', 'A', '2024-25'),
('Class 12', 'B', '2024-25');

-- Insert sample subjects
INSERT INTO subjects (subject_name, subject_code, max_marks) VALUES 
('Mathematics', 'MATH101', 100),
('Physics', 'PHY101', 100),
('Chemistry', 'CHEM101', 100),
('Biology', 'BIO101', 100),
('English', 'ENG101', 100),
('Computer Science', 'CS101', 100),
('History', 'HIST101', 100),
('Geography', 'GEO101', 100);

-- Assign subjects to classes
INSERT INTO class_subjects (class_id, subject_id) VALUES 
-- Class 10 A subjects
(1, 1), (1, 2), (1, 3), (1, 5), (1, 7),
-- Class 10 B subjects  
(2, 1), (2, 2), (2, 3), (2, 5), (2, 7),
-- Class 11 A subjects
(3, 1), (3, 2), (3, 3), (3, 4), (3, 5), (3, 6),
-- Class 11 B subjects
(4, 1), (4, 2), (4, 3), (4, 4), (4, 5), (4, 6),
-- Class 12 A subjects
(5, 1), (5, 2), (5, 3), (5, 4), (5, 5), (5, 6),
-- Class 12 B subjects
(6, 1), (6, 2), (6, 3), (6, 4), (6, 5), (6, 6);

-- Insert sample students (password: admin123)
INSERT INTO users (username, password, role, full_name, email) VALUES 
('student001', '$2y$10$/XyD3lZSg5vmBUzYJSl6/.Na1.5OSeAP5vDS9tIT3jV4wpBZWlHyC', 'student', 'John Smith', 'john.smith@student.edu'),
('student002', '$2y$10$/XyD3lZSg5vmBUzYJSl6/.Na1.5OSeAP5vDS9tIT3jV4wpBZWlHyC', 'student', 'Emma Johnson', 'emma.johnson@student.edu'),
('student003', '$2y$10$/XyD3lZSg5vmBUzYJSl6/.Na1.5OSeAP5vDS9tIT3jV4wpBZWlHyC', 'student', 'Michael Brown', 'michael.brown@student.edu'),
('student004', '$2y$10$/XyD3lZSg5vmBUzYJSl6/.Na1.5OSeAP5vDS9tIT3jV4wpBZWlHyC', 'student', 'Sarah Davis', 'sarah.davis@student.edu');

INSERT INTO students (user_id, roll_number, full_name, class_id, date_of_birth, gender, father_name, mother_name, address, phone, email, admission_date) VALUES 
(2, 'STU001', 'John Smith', 1, '2008-05-15', 'Male', 'Robert Smith', 'Mary Smith', '123 Main St, City', '555-0101', 'john.smith@student.edu', '2024-04-01'),
(3, 'STU002', 'Emma Johnson', 1, '2008-08-22', 'Female', 'David Johnson', 'Lisa Johnson', '456 Oak Ave, City', '555-0102', 'emma.johnson@student.edu', '2024-04-01'),
(4, 'STU003', 'Michael Brown', 3, '2007-03-10', 'Male', 'James Brown', 'Patricia Brown', '789 Pine St, City', '555-0103', 'michael.brown@student.edu', '2024-04-01'),
(5, 'STU004', 'Sarah Davis', 3, '2007-11-05', 'Female', 'William Davis', 'Jennifer Davis', '321 Elm St, City', '555-0104', 'sarah.davis@student.edu', '2024-04-01');

-- Insert sample results
INSERT INTO results (student_id, subject_id, exam_type, marks_obtained, max_marks, exam_date, academic_year, semester, created_by) VALUES 
-- John Smith (Class 10 A) results
(1, 1, 'midterm', 85.5, 100, '2024-09-15', '2024-25', 'First', 1),
(1, 2, 'midterm', 78.0, 100, '2024-09-16', '2024-25', 'First', 1),
(1, 3, 'midterm', 82.5, 100, '2024-09-17', '2024-25', 'First', 1),
(1, 5, 'midterm', 88.0, 100, '2024-09-18', '2024-25', 'First', 1),
(1, 7, 'midterm', 75.5, 100, '2024-09-19', '2024-25', 'First', 1),

-- Emma Johnson (Class 10 A) results
(2, 1, 'midterm', 92.0, 100, '2024-09-15', '2024-25', 'First', 1),
(2, 2, 'midterm', 87.5, 100, '2024-09-16', '2024-25', 'First', 1),
(2, 3, 'midterm', 89.0, 100, '2024-09-17', '2024-25', 'First', 1),
(2, 5, 'midterm', 94.5, 100, '2024-09-18', '2024-25', 'First', 1),
(2, 7, 'midterm', 86.0, 100, '2024-09-19', '2024-25', 'First', 1),

-- Michael Brown (Class 11 A) results
(3, 1, 'midterm', 79.5, 100, '2024-09-15', '2024-25', 'First', 1),
(3, 2, 'midterm', 84.0, 100, '2024-09-16', '2024-25', 'First', 1),
(3, 3, 'midterm', 77.5, 100, '2024-09-17', '2024-25', 'First', 1),
(3, 4, 'midterm', 81.0, 100, '2024-09-18', '2024-25', 'First', 1),
(3, 5, 'midterm', 85.5, 100, '2024-09-19', '2024-25', 'First', 1),
(3, 6, 'midterm', 88.0, 100, '2024-09-20', '2024-25', 'First', 1),

-- Sarah Davis (Class 11 A) results
(4, 1, 'midterm', 91.0, 100, '2024-09-15', '2024-25', 'First', 1),
(4, 2, 'midterm', 89.5, 100, '2024-09-16', '2024-25', 'First', 1),
(4, 3, 'midterm', 93.0, 100, '2024-09-17', '2024-25', 'First', 1),
(4, 4, 'midterm', 87.5, 100, '2024-09-18', '2024-25', 'First', 1),
(4, 5, 'midterm', 95.0, 100, '2024-09-19', '2024-25', 'First', 1),
(4, 6, 'midterm', 92.5, 100, '2024-09-20', '2024-25', 'First', 1);


-- Default login credentials:
-- Admin: username = admin, password = admin123
-- Students: username = student001/002/003/004, password = admin123

