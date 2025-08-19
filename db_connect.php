<?php
$servername = "localhost";
$username = "root";  // Default XAMPP user
$password = "";      // Default XAMPP me koi password nahi hota
$dbname = "task_master"; // Tumhara database name

// Database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
