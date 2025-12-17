<?php
// Database configuration
$host = "localhost";      // Usually localhost
$db_user = "root";        // Your MySQL username
$db_pass = "";            // Your MySQL password
$db_name = "college_club";  // Your database name

// Create connection
$conn = new mysqli("localhost", "root", "", "college_club");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset to utf8
$conn->set_charset("utf8");
?>
