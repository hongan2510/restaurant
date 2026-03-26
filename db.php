<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant"; // Đã đổi sang database mới

$conn = new mysqli($host, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>