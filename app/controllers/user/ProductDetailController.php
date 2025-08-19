<?php
    require_once __DIR__ . '/../../models/product.php';

class ProductDetailController {

    private $productModel;
    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
    }
    public function detail() {
        $data = $this->productModel->getProductWithImages($_GET['id']);
        $productDetail = $data['product'];
        $productDetailImages = $data['images'];
        
        if ($productDetail) {
            $view = __DIR__ . '/../../views/user/productDetail.php';
            include __DIR__ .'/../../views/shared/layouts/user/userLayout.php';
        } else {
            echo "Sản phẩm không tồn tại.";
        }
    }
}



