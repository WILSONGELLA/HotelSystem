CREATE DATABASE IF NOT EXISTS harbor_point CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE harbor_point;

CREATE TABLE IF NOT EXISTS rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  number VARCHAR(10) NOT NULL UNIQUE,
  type VARCHAR(40) NOT NULL,
  capacity TINYINT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  size SMALLINT NOT NULL DEFAULT 0,
  tone VARCHAR(10) NOT NULL DEFAULT 'sea',
  tags VARCHAR(255) NOT NULL DEFAULT '',
  active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ref VARCHAR(12) NOT NULL UNIQUE,
  room_id INT NOT NULL,
  guest_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  guests TINYINT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status ENUM('confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (room_id) REFERENCES rooms(id),
  INDEX idx_room_dates (room_id, check_in, check_out)
);

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO rooms (number,type,capacity,price,size,tone,tags) VALUES
('101','Standard',2,1800,24,'sea','Queen bed,City view,Work desk'),
('102','Standard',2,1800,24,'sea','Twin beds,Garden view,Quiet wing'),
('201','Deluxe',3,2900,34,'dusk','King bed,Balcony,Rain shower'),
('202','Deluxe',3,2900,34,'dusk','King bed,Harbor view,Sofa seating'),
('301','Family Suite',5,4800,58,'reef','Two bedrooms,Kitchenette,Living area'),
('401','Penthouse',4,8500,92,'brass','Private terrace,Panoramic windows,Top floor');
