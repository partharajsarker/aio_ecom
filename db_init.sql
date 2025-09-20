CREATE DATABASE multivendor_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'mv_user'@'localhost' IDENTIFIED BY 'ChangeMeStrongPassword!';
GRANT ALL PRIVILEGES ON multivendor_shop.* TO 'mv_user'@'localhost';
FLUSH PRIVILEGES;

-- Sample data insertion (run after migrations and seeders)
-- This file should be executed in MySQL after setting up the database
-- The actual demo data will be created by Laravel seeders