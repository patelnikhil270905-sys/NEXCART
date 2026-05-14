-- E-Shop Plus Database Schema
CREATE DATABASE IF NOT EXISTS eshop_plus;
USE eshop_plus;

-- 1. Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- 2. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    category_id INT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- 4. Cart Table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 5. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_id VARCHAR(255), -- Razorpay Payment ID
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert Default Admin (Password: admin123)
-- Hash: $2y$10$8Q29ZKhT0Xm5C7dO7/Y8U.yO0z5I4.N6Q0Y2q8S6K7m6k.Ue0n4z0Y8U. (Sample hash for 'admin123')
INSERT INTO users (name, email, password, role) 
VALUES ('System Admin', 'admin@eshop.com', '$2y$10$nS7pXpE3o9Yj/W9z6oUuG.uN9Z0A1jR6f8vK0E1X5vS8z6XoYx.oW', 'admin');

-- Insert Sample Categories
INSERT INTO categories (name) VALUES ('Electronics'), ('Clothing'), ('Home & Kitchen'), ('Books');

-- Insert Sample Products
INSERT INTO products (title, description, price, stock, category_id, image) VALUES
('iPhone 15 Pro', 'Latest iPhone with Titanium design.', 999.99, 50, 1, 'iphone15.jpg'),
('MacBook Air M2', 'Powerful and portable laptop.', 1299.00, 30, 1, 'macbook.jpg'),
('Nike Air Max', 'Comfortable running shoes.', 120.00, 100, 2, 'nike.jpg');
