<?php
require __DIR__ . "/config.php";
require_once __DIR__ . '/./template/header.php';
//require_once __DIR__ . '/./template/nav.php';

if (empty($_SESSION["user_id"])) {
    header("Location: login.php?error=" . urlencode("Bạn cần đăng nhập trước"));
    exit;
}
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard</title>
    <!-- <link href="https://cdn.lineicons.com/5.0/lineicons.css" rel="stylesheet" /> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="style.css"> -->
    <style>
    .body {
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-color: #f4f4f4;
        margin: 0;
    }

    .container {
        text-align: center;
    }

    .h1 {
        color: #333;
        font-size: 36px;
        margin-bottom: 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .menu-item {
        display: flex;
        align-items: center;
        justify-content: start;
        padding: 20px;
        margin: 10px 0;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border: 3px solid #0056b3;
        border-radius: 8px;
        width: 400px;
        font-size: 18px;

    }

    .menu-item img {
        width: 40px;
        height: 40px;
        margin-left: 15px;
    }

    .meu-item:hover {
        background-color: #0056b3;
    }
    </style>

</head>



<body>
    <div class="container">
        <h1>TRANG QUẢN TRỊ</h1>
        <a href="loaitin/loaitin_quanly.php" class="menu-item">
            <img src="images/news.png" alt="Quản lý loại tin">Quản lý loại tin</a>
        <a href="tintuc/tintuc_quanly.php" class="menu-item">
            <img src="images/quanly.png" alt="Quản lý tin tức">Quản lý tin tức</a>
        <a href="nguoidung/nguoidung_quanly.php" class="menu-item">
            <img src="images/user.png" alt="Quản lý người dùng">Quản lý người dùng</a>

    </div>
</body>

</html>