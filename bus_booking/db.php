<?php
$servername = "localhost";
$username = "root";
$password = ""; // keep empty if using XAMPP default
$dbname = "bus_booking";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
