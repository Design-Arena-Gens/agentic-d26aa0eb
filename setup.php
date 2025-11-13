<?php
/**
 * Database Setup Script
 * Creates the mariyabd database and sample table
 */

require_once 'config.php';

// Create database if it doesn't exist
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "✓ Database '" . DB_NAME . "' created successfully or already exists<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

$conn->close();

// Connect to the database
$conn = getDBConnection();

// Create sample users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✓ Table 'users' created successfully or already exists<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create sample data table
$sql = "CREATE TABLE IF NOT EXISTS data_entries (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✓ Table 'data_entries' created successfully or already exists<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Insert sample data
$sql = "INSERT IGNORE INTO users (id, username, email, password) VALUES
    (1, 'admin', 'admin@hytech.local', '" . password_hash('admin123', PASSWORD_DEFAULT) . "'),
    (2, 'user1', 'user1@hytech.local', '" . password_hash('user123', PASSWORD_DEFAULT) . "')";

if ($conn->query($sql) === TRUE) {
    echo "✓ Sample users inserted successfully<br>";
}

$sql = "INSERT IGNORE INTO data_entries (id, title, description, status) VALUES
    (1, 'First Entry', 'This is a test data entry', 'active'),
    (2, 'Second Entry', 'Another test entry', 'pending'),
    (3, 'Third Entry', 'Final test entry', 'active')";

if ($conn->query($sql) === TRUE) {
    echo "✓ Sample data entries inserted successfully<br>";
}

echo "<br><strong>✓ Database setup completed successfully!</strong><br>";
echo "<a href='index.php'>Go to main page</a>";

$conn->close();
?>
