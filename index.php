<?php

if($_SERVER($REQUEST_METHOD)==POST()){
    $name = $_POST['name'];
    $email =$_POST['email'];
    $stmt  = prepare("insert into studentinfo(name,email) VALUES(?,?)");
    $stmt = execute([$name,$email]);
    header("Location:list.php");

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add student</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="bg-gray-900">
    <div class="max-w-md mx-auto p-6 bg-stone-900 rounded-xl shadow mt-10">
        <h1 class="text-white font-bold mb-4">Addstudent</h1>
            <form method="POST" class="space-y-4">
                 <input type="text" name="name" placeholder="Enter your name" class="w-full  p-2 border rounded">
                 <input type="email" name="email" placehoder="Enter your email" class="w-full p-2 border rounded">
                <button class="w-full bg-blue-600 rounded-md text-white hover:bg-blue-700">Add student</button>
            </form>
    </div>
</body>
</html>
