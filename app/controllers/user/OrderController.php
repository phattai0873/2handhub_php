<?php
require_once __DIR__ . '/../../models/order.php';
require_once __DIR__ . '/../../services/MomoService.php';
class OrderController {
    private $orderModel;
    private $momoService;
    public function __construct($pdo) {
        $this->orderModel = new OrderModel($pdo);
        $this->momoService = new MomoService($pdo);
    }

   public function history() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $userId = $_SESSION['user']['user_id'] ?? null;

    if (!$userId) {
        header("Location: /2handhub/publics/index.php?folder=auth&controller=login&action=index");
        exit;
    }

    $limit  = 3; 
    $page   = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 
                ? (int)$_GET['page'] 
                : 1;
    $offset = ($page - 1) * $limit;

    $totalOrders = $this->orderModel->countUserOrders($userId);
    $totalPages  = ceil($totalOrders / $limit);

    $orders = $this->orderModel->getUserOrdersPaginatedWithProducts($userId, $limit, $offset);

    $view = __DIR__ . "/../../views/user/orderHistory.php";
    include __DIR__ . "/../../views/shared/layouts/user/userLayout.php";
}

    public function markAsDelivered() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $order = $this->orderModel->getOrderById($_GET['id']);
        if (!$order) {
            $_SESSION['flash2'] = [
                'icon' => 'error',
                'text' => "Không tìm thấy đơn hàng",
            ];
            header("Location: /2handhub/publics/index.php?folder=user&controller=order&action=history");
            exit;
        }

        if ($order['status'] !== 'shipping') {
            $_SESSION['flash2'] = [
                'icon' => 'warning',
                'text' => "Chỉ có thể cập nhật đơn hàng đang giao sang 'Đã giao'",
            ];
            header("Location: /2handhub/publics/index.php?folder=user&controller=order&action=history");
            exit;
        }

        $updated = $this->orderModel->updateStatus($_GET['id'], 'completed');
        if ($updated) {
            $_SESSION['flash2'] = [
                'icon' => 'success',
                'text' => "Cập nhật trạng thái đơn hàng thành công (Đã giao)",
            ];
        } else {
            $_SESSION['flash2'] = [
                'icon' => 'error',
                'text' => "Cập nhật thất bại, vui lòng thử lại",
            ];
        }

        header("Location: /2handhub/publics/index.php?folder=user&controller=order&action=history");
        exit;
    }
    public function cancelOrder() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $order = $this->orderModel->getOrderById($_GET['id']);
        if (!$order) {
            $_SESSION['flash2'] = ['icon' => 'error', 'text' => "Không tìm thấy đơn hàng"];
            header("Location: /2handhub/publics/index.php?folder=user&controller=order&action=history");
            exit;
        }

        if ($order['status'] !== 'confirmed' && $order['status'] !== 'pending') {
            $_SESSION['flash2'] = ['icon' => 'warning', 'text' => "Chỉ có thể hủy đơn hàng đang xử lý"];
            header("Location: /2handhub/publics/index.php?folder=user&controller=order&action=history");
            exit;
        }

        $updated = $this->orderModel->updateStatus($_GET['id'], 'cancelled');
        $_SESSION['flash2'] = $updated
            ? ['icon' => 'success', 'text' => "Đơn hàng đã được hủy thành công"]
            : ['icon' => 'error', 'text' => "Cập nhật thất bại"];
        
        header("Location: /2handhub/publics/index.php?folder=user&controller=order&action=history");
        exit;
    }
    // public function retryMomo() {
    //     if (!isset($_GET['code'])) {
    //         $_SESSION['flash2'] = [
    //             'icon' => 'error',
    //             'text' => 'Mã đơn hàng không hợp lệ'
    //         ];
    //         header("Location: /2handhub/publics/index.php?folder=user&controller=order&action=history");
    //         exit;
    //     }

    //     $code = $_GET['code'];

    //     $this->momoService->retryMomo($code);
    // }
}
?>