<?php
// Portfolio Database Configuration
$host     = 'localhost';
$db_user  = 'root';
$db_pass  = '';
$db_name  = 'portfolio_db';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    // Graceful degradation — form will show error but page still loads
    $db_error = "Database connection failed: " . $conn->connect_error;
    $conn = null;
}

$conn->set_charset("utf8mb4");
?>
