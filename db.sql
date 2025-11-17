-- Step 1: Create Database
CREATE DATABASE IF NOT EXISTS mbbs_app
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Step 2: Use Database
USE mbbs_app;

-- Step 3: Create Applicants Table
CREATE TABLE IF NOT EXISTS applicants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  dob DATE NOT NULL,
  gender ENUM('Male', 'Female', 'Other') NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  address TEXT,
  city VARCHAR(100),
  state VARCHAR(100),
  zipcode VARCHAR(20),
  category ENUM('General', 'OBC', 'SC', 'ST', 'EWS', 'Other') DEFAULT 'General',
  qualification VARCHAR(255),
  percentage DECIMAL(5,2),
  submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
