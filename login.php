<?php
require __DIR__ . "/config.php";


if (!empty($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = $_GET["error"] ?? "";
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h4 mb-3 text-center">Đăng nhập</h1>

                        <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="post" action="authenticate.php" class="vstack gap-3">
                            <div>
                                <label class="form-label">Username</label>
                                <input name="username" class="form-control" required autocomplete="username">
                            </div>

                            <div>
                                <label class="form-label">Password</label>

                                <!-- Input group: password + button show/hide -->
                                <div class="input-group">
                                    <input id="password" name="password" type="password" class="form-control" required
                                        autocomplete="current-password" aria-describedby="togglePasswordBtn">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordBtn"
                                        aria-label="">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                </div>


                            </div>

                            <button class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a class="small" href="dashboard.php">Vào dashboard (sẽ bị chặn nếu chưa login)</a>
                </div>
            </div>
        </div>
    </div>

    <!-- JS: toggle show/hide password -->
    <script>
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePasswordBtn');

    toggleBtn.addEventListener('click', () => {
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        toggleBtn.innerHTML = isHidden ? '<i class="bi bi-eye-slash"></i>' : '  <i class="bi bi-eye"></i>';
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>