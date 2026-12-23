CREATE DATABASE IF NOT EXISTS shop CHARACTER SET utf8mb4; USE shop;
CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, price INT NOT NULL, description TEXT, image VARCHAR(500));
CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), phone VARCHAR(20), address VARCHAR(255), total INT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT, product_name VARCHAR(150), price INT, qty INT, FOREIGN KEY (order_id) REFERENCES orders(id));
CREATE TABLE admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE, password VARCHAR(255));
INSERT INTO products (name,price,description,image) VALUES ('Wi-Fi router',150000,'Dual band home router.',''),('Cat6 cable, 20 m',35000,'Ready-made network cable.',''),('USB flash drive 64 GB',28000,'Fast USB 3.0 drive.','');
