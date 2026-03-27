<?php
$host = "localhost";
$user = "u773018191_3phase";
$pass = "3Phase@123";
$db = "u773018191_3phase";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
