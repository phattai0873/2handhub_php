<?php
require_once __DIR__ . '/../../models/Report.php';
class DashboardController {
    private $reportModel;
    public function index() {
        session_start();

        if (!$this->isUserLoggedIn() || !$this->hasRole(1)) {
            // var_dump($_SESSION);
            header('Location: /2handhub/publics/index.php?folder=auth&controller=login&action=index');
            exit();
        }

        $this->renderDashboard();
    }
    
    public function __construct($pdo) {
        $this->reportModel = new ReportModel($pdo);
    }
    private function isUserLoggedIn() {
        return isset($_SESSION['user']['username'], $_SESSION['user']['role_id']);
    }

    private function hasRole($roleId) {
        return isset($_SESSION['user']['role_id']) && $_SESSION['user']['role_id'] == $roleId;
    }

    private function renderDashboard() {
        $title = $_SESSION['user']['username'];
        $orderStats = $this->reportModel->getOrderStatusStats();
        $totalRevenuebydate = $this->reportModel->getRevenueToday();
        $totalQuantity = $this->reportModel->getTodayTotalQuantity();
        $bestProduct = $this->reportModel->getBestSellingProductToDay();
        $view = __DIR__ . '/../../views/admin/dashboard.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }
}
