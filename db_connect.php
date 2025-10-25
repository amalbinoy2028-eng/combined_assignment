<?php
$servername = "localhost";
$username = "root";  // default in XAMPP
$password = "";      // leave empty if no MySQL password
$database = "catering_db"; // change this to your actual DB name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
