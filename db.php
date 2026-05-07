<?php
$conn = new mysqli("localhost", "root", "", "teamdb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>