<?php

class OrderModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function addOrder($userId, $addressId, $method, $totalPrice, $orderCode) {
        try {
            $sql = "INSERT INTO orders (user_id, address_id, order_code, total_price, payment_method) 
                    VALUES (:user_id, :address_id, :order_code, :total_price, :payment_method)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':user_id' => $userId,
                ':address_id' => $addressId,
                ':order_code' => $orderCode,
                ':total_price' => (float)$totalPrice,
                ':payment_method' => $method
            ]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            echo "Lỗi SQL: " . $e->getMessage();
            return false;
        }
    }

    public function checkOrderCodeExists($orderCode) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM orders WHERE order_code = ?");
        $stmt->execute([$orderCode]);
        return $stmt->fetchColumn() > 0;
    }
    // public function getOrderById($orderId) {
    //     $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
    //     $stmt->execute([$orderId]);
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }

    public function getOrderById($orderId) {
        $sql = "SELECT o.*, u.username, u.fullname, u.email, u.phone,
                       a.address_line, a.city, a.district, a.ward
                FROM orders o
                JOIN users u ON o.user_id = u.user_id
                JOIN userAddresses a ON o.address_id = a.address_id
                WHERE o.order_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

     public function countOrders($status = null, $search = null) {
        $sql = "SELECT COUNT(*) FROM orders o JOIN users u ON o.user_id = u.user_id WHERE 1=1";
        $params = [];

        if ($status) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        if ($search) {
            $sql .= " AND o.order_id LIKE ?";
            $params[] = "%$search%";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

        public function getOrders($limit, $offset, $status = null, $search = null) {
        $sql = "SELECT o.order_id, u.username, o.total_price, o.status, o.created_at, o.payment_method, o.is_paid
                FROM orders o
                JOIN users u ON o.user_id = u.user_id
                WHERE 1=1";
        $params = [];

        if ($status) {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        if ($search) {
            $sql .= " AND o.order_id LIKE ?";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY o.order_id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

     public function getAllOrders() {
        $sql = "SELECT o.order_id, u.username, o.total_price, o.status, o.created_at,
                       o.payment_method, o.is_paid
                FROM orders o
                JOIN users u ON o.user_id = u.user_id
                ORDER BY o.order_id DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrdersByStatus($status) {
        $sql = "SELECT o.order_id, u.username, o.total_price, o.status, o.created_at,o.payment_method, o.is_paid
                FROM orders o
                JOIN users u ON o.user_id = u.user_id
                WHERE o.status = ?
                ORDER BY o.order_id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addOrderDetail($orderId, $productId, $qty) {
        $sql = "INSERT INTO orderDetails (order_id, product_id, quantity) 
                VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$orderId, $productId, $qty]);
    }

    public function updateStatus($orderId, $status) {
        if ($status === 'completed') {
            $sql = "UPDATE orders SET status = ?, is_paid = 1 WHERE order_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$status, $orderId]);
        } else {
            $sql = "UPDATE orders SET status = ? WHERE order_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$status, $orderId]);
        }
    } 



    public function updatePaymentStatus($orderCode, $status) {
        $statusInt = $status === 'paid' ? 1 : 0;
        $sql = "UPDATE orders SET is_paid = $statusInt WHERE order_code = '$orderCode'";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute();
        if (!$result) {
            $err = $stmt->errorInfo();
            file_put_contents(__DIR__.'/../logs/momo_ipn.log', "PDO Error: ".print_r($err,true).PHP_EOL, FILE_APPEND);
        } else {
            $rows = $stmt->rowCount();
            file_put_contents(__DIR__.'/../logs/momo_ipn.log', "Rows affected: $rows".PHP_EOL, FILE_APPEND);
        }
        return $result;
    }

    public function countUserOrders($userId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public function getUserOrdersPaginatedWithProducts($userId, $limit, $offset) {
    $limit = (int)$limit;
    $offset = (int)$offset;

    $stmt = $this->pdo->prepare("
        SELECT 
            o.*,
            a.address_line, a.ward, a.district, a.city,
            od.product_id,
            p.product_name, p.image_url, p.price AS order_price

        FROM orders o
        LEFT JOIN userAddresses a ON o.address_id = a.address_id
        LEFT JOIN orderDetails od ON o.order_id = od.order_id
        LEFT JOIN products p ON od.product_id = p.product_id
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC
        LIMIT $limit OFFSET $offset
    ");
    $stmt->execute([$userId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Gom nhóm sản phẩm theo từng order
    $orders = [];
    foreach ($rows as $row) {
        $orderId = $row['order_id'];
        if (!isset($orders[$orderId])) {
            $orders[$orderId] = [
                'order_id'    => $row['order_id'],
                'user_id'     => $row['user_id'],
                'total_price'=> $row['total_price'],
                'status'      => $row['status'],
                'created_at'  => $row['created_at'],
                'address'     => [
                    'address_line'=> $row['address_line'],
                    'ward'        => $row['ward'],
                    'district'    => $row['district'],
                    'city'        => $row['city']
                ],
                'products'    => []
            ];
        }

        if ($row['product_id']) {
            $orders[$orderId]['products'][] = [
                'product_id'   => $row['product_id'],
                'product_name' => $row['product_name'],
                'image_url'    => $row['image_url'],
                'quantity'     => 1,          // mặc định 1 vì không có quantity
                'price'        => $row['order_price']
            ];
        }
    }

    return array_values($orders);
}

    public function getUserOrders($userId) {
        $stmt = $this->pdo->prepare("
                SELECT o.*, a.address_line, a.ward, a.district, a.city
                FROM orders o
                LEFT JOIN userAddresses a ON o.address_id = a.address_id
                WHERE o.user_id = ?
                ORDER BY o.created_at DESC
            ");
        $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderDetailsForHistory($orderId) {
        $stmt = $this->pdo->prepare("
            SELECT od.*, p.product_name, p.price
            FROM orderDetails od
            LEFT JOIN products p ON od.product_id = p.product_id
            WHERE od.order_id = ?
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderByCode($orderCode) {
        $stmt = $this->pdo->prepare("
            SELECT o.*, u.username, a.address_line, a.city, a.district, a.ward
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.user_id
            LEFT JOIN useraddresses a ON o.address_id = a.address_id
            WHERE o.order_code = :order_code
            LIMIT 1
        ");
        $stmt->execute(['order_code' => $orderCode]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrderDetails($orderId) {
        $sql = "SELECT o.order_id, u.username, u.fullname, u.email, u.phone,
                    a.city, a.district, a.ward,
                    o.total_price, o.status, o.payment_method, o.is_paid, o.created_at
                FROM orders o
                JOIN users u ON o.user_id = u.user_id
                JOIN useraddresses a ON o.address_id = a.address_id
                WHERE o.order_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($order) {
            $sqlDetails = "SELECT p.product_name, p.image_url, od.quantity, p.price
                        FROM orderDetails od
                        JOIN products p ON od.product_id = p.product_id
                        WHERE od.order_id = ?";
            $stmt2 = $this->pdo->prepare($sqlDetails);
            $stmt2->execute([$orderId]);
            $order['items'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        }

        return $order;
    }

    public function getInvoiceData($orderId) {
        return $this->getOrderDetails($orderId); // tái sử dụng hàm trên
    }

    // public function getOrderDetails($orderId) {
    //     $stmt = $this->pdo->prepare("
    //         SELECT od.*, p.product_name, p.price
    //         FROM orderDetails od
    //         LEFT JOIN products p ON od.product_id = p.product_id
    //         WHERE od.order_id = ?
    //     ");
    //     $stmt->execute([$orderId]);
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }
    // public function updateStatus($orderId, $status) {
    //     $stmt = $this->pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    //     return $stmt->execute([$status, $orderId]);
    // }



}   
?> 