<?php
// loaitin/loaitin_quanly.php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../template/header.php';
require_once __DIR__ . '/../template/nav.php';
//Kiểm tra dữ liệu từ form gửi nếu form được submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $tenloai   = trim($_POST["tenloai"] ?? "");
    $trangthai = (int)($_POST["trangthai"] ?? 1);

    // Nếu bạn nhập tiếng Việt có dấu, nên dùng mb_strlen để đếm đúng ký tự
    $len = function_exists('mb_strlen') ? mb_strlen($tenloai, 'UTF-8') : strlen($tenloai);

    // Kiểm tra độ dài tên loại tin
    if ($len < 3 || $len > 10) {
        $error = "Tên loại tin phải từ 3 đến 10 ký tự.";
    } else {

        // Thêm loại tin vào cơ sở dữ liệu
        $stm = $conn->prepare("INSERT INTO loaitin (tenloai, trangthai) VALUES (?, ?)");

        if (!$stm) {
            $error = "Lỗi prepare: " . $conn->error;
        } else {
            $stm->bind_param("si", $tenloai, $trangthai);

            if ($stm->execute()) {
                $message = "Thêm loại tin thành công.";
            } else {
                $error = "Lỗi khi thêm mới: " . $stm->error;
            }

            $stm->close();
        }
    }
}
    
//Đóng kết nối
$conn->close();        
?>

<div class="container" style="padding-left:50px; padding-right:50px;">
    <h2 class="mb-0">THÊM LOẠI TIN TỨC</h2>
    <form class="form-horizontal" action="" method="post">
        <div class="form-group">
            <label class="control-label">Tênloại tin</label>
            <div class="col-sm-10">
                <input type="text" name="tenloai" class="form-control" name="tenloai" placeholder="Nhập tên loại tin"
                    required>
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-sm-2">Trạng thái</label>
            <div class="col-sm-10">
                <lable class="radio-inline">
                    <input type="radio" name="trangthai" checked value="1">
                    Bật
                </lable>
                <lable class="radio-inline">
                    <input type="radio" name="trangthai" value="0">
                    Tắt
                </lable>
            </div>
        </div>

        <div class="form-group">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Lưu</button>
                <a href="loaitin_quanly.php" class="btn btn-primary">Xem danh sách</a>
            </div>
        </div>

</div>
</form>

<!-- Hiển thị thông báo lỗi hoặc thành công -->
<?php
if (isset($message) && $message) {
?>
<div class="alert alert-success">
    <strong>Thành công!</strong>
    <?php echo $message; ?>
</div>
<?php
    $message = "";
}

// Hiển thị thông báo lỗi
if (isset($error) && $error != "") {
?>
<div class="alert alert-danger">
    <strong>Lỗi!</strong>
    <?php echo $error; ?>
</div>
<?php
    $error = "";
}
?>

</div>

<?php
require_once __DIR__ . '/../template/footer.php';
?>