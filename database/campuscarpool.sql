CREATE DATABASE IF NOT EXISTS campuscarpool CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campuscarpool;

CREATE TABLE IF NOT EXISTS users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  branch VARCHAR(80) NULL,
  year TINYINT UNSIGNED NULL,
  gender ENUM('male','female','other') NULL,
  phone VARCHAR(25) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rides (
  ride_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  driver_id INT UNSIGNED NOT NULL,
  source VARCHAR(150) NOT NULL,
  destination VARCHAR(150) NOT NULL,
  departure_time DATETIME NOT NULL,
  total_seats TINYINT UNSIGNED NOT NULL,
  available_seats TINYINT UNSIGNED NOT NULL,
  fare DECIMAL(10,2) NOT NULL DEFAULT 0,
  vehicle VARCHAR(40) NOT NULL DEFAULT 'Car',
  description VARCHAR(500) NULL,
  preferences TEXT NULL,
  women_only TINYINT(1) NOT NULL DEFAULT 0,
  car_name VARCHAR(60) NULL,
  car_number VARCHAR(20) NULL,
  status ENUM('active','completed','cancelled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rides_driver FOREIGN KEY (driver_id) REFERENCES users(user_id) ON DELETE CASCADE,
  CONSTRAINT chk_rides_total_seats CHECK (total_seats BETWEEN 1 AND 8),
  CONSTRAINT chk_rides_available_seats CHECK (available_seats <= total_seats),
  CONSTRAINT chk_rides_fare CHECK (fare >= 0),
  INDEX idx_rides_search (status, departure_time, source, destination)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
  booking_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ride_id INT UNSIGNED NOT NULL,
  passenger_id INT UNSIGNED NOT NULL,
  seats_requested TINYINT UNSIGNED NOT NULL DEFAULT 1,
  status ENUM('pending','accepted','rejected','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_ride FOREIGN KEY (ride_id) REFERENCES rides(ride_id) ON DELETE CASCADE,
  CONSTRAINT fk_bookings_passenger FOREIGN KEY (passenger_id) REFERENCES users(user_id) ON DELETE CASCADE,
  CONSTRAINT chk_bookings_seats CHECK (seats_requested >= 1),
  UNIQUE KEY unique_ride_passenger (ride_id, passenger_id),
  INDEX idx_bookings_status (status)
) ENGINE=InnoDB;
