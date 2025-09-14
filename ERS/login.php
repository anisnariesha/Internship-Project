<?php
    session_start();
    include 'database.php';

    // Check if credentials are stored in cookies
$cookie_admin_id = $_COOKIE['remember_admin_id'] ?? '';
$cookie_password = $_COOKIE['remember_password'] ?? '';

// Auto-fill form
$prefilled = !empty($cookie_admin_id) && !empty($cookie_password);

// Handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_id'], $_POST['password'])) {
    $admin_id = $_POST['admin_id'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE admin_id = ?");
    $stmt->execute([$admin_id]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $admin_id;

        if ($remember) {
            setcookie('remember_admin_id', $admin_id, time() + (7 * 24 * 60 * 60), "/");
            setcookie('remember_password', $password, time() + (7 * 24 * 60 * 60), "/"); // Plaintext! Use with caution
        } else {
            setcookie('remember_admin_id', '', time() - 3600, "/");
            setcookie('remember_password', '', time() - 3600, "/");
        }

        echo "<script>alert('Login Success'); window.location.href = 'index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Login Failed'); window.location.href = 'login.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERS | Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">   
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: Sora, sans-serif;
        }
        .split-left {
            background: url('main.jpg') center center / cover no-repeat;
            color: black;
            padding: 60px;
        }
        .split-left h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .social-icons i {
            font-size: 24px;
            margin-right: 15px;
            cursor: pointer;
        }
        .split-right {
            background: #fff;
            padding: 60px 40px;
        }
        .form-control {
            border-radius: 0.5rem;
        }
        .btn-orange {
            background-color: blue;
            border: none;
        }
        .btn-orange:hover {
            background-color: blue;
        }
        @media (max-width: 768px) {
            .split-left {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex h-100">
        <div class="split-left col-md-6 d-none d-md-flex flex-column justify-content-center">
            <div>
                <h1>Email Repository System</h1>
                <p class="mt-3" style="max-width: 400px;">THIS SYSTEM IS FOR TRACKING PURPOSES ONLY. DO VISIT cPANEL FOR OTHER ACTIONS.</p>
            </div>
        </div>

        <div class="split-right col-md-6 d-flex flex-column justify-content-center">
            <div class="w-100" style="max-width: 400px; margin: auto;">
                <h3 class="mb-4">Login</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label for="admin_id" class="form-label">Admin ID</label>
                        <input type="text" class="form-control" id="admin_id" name="admin_id" required value="<?= htmlspecialchars($cookie_admin_id ?? '') ?>">
                    </div>
                    <div class="mb-3 position-relative">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" required value="<?= htmlspecialchars($cookie_password ?? '') ?>">
                            <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                            <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" <?= $prefilled ? 'checked' : '' ?>>
                        <label class="form-check-label" for="remember">Remember Me</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-orange text-white">Login</button>
                    </div>
                    <div class="text-end mt-2">
                        <a href="#">Forgot password?</a>
                    </div>
                    <div class="mt-3 small text-muted">
                        &copy; <?= date('Y') ?> All rights reserved.
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('remember').addEventListener('change', function () {
        if (!this.checked) {
            document.getElementById('admin_id').value = '';
            document.getElementById('password').value = '';
        }
        });

        function togglePassword() {
        const passwordField = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        const isPassword = passwordField.type === 'password';

        passwordField.type = isPassword ? 'text' : 'password';
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>