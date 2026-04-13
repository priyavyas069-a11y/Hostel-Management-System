<?php
// config/db.php - Updated for Render.com

// Database configuration for Render
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'hostel_db';

// Create connection
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    // Log error instead of showing to users
    error_log("Connection failed: " . mysqli_connect_error());
    
    // For production, show generic error
    if (getenv('RENDER')) {
        die("Database connection error. Please try again later.");
    } else {
        die("Connection failed: " . mysqli_connect_error());
    }
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");

// Set timezone
date_default_timezone_set('Asia/Kolkata');
?>