<?php
// loaitin/loaitin_quanly.php

require_once __DIR__ . '/../config.php';

//Kiểm tra dữ liệu từ form gửi nếu form được submit
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET['id'])&& is_numeric($_GET['id'])) {
        $maloai = intval($_GET['id']);

        // Kiểm tra xem có bài viết nào thuộc loại tin này không
        $checkStm = $conn->prepare("SELECT COUNT(*) FROM tintuc WHERE id_loaitin = ?");
        if($checkStm) {
            $checkStm->bind_param("i", $maloai);
            $checkStm->execute();
            $checkStm->bind_result($count);
            $checkStm->fetch();
            $checkStm->close();

            if ($count > 0) {
                $error = "Không thể xóa loại tin này vì có bài viết thuộc loại tin này.";
            } else {
                // Nếu không bị tham chiếu, tiếp tục xóa
                $stm = $conn->prepare("DELETE FROM loaitin WHERE maloai = ?");
                if ($stm) {
                    $stm->bind_param("i", $maloai);
                    if ($stm->execute()) {
                        $message = "Xóa thành công.";
                    } else {
                        $message = "Lỗi khi xóa: " . $stm->error;
                    }
                    $stm->close();
                } else {
                    $message = "Lỗi truy vấn: " . $conn->error;
                }
            }
            }else {
                    $message = "Lỗi truy vấn: " . $conn->error;
                }
    } else {
            $message = "Lỗi truy vấn: " . $conn->error;
        }
        } else {
            $message = "ID xoá không hợp lệ: " . $conn->error;
        }
        //Đóng kết nối
        $conn->close();
        header("Location: loaitin_quanly.php");
        exit();

    ?>