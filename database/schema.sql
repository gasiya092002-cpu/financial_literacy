-- CREATE DATABASE
CREATE DATABASE IF NOT EXISTS finance_db;
USE finance_db;

-- =========================
-- USERS TABLE
-- =========================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- TOPICS TABLE
-- =========================
CREATE TABLE IF NOT EXISTS topics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- BLOGS TABLE
-- =========================
CREATE TABLE IF NOT EXISTS blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- COURSES TABLE
-- =========================
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- PROGRESS TABLE
-- =========================
CREATE TABLE IF NOT EXISTS progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    topic_id INT,
    status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (topic_id) REFERENCES topics(id) ON DELETE CASCADE
);

-- =========================
-- EXPENSES TABLE
-- =========================
CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(100),
    amount DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =========================
-- CONTACT TABLE
-- =========================
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- INSERT SAMPLE DATA
-- =========================

-- USERS
INSERT INTO users (name, email, password) VALUES
('Test User', 'test@example.com', '123456'),
('Asiya', 'asiya@email.com', '123456');

-- TOPICS
INSERT INTO topics (title, content) VALUES
('Budgeting', 'Learn how to manage your income and expenses effectively.'),
('Saving', 'Understand saving techniques and importance of emergency funds.'),
('Investing', 'Basics of investing and wealth creation.');

-- BLOGS
INSERT INTO blogs (title, content) VALUES
('5 Smart Saving Tips', 'Track your expenses and reduce unnecessary spending.'),
('Avoid Debt Traps', 'Use credit wisely and avoid high-interest loans.');

-- COURSES
INSERT INTO courses (title, description) VALUES
('Beginner Finance', 'Learn basic financial concepts step by step'),
('Advanced Investing', 'Deep understanding of stock market and investments');

-- PROGRESS
INSERT INTO progress (user_id, topic_id, status) VALUES
(1, 1, 'completed'),
(1, 2, 'in-progress'),
(2, 1, 'completed');

-- EXPENSES
INSERT INTO expenses (user_id, title, amount) VALUES
(1, 'Food', 500.00),
(1, 'Transport', 300.00),
(2, 'Shopping', 1200.00);

-- CONTACT
INSERT INTO contacts (name, email, message) VALUES
('Rahul', 'rahul@email.com', 'This website is very helpful!'),
('Asiya', 'asiya@email.com', 'Great financial learning platform!');