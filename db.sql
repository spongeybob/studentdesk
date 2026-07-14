-- StudentDesk database
-- Import this in phpMyAdmin, or run: mysql -u root -p < db.sql
-- Sample logins:  admin / admin123    |    juan / student123  (also maria, andrea)

CREATE DATABASE IF NOT EXISTS studentdesk;
USE studentdesk;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(10) NOT NULL,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    details TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    admin_note TEXT,
    date_submitted DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_updated DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

INSERT INTO users (role, name, username, password_hash, email) VALUES
('admin', 'Admin Office', 'admin', '$2b$12$nCnOzfvg.mTJ.xa0HXuPfuWRQO6rwXzzHvX3uf6UN7XU9Ibztn5Sm', 'admin@feutech.edu.ph'),
('student', 'Juan dela Cruz', 'juan', '$2b$12$agy5pLDuFNQbrMSnr5I1T.TPNeskMr6BI0xBMMgUvEZBeZ8JLNTOe', 'juan.delacruz@students.feutech.edu.ph'),
('student', 'Maria Santos', 'maria', '$2b$12$agy5pLDuFNQbrMSnr5I1T.TPNeskMr6BI0xBMMgUvEZBeZ8JLNTOe', 'maria.santos@students.feutech.edu.ph'),
('student', 'Andrea Reyes', 'andrea', '$2b$12$agy5pLDuFNQbrMSnr5I1T.TPNeskMr6BI0xBMMgUvEZBeZ8JLNTOe', 'andrea.reyes@students.feutech.edu.ph');

INSERT INTO services (name, description, is_active) VALUES
('Certificate of Enrollment', 'Official proof that the student is currently enrolled.', 1),
('Good Moral Certificate', 'Certificate of good moral character for scholarships or transfer.', 1),
('ID Replacement', 'Request a new school ID for a lost or damaged card.', 1),
('Transcript of Records', 'Official copy of grades and academic record.', 1),
('Subject Add/Drop Form', 'Form for adding or dropping a subject during enrollment.', 1),
('Library Clearance', 'Clearance confirming no pending books or fines.', 0);

INSERT INTO requests (user_id, service_id, details, status, admin_note, date_submitted, date_updated) VALUES
(2, 1, 'Need 2 copies for my scholarship application.', 'Pending', NULL, '2025-06-20 09:14:00', NULL),
(3, 3, 'Lost my ID last week.', 'In Process', 'Processing with the registrar.', '2025-06-19 13:40:00', '2025-06-21 10:05:00'),
(4, 2, 'For my transfer requirements.', 'Ready', 'You may claim it at registrar window 3.', '2025-06-18 11:00:00', '2025-06-22 15:20:00'),
(2, 4, 'For my board exam application.', 'Released', 'Released and received by the student.', '2025-06-10 08:30:00', '2025-06-17 14:00:00'),
(3, 5, 'Wrong section, I need to transfer.', 'Rejected', 'Add/drop period is already closed.', '2025-06-12 16:25:00', '2025-06-13 09:00:00');
