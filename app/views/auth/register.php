<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - SecondHand</title>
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
        .register-container {
            max-width: 400px;
            width: 100%;
            padding: 30px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .register-container:hover {
            transform: translateY(-5px);
        }
        .register-container h2 {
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
            margin-bottom: 15px;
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
        .login-link {
            color: #ff6f00;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .login-link:hover {
            color: #e65100;
            text-decoration: underline;
        }
        @media (max-width: 576px) {
            .register-container {
                padding: 20px;
                margin: 15px;
            }
            .register-container h2 {
                font-size: 1.5rem;
            }
            .form-control {
                padding: 10px 10px 10px 35px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2><i class="fas fa-user-plus me-2"></i>Đăng ký</h2>
      <form method="post" action="/2handhub/publics/index.php?folder=auth&controller=register&action=register" onsubmit="return validatePasswords();">
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input class="form-control" type="text" name="username" placeholder="Tên đăng nhập" required>
        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input class="form-control" type="password" id="password" name="password" placeholder="Mật khẩu" required>
        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input class="form-control" type="password" id="confirm_password" name="confirm_password" placeholder="Xác nhận mật khẩu" required>
        </div>
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input class="form-control" type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-group">
            <i class="fas fa-phone"></i>
            <input class="form-control" type="text" name="phone" placeholder="Số điện thoại" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Đăng ký</button>
    </form>

        <p class="text-center mt-3">
            Đã có tài khoản? <a href="/2handhub/publics/index.php?folder=auth&controller=login&action=index" class="login-link">Đăng nhập ngay</a>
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
    <script>
    function validatePasswords() {
        const pw = document.getElementById('password').value;
        const cpw = document.getElementById('confirm_password').value;
        if (pw !== cpw) {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Mật khẩu và Xác nhận mật khẩu không khớp!'
            });
            return false;
        }
        return true;
    }
    </script>
</body>
</html>