<?php
// show all PHP errors while developing
error_reporting(E_ALL);
ini_set('display_errors', 1);

// database connection settings
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sports_portal";

// single shared MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
