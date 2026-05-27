<?php
$host = "localhost";
$db = "web_dth";
$user = "root";
$pass = "123456";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
?>
