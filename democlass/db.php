<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "np02cs4a240054";
$pass = "AAXmJr2Pgs";
$db   = "np02cs4a240054";   // MUST be same as username

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

echo "Database connected successfully";
?>
