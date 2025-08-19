<?php
class ReportModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Tổng doanh thu
    public function getTotalRevenue() {
        $stmt = $this->pdo->query("SELECT SUM(total_price) as revenue FROM orders WHERE status = 'completed' ");
        return $stmt->fetch(PDO::FETCH_ASSOC)['revenue'];
    }

    // Tổng số lượng món bán ra
   public function getTotalQuantitySoldLast30Days() {
    $stmt = $this->pdo->query("
        SELECT SUM(quantity) AS total_quantity
        FROM orderdetails od
        JOIN orders o ON od.order_id = o.order_id
        WHERE o.status = 'completed'
          AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
    return $stmt->fetch(PDO::FETCH_ASSOC)['total_quantity'];
}


    // Món bán nhiều nhất
    public function getBestSellingProduct() {
        $stmt = $this->pdo->query("
            SELECT p.product_name, SUM(od.quantity) as qty
            FROM orderdetails od
            JOIN orders o ON od.order_id = o.order_id
            JOIN products p ON od.product_id = p.product_id
            WHERE o.status = 'completed' AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY p.product_id
            ORDER BY qty DESC
            LIMIT 1
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Món bán ít nhất
    public function getLeastSellingProduct() {
        $stmt = $this->pdo->query("
            SELECT p.product_name, SUM(od.quantity) as qty
            FROM orderdetails od
            JOIN orders o ON od.order_id = o.order_id
            JOIN products p ON od.product_id = p.product_id
            WHERE o.status = 'completed' AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY p.product_id
            ORDER BY qty ASC
            LIMIT 1
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Dữ liệu biểu đồ doanh thu theo ngày
    public function getRevenue() {
        $stmt = $this->pdo->query("
            SELECT DATE(created_at) as date, SUM(total_price) as revenue
            FROM orders
            WHERE status = 'completed'
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getRevenueToday() {
        $stmt = $this->pdo->query("
            SELECT SUM(total_price) AS revenue
            FROM orders
            WHERE DATE(created_at) = CURDATE()
        ");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['revenue'] ?? 0; // Nếu null thì trả về 0
    }
     public function getRevenueToday1() {
        $stmt = $this->pdo->query("
            SELECT SUM(total_price) AS revenue
            FROM orders
            WHERE status = 'completed'
            AND DATE(created_at) = CURDATE()
        ");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['revenue'] ?? 0; // Nếu null thì trả về 0
    }
    public function getTotalRevenue30Day() {
        $stmt = $this->pdo->query("
            SELECT SUM(total_price) AS total
            FROM orders
            WHERE status = 'completed'
            AND created_at >= CURDATE() - INTERVAL 30 DAY
        ");
        return (float) $stmt->fetchColumn(); // trả về số
    }
    // Lấy số lượng đơn hàng theo ngày trong 7 ngày gần nhất
    public function getOrdersLast7Days() {
        $stmt = $this->pdo->query("
            SELECT DATE(created_at) AS date, COUNT(*) AS total_orders
            FROM orders
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 1. Tổng số lượng món bán ra hôm nay
    public function getTodayTotalQuantity() {
        $sql = "
            SELECT SUM(od.quantity) AS total_quantity
            FROM orders o
            JOIN orderdetails od ON o.order_id = od.order_id
            WHERE DATE(o.created_at) = CURDATE()
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total_quantity'] ?? 0;
    }

    // 2. Món bán chạy nhất
    public function getBestSellingProductToDay() {
        $sql = "
            SELECT p.product_name, SUM(od.quantity) AS qty
            FROM orders o
            JOIN orderdetails od ON o.order_id = od.order_id
            JOIN products p ON od.product_id = p.product_id
            WHERE DATE(o.created_at) = CURDATE()
            GROUP BY p.product_id
            ORDER BY qty DESC
            LIMIT 1
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['product_name' => 'Không có', 'qty' => 0];
    }

    // 3. Thống kê đơn hàng theo trạng thái (cột)
   public function getOrderStatusStats() {
        $sql = "
            SELECT status, COUNT(*) AS total
            FROM orders
            WHERE DATE(created_at) = CURDATE()
            GROUP BY status
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Khởi tạo mặc định
        $stats = [
            'pending'   => 0,
            'confirmed' => 0,
            'shipping'  => 0,
            'completed' => 0,
            'cancelled' => 0
        ];

        foreach ($result as $row) {
            $status = $row['status'];
            if (isset($stats[$status])) {
                $stats[$status] = (int) $row['total'];
            }
        }

        return $stats;
    }

    
}
