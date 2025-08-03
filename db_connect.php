<?php
$host = "localhost";
$user = "root";
$pass = "mysql"; // or "mysql" if using Ampps default password
$dbname = "daewoo_transport";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
