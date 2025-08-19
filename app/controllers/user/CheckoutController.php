<?php
require_once __DIR__ . '/../../models/product.php';
require_once __DIR__ . '/../../models/cart.php';
require_once __DIR__ . '/../../models/order.php';
require_once __DIR__ . '/../../models/userAddress.php';
require_once __DIR__ . '/../../services/MomoService.php';

class CheckoutController {  
    private $pdo;
    private $productModel;
    private $cartModel;
    private $orderModel;
    private $momoService;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->productModel = new Product($pdo);
        $this->cartModel = new Cart($pdo);
        $this->orderModel = new OrderModel($pdo);
        $this->momoService = new MomoService($pdo);
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }        

        $userId = $_SESSION['user']['user_id'] ?? null;
        if (empty($userId)) {
            header("Location: /2handhub/publics/index.php?folder=auth&controller=login&action=index");
            exit;
        }

        $cartItems = $this->cartModel->getCartItems($userId);
        if (empty($cartItems)) {
            echo "Giỏ hàng trống. Vui lòng thêm sản phẩm trước khi thanh toán.";
            return;
        }

        $addressModel = new UserAddress($this->pdo);
        $addresses = $addressModel->getAddressByUserId($userId);

        $productModel = $this->productModel;
        $checkoutProducts = [];

        $selectedProducts = array_map('intval', $_POST['selected_products'] ?? []);

        foreach ($cartItems as $productId => $item) {
            $product = $productModel->getProductBasic($productId);
            if (!$product) continue;

            $checkoutProducts[] = [
                'id'        => $productId,
                'name'      => $product['product_name'],
                'price'     => $product['price'],
                'image_url' => !empty($product['image_url']) 
                                ? $product['image_url'] 
                                : '/2handhub/publics/assets/images/default-product.png',
                'user_id'   => $userId  
            ];
        }

        // nếu có POST, lọc chỉ những sản phẩm được chọn
        if (!empty($selectedProducts)) {
            $checkoutProducts = array_filter($checkoutProducts, function($p) use ($selectedProducts) {
                return in_array($p['id'], $selectedProducts);
            });
        }

        $view = __DIR__ . '/../../views/user/checkout.php';
        include __DIR__ . '/../../views/shared/layouts/user/userLayout.php';
    }


   public function processCheckout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    try {
        $userId  = $_POST['user_id'] ?? ($_SESSION['user']['user_id'] ?? null);
        $method  = $_POST['payment_method'] ?? 'cod';
        $address = $_POST['address_id'] ?? null;

        if (!$userId || !$method || !$address) {
            throw new Exception("Thiếu thông tin đặt hàng");
        }

        $cartItems = $this->cartModel->getCartItems($userId);
        if (empty($cartItems)) {
            throw new Exception("Giỏ hàng trống");
        }

        $selectedProducts = array_map('intval', array_keys($_POST['selected_products'] ?? []));
        if (empty($selectedProducts)) {
            throw new Exception("Bạn chưa chọn sản phẩm nào để thanh toán");
        }

        $cartTotal = 0;
        $orderDetails = [];

        foreach ($cartItems as $item) {
            $productId = $item['product_id'];
            $quantity  = $item['quantity'] ?? 1;

            if (in_array($productId, $selectedProducts)) {
                $price = $item['price'] * $quantity;
                $cartTotal += $price;

                $orderDetails[] = [
                    'product_id' => $productId,
                    'quantity'   => $quantity
                ];
            }
        }

        if ($cartTotal <= 0) {
            throw new Exception("Tổng tiền không hợp lệ");
        }

        do {
            $orderCode = time() . rand(1000, 9999);
            $exists = $this->orderModel->checkOrderCodeExists($orderCode);
        } while ($exists);

        $orderId = $this->orderModel->addOrder($userId, $address, $method, $cartTotal, $orderCode);
        if (!$orderId) {
            throw new Exception("Không thể tạo đơn hàng");
        }

        foreach ($orderDetails as $detail) {
            $this->orderModel->addOrderDetail($orderId, $detail['product_id'], $detail['quantity']);
            $this->cartModel->removeFromCart($userId, $detail['product_id']);
            $this->productModel->markAsSold($detail['product_id']);
        }

        if ($method === 'momo') {
        $result = $this->momoService->createPayment($orderCode, $cartTotal);

        if (!isset($result['payUrl'])) {
            throw new Exception("Lỗi Momo API");
        }

            $_SESSION['flash'] = [
                'icon' => 'info',
                'text' => "Đơn hàng đã tạo thành công. Mã : $orderCode",
                'redirect' => null
            ];

        header("Location: " . $result['payUrl']);
        exit;

        } elseif ($method === 'cod') {
            $_SESSION['flash'] = [
                'icon' => 'success',
                'text' => "Đơn hàng đã tạo thành công. Mã: $orderCode",
                'redirect' => null
            ];

            header("Location: /2handhub/publics/index.php?folder=user&controller=home&action=index");
            exit;
        }


    } catch (Exception $e) {
        $_SESSION['flash'] = [
            'icon' => 'error',
            'text' => $e->getMessage(),
            'redirect' => null
        ];
        header("Location: /2handhub/publics/index.php?folder=user&controller=cart&action=index");
        exit;
    }
}
}
