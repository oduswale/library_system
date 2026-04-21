CREATE DATABASE IF NOT EXISTS library_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE library_db;

-- USERS
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- COURSES
CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- BOOKS
CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NOT NULL,
  course_id INT NOT NULL,
  quantity INT DEFAULT 1,
  available INT DEFAULT 1,
  file_path VARCHAR(255) DEFAULT NULL,
  price DECIMAL(10,2) DEFAULT 0.00,
  is_for_sale TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- BORROW RECORDS
CREATE TABLE borrow_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  borrow_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  return_date DATETIME DEFAULT NULL,
  status ENUM('borrowed','returned') NOT NULL DEFAULT 'borrowed',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- DEFAULT DATA
INSERT INTO users (name, email, password, role)
VALUES (
  'Admin',
  'admin@library.test',
  '$2y$10$YpF1r8XkzZQ3j6y1qX2kH.Ox5G6JkK6vZpQkq0l1K8b9wQ2z4uOeK',
  'admin'
);

INSERT INTO courses (course_name) VALUES
('Computer Science'),
('Information Technology'),
('Mathematics'),
('Business Administration');

INSERT INTO books (title, author, course_id, quantity, available) VALUES
('Principles of PHP', 'Jane Doe', 1, 3, 3),
('Intro to Databases', 'John Smith', 1, 2, 2),
('Business Management Basics', 'Amy Brown', 4, 4, 4);