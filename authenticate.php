<?php
// authenticate.php
require __DIR__ . "/config.php"; // file này đang có session_start() + $conn (mysqli)

// Helper: redirect về login kèm lỗi
function back_to_login(string $msg): void {
    $base = defined('BASE_URL') ? BASE_URL : '';
    header("Location: {$base}/login.php?error=" . urlencode($msg));
    exit;
}

// Chỉ cho phép POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    back_to_login("Truy cập không hợp lệ");
}

// Lấy dữ liệu form
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? ""; // không trim password để tránh mất khoảng trắng hợp lệ

if ($username === "" || $password === "") {
    back_to_login("Thiếu username hoặc password");
}

// Query user bằng prepared statement
$sql = "SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    back_to_login("Lỗi hệ thống (prepare failed)");
}

mysqli_stmt_bind_param($stmt, "s", $username);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    back_to_login("Lỗi hệ thống (execute failed)");
}

mysqli_stmt_store_result($stmt);

// Không tìm thấy user
if (mysqli_stmt_num_rows($stmt) !== 1) {
    mysqli_stmt_close($stmt);
    back_to_login("Sai username ");
}

// Lấy dữ liệu
mysqli_stmt_bind_result($stmt, $id, $uname, $hash);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Check password
if (!password_verify($password, $hash)) {
    back_to_login("Sai password");
}

// Login OK (tăng an toàn session)
session_regenerate_id(true);

$_SESSION["user_id"]   = (int)$id;
$_SESSION["username"]  = $uname;
$_SESSION["user_name"] = $uname; // để nav.php dùng cũng OK

// Redirect sau đăng nhập
$base = defined('BASE_URL') ? BASE_URL : '';
header("Location: {$base}/dashboard.php");
exit;


// header("Location: dashboard.php");
// exit;