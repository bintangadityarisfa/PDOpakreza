<?php 
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "belajar-laravel";

$dsn =  "mysql:host=$host;dbname=$dbname;";
$pdo = new PDO($dsn,$user,$pass);
?>
