<?php
require_once __DIR__ . "/../../config/config.php";
require_once __DIR__ . '/../helpers/momo_request_signature.php';
require_once __DIR__ . '/../models/Order.php';
class MomoService {
    private $partnerCode = MOMO_PARTNER_CODE;
    private $accessKey   = MOMO_ACCESS_KEY;
    private $secretKey   = MOMO_SECRET_KEY;
    private $endpoint    = MOMO_ENDPOINT;
    private $orderModel;
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->orderModel = new OrderModel($pdo);
    }

    public function createPayment($orderId, $amount) {
        $amount  = (int) round((float) $amount);

        if ($orderId <= 0 || $amount <= 0) {
            return ['error' => 'Invalid orderId or amount'];
        }

        $orderInfo   = "Thanh toán đơn hàng #{$orderId}";
        $redirectUrl = BASE_URL . "/2handhub/publics/index.php?folder=user&controller=home&action=index";
        $ipnUrl      = BASE_URL . "/2handhub/publics/payment_ipn.php";
        $requestId   = time() . rand(100,999);
        $requestType = "payWithATM";
        $extraData   = "";

        $data = [
            'partnerCode' => $this->partnerCode,
            'partnerName' => "Test",
            'storeId'     => "MomoTestStore",
            'requestId'   => $requestId,
            'amount'      => $amount,
            'orderId'     => $orderId,
            'orderInfo'   => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl'      => $ipnUrl,
            'lang'        => 'vi',
            'extraData'   => $extraData,
            'requestType' => $requestType,
        ];
        
        $data['signature'] = buildRequestSignature($this->accessKey, $data, 'request', $this->secretKey);

        date_default_timezone_set('Asia/Ho_Chi_Minh');
        file_put_contents(__DIR__ . '/momo_request.log',
            "[" . date('Y-m-d H:i:s') . "]\n" . print_r($data, true) . "\n",
            FILE_APPEND
        );
    
        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_TIMEOUT        => 20
        ]);

        $result = curl_exec($ch);
        if ($result === false) {
            $error = curl_error($ch);
            curl_close($ch);
            return ['error' => $error];
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $jsonResult = json_decode($result, true);

        $logFile = __DIR__ . "/momo_payment_log.txt";
        file_put_contents($logFile, "[" . date("Y-m-d H:i:s") . "]\n", FILE_APPEND);
        file_put_contents($logFile, "Request Data: " . print_r($data, true) . "\n", FILE_APPEND);
        file_put_contents($logFile, "Response: " . print_r($jsonResult, true) . "\n\n", FILE_APPEND);
        
        if ($httpCode !== 200 || !is_array($jsonResult)) {
            return ['error' => 'Invalid response from Momo', 'raw' => $result];
        }

        return $jsonResult;
    }

    // public function retryMomo($orderCode) {
    //     $order = $this->orderModel->getOrderByCode($orderCode);

        
    //     if ($order && $order['status'] === 'pending' && (int)$order['is_paid'] === 0) {
    //         $result = $this->createPayment($order['order_code'], $order['total_price']);
    //         if (isset($result['payUrl'])) {
    //             header("Location: " . $result['payUrl']);
    //             exit;
    //         }
    //     }

    //     $_SESSION['flash'] = [
    //         'icon' => 'error',
    //         'text' => "Không thể thanh toán lại đơn hàng này",
    //         'redirect' => null
    //     ];
    //     header("Location: /2handhub/publics/index.php?folder=user&controller=order&action=history");
    //     exit;
    // }
}
