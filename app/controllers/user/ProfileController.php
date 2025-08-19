<?php
require_once __DIR__ . '/../../models/user.php';
class ProfileController  {

        private $userModel;
    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }
    public function index() {
        $user = $this->userModel->getUserById($_GET['id']);
        $addresses = $this->userModel->getUserAddresses($_GET['id']);

        if ($user) {
            $view = __DIR__ . '/../../views/user/profile.php';
            include __DIR__ .'/../../views/shared/layouts/user/userLayout.php';
        } else {
            echo "User not found.";
        }
    }

    public function updateInfo() {
    if (session_status() === PHP_SESSION_NONE) session_start();

    $userId = $_SESSION['user']['user_id'] ?? null;
    if (!$userId) {
        echo json_encode(['status' => 'error', 'message' => 'Bạn chưa đăng nhập!']);
        exit;
    }

    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!$fullname || !$phone || !$email) {
        echo json_encode(['status' => 'warning', 'message' => 'Vui lòng điền đầy đủ thông tin!']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Email không hợp lệ!']);
        exit;
    }

    $existingUser = $this->userModel->getUserByEmail($email);
    if ($existingUser && $existingUser['user_id'] != $userId) {
        echo json_encode(['status' => 'error', 'message' => 'Email đã được sử dụng!']);
        exit;
    }

    $updated = $this->userModel->updateUserInfo($userId, $fullname, $phone, $email);

    if ($updated) {
        $_SESSION['user']['fullname'] = $fullname;
        echo json_encode(['status' => 'success', 'message' => 'Cập nhật thông tin thành công!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Cập nhật thất bại. Vui lòng thử lại!']);
    }
    exit;
}

}
