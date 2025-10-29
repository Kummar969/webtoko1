CREATE DATABASE IF NOT EXISTS toko_gaming CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE toko_gaming;


-- users
CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
fullname VARCHAR(255) DEFAULT '',
role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- products
CREATE TABLE products (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
description TEXT,
price INT NOT NULL,
stock INT NOT NULL DEFAULT 0,
image VARCHAR(255) DEFAULT '',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- orders
CREATE TABLE orders (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
total INT NOT NULL,
status ENUM('pending','paid','shipped','done') DEFAULT 'pending',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- order items
CREATE TABLE order_items (
id INT AUTO_INCREMENT PRIMARY KEY,
order_id INT NOT NULL,
product_id INT NOT NULL,
qty INT NOT NULL,
price INT NOT NULL,
FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- seed admin
INSERT INTO users (username, password, fullname, role) VALUES (
'admin',
-- password: Admin123!
'$2y$10$6wJK0YJZg6i6qgqVQ1w3xe1Z2mG1Jxg1K6Q0QJp3hVYvQx7Y9a1S6',
'Administrator', 'admin'
);


-- sample products
INSERT INTO products (title, description, price, stock) VALUES
('Controller PS5 Wireless', 'Stick PS5 wireless ergonomic', 850000, 10),
('Monitor 24 inch 144Hz', 'Monitor gaming 24" 144Hz FHD', 2200000, 5),
('Keyboard Mechanical RGB', 'Keyboard mekanikal switch red + RGB', 650000, 8),
('Mouse Gaming Wired', 'Mouse gaming 6 tombol DPI adjustable', 250000, 15);