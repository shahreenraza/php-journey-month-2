CREATE DATABASE IF NOT EXISTS enquiry_manager;
USE enquiry_manager;

CREATE TABLE IF NOT EXISTS users (
  User_id INT AUTO_INCREMENT PRIMARY KEY,
  Name VARCHAR(50) NOT NULL,
  Email VARCHAR(50) NOT NULL UNIQUE,
  Password_hash VARCHAR(255) NOT NULL,
  Role ENUM('admin','staff') NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS enquiries (
  Enquiries_id INT AUTO_INCREMENT PRIMARY KEY,
  Name VARCHAR(50) NOT NULL,
  Email VARCHAR(50) NOT NULL,
  Phone VARCHAR(20),
  Service VARCHAR(100),
  Budget VARCHAR(50),
  Message TEXT,
  Status VARCHAR(20) DEFAULT 'New',
  assigned_to INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (assigned_to) REFERENCES users(User_id),
  INDEX idx_status (Status),
  INDEX idx_service (Service),
  INDEX idx_created (created_at),
  INDEX idx_assigned (assigned_to)
);

CREATE TABLE IF NOT EXISTS status_log (
  log_id INT AUTO_INCREMENT PRIMARY KEY,
  Enquiries_id INT NOT NULL,
  changed_by INT NOT NULL,
  old_status VARCHAR(20),
  new_status VARCHAR(20),
  changed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (Enquiries_id) REFERENCES enquiries(Enquiries_id),
  FOREIGN KEY (changed_by) REFERENCES users(User_id)
);