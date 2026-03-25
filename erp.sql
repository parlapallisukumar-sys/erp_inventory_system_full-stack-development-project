
CREATE DATABASE erp_inventory;
USE erp_inventory;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password VARCHAR(50),
role VARCHAR(20)
);

INSERT INTO users VALUES
(1,'admin','123','admin'),
(2,'staff','123','staff');

CREATE TABLE products(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
category VARCHAR(100),
price DOUBLE,
stock INT
);

CREATE TABLE orders(
id INT AUTO_INCREMENT PRIMARY KEY,
product_id INT,
quantity INT,
total DOUBLE,
order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
