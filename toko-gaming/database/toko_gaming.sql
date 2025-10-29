-- =========================================================
-- DATABASE: toko_gaming
-- =========================================================
CREATE DATABASE IF NOT EXISTS toko_gaming;
USE toko_gaming;

-- =========================================================
-- TABLE: users
-- Menyimpan data login admin & pelanggan
-- =========================================================
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'customer') DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh akun awal
INSERT INTO users (username, password, role) VALUES
('admin', MD5('admin123'), 'admin'),
('pelanggan1', MD5('pelanggan123'), 'customer'),
('gamer', MD5('gamer123'), 'customer');

-- =========================================================
-- TABLE: products
-- Menyimpan daftar produk alat gaming
-- =========================================================
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT DEFAULT 0,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh produk awal
INSERT INTO products (title, description, price, stock, image) VALUES
('Stick PS5 DualSense', 'Stick original DualSense untuk PS5 dengan haptic feedback.', 1200000, 15, 'stick_ps5.jpg'),
('Monitor Gaming 27" 165Hz', 'Monitor 27 inci full HD, refresh rate 165Hz.', 2800000, 10, 'monitor_27.jpg'),
('Keyboard Mechanical RGB', 'Keyboard mechanical switch blue dengan pencahayaan RGB.', 850000, 25, 'keyboard_rgb.jpg'),
('Mouse Gaming Logitech G Pro', 'Mouse wireless gaming super ringan dan responsif.', 950000, 20, 'mouse_gpro.jpg'),
('Headset Gaming Razer Kraken', 'Headset surround sound dengan mic noise-cancelling.', 1150000, 12, 'headset_razer.jpg');

-- =========================================================
-- TABLE: orders
-- Menyimpan pesanan pelanggan
-- =========================================================
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status ENUM('pending','paid','shipped','completed') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =========================================================
-- TABLE: order_items
-- Menyimpan detail produk dalam setiap pesanan
-- =========================================================
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =========================================================
-- VIEW: order_summary
-- Menampilkan ringkasan struk pesanan
-- =========================================================
CREATE VIEW order_summary AS
SELECT 
  o.id AS order_id,
  u.username,
  p.title AS product_name,
  oi.quantity,
  oi.price,
  (oi.quantity * oi.price) AS subtotal,
  o.total,
  o.status,
  o.created_at
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN users u ON o.user_id = u.id
JOIN products p ON p.id = oi.product_id;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(255),
  price DECIMAL(12,2),
  quantity INT,
  subtotal DECIMAL(12,2),
  FOREIGN KEY (order_id) REFERENCES orders(id)
);
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  description TEXT,
  price DECIMAL(12,2),
  stock INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  total DECIMAL(12,2),
  created_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  product_name VARCHAR(255),
  price DECIMAL(12,2),
  quantity INT,
  subtotal DECIMAL(12,2),
  FOREIGN KEY (order_id) REFERENCES orders(id)
);
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100),
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'customer') DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT DEFAULT 0,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(255),
  price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);
ALTER TABLE products ADD COLUMN image VARCHAR(255) NULL AFTER price;
