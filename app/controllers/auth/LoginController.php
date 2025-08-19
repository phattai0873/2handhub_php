<?php
require_once __DIR__ . '/../../models/user.php';

class LoginController { 

    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    public function index() {
        // $title = "Đăng nhập";
        // $view = __DIR__ . '/../../views/auth/login.php';
        // include __DIR__ .'/../../views/shared/layouts/ú/userLayout.php';
        include __DIR__ . '/../../views/auth/login.php';    
    }


    public function login() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_POST['username']) || empty($_POST['password'])) {
            $_SESSION['alert'] = ['type' => 'warning', 'message' => 'Vui lòng nhập tài khoản và mật khẩu!'];
            header("Location: /2handhub/publics/index.php?folder=auth&controller=login&action=index");
            exit;
        }

        $loginInput  = trim($_POST['username']);
        $password = $_POST['password'];

        $user = $this->userModel->getUserByUsernameOrEmail($loginInput);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'role_id' => $user['role_id']
            ];

            // Chỉ redirect theo role, không cần alert
            if ($user['role_id'] == 1) {
                header("Location: /2handhub/publics/index.php?folder=admin&controller=product&action=index");
            } else {
                header("Location: /2handhub/publics/index.php?folder=user&controller=home&action=index");
            }
            exit;
        } else {
            $_SESSION['alert'] = ['type' => 'error', 'message' => 'Sai tài khoản hoặc mật khẩu!'];
            header("Location: /2handhub/publics/index.php?folder=auth&controller=login&action=index");
            exit;
        }
    }




}
