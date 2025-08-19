<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db_connect.php';
require_once __DIR__ . '/../app/services/MomoService.php';
require_once __DIR__ . '/../app/models/order.php'; 
require_once __DIR__ . '/../app/helpers/momo_signature.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');
$accessKey = MOMO_ACCESS_KEY;
$secretKey = MOMO_SECRET_KEY;
$orderModel = new OrderModel($pdo);

// ==== Tạo thư mục logs nếu chưa có ====
$logDir = __DIR__ . '/../logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0777, true);
}

// ==== 1. Lấy dữ liệu raw từ MoMo ====
$rawInput = file_get_contents('php://input');

// Log headers và raw data ngay khi nhận
file_put_contents(
    $logDir . '/momo_ipn.log',
    PHP_EOL . "==== " . date('Y-m-d H:i:s') . " ====" . PHP_EOL .
    "HEADERS: " . print_r(getallheaders(), true) .
    "RAW: " . $rawInput . PHP_EOL,
    FILE_APPEND
);

// Nếu body rỗng → trả lỗi luôn
if (empty($rawInput)) {
    http_response_code(400);
    echo json_encode(['message' => 'Bad Request - Empty Body']);
    exit;
}

// ==== 2. Decode JSON ====
$data = json_decode($rawInput, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['message' => 'Bad Request - No JSON']);
    exit;
}

$mySignature = buildSignatureIPN(
    $data,
    $accessKey,
    $secretKey 
);

file_put_contents(
    $logDir . '/momo_ipn.log',
    "MoMoSig: {$data['signature']} | MySig: $mySignature" . PHP_EOL,
    FILE_APPEND
);

if ($mySignature !== $data['signature']) {
    http_response_code(403);
    echo json_encode(['message' => 'Invalid Signature']);
    exit;
}
$orderId = $data['orderId'];
$status  = 'paid';

$result = $orderModel->updatePaymentStatus($orderId, $status);

// Log chi tiết
file_put_contents(
    $logDir . '/momo_ipn.log', 
    "Updating order_code={$orderId}, status={$status}, result=" . ($result ? 'true' : 'false') . "\n", 
    FILE_APPEND
);

// ==== 5. Xử lý đơn hàng ====
// if ($data['resultCode'] == '0') {
//     // Thanh toán thành công
//     $orderModel->updatePaymentStatus($data['orderId'], 'paid');
//     echo json_encode(['message' => 'OK']);
// } else {
//     // Thanh toán thất bại
//     $orderModel->updatePaymentStatus($data['orderId'], 'failed');
//     echo json_encode(['message' => 'Payment Failed']);
// }
