CREATE DATABASE bakery_db;
USE bakery_db;

CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    birthday DATE NULL
);

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(500) NOT NULL
);

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) NOT NULL,
    grand_total DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);

CREATE TABLE order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    qty INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
);

INSERT INTO products (product_name, category, price, image) VALUES
('Birthday Cake', 'Cake', 650, 'https://placehold.co/600x400?text=Birthday+Cake'),
('Glass Cake', 'Cake', 750, 'https://placehold.co/600x400?text=Glass+Cake'),
('Cupcake', 'Cupcake', 80, 'https://placehold.co/600x400?text=Cupcake'),
('Swiss Roll', 'Roll', 180, 'https://placehold.co/600x400?text=Swiss+Roll'),
('Brownie', 'Brownie', 120, 'https://placehold.co/600x400?text=Brownie'),
('Donut', 'Donut', 90, 'https://placehold.co/600x400?text=Donut'),
('Pastry', 'Pastry', 110, 'https://placehold.co/600x400?text=Pastry'),
('Cookie', 'Cookie', 60, 'https://placehold.co/600x400?text=Cookie');