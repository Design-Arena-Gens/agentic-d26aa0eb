<?php
/**
 * Database Configuration File for MariaDB Connection
 * HyTech Edge Apache Server - Offline MariaDB Setup
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mariyabd');
define('DB_PORT', 3306);
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'HyTech Edge Apache Server');
define('APP_ENV', 'development');
define('APP_DEBUG', true);

// Function to get database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

    if ($conn->connect_error) {
        if (APP_DEBUG) {
            die("Connection Error: " . $conn->connect_error);
        } else {
            die("Database connection failed. Please check configuration.");
        }
    }

    $conn->set_charset(DB_CHARSET);
    return $conn;
}

// Function to create database if it doesn't exist
function createDatabaseIfNotExists() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);

    if ($conn->connect_error) {
        die("Connection Error: " . $conn->connect_error);
    }

    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";

    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return false;
    }
}

// Timezone
date_default_timezone_set('UTC');

// Error Reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
