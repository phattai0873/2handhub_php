<?php
require_once __DIR__ . '/../../config/db_connect.php';

class Product {
    private $pdo;
    private $tablename = 'products';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($limit, $offset, $search = null) {
        $sql = "
            SELECT 
                {$this->tablename}.*, 
                categories.category_name
            FROM {$this->tablename}
            LEFT JOIN categories ON {$this->tablename}.category_id = categories.category_id
            WHERE 1=1
        ";

        $params = [];

        // Nếu có tìm kiếm theo tên (dùng LIKE để tìm một phần)
        if (!empty($search)) {
            $sql .= " AND {$this->tablename}.product_name LIKE :search";
            $params[':search'] = "%" . $search . "%"; // thêm % để tìm theo từ khóa
        }

        $sql .= " ORDER BY {$this->tablename}.product_id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);

        // Bind giá trị tìm kiếm (nếu có)
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }

        // Bind limit và offset
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProducts($limit, $offset) {
        $limit = (int)$limit;
        $offset = (int)$offset;

        $sql = "SELECT * FROM products 
                WHERE is_sold = 0 
                LIMIT $limit OFFSET $offset";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalProducts() {
        $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM products");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    public function getProductBasic($product_id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, c.category_name, s.status_name
            FROM {$this->tablename} p
            LEFT JOIN categories c ON p.category_id = c.category_id
            LEFT JOIN StatusOfProduct s ON p.status_id = s.status_id
            WHERE p.product_id = ? AND p.is_sold = 0
        ");
        $stmt->execute([$product_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getProductWithImages($product_id) {
        $product = $this->getProductBasic($product_id);
        if (!$product) return null;

        $stmt = $this->pdo->prepare("
            SELECT image_url
            FROM productImageDetail
            WHERE product_id = ?
        ");
        $stmt->execute([$product_id]);
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'product' => $product,
            'images' => $images
        ];
    }

    public function markAsSold($productId) {
        $sql = "UPDATE products SET is_sold = 1 WHERE product_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$productId]);
    }
    public function getProductByCategory($category_id) {
        $stmt = $this->pdo->prepare("
            SELECT 
                {$this->tablename}.*, 
                categories.category_name, 
            FROM {$this->tablename}
            LEFT JOIN categories ON {$this->tablename}.category_id = categories.category_id
            WHERE {$this->tablename}.category_id = ?
        ");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function search($keyword, $categoryId = null, $page = 1, $limit = 12) {
        $offset = ($page - 1) * $limit;

        $sql = "SELECT SQL_CALC_FOUND_ROWS * FROM products WHERE is_sold=0 AND product_name LIKE :keyword";
        $params = [':keyword' => "%$keyword%"];

        if ($categoryId) {
            $sql .= " AND category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        $sql .= " ORDER BY product_name ASC LIMIT :offset, :limit";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);

        foreach ($params as $key => $val) {
            if ($key !== ':offset' && $key !== ':limit') {
                $stmt->bindValue($key, $val);
            }
        }

        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalStmt = $this->pdo->query("SELECT FOUND_ROWS()");
        $total = $totalStmt->fetchColumn();

        return ['products' => $products, 'total' => $total];
    }
    

    public function getAllForUser() {
        $sql = "
            SELECT 
                {$this->tablename}.*, 
                categories.category_name
            FROM {$this->tablename}
            LEFT JOIN categories ON {$this->tablename}.category_id = categories.category_id
            ORDER BY {$this->tablename}.product_id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById($product_id) {
        $stmt = $this->pdo->prepare("
            SELECT {$this->tablename}.*, categories.category_name
            FROM {$this->tablename}
            LEFT JOIN categories ON {$this->tablename}.category_id = categories.category_id
            WHERE {$this->tablename}.product_id = ?
        ");
        $stmt->execute([$product_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProductStatus($productId, $statusId)
    {
        $stmt = $this->pdo->prepare("UPDATE products SET status_id = :status_id WHERE product_id = :product_id");
        return $stmt->execute([
            ':status_id' => $statusId,
            ':product_id' => $productId
        ]);
    }

    public function countProducts($search = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->tablename} WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND {$this->tablename}.product_id = :search";
            $params[':search'] = $search;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

     public function addProduct($data, $mainImage, $otherImages) {
        // Thêm sản phẩm (ảnh chính)
        $stmt = $this->pdo->prepare("
            INSERT INTO products (user_id, product_name, description, price, category_id, image_url, status_id)
            VALUES (:user_id, :product_name, :description, :price, :category_id, :image_url, :status_id)
        ");
        $stmt->execute([
            ':user_id' => 1,
            ':product_name' => $data['product_name'],
            ':description' => $data['description'],
            ':price' => $data['price'],
            ':category_id' => $data['category_id'],
            ':image_url' => $mainImage,
            ':status_id' => 1 // trạng thái mặc định
        ]);

        $product_id = $this->pdo->lastInsertId();

        // Thêm ảnh phụ
        if (!empty($otherImages)) {
            $stmt = $this->pdo->prepare("INSERT INTO productimagedetail (product_id, image_url) VALUES (?, ?)");
            foreach ($otherImages as $img) {
                $stmt->execute([$product_id, $img]);
            }
        }

        return $product_id;
    }

   public function updateProduct($id, $data, $mainImagePath = null, $otherImagePaths = [])
{
    try {
        $sql = "UPDATE products SET product_name = ?, description = ?, price = ?, status_id = ?, category_id = ?";
        $params = [$data['product_name'], $data['description'], $data['price'], $data['status_id'], $data['category_id']];

        if ($mainImagePath) {
            $sql .= ", image_url = ?";
            $params[] = $mainImagePath;
        }

        $sql .= " WHERE product_id = ?";
        $params[] = $id;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        if (!empty($otherImagePaths)) {
            $stmtDel = $this->pdo->prepare("DELETE FROM productimagedetail WHERE product_id = ?");
            $stmtDel->execute([$id]);

            foreach ($otherImagePaths as $path) {
                $stmtImg = $this->pdo->prepare("INSERT INTO productimagedetail (product_id, image_url) VALUES (?, ?)");
                $stmtImg->execute([$id, $path]);
            }
        }

        return true;
    } catch (PDOException $e) {
        error_log($e->getMessage()); 
        return false; 
    }
}

}
