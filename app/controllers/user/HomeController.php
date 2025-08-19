<?php
    require_once __DIR__.'/../../models/product.php';
    require_once __DIR__.'/../../models/category.php';
class HomeController {  

    private $productModel;
    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
    }

    public function index() {
        include __DIR__ . '/../../helpers/pagination.php';

        $limit = 8;
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;

        $totalProducts = $this->productModel->getTotalProducts();
        $products = $this->productModel->getProducts($limit, $offset);

        $view = __DIR__.'/../../views/user/index.php';
        include __DIR__ .'/../../views/shared/layouts/user/userLayout.php';
    }
}