CREATE DATABASE IF NOT EXISTS wphi_enrollment_db;
USE wphi_enrollment_db;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Admin', 'Student') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Courses Table
CREATE TABLE IF NOT EXISTS courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(150) NOT NULL,
    category ENUM('College', 'Senior High Strand', 'Senior High TVL') NOT NULL
);

-- 3. Students Table
CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lrn VARCHAR(20) UNIQUE,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    middlename VARCHAR(50),
    gender ENUM('Male', 'Female', 'Other'),
    birthdate DATE,
    birth_place VARCHAR(150),
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    guardian_name VARCHAR(100),
    address TEXT,
    contact_number VARCHAR(15),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Sections Table
CREATE TABLE IF NOT EXISTS sections (
    section_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    section_name VARCHAR(100) NOT NULL,
    year_level VARCHAR(20) NOT NULL,
    adviser VARCHAR(100),
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- 5. Enrollments Table
CREATE TABLE IF NOT EXISTS enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    section_id INT DEFAULT NULL,
    academic_year VARCHAR(20) NOT NULL,
    year_level VARCHAR(20) NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    date_enrolled TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    report_card_path VARCHAR(255),
    good_moral_path VARCHAR(255),
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES sections(section_id) ON DELETE SET NULL
);

-- 6. Subjects Table
CREATE TABLE IF NOT EXISTS subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    subject_name VARCHAR(100) NOT NULL,
    year_level VARCHAR(20) NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
);

-- Insert Default Admin (Password: admin123)
-- Hash: $2y$10$YAu8pr1XvaLsNnbYoZIo/.UQYg/3Dkx6Ti29s68DvSunXcjbloNxm
INSERT IGNORE INTO users (username, email, password, role) VALUES ('admin', 'admin@wphii.edu.ph', '$2y$10$YAu8pr1XvaLsNnbYoZIo/.UQYg/3Dkx6Ti29s68DvSunXcjbloNxm', 'Admin');

-- Clear existing courses for fresh start
DELETE FROM courses;

-- Insert College Courses
INSERT INTO courses (course_code, course_name, category) VALUES 
('ACT', 'Associate of Computer Technology', 'College'),
('BSIT', 'Bachelor of Science in Information Technology', 'College'),
('BSCS', 'Bachelor of Science in Computer Science', 'College'),
('BSIS', 'Bachelor of Science in Information Systems', 'College'),
('BSBA', 'Bachelor of Science in Business Administration', 'College'),
('BSED', 'Bachelor of Secondary Education', 'College'),
('BEED', 'Bachelor of Elementary Education', 'College'),
('BAELS', 'Bachelor of Arts in English Language Studies', 'College'),
('BTVTED', 'Bachelor of Technical-Vocational Teacher Education', 'College'),
('BSA', 'Bachelor of Science in Accountancy', 'College'),
('BSOA', 'Bachelor of Science in Office Administration', 'College'),
('BSCRIM', 'Bachelor of Science in Criminology', 'College'),
('BSHRM', 'Bachelor of Science in Hotel and Restaurant Management', 'College'),
('BSHM', 'Bachelor of Science in Hospitality Management', 'College'),
('BSTM', 'Bachelor of Science in Tourism Management', 'College'),
('BSN', 'Bachelor of Science in Nursing', 'College'),
('BSPSYCH', 'Bachelor of Science in Psychology', 'College');

-- Insert SHS Strands
INSERT INTO courses (course_code, course_name, category) VALUES 
('ABM', 'Accountancy, Business and Management', 'Senior High Strand'),
('STEM', 'Science, Technology, Engineering and Mathematics', 'Senior High Strand'),
('HUMSS', 'Humanities and Social Sciences', 'Senior High Strand'),
('GAS', 'General Academic Strand', 'Senior High Strand'),
('TVL-ICT', 'Technical-Vocational-Livelihood - ICT', 'Senior High TVL'),
('TVL-HE', 'Technical-Vocational-Livelihood - Home Economics', 'Senior High TVL'),
('TVL-IA', 'Technical-Vocational-Livelihood - Industrial Arts', 'Senior High TVL'),
('ADT', 'Arts and Design Track', 'Senior High Strand'),
('SMAW', 'Shielded Metal Arc Welding (NCII)', 'Senior High TVL'),
('CSS', 'Computer Systems Servicing (NCII)', 'Senior High TVL'),
('EIM', 'Electrical Installation and Maintenance (NCII)', 'Senior High TVL'),
('AS', 'Automotive Servicing (NCII)', 'Senior High TVL'),
('COOKERY', 'Cookery (NCII)', 'Senior High TVL'),
('BREAD', 'Bread and Pastry Production (NCII)', 'Senior High TVL');
