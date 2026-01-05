CREATE DATABASE ldms;
USE ldms;

-- Authors
CREATE TABLE authors (
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Books
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150),
    author_id INT,
    category VARCHAR(50),
    available_copies INT,
    FOREIGN KEY (author_id) REFERENCES authors(author_id)
);

-- Students
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    department VARCHAR(50),
    year INT
);

-- Donations
CREATE TABLE donations (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    donor_name VARCHAR(100),
    book_title VARCHAR(150),
    donation_date DATE
);

-- Bestsellers
CREATE TABLE bestsellers (
    bestseller_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT,
    sales_count INT,
    FOREIGN KEY (book_id) REFERENCES books(book_id)
);
