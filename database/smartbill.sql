-- SmartBill POS System Database
-- Complete database structure with sample data

CREATE DATABASE IF NOT EXISTS smartbill;
USE smartbill;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role_id INT,
    theme_preference VARCHAR(20) DEFAULT 'blue',
    dark_mode BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Roles table
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Role permissions table
CREATE TABLE role_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT,
    permission VARCHAR(50) NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
);

-- Products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    cost_price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    min_stock INT DEFAULT 5,
    category VARCHAR(100),
    barcode VARCHAR(100) UNIQUE,
    qr_code VARCHAR(100) UNIQUE,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Customers table
CREATE TABLE customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Invoices table
CREATE TABLE invoices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    customer_id INT,
    user_id INT,
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    tax DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(20) DEFAULT 'cash',
    status VARCHAR(20) DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Invoice items table
CREATE TABLE invoice_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    invoice_id INT,
    product_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Settings table
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Notifications table
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(20) DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample roles
INSERT INTO roles (role_name, description) VALUES
('Admin', 'Full system access'),
('Manager', 'Management access without user management'),
('Cashier', 'Invoice and sales access only'),
('Stock Manager', 'Product and inventory management');

-- Insert role permissions
INSERT INTO role_permissions (role_id, permission) VALUES
-- Admin permissions
(1, 'dashboard'), (1, 'products'), (1, 'invoices'), (1, 'customers'), (1, 'reports'), (1, 'users'), (1, 'settings'),
-- Manager permissions
(2, 'dashboard'), (2, 'products'), (2, 'invoices'), (2, 'customers'), (2, 'reports'),
-- Cashier permissions
(3, 'dashboard'), (3, 'invoices'), (3, 'customers'),
-- Stock Manager permissions
(4, 'dashboard'), (4, 'products'), (4, 'reports');

-- Insert sample users
INSERT INTO users (username, email, password, full_name, role_id, theme_preference) VALUES
('admin', 'admin@smartbill.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 1, 'blue'),
('manager', 'manager@smartbill.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Store Manager', 2, 'green'),
('cashier', 'cashier@smartbill.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Cashier Staff', 3, 'purple');

-- Insert sample products
INSERT INTO products (name, description, cost_price, sale_price, stock, min_stock, category, barcode) VALUES
('Coca Cola 500ml', 'Refreshing soft drink', 15.00, 25.00, 100, 10, 'Beverages', '1234567890123'),
('Lays Chips Original', 'Crispy potato chips', 20.00, 35.00, 50, 5, 'Snacks', '1234567890124'),
('Bread Loaf', 'Fresh white bread', 25.00, 40.00, 30, 5, 'Bakery', '1234567890125'),
('Milk 1L', 'Fresh whole milk', 30.00, 50.00, 20, 3, 'Dairy', '1234567890126'),
('Apple iPhone 15', 'Latest smartphone', 45000.00, 55000.00, 5, 1, 'Electronics', '1234567890127'),
('Samsung Galaxy S24', 'Android smartphone', 40000.00, 50000.00, 3, 1, 'Electronics', '1234567890128'),
('Nike Air Max', 'Running shoes', 5000.00, 7000.00, 15, 2, 'Footwear', '1234567890129'),
('Adidas T-Shirt', 'Cotton t-shirt', 800.00, 1200.00, 25, 5, 'Clothing', '1234567890130');

-- Insert sample customers
INSERT INTO customers (name, phone, email, address) VALUES
('John Doe', '+1234567890', 'john@example.com', '123 Main St, City'),
('Jane Smith', '+1234567891', 'jane@example.com', '456 Oak Ave, City'),
('Mike Johnson', '+1234567892', 'mike@example.com', '789 Pine Rd, City'),
('Sarah Wilson', '+1234567893', 'sarah@example.com', '321 Elm St, City');

-- Insert sample settings
INSERT INTO settings (setting_key, setting_value) VALUES
('company_name', 'SmartBill POS'),
('company_address', '123 Business St, City'),
('company_phone', '+1-234-567-8900'),
('company_email', 'info@smartbill.com'),
('tax_rate', '10'),
('currency', 'USD'),
('invoice_prefix', 'INV-'),
('low_stock_threshold', '5');

-- Insert sample invoices
INSERT INTO invoices (invoice_number, customer_id, user_id, subtotal, discount, tax, total, payment_method) VALUES
('INV-001', 1, 1, 100.00, 5.00, 9.50, 104.50, 'cash'),
('INV-002', 2, 2, 150.00, 0.00, 15.00, 165.00, 'card'),
('INV-003', 3, 1, 75.00, 10.00, 6.50, 71.50, 'cash');

-- Insert sample invoice items
INSERT INTO invoice_items (invoice_id, product_id, quantity, unit_price, total_price) VALUES
(1, 1, 4, 25.00, 100.00),
(2, 2, 2, 35.00, 70.00),
(2, 3, 2, 40.00, 80.00),
(3, 4, 1, 50.00, 50.00),
(3, 1, 1, 25.00, 25.00);
