<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wildlife_protection');

// Application configuration
define('SITE_NAME', 'CropSmart');
define('SITE_URL', 'http://localhost/cropsmart');
define('ADMIN_EMAIL', 'support@cropsmart.com');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

function getConnection() {
    try {
        // Connect to MySQL server without specifying database
        $conn = new PDO("mysql:host=".DB_HOST, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create database if not exists
        $conn->exec("CREATE DATABASE IF NOT EXISTS ".DB_NAME);

        // Connect to the created database
        $conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create users table if not exists
        $conn->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('user', 'volunteer', 'admin') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Create contact_messages table if not exists
        $conn->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Create donations table if not exists
        $conn->exec("CREATE TABLE IF NOT EXISTS donations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            transaction_no VARCHAR(100) NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            user_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )");

        // Create forest_crimes table if not exists
        $conn->exec("CREATE TABLE IF NOT EXISTS forest_crimes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            crime_type VARCHAR(100) NOT NULL,
            location VARCHAR(255) NOT NULL,
            description TEXT NOT NULL,
            reported_by VARCHAR(100),
            status ENUM('pending', 'investigating', 'resolved') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Create animal_sightings table if not exists
        $conn->exec("CREATE TABLE IF NOT EXISTS animal_sightings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            location VARCHAR(255) NOT NULL,
            animal VARCHAR(100) NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        return $conn;
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        exit;
    }
}