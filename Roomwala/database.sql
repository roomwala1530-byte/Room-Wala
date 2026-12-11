-- Roomwala: PG / Rental Room Booking System
-- Import this file via phpMyAdmin or: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS roomwala_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE roomwala_db;

-- Drop existing tables so this script can be re-run safely (children first)
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admin;

-- ----------------------------
-- Users (customers)
-- ----------------------------
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------
-- Rooms
-- ----------------------------
CREATE TABLE rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(120) NOT NULL,
    room_type ENUM('single','double','shared','family') NOT NULL DEFAULT 'single',
    price_per_month DECIMAL(10,2) NOT NULL,
    deposit DECIMAL(10,2) DEFAULT 0,
    gender_preference ENUM('any','male','female','co-ed') NOT NULL DEFAULT 'any',
    address VARCHAR(255) DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    amenities TEXT DEFAULT NULL,
    description TEXT DEFAULT NULL,
    total_units INT NOT NULL DEFAULT 1,
    image VARCHAR(255) DEFAULT 'assets/img/placeholder.svg',
    status ENUM('available','booked','maintenance') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------
-- Bookings
-- ----------------------------
CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    monthly_rent DECIMAL(10,2) NOT NULL,
    deposit DECIMAL(10,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(room_id) ON DELETE RESTRICT
);

-- ----------------------------
-- Payments
-- ----------------------------
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL UNIQUE,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash','upi','card','bank_transfer') NOT NULL DEFAULT 'cash',
    payment_status ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
    transaction_ref VARCHAR(100) DEFAULT NULL,
    paid_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
);

-- ----------------------------
-- Admin users
-- ----------------------------
CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- ----------------------------
-- Seed data
-- ----------------------------
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: 'password'

INSERT INTO users (name, email, phone, password) VALUES
('Demo User', 'demo@roomwala.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: 'password'

INSERT INTO rooms (room_name, room_type, price_per_month, deposit, gender_preference, address, city, amenities, description, total_units, image, status) VALUES
('Sunrise PG - Single Room', 'single', 6500.00, 5000.00, 'any', '12, MG Road, Near Metro Station', 'Bangalore', 'WiFi,AC,Food,CCTV,Study Table,Attached Bath', 'Quiet and secure PG near MG Road with home-cooked food and laundry.', 8, 'assets/img/placeholder.svg', 'available'),
('CityNest PG - Double Sharing', 'shared', 4500.00, 3000.00, 'co-ed', '45, Koramangala 4th Block', 'Bangalore', 'WiFi,AC,Food,CCTV,Power Backup', 'Budget-friendly double sharing with 24x7 security.', 12, 'assets/img/placeholder.svg', 'available'),
('GreenView Hostel - Family Room', 'family', 12000.00, 10000.00, 'any', '8, Whitefield Main Road', 'Bangalore', 'WiFi,Parking,CCTV,Kitchen,Study Table', 'Spacious family rooms with attached kitchen and parking.', 5, 'assets/img/placeholder.svg', 'available'),
('MetroStay PG - Single AC', 'single', 8000.00, 6000.00, 'male', '23, Electronic City Phase 1', 'Bangalore', 'WiFi,AC,Food,CCTV,Power Backup,Gym', 'Premium single rooms with gym access near IT parks.', 6, 'assets/img/placeholder.svg', 'available'),
('Heritage PG - Ladies Only', 'single', 7000.00, 5000.00, 'female', '5, Church Street', 'Bangalore', 'WiFi,AC,Food,CCTV,Laundry,Power Backup', 'Safe and comfortable ladies PG in the city centre.', 10, 'assets/img/placeholder.svg', 'available');
