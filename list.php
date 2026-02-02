<?php
require 'db.php';
$stmt = $conn->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Students List</title>
<link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">
  <h1 class="text-2xl font-bold mb-4">Students List</h1>

  <!-- Search input -->
  <input type="text" id="searchInput" placeholder="Search students..." class="w-full p-2 border rounded mb-4">

  <div class="overflow-x-auto">
    <table id="studentsTable" class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">ID</th>
          <th class="px-4 py-2 text-left">Name</th>
          <th class="px-4 py-2 text-left">Email</th>
          <th class="px-4 py-2 text-left">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($students as $student): ?>
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-2"><?= $student['id'] ?></td>
          <td class="px-4 py-2"><?= htmlspecialchars($student['name']) ?></td>
          <td class="px-4 py-2"><?= htmlspecialchars($student['email']) ?></td>
          <td class="px-4 py-2 space-x-2">
            <a href="edit.php?id=<?= $student['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
            <a href="delete.php?id=<?= $student['id'] ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<a href="index.php" class="block text-center mt-4 text-blue-600 hover:underline">Add New Student</a>

<!-- JS for live search -->
<script>
const searchInput = document.getElementById('searchInput');
const table = document.getElementById('studentsTable').getElementsByTagName('tbody')[0];

searchInput.addEventListener('keyup', function() {
  const filter = searchInput.value.toLowerCase();
  const rows = table.getElementsByTagName('tr');

  for(let i=0; i<rows.length; i++){
    const cells = rows[i].getElementsByTagName('td');
    const name = cells[1].textContent.toLowerCase();
    const email = cells[2].textContent.toLowerCase();
    if(name.includes(filter) || email.includes(filter)){
      rows[i].style.display = "";
    } else {
      rows[i].style.display = "none";
    }
  }
});
</script>

</body>
</html>
