<?php
require_once __DIR__ . '/../../models/Product.php';

class SearchController {

    private $productModel;
    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
    }
    public function result() {
        $searchQuery = $_GET['query'] ?? '';
        $categoryId = $_GET['category'] ?? null;
        $page = $_GET['page'] ?? 1;
        $limit = 12;

        $result = $this->productModel->search($searchQuery, $categoryId, $page, $limit);

        $products = $result['products'];
        $totalProducts = $result['total'];

        $view = __DIR__ . '/../../views/user/resultPage.php';
        include __DIR__ . '/../../views/shared/layouts/user/userLayout.php';
    }
    public function suggest() {
        $keyword = $_GET['query'] ?? '';
        if ($keyword) {
            $results = $this->productModel->search($keyword, null, 1, 5)['products'];

            foreach ($results as $product) {
                echo '<div class="list-group-item suggest-item" style="cursor:pointer;">' 
                    . htmlspecialchars($product['product_name']) . 
                    '</div>';
            }
        }
    }
}
