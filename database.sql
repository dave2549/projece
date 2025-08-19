-- สร้างฐานข้อมูล
CREATE DATABASE IF NOT EXISTS expiry_db;
USE expiry_db;

-- ตารางผู้ใช้
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- ตารางรายการสิ่งของ
CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    item_name VARCHAR(255),
    expiry_date DATE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- เพิ่มผู้ใช้ตัวอย่าง (username: admin, password: admin123)
INSERT INTO users (username, password)
VALUES ('admin', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgY7H5ovzY1tJ8AK1H7Kz8MZyG7e'); -- password: admin123

-- เพิ่มรายการตัวอย่าง
INSERT INTO items (user_id, item_name, expiry_date)
VALUES
(1, 'นมสด', DATE_ADD(CURDATE(), INTERVAL 1 DAY)),
(1, 'ขนมปัง', DATE_ADD(CURDATE(), INTERVAL -1 DAY)),
(1, 'ยาแก้แพ้', DATE_ADD(CURDATE(), INTERVAL 10 DAY));