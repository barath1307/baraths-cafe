CREATE DATABASE IF NOT EXISTS baraths_cafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE baraths_cafe;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NOT NULL,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS menu_items (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(140) NOT NULL,
 category VARCHAR(80) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL,
 image_url VARCHAR(500) DEFAULT NULL,
 is_available TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reservations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 booking_date DATE NOT NULL,
 booking_time TIME NOT NULL,
 guests TINYINT UNSIGNED NOT NULL,
 notes VARCHAR(500) DEFAULT NULL,
 status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_reservation_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
INSERT INTO menu_items(name,category,description,price,image_url) VALUES
('Classic Cappuccino','Coffee','Rich espresso finished with silky steamed milk.',120,'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=800'),
('Cold Coffee','Beverages','Chilled coffee blended smooth and refreshing.',140,'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=800'),
('Veg Sandwich','Quick bites','Toasted sandwich with fresh vegetables and house spread.',110,'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=800'),
('French Fries','Quick bites','Golden, crisp fries with a light seasoning.',90,'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=800'),
('Chocolate Brownie','Desserts','A warm, rich chocolate treat.',100,'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=800'),
('Masala Tea','Beverages','Comforting Indian tea brewed with warming spices.',40,'https://images.unsplash.com/photo-1576092768241-dec231879fc3?w=800');
