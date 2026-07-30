<?php
$host = 'localhost';
$username = 'root';
$password = 'Pascali123$$';
$dbname = 'techvibe';
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>