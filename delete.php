<?php
require 'db.php';
$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->execute([$id]);
header("Location: list.php");
