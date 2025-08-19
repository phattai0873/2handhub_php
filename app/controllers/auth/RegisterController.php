<?php
require_once __DIR__ . '/../../models/user.php';

class RegisterController {  

    private $userModel;
    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }
    public function index() {
        include __DIR__ . '/../../views/auth/register.php';
    }

   public function register() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo "Vui lòng truy cập form và gửi dữ liệu.";
        return;
    }

    if (
        empty($_POST['username']) ||
        empty($_POST['password']) ||
        empty($_POST['email']) ||
        empty($_POST['phone'])
    ) {
        echo "Thiếu thông tin. Vui lòng điền đầy đủ.";
        return;
    }

    $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $userData = [
        'username' => $_POST['username'],
        'password' => $hashedPassword,
        'email'    => $_POST['email'],
        'phone'    => $_POST['phone'],
        'address'  => "", 
        'role_id'  => 2 
    ];

    $success = $this->userModel->createUser($userData);

    if ($success) {
        echo "Đăng ký thành công!";
    } else {
        echo "Lỗi đăng ký. Có thể tên tài khoản đã tồn tại.";
    }
}

}
