<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
use Dompdf\Dompdf;
class OrderController {
    private $orderModel;

    public function __construct($db) {
        //load the OrderModel
        require_once __DIR__ . '/../../models/order.php'; 
        $this->orderModel = new OrderModel($db);
    }
    public function index() {
        $status = $_GET['status'] ?? null;
        $search = $_GET['search'] ?? null;

        $limit = 3;
        $page = $_GET['page'] ?? 1;
        $page = max(1, (int)$page);
        $offset = ($page - 1) * $limit;

        $totalOrders = $this->orderModel->countOrders($status, $search);
        $totalPages = ceil($totalOrders / $limit);

        $orders = $this->orderModel->getOrders($limit, $offset, $status, $search);

        $title = $_SESSION['user']['username'];
        $view = __DIR__ . '/../../views/admin/orders/index.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }


    public function approve() {
        $order_id = $_GET['id']; 
        $this->orderModel->updateStatus($order_id, "confirmed");
        header("Location: index.php?folder=admin&controller=order&action=index");
        exit;
    }
    public function shipping() {
        $order_id = $_GET['id']; 
        $this->orderModel->updateStatus($order_id, "shipping");
        header("Location: index.php?folder=admin&controller=order&action=index");
        exit;
    }
    public function complete() {
        $order_id = $_GET['id']; 
        $this->orderModel->updateStatus($order_id, "completed"); // Hoàn thành đơn
        header("Location: index.php?folder=admin&controller=order&action=index");
        exit;
    }
    public function reject() {
        $order_id = $_GET['id']; 
        $this->orderModel->updateStatus($order_id, "cancelled"); // Hoàn thành đơn
        header("Location: index.php?folder=admin&controller=order&action=index");
        exit;
    }
    public function detail() {
        $order_id = $_GET['id']; 
        $order = $this->orderModel->getOrderDetails($order_id);
        $title =  $_SESSION['user']['username'];
        $view = __DIR__ . '/../../views/admin/orders/detail.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }

    public function invoice() {
        require_once __DIR__ . '/../../../vendor/autoload.php';

        $order_id = $_GET['id']; // <-- thêm dòng này
        $order = $this->orderModel->getInvoiceData($order_id);

        ob_start();
        include __DIR__ . '/../../views/admin/orders/invoice_template.php';
        $html = ob_get_clean();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("invoice_{$order_id}.pdf", ["Attachment" => true]);
    }
    // public function updateStatus($order_id) {
    //     $status = $_GET['status'] ?? null;

    //     if ($status == 'pending') {
    //         $this->orderModel->updateStatus($order_id, 'approved');
    //     } elseif ($status == 'approved') {
    //         $this->orderModel->updateStatus($order_id, 'completed');
    //     }

    //     header("Location: /2handhub/publics/index.php?folder=admin&controller=order&action=index");
    //     exit;
    // }
}
