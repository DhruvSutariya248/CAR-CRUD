<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "user_management"; // Change to your DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
