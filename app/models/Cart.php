<?php
require_once __DIR__ . '/../models/Product.php';

class Cart {
    private $productModel;
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->productModel = new Product($pdo);
    }

    public function getCartItems($userId) {
        if (!isset($_SESSION['cart'][$userId])) {
            return [];
        }

        $items = $_SESSION['cart'][$userId];
        $validItems = [];

        foreach ($items as $productId => $item) {
            $product = $this->productModel->getProductBasic($productId);

            if (!$product || $product['is_sold'] == 1) {
                $this->removeFromCart($userId, $productId);
                continue;
            }

            $validItems[$productId] = array_merge($item, $product);
        }

        return $validItems;
    }

    public function addToCart($productId, $userId = null, $price = 0) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (!isset($_SESSION['cart'][$userId])) {
            $_SESSION['cart'][$userId] = [];
        }

        $_SESSION['cart'][$userId][$productId] = [
            'product_id' => $productId,
            'price'      => $price
        ];

        setcookie(
            'cart_' . $userId,
            json_encode($_SESSION['cart'][$userId]),
            time() + (60 * 60 * 24 * 30),
            "/"
        );
    }

    public function removeFromCart($userId, $productId) {
        if (isset($_SESSION['cart'][$userId][$productId])) {
            unset($_SESSION['cart'][$userId][$productId]);
        }
    }
}
