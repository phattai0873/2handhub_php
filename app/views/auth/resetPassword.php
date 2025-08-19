<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu - SecondHand</title>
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
        .forgot-container {
            max-width: 400px; width: 100%; padding: 30px;
            background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .forgot-container h2 { font-size: 1.8rem; font-weight: 700; color: #212529; margin-bottom: 20px; text-align: center; }
        .form-control { border-radius: 8px; padding: 12px 12px 12px 40px; border: 1px solid #ced4da; margin-bottom:15px; }
        .form-control:focus { border-color:#ff6f00; box-shadow:0 0 5px rgba(255,111,0,0.3); outline:none; }
        .btn-primary { background-color:#ff6f00; border:none; padding:12px; border-radius:8px; font-weight:500; }
        .btn-primary:hover { background-color:#e65100; transform: translateY(-2px); }
        .login-link { color:#ff6f00; font-weight:500; text-decoration:none; }
        .login-link:hover { color:#e65100; text-decoration:underline; }
    </style>
</head>
<body>
<div class="forgot-container">
    <h2><i class="fas fa-key me-2"></i>Đặt lại mật khẩu</h2>
    <form method="POST" action="/2handhub/publics/index.php?folder=auth&controller=forgotPassword&action=resetPassword">
        <div class="input-group">
            <input type="text" class="form-control" name="otp" placeholder="Nhập mã xác nhận" required>
        </div>
        <div class="input-group">
            <input type="password" class="form-control" name="new_password" placeholder="Mật khẩu mới" required>
        </div>
        <div class="input-group">
            <input type="password" class="form-control" name="confirm_password" placeholder="Nhập lại mật khẩu" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Đặt lại mật khẩu</button>
    </form>
    <p class="text-center mt-3">
        Nhớ mật khẩu? <a href="/2handhub/publics/index.php?folder=auth&controller=login&action=index" class="login-link">Đăng nhập</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if(isset($_SESSION['alert'])): ?>
<script>
Swal.fire({
    icon: '<?= $_SESSION['alert']['type'] ?>',
    title: '<?= $_SESSION['alert']['message'] ?>',
    timer: 1500,
    showConfirmButton: false
}).then(() => {
    <?php if(isset($_SESSION['alert']['redirect'])): ?>
    window.location.href = '<?= $_SESSION['alert']['redirect'] ?>';
    <?php endif; ?>
});
</script>
<?php unset($_SESSION['alert']); endif; ?>
</body>
</html>
