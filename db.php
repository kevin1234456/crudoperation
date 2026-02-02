<?php
    $host = "localhost";
    $db = "student_db";
    $user = "root";
    $password =" ";


    try{
        $conn = new PDO("mysql:host=$host;dbname=$db", $user,$password);
        $conn = setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
     catch(PDOException $e){
        die("connection failed:" .$e->getMessage());
     }