-- Active: 1796491846422@@127.0.0.1@3306@car_service
CREATE DATABASE IF NOT EXISTS car_service;
USE car_service;

CREATE TABLE IF NOT EXISTS branches (
  Branch_id INT AUTO_INCREMENT PRIMARY KEY,
  Name VARCHAR(100) NOT NULL,
  Address VARCHAR(255) NOT NULL,
  Phone VARCHAR(20),
  Hours VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS services (
  Service_id INT AUTO_INCREMENT PRIMARY KEY,
  Name VARCHAR(100) NOT NULL,
  Description VARCHAR(255),
  Price DECIMAL(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
  User_id INT AUTO_INCREMENT PRIMARY KEY,
  Name VARCHAR(50) NOT NULL,
  Email VARCHAR(100) NOT NULL UNIQUE,
  Password_hash VARCHAR(255) NOT NULL,
  Role ENUM('admin','mechanic') NOT NULL,
  Branch_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (Branch_id) REFERENCES branches(Branch_id)
);

CREATE TABLE IF NOT EXISTS bookings (
  Booking_id INT AUTO_INCREMENT PRIMARY KEY,
  Customer_name VARCHAR(100) NOT NULL,
  Phone VARCHAR(20) NOT NULL,
  Email VARCHAR(100),
  Car_model VARCHAR(100),
  Service_id INT NOT NULL,
  Branch_id INT NOT NULL,
  Booking_date DATE NOT NULL,
  Slot TIME NOT NULL,
  Status ENUM('Pending','Confirmed','In Progress','Done','Cancelled') DEFAULT 'Pending',
  assigned_to INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (Service_id) REFERENCES services(Service_id),
  FOREIGN KEY (Branch_id) REFERENCES branches(Branch_id),
  FOREIGN KEY (assigned_to) REFERENCES users(User_id),
  INDEX idx_status (Status),
  INDEX idx_branch_date (Branch_id, Booking_date),
  INDEX idx_assigned (assigned_to)
);

CREATE TABLE IF NOT EXISTS status_log (
  log_id INT AUTO_INCREMENT PRIMARY KEY,
  Booking_id INT NOT NULL,
  changed_by INT NOT NULL,
  old_status VARCHAR(20),
  new_status VARCHAR(20),
  changed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (Booking_id) REFERENCES bookings(Booking_id),
  FOREIGN KEY (changed_by) REFERENCES users(User_id)
);
USE car_service;
SELECT User_id, Name, Role, Branch_id FROM users;