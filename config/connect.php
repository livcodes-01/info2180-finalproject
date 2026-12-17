<?php

$host = 'localhost';
$dbname = 'dolphin_crm';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // echo "Database connected successfully!";

} catch (PDOException $e) {
    die("Database Connection failed ");
}

?>