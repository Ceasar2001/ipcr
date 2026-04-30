<?php
$host = 'localhost';
$db   = $_SESSION['db_name'] ?? 'ipcr_system'; // dynamically select db
$user = 'root';
$pass = '';

// DO NOT call session_start() here
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
?>