CREATE DATABASE IF NOT EXISTS dms;

USE dms;

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(255),
    role VARCHAR(50),
    status VARCHAR(50)

);

CREATE TABLE drivers (

    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    phone VARCHAR(100),
    vehicle VARCHAR(100),
    status VARCHAR(50)

);

CREATE TABLE deliveries (

    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_number VARCHAR(100),
    customer_name VARCHAR(100),
    address TEXT,
    driver_id INT,
    status VARCHAR(50),
    delivery_date DATE

);

INSERT INTO users(username,password,role,status)

VALUES

('admin',MD5('admin123'),'admin','active');

INSERT INTO drivers(name,phone,vehicle,status)

VALUES

('Juan Dela Cruz','09123456789','Motorcycle','Available');

INSERT INTO users(username,password,role,status)

VALUES

('dispatcher',MD5('123456'),'dispatcher','active'),
('rider',MD5('123456'),'rider','active'),
('manager',MD5('123456'),'manager','active');

ALTER TABLE deliveries

ADD COLUMN receiver_name VARCHAR(100),
ADD COLUMN contact_number VARCHAR(100),
ADD COLUMN signature VARCHAR(255),
ADD COLUMN proof_photo VARCHAR(255),
ADD COLUMN delivery_time DATETIME;

