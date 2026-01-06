CREATE DATABASE IF NOT EXISTS logistics_db;
USE logistics_db;

-- 1. Create the vulnerable user with FILE privileges
-- This allows: SELECT LOAD_FILE('/var/www/html/config.php')
CREATE USER 'glass_user'@'localhost' IDENTIFIED BY 'glass_pass_secure_99';
GRANT SELECT, FILE ON *.* TO 'glass_user'@'localhost';
FLUSH PRIVILEGES;

-- 2. The Rabbit Hole Table (Fake Admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    role VARCHAR(20)
);

INSERT INTO users (username, password, role) VALUES 
('admin', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'sysadmin'), -- SHA1 hash
('guest', 'guest', 'viewer');

-- 3. The Target Table (Logistics Data)
CREATE TABLE archived_staff_2023 (
    shipment_id INT,
    handler_name VARCHAR(100),
    clearance_level INT,
    sector_code VARCHAR(10),
    status VARCHAR(50)
);

-- Dummy Data for Boolean Inference
INSERT INTO archived_staff_2023 VALUES 
(101, 'J. Doe', 3, 'SEC-A', 'DELIVERED'),
(102, 'A. Smith', 2, 'SEC-B', 'PENDING'),
(104, 'M. Reynolds', 5, 'SEC-9', 'REDACTED'),
(105, 'K. Varas', 4, 'SEC-C', 'IN_TRANSIT'),
(200, 'SYSTEM_TEST', 1, 'TEST', 'OK');