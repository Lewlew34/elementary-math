<?php
// connect.php - File kết nối database
$servername = "localhost";
$username = "root"; // Mặc định XAMPP là root
$password = ""; // Mặc định không có password
$dbname = "login_ck"; // Từ schema: USE login_ck;

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>