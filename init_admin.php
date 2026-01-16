<?php
require __DIR__ . "/config.php";

// Đổi user/pass theo ý bạn
$username = "admin";
$email    = "admin@example.com";
$password = "Admin@12345"; // nhớ đổi cho mạnh hơn

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
try {
    $stmt->execute([$username, $email, $hash]);
    echo "✅ Created user: $username / $password <br>Hãy xóa hoặc đổi tên file init_admin.php sau khi tạo xong!";
} catch (PDOException $e) {
    echo "❌ Lỗi (có thể user đã tồn tại): " . $e->getMessage();
}