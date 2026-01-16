<?php
// config.php
declare(strict_types=1);
define('BASE_URL', '/devweb-bootstrap');

session_start();

$host = "127.0.0.1";
$db   = "devbootstrap";
$user = "root";
$pass = ""; 
$charset = "utf8mb4";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Kết nối CSDL thất bại: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");