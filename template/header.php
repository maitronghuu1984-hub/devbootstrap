<?php require_once __DIR__ . '/../config.php'; ?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Bootstrap Example</title>
</head>

<body>
    <header class="container py-3">
        <div class="position-relative rounded-3 overflow-hidden" style="height: 200px;">
            <img src="<?= BASE_URL ?>/images/banner.png" class="w-100 h-100" style="object-fit: cover;" alt="Banner">

            <!-- Tiêu đề đè lên ảnh -->
            <div class="position-absolute top-50 start-50 translate-middle text-white 20px">
                <h1 class="fw-bold mb-1" style="margin-left: 5px;">WEBSITE TRANG TIN TỨC</h1>

            </div>
        </div>
    </header>

</body>