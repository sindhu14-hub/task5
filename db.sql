CREATE DATABASE elearning;
USE elearning;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(100) UNIQUE,
 password VARCHAR(255),
 otp VARCHAR(10),
 verified TINYINT DEFAULT 0,
 role ENUM('admin','student') DEFAULT 'student'
);

CREATE TABLE courses (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(150),
 description TEXT,
 instructor VARCHAR(100),
 price DECIMAL(10,2),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE enrollments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 course_id INT,
 date_enrolled TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (course_id) REFERENCES courses(id)
);
