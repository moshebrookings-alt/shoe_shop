CREATE DATABASE IF NOT EXISTS shoe_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shoe_shop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'buyer') NOT NULL DEFAULT 'buyer'
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    size VARCHAR(20) NOT NULL,
    image VARCHAR(255) DEFAULT ''
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Администратор: admin@example.com / admin123
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@example.com', '$2y$10$wH6YBwA89VoqW2J1pW1iCOpb.PxhaFZZZ6YBqYoESyqIBtGmfLiJq', 'admin')
ON DUPLICATE KEY UPDATE email=email;

INSERT INTO products (title, description, price, size, image) VALUES
('Nike Air Classic', 'Удобные кроссовки для повседневной носки.', 4990.00, '42', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500'),
('Adidas Street', 'Спортивная обувь для города.', 5790.00, '41', 'https://images.unsplash.com/photo-1515955656352-a1fa3ffcd111?w=500'),
('Puma Runner', 'Легкие кроссовки для прогулок и тренировок.', 4590.00, '43', 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=500');
