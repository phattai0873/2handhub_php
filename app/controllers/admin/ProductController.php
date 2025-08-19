<?php
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/category.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
class ProductController {
    private $productModel;
    private $categories;

    public function __construct($pdo) {
        $this->productModel = new Product($pdo);
        $this->categories = new Category($pdo); 
    }
    public function index() {
        $title = $_SESSION['user']['username'];

        // Lấy giá trị tìm kiếm
        $search = $_GET['search'] ?? null;

        // Thiết lập phân trang
        $limit = 4; // số sản phẩm / trang
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;

        // Lấy dữ liệu từ model
        $totalProducts = $this->productModel->countProducts($search);
        $totalPages = ceil($totalProducts / $limit);

        $products = $this->productModel->getAll($limit, $offset, $search);

        // Gửi sang view
        $view = __DIR__ . '/../../views/admin/product/index.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }


    public function updateStatus()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $productId = $_POST['id'] ?? null;
        $statusId = $_POST['status_id'] ?? null;

        if ($productId && $statusId) {
            $this->productModel->updateProductStatus($productId, $statusId);
        }
    }

    header('Location: index.php?folder=admin&controller=product&action=index');
    exit;
}

    public function detail() {
        $title = $_SESSION['user']['username'];
        $data = $this->productModel->getProductWithImages($_GET['id']);
        $product = $data['product'];
        $productImages = $data['images'];
        
        if ($product) {
            $view = __DIR__ . '/../../views/admin/product/detail.php';
            include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
        } else {
            echo "Sản phẩm không tồn tại.";
        }
    }

    public function add() {
        $title = $_SESSION['user']['username'];
        $categories = $this->categories->all();
        $view = __DIR__ . '/../../views/admin/product/create.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'user_id'       => $_POST['user_id'] ?? null,
                'product_name'  => $_POST['product_name'] ?? '',
                'description'   => $_POST['description'] ?? '',
                'price'         => $_POST['price'] ?? 0,
                'category_id'   => $_POST['category_id'] ?? null
            ];

            // Đường dẫn tuyệt đối đến thư mục uploads/images
            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/2handhub/uploads/images/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Ảnh chính
            $mainImagePath = null;
            if (!empty($_FILES['main_image']['name'])) {
                $mainImageName = time() . '_' . basename($_FILES['main_image']['name']);
                $mainImagePath = $mainImageName;
                move_uploaded_file($_FILES['main_image']['tmp_name'], $uploadDir . $mainImageName);
            }

            // Ảnh phụ
            $otherImagePaths = [];
            if (!empty($_FILES['other_images']['name'][0])) {
                foreach ($_FILES['other_images']['tmp_name'] as $key => $tmpName) {
                    if (!empty($_FILES['other_images']['name'][$key])) {
                        $otherImageName = time() . '_' . basename($_FILES['other_images']['name'][$key]);
                        move_uploaded_file($tmpName, $uploadDir . $otherImageName);
                        $otherImagePaths[] = $otherImageName;
                    }
                }
            }

            // Lưu DB
            $productId = $this->productModel->addProduct($data, $mainImagePath, $otherImagePaths);

            if ($productId) {
                $_SESSION['success_message'] = "Thêm sản phẩm thành công!";
                header('Location: index.php?folder=admin&controller=product&action=index');
                exit;
            } else {
                $_SESSION['error_message'] = "Lỗi: Không thể thêm sản phẩm.";
                header('Location: index.php?folder=admin&controller=product&action=create');
                exit;
            }
        } else {
            echo "Phương thức không hợp lệ!";
        }
    }
    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("Thiếu ID sản phẩm");
        }
        $title = $_SESSION['user']['username'];
        $categories = $this->categories->all();
        $data = $this->productModel->getProductWithImages($id);
        $product = $data['product'];
        $productImages = $data['images'];
        $view = __DIR__ . '/../../views/admin/product/edit.php';
        include __DIR__ . '/../../views/shared/layouts/admin/admin_layout.php';

    }

    public function update()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) die("Thiếu ID sản phẩm");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // ... trong if POST
            $rawPrice = $_POST['price'] ?? '';
            $rawPrice = trim($rawPrice);

            // nếu người dùng gõ 4.500.000 hoặc có dấu phẩy, loại bỏ ngăn cách
            $cleanPrice = str_replace([',', ' '], '', $rawPrice);

            // Chỉ cho phép số và tối đa 2 chữ số thập phân
            if (!preg_match('/^\d+(\.\d{1,2})?$/', $cleanPrice)) {
                die("Giá không hợp lệ");
            }

            $data = [
                'product_name' => $_POST['product_name'] ?? '',
                'description'  => $_POST['description'] ?? '',
                'price'        => $cleanPrice, 
                'status_id'    => $_POST['status_id'] ?? 1,
                'category_id'  => $_POST['category_id'] ?? null
            ];
             // Đường dẫn tuyệt đối đến thư mục uploads/images
            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/2handhub/uploads/images/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $mainImagePath = null;
            if (!empty($_FILES['main_image']['name'])) {
                $mainImageName = time() . '_' . basename($_FILES['main_image']['name']);
                move_uploaded_file($_FILES['main_image']['tmp_name'], $uploadDir . $mainImageName);
                $mainImagePath = $mainImageName;
            }

            $otherImagePaths = [];
            if (!empty($_FILES['other_images']['name'][0])) {
                foreach ($_FILES['other_images']['tmp_name'] as $key => $tmpName) {
                    if (!empty($_FILES['other_images']['name'][$key])) {
                        $otherImageName = time() . '_' . basename($_FILES['other_images']['name'][$key]);
                        move_uploaded_file($tmpName, $uploadDir . $otherImageName);
                        $otherImagePaths[] = $otherImageName;
                    }
                }
            }   

           
           $success =  $this->productModel->updateProduct($id, $data, $mainImagePath, $otherImagePaths);
            if ($success) {
                $_SESSION['success_message'] = "Cập nhật sản phẩm thành công!";
                header('Location: index.php?folder=admin&controller=product&action=index');
                exit;


            } else {
                $_SESSION['error_message'] = "Lỗi: Không thể cập nhật sản phẩm.";
                header('Location: index.php?folder=admin&controller=product&action=edit&id='. $id);
                exit;
            }
        }
    }


}
