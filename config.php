<?php
$conn = new mysqli("localhost", "root", "", "webapp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>