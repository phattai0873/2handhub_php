<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../models/user.php';
require_once __DIR__ . '/../../../config/config.php';

class ForgotPasswordController {
    private $pdo;
    private $userModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        // Đảm bảo PDO kết nối UTF-8
        $this->pdo->exec("SET NAMES 'utf8mb4'");
        $this->userModel = new User($this->pdo);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Đảm bảo header UTF-8
        header('Content-Type: text/html; charset=utf-8');
    }

    public function index() {
        include __DIR__ . '/../../views/auth/forgotPassword.php';
    }

    public function sendResetCode() {
        $email = trim($_POST['email'] ?? '');

        if (!$email) {
            $_SESSION['alert'] = ['type' => 'error', 'message' => 'Vui lòng nhập email!'];
            header("Location: /2handhub/publics/index.php?folder=auth&controller=forgotPassword&action=index");
            exit;
        }

        $user = $this->userModel->getUserByEmail($email);
        if (!$user) {
            $_SESSION['alert'] = ['type' => 'error', 'message' => 'Email không tồn tại!'];
            header("Location: /2handhub/publics/index.php?folder=auth&controller=forgotPassword&action=index");
            exit;
        }

        $otp = random_int(100000, 999999);

        $mail = new PHPMailer(true);
        try {
            $mail->CharSet = 'UTF-8'; // quan trọng để hiển thị tiếng Việt trong email
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = EMAIL_USERNAME;
            $mail->Password = EMAIL_PASSWORD;
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom(EMAIL_USERNAME, '2HandHub');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Mã xác nhận đặt lại mật khẩu';
            $mail->Body = "Mã xác thực của bạn là: <b>$otp</b>. Mã có hiệu lực 5 phút.";

            $mail->send();

            $_SESSION['reset_password'] = [
                'email' => $email,
                'otp' => $otp,
                'expired_time' => time() + 300 // 5 phút
            ];

            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Mã xác nhận đã gửi đến email. Vui lòng kiểm tra email.',
                'redirect' => '/2handhub/publics/index.php?folder=auth&controller=forgotPassword&action=resetPassword'
            ];

            header("Location: /2handhub/publics/index.php?folder=auth&controller=forgotPassword&action=index");
            exit;

        } catch (Exception $e) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => "Không gửi được email. Lỗi: {$mail->ErrorInfo}"
            ];
            header("Location: /2handhub/publics/index.php?folder=auth&controller=forgotPassword&action=index");
            exit;
        }
    }

    public function resetPassword() {
        include __DIR__ . '/../../views/auth/resetPassword.php';
    }
}
