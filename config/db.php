<?php
$host = "sql308.infinityfree.com";
$user = "if0_41997737";
$pass = "9zhdscrrCNrgpY";
$db   = "if0_41997737_v1";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}
?>
