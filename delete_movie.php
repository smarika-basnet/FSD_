<?php
include 'db.php';
$id = $_GET['id'];
$conn->query("DELETE FROM movies WHERE id=$id");
header("location: index.php");
?>