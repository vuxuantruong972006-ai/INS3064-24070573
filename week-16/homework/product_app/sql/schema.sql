-- Vu Xuan Truong | 24070573 | Homework 15
-- Create a separate database without deleting other homework data.
CREATE DATABASE IF NOT EXISTS product_app_hw15 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_app_hw15;
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT chk_product_price CHECK (price > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Sample records enable pagination immediately.
INSERT IGNORE INTO categories (id,name,description) VALUES
(1,'Electronics','Electronic accessories'),(2,'Books','Books and study materials'),(3,'Office','Office supplies'),(4,'Home','Home accessories');
INSERT IGNORE INTO products (id,name,description,price,category_id) VALUES
(1,'Wireless Mouse','Compact wireless mouse',15.90,1),
(2,'USB Keyboard','Full size keyboard',25.00,1),
(3,'PHP Handbook','Introduction to PHP',18.50,2),
(4,'SQL Basics','Database guide',20.00,2),
(5,'Notebook','A5 lined notebook',4.50,3),
(6,'Desk Lamp','LED desk lamp',29.90,4),
(7,'USB Cable','USB charging cable',6.00,1),
(8,'Web Design Guide','HTML and CSS reference',22.00,2),
(9,'Pen Set','Set of five pens',5.00,3),
(10,'Coffee Mug','Ceramic mug',8.50,4),
(11,'Headphones','Wired headphones',35.00,1),
(12,'Laptop Stand','Adjustable stand',32.00,3),
(13,'Python Guide','Programming for beginners',21.00,2),
(14,'Desk Organizer','Storage for stationery',12.00,3),
(15,'Water Bottle','Reusable bottle',10.00,4);

-- User accounts and hashed persistent login tokens.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL UNIQUE,
    remember_expires DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
