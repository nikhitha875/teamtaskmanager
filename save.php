<?php
include "db.php";

$name = $_POST['name'];
$leader = $_POST['leader'];
$members = $_POST['members'];

$sql = "INSERT INTO teams (name, leader, members)
        VALUES ('$name', '$leader', '$members')";

$conn->query($sql);

header("Location: index.php");
?>