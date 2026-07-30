<?php
$host = 'localhost';
$username = 'root';
$password = 'Pascali123$$';
$port = 3307;

// Connect to MySQL server
$conn = new mysqli($host, $username, $password, '', $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create Database
$sql_db = "CREATE DATABASE IF NOT EXISTS techvibe";
if ($conn->query($sql_db) === TRUE) {
    echo "Database 'techvibe' created or already exists.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select Database
$conn->select_db('techvibe');

// Create Table
$sql_table = "CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    department VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_table) === TRUE) {
    echo "Table 'employees' created or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

echo "<br><a href='index.php'>Go to App Index</a>";
$conn->close();
?>