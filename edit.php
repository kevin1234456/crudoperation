<?php
require 'db.php';
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $stmt = $conn->prepare("UPDATE students SET name=?, email=? WHERE id=?");
    $stmt->execute([$name,$email,$id]);
    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student</title>
<link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow mt-10">
  <h1 class="text-2xl font-bold mb-4">Edit Student</h1>
  <form method="POST" class="space-y-4">
    <input type="text" name="name" value="<?= $student['name'] ?>" class="w-full p-2 border rounded" required>
    <input type="email" name="email" value="<?= $student['email'] ?>" class="w-full p-2 border rounded" required>
    <button class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Update Student</button>
  </form>
</div>

<a href="list.php" class="block text-center mt-4 text-blue-600 hover:underline">Back to List</a>

</body>
</html>
