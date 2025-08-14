-- Create database
CREATE DATABASE IF NOT EXISTS tastelee_db;
USE tastelee_db;

-- Create menu_items table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    category VARCHAR(50),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    delivery_date DATETIME NOT NULL,
    order_type ENUM('delivery', 'pickup') NOT NULL,
    delivery_address TEXT,
    payment_mode ENUM('cash', 'gcash', 'bank_transfer') NOT NULL,
    payment_details TEXT,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Processing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

-- Create contact_messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert menu items
INSERT INTO menu_items (name, description, price, category) VALUES
-- BARS & COOKIES
('Flat Cookies', 'Classic flat cookies', 50.00, 'Bars & Cookies'),
('Hundred-gram Cookies', 'Traditional hundred-gram cookies', 100.00, 'Bars & Cookies'),
('Revel Bars', 'Chocolate and oatmeal bars', 60.00, 'Bars & Cookies'),
('Caramel Bars', 'Sweet caramel bars', 60.00, 'Bars & Cookies'),
('Food for the Gods', 'Rich date and walnut bars', 70.00, 'Bars & Cookies'),
('Coconut Macaroons', 'Coconut macaroons', 50.00, 'Bars & Cookies'),
('Brownies w/sliced almonds', 'Rich chocolate brownies with almonds', 65.00, 'Bars & Cookies'),

-- CAKES
('Blueberry Cake', 'Moist blueberry cake', 450.00, 'Cakes'),
('Mango Supreme', 'Fresh mango cake', 500.00, 'Cakes'),
('Banana-walnut Cake', 'Classic banana cake with walnuts', 450.00, 'Cakes'),
('Choco-caramel Cake', 'Chocolate cake with caramel', 500.00, 'Cakes'),
('Brazo de Mercedez', 'Classic Filipino meringue roll', 550.00, 'Cakes'),
('Sans Rival', 'Classic Filipino layered cake', 600.00, 'Cakes'),
('Choco-holia Cake', 'Rich chocolate cake', 500.00, 'Cakes'),
('Yema Cake', 'Classic Filipino yema cake', 450.00, 'Cakes'),
('Classic Banana Muffins', 'Traditional banana muffins', 35.00, 'Cakes'),
('Banana Cream Cheese Muffins', 'Banana muffins with cream cheese', 40.00, 'Cakes'),

-- PASTA
('Creamy Lasagna', 'Classic lasagna with creamy sauce', 220.00, 'Pasta'),
('Baked Spaghetti', 'Baked spaghetti with meat sauce', 200.00, 'Pasta'),
('Baked Macaroni', 'Baked macaroni with cheese', 200.00, 'Pasta'),
('Tuna Carbonara', 'Creamy pasta with tuna', 180.00, 'Pasta'),

-- SANDWICH
('Cheese Pimiento Sandwich', 'Classic cheese pimiento sandwich', 80.00, 'Sandwich'),
('Tuna Sandwich', 'Fresh tuna sandwich', 85.00, 'Sandwich'),
('Chicken Sandwich', 'Grilled chicken sandwich', 90.00, 'Sandwich'),
('Ham & Cheese SW', 'Classic ham and cheese sandwich', 85.00, 'Sandwich'),
('Chicken & Egg Overload Sandwich', 'Loaded chicken and egg sandwich', 100.00, 'Sandwich'),

-- CUSTOMIZED CAKES
('Customized Cake', 'Customized cakes start at P800.00, with the final price varying based on the design, size, flavor, toppers, and other details', 800.00, 'Customized Cakes');

-- Add indexes for better performance
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_delivery_date ON orders(delivery_date);
CREATE INDEX idx_order_items_order_id ON order_items(order_id); 