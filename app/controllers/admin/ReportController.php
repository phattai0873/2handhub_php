<?php
require_once __DIR__ . '/../../models/Report.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
class ReportController {
    private $reportModel;

    public function __construct($pdo) {
        $this->reportModel = new ReportModel($pdo);
    }

    public function index() {
        $title = $_SESSION['user']['username'];
        $chartData = $this->reportModel->getOrdersLast7Days();
        $totalRevenue = $this->reportModel->getTotalRevenue();
        $totalRevenuebydate = $this->reportModel->getRevenueToday();
        $total30Revenue = $this->reportModel->getTotalRevenue30Day();
        $totalQuantity = $this->reportModel->getTotalQuantitySoldLast30Days();
        $bestProduct = $this->reportModel->getBestSellingProduct();
        $leastProduct = $this->reportModel->getLeastSellingProduct();
        $view = __DIR__ . '/../../views/admin/report.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }
}
