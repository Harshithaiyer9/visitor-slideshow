
-- Create the project database
CREATE DATABASE IF NOT EXISTS visitor_slideshow;

-- Select the database
USE visitor_slideshow;


-- Table 1: Stores visitor information
CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    token_hash VARCHAR(64) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Table 2: Stores photographs uploaded by visitors
CREATE TABLE photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT NOT NULL,
    photo_path VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_size INT NOT NULL,
    consent_given TINYINT(1) NOT NULL DEFAULT 1,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (visitor_id)
        REFERENCES visitors(id)
        ON DELETE CASCADE
);


-- Sample visitor records
INSERT INTO visitors (name, email) VALUES
('Ram', 'ram@example.com'),
('Krishna', 'krishna@example.com'),
('Sita', 'sita@example.com');
