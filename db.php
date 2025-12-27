<?php
$servername = "localhost";
$username = "root";      // your XAMPP username
$password = "";          // your XAMPP password
$database = "moonstruck_db";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$pdo = new PDO("mysql:host=localhost;dbname=moonstruck_db;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


?>
