<?php
require_once __DIR__ . '/../../models/Cart.php';
require_once __DIR__ . '/../../models/Product.php';

class CartController {
    private $cartModel;
    private $productModel;

    public function __construct($pdo) {
        $this->cartModel = new Cart($pdo);
        $this->productModel = new Product($pdo);
    }
    
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user']['user_id'])) {
            header('Location: /2handhub/publics/index.php?folder=auth&controller=login&action=index');
            exit;
        }

        $userId = $_SESSION['user']['user_id'];
        $cartItems = $this->cartModel->getCartItems($userId);
        $productsInCart = [];

        foreach ($cartItems as $productId => $item) {
            $product = $this->productModel->getProductBasic($productId);
            if (!$product) continue;

            $productsInCart[] = [
                'id'        => $productId,
                'name'      => $product['product_name'],
                'price'     => $product['price'],
                'image_url' => !empty($product['image_url']) 
                                ? $product['image_url'] 
                                : '/2handhub/publics/assets/images/default-product.png'
            ];
        }

        $cartProducts = $productsInCart;
        $view = __DIR__ . '/../../views/user/cart.php';
        include __DIR__ . '/../../views/shared/layouts/user/userLayout.php';
    }

    public function add() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        header('Content-Type: application/json');

        if (empty($_SESSION['user']['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            exit;
        }

        $userId    = $_SESSION['user']['user_id'];
        $productId = $_GET['id'] ?? null;

        if (!$productId) {
            echo json_encode(['success' => false, 'message' => 'ID sản phẩm không hợp lệ']);
            exit;
        }

        $product = $this->productModel->getProductBasic($productId);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
            exit;
        }

        $price = $product['price'] ?? 0;
        $this->cartModel->addToCart($productId, $userId, $price);

        echo json_encode(['success' => true]);
        exit;
    }

    public function buyNow() {
        if (session_status() === PHP_SESSION_NONE) {          
            session_start();
        }

        if (empty($_SESSION['user']['user_id'])) {
            header('Location: /2handhub/publics/index.php?folder=auth&controller=login&action=index');
            exit;
        }

        $userId    = $_SESSION['user']['user_id'];
        $productId = $_GET['id'] ?? null;

        if ($productId) {
            $product = $this->productModel->getProductBasic($productId);
            if ($product) {
                $price = $product['price'] ?? 0; 
                $this->cartModel->addToCart($productId, $userId, $price);
            }
        }

        header('Location: /2handhub/publics/index.php?folder=user&controller=cart&action=index&id=' . $productId . '&buyNow=1');
        exit;
    }

    public function remove() {
        if (session_status() === PHP_SESSION_NONE) {          
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['id'] ?? null;
            $userId = $_SESSION['user']['user_id'] ?? null;
            
            if ($productId && $userId) {
                $this->cartModel->removeFromCart($userId, $productId);

                if (!isset($_SESSION['cart'][$userId][$productId])) {
                    echo json_encode(["success" => true]);
                    return;
                } else {
                    echo json_encode([
                        "success" => false,
                        "message" => "Không thể xóa sản phẩm khỏi session",
                        "debug" => $_SESSION['cart'][$userId]
                    ]);
                    return;
                }
            }
            echo json_encode([
                "success" => false,
                "message" => "Thiếu dữ liệu userId hoặc productId",
                "debug" => [
                    "productId" => $productId,
                    "userId" => $userId
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Sai phương thức request"]);
        }
    }
}
