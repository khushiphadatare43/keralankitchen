-- Create Keralan Kitchen Database
CREATE DATABASE IF NOT EXISTS keralan_kitchen;
USE keralan_kitchen;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    address VARCHAR(255),
    city VARCHAR(100),
    gender VARCHAR(20),
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Menu Items Table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(8, 2) NOT NULL,
    category VARCHAR(50),
    image_path VARCHAR(255),
    is_available TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    delivery_address VARCHAR(255),
    contact_number VARCHAR(15),
    payment_mode VARCHAR(50),
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order Items Table (for storing individual items in an order)
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(8, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
);

-- Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    user_id INT,
    amount DECIMAL(10, 2) NOT NULL,
    payment_mode VARCHAR(50),
    transaction_id VARCHAR(100),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'Completed',
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Feedback Table
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_id INT,
    rating INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL
);

-- Cart Table (for session-based or persistent carts)
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(255),
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- Sample Menu Items
INSERT INTO menu_items (name, description, price, category, image_path, is_available) VALUES
('Appam', 'Soft and fluffy rice cake served with stew', 80, 'Breakfast', 'images/appam.jpg', 1),
('Puttu & Kadala', 'Steamed rice cake with chickpea curry', 120, 'Breakfast', 'images/puttu.jpg', 1),
('Dosa', 'Crispy rice and lentil crepe with sambar and chutney', 100, 'Breakfast', 'images/dosa.jpg', 1),
('Idli', 'Steamed rice cake with sambar and coconut chutney', 60, 'Breakfast', 'images/idli.jpg', 1),
('Biryani', 'Fragrant rice dish with meat and spices', 250, 'Main Course', 'images/biryani.jpg', 1),
('Chicken Curry', 'Tender chicken in rich spiced curry', 200, 'Main Course', 'images/chicken_curry.jpg', 1),
('Fish Curry', 'Fresh fish in coconut and spiced gravy', 220, 'Main Course', 'images/fish_curry.jpg', 1),
('Vegetable Stew', 'Mixed vegetables in coconut milk', 150, 'Vegetarian', 'images/veg_stew.jpg', 1),
('Samosa', 'Crispy pastry with spiced potato filling', 40, 'Appetizer', 'images/samosa.jpg', 1),
('Pakora', 'Fried vegetable fritters', 60, 'Appetizer', 'images/pakora.jpg', 1),
('Mango Lassi', 'Refreshing mango yogurt drink', 80, 'Beverage', 'images/mango_lassi.jpg', 1),
('Gulab Jamun', 'Sweet fried milk solids in sugar syrup', 100, 'Dessert', 'images/gulab_jamun.jpg', 1);
