<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "visitor_slideshow";

// Change this to the port shown in XAMPP
$port = 3310;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

?>