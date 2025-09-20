-- Laragon MySQL Database Setup for Multivendor E-Commerce Platform
-- Execute this in phpMyAdmin or MySQL Workbench

-- Create the database with proper charset
CREATE DATABASE IF NOT EXISTS multivendor_shop 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE multivendor_shop;

-- Show success message
SELECT 'Database multivendor_shop created successfully for Laragon!' as Status;

-- Display database info
SHOW CREATE DATABASE multivendor_shop;