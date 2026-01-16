<?php
// loaitin/loaitin_quanly.php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../template/header.php';
require_once __DIR__ . '/../template/nav.php';

?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<div class="container" style="padding-left:50px; padding-right:50px;">
    <h2 class="mb-0">QUẢN LÝ LOẠI TIN TỨC</h2>
    <div>
        <a class="btn btn-primary" href="loaitin_them.php">+ Thêm mới</a>
    </div>

    <!-- Hiển thị thông báo mess: thành công -->
    <?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <table align="center" class="table table-striped">
        <tr>
            <th>Mã </th>
            <th>Tên loại tin</th>
            <th>Trạng thái</th>
            <th>Sửa</th>
            <th>Xoá</th>
        </tr>

        <?php
            $sql = "select * from loaitin";
            $result = mysqli_query($conn, $sql);
           while ($row = mysqli_fetch_array($result)) {
            ?>

        <tr>
            <td><?php echo htmlspecialchars($row['maloai'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?php echo htmlspecialchars($row['tenloai'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?php echo htmlspecialchars($row['trangthai']==1?'Kích hoạt':'Không kích hoạt', ENT_QUOTES, 'UTF-8') ?>
            </td>


            <td>
                <a class="btn btn-sm btn-warning" href="loaitin_sua.php?maloaitin=<?= urlencode($row['maloai']) ?>">
                    <i class="bi bi-pencil-square"></i>
                    Sửa
                </a>
            </td>
            <td>
                <a class="btn btn-sm btn-danger" href="loaitin_xoa.php?id=<?= urlencode($row['maloai']) ?>"
                    onclick="return confirm('Bạn có chắc chắn muốn xóa loại tin này?');">
                    <i class="bi bi-trash"></i>
                    Xóa
                </a>
            </td>
        </tr>
        <?php
              }              
            
            ?>

    </table>
</div>

<!-- Hiển thị số lượng loại tin -->
<?php
$i=0;
$sql = "select * from loaitin";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_array($result)) {
    $i++;
}
?>
<div>
    <h6>Số lượng loại tin: <?php echo $i; ?></h6>
    <!-- echo "<p>Số lượng loại tin: " . $i . "</p>"; -->
</div>

<?php require_once __DIR__ . '/../template/footer.php'; ?>