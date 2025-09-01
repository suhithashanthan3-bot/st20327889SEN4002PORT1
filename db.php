<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tourism_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("A database error occurred. Please try again later.");
}
?>