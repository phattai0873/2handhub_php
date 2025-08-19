<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - SecondHand</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Open Sans', Arial, sans-serif;
            background: linear-gradient(135deg, #f1f3f5 0%, #e9ecef 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
            padding: 30px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .login-container:hover {
            transform: translateY(-5px);
        }
        .login-container h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 20px;
            text-align: center;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 12px 12px 40px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-control:focus {
            border-color: #ff6f00;
            box-shadow: 0 0 5px rgba(255, 111, 0, 0.3);
            outline: none;
        }
        .input-group {
            position: relative;
        }
        .input-group i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        .btn-primary {
            background-color: #ff6f00;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #e65100;
            transform: translateY(-2px);
        }
        .register-link {
            color: #ff6f00;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .register-link:hover {
            color: #e65100;
            text-decoration: underline;
        }
        @media (max-width: 576px) {
            .login-container {
                padding: 20px;
                margin: 15px;
            }
            .login-container h2 {
                font-size: 1.5rem;
            }
            .form-control {
                padding: 10px 10px 10px 35px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2><i class="fas fa-sign-in-alt me-2"></i>Đăng nhập</h2>
        <form method="post" action="/2handhub/publics/index.php?folder=auth&controller=login&action=login">
            <div class="mb-3 input-group">
                <i class="fas fa-user"></i>
                <input class="form-control" name="username" type="text" placeholder="Tên đăng nhập" required>
            </div>
            <div class="mb-3 input-group">
                <i class="fas fa-lock"></i>
                <input class="form-control" name="password" type="password" placeholder="Mật khẩu" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
        </form>
        <p class="text-center mt-3">
            Chưa có tài khoản? 
            <a href="/2handhub/publics/index.php?folder=auth&controller=register&action=index" class="register-link">Đăng ký ngay</a>
            <br>
            Quên mật khẩu? 
            <a href="/2handhub/publics/index.php?folder=auth&controller=forgotPassword&action=index" class="register-link">Nhấn vào đây</a>
        </p>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/2handhub/publics/assets/js/alerts.js"></script>

    <?php if (isset($_SESSION['alert'])): ?>
    <script>
        showAlert(
            '<?= $_SESSION['alert']['type'] ?>',
            '<?= $_SESSION['alert']['message'] ?>',
            1500,
            <?= isset($_SESSION['alert']['redirect']) ? "'" . $_SESSION['alert']['redirect'] . "'" : "null" ?>
        );
    </script>
    <?php unset($_SESSION['alert']); endif; ?>
</body> 
</html>
