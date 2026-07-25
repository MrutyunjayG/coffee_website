
-- Create database
CREATE DATABASE IF NOT EXISTS cafe_lovin;
USE cafe_lovin;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    lastName VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    state VARCHAR(50) NOT NULL,
    city VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    nationality VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Menu table
CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(15) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    delivery_type ENUM('pickup', 'delivery') NOT NULL,
    delivery_address TEXT NOT NULL,
    status ENUM('pending', 'accepted', 'preparing', 'ready', 'completed', 'rejected') DEFAULT 'pending',
    payment_status ENUM('unpaid', 'paid', 'failed', 'refunded') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (userId) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    orderId INT NOT NULL,
    itemId INT NOT NULL,
    itemName VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    totalPrice DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (orderId) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (itemId) REFERENCES menu(id) ON DELETE CASCADE
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    orderId INT NOT NULL,
    userId INT NOT NULL,
    card_number VARCHAR(20) NOT NULL,
    card_name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'completed',
    transaction_id VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (orderId) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (userId) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample menu items
INSERT INTO menu (name, price, category, description) VALUES
('Espresso', 200.00, 'Coffee', 'Strong and concentrated coffee'),
('Cappuccino', 400.00, 'Coffee', 'Espresso with steamed milk foam'),
('Latte', 350.00, 'Coffee', 'Espresso with steamed milk'),
('Americano', 220.00, 'Coffee', 'Espresso with hot water'),
('Mocha', 380.00, 'Coffee', 'Chocolate-flavored coffee'),
('Iced Coffee', 250.00, 'Cold', 'Chilled coffee with ice'),
('Cold Brew', 280.00, 'Cold', 'Slow-steeped cold coffee'),
('Frappuccino', 320.00, 'Cold', 'Blended iced coffee drink'),
('Green Tea', 180.00, 'Tea', 'Traditional Japanese green tea'),
('Chai Latte', 280.00, 'Tea', 'Spiced tea with steamed milk'),
('Matcha Latte', 350.00, 'Tea', 'Green tea powder with milk'),
('Earl Grey', 200.00, 'Tea', 'Bergamot-flavored black tea'),
('Hot Chocolate', 220.00, 'Other', 'Rich chocolate drink'),
('Croissant', 150.00, 'Food', 'Buttery French pastry'),
('Blueberry Muffin', 120.00, 'Food', 'Fresh blueberry muffin'),
('Chocolate Chip Cookie', 80.00, 'Food', 'Classic cookie with chocolate chips');

-- Create indexes for better performance
CREATE INDEX idx_orders_user_id ON orders(userId);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_payment_status ON orders(payment_status);
CREATE INDEX idx_order_items_order_id ON order_items(orderId);
CREATE INDEX idx_payments_order_id ON payments(orderId);
CREATE INDEX idx_payments_user_id ON payments(userId);
CREATE INDEX idx_menu_category ON menu(category);