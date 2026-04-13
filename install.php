<?php
// File: install.php - Place this in your root folder
// Access: http://localhost/hostel-management-system/install.php

$servername = "localhost";
$username = "root";
$password = "";

// Connect to MySQL server
$conn = mysqli_connect($servername, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS hostel_db";
if (mysqli_query($conn, $sql)) {
    echo "✅ Database 'hostel_db' created successfully!<br>";
} else {
    echo "❌ Error creating database: " . mysqli_error($conn) . "<br>";
}

// Select the database
mysqli_select_db($conn, "hostel_db");

// Create tables
$tables = [
    "students" => "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        course VARCHAR(100),
        year VARCHAR(50),
        phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "complaints" => "CREATE TABLE IF NOT EXISTS complaints (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        status ENUM('Pending', 'Resolved') DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
    )",
    
    "fees" => "CREATE TABLE IF NOT EXISTS fees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL UNIQUE,
        total_fee DECIMAL(10,2) DEFAULT 85000,
        paid_fee DECIMAL(10,2) DEFAULT 0,
        status ENUM('Paid', 'Pending', 'Partially Paid') DEFAULT 'Pending',
        due_date DATE,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
    )",
    
    "payments" => "CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        transaction_id VARCHAR(100) UNIQUE,
        amount DECIMAL(10,2) NOT NULL,
        payment_mode ENUM('Online', 'Cash', 'Cheque', 'Card') DEFAULT 'Online',
        payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('Success', 'Failed', 'Pending') DEFAULT 'Success',
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
    )"
];

foreach($tables as $table_name => $sql_query) {
    if(mysqli_query($conn, $sql_query)) {
        echo "✅ Table '$table_name' created successfully!<br>";
    } else {
        echo "❌ Error creating table '$table_name': " . mysqli_error($conn) . "<br>";
    }
}

echo "<hr>";
echo "<h3>🎉 Installation Complete!</h3>";
echo "<a href='student/register.php' style='font-size: 18px;'>Click here to go to Registration Page</a>";

mysqli_close($conn);
?>