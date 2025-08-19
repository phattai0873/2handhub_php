<?php
require_once __DIR__ . '/../../models/User.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
class UserController {
    
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    public function index() {
        $users = $this->userModel->getAll();
        $title = $_SESSION['user']['username'];
        $view = __DIR__ . '/../../views/admin/users/user.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->userModel->createUser($_POST);
            header("Location: /2handhub/publics/index.php?folder=admin&controller=user&action=index");
            exit;
        }
        $title =  $_SESSION['user']['username'];
        $view = __DIR__ . '/../../views/admin/users/create.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error_message'] = "Không tìm thấy người dùng.";
            header("Location: /2handhub/publics/index.php?folder=admin&controller=user&action=index");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = $this->userModel->update($id, $_POST);
            if ($success) {
                $_SESSION['success_message'] = "Cập nhật người dùng thành công!";
            } else {
                $_SESSION['error_message'] = "Lỗi: Không thể cập nhật người dùng.";
            }

            header("Location: /2handhub/publics/index.php?folder=admin&controller=user&action=index");
            exit;
        }

        $user = $this->userModel->getUserById($id);
        $title =  $_SESSION['user']['username'];
        $view = __DIR__ . '/../../views/admin/users/edit.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }


    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->userModel->delete($id);
        }
        header("Location: /2handhub/publics/index.php?folder=admin&controller=user&action=index");
        exit;
    }
}
