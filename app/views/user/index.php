<?php require_once __DIR__ . '/../../helpers/pagination.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- <?php

if (session_status() === PHP_SESSION_NONE) session_start();
echo "</pre>";
print_r($_SESSION);
echo "</pre>";
?> -->

<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/2handhub/publics/assets/js/alerts.js"></script>
<?php if ($flash): ?>
<script>
    showAlert(
        "<?= $flash['icon']; ?>",
        "<?= addslashes($flash['text']); ?>",
        3000,
        null  
    );
</script>
<?php endif; ?>
<style>
    body {
        font-family: 'Open Sans', Arial, sans-serif;
        background-color: #f1f3f5;
    }

.banner {
    border-radius: 16px;
    overflow: hidden;
    position: relative;
}

.banner-bg {
    height: 300px;
    object-fit: cover;
    filter: brightness(0.7);
}

.banner-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(left, rgba(255,111,0,0.7), rgba(219, 219, 219, 0.7));
}

.banner-content {
    color: #fff;
    padding: 20px;
    max-width: 80%;
}

    /* Category Filter */
    .category-filter {
        margin-bottom: 30px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }
    .category-filter select {
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ced4da;
        font-size: 1rem;
        background-color: #fff;
        transition: border-color 0.3s ease;
    }
    .category-filter select:focus {
        border-color: #ff6f00;
        box-shadow: 0 0 5px rgba(255, 111, 0, 0.3);
        outline: none;
    }

    /* Product Card */
    .product-card {
        transition: all 0.3s ease-in-out;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    .product-card img {
        height: 250px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .product-card:hover img {
        transform: scale(1.08);
    }
    .product-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        transform: translateY(-8px);
    }
    .product-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #212529;
        min-height: 48px;
        margin-bottom: 10px;
    }
    .price {
        font-size: 1.1rem;
        font-weight: 700;
        color: #e74c3c;
        margin-bottom: 10px;
    }
    .description {
        font-size: 0.9rem;
        color: #6c757d;
        height: 45px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* Pagination */
    .pagination {
        justify-content: center;
        margin-top: 40px;
    }
    .pagination .page-link {
        border-radius: 8px;
        color: #ff6f00;
        border: 1px solid #dee2e6;
        margin: 0 5px;
        transition: all 0.3s ease;
    }
    .pagination .page-link:hover {
        background-color: #ff6f00;
        color: #fff;
        border-color: #ff6f00;
    }
    .pagination .page-item.active .page-link {
        background-color: #ff6f00;
        border-color: #ff6f00;
        color: #fff;
    }

    @media (max-width: 768px) {
        .banner h2 {
            font-size: 1.8rem;
        }
        .banner p {
            font-size: 1rem;
        }
        .product-card img {
            height: 200px;
        }
        .product-title {
            font-size: 1rem;
            min-height: 40px;
        }
        .price {
            font-size: 1rem;
        }
        .description {
            font-size: 0.85rem;
            height: 40px;
        }
    }
    @media (max-width: 576px) {
        .banner {
            padding: 40px 15px;
        }
        .product-card img {
            height: 180px;
        }
    }
</style>

<div class="container my-5">
    <div class="banner mb-5 position-relative text-center text-white">
        <img src="./../publics/assets/images/banner/banner1.jpg" 
            alt="Banner SecondHand" 
            class="img-fluid w-100 banner-bg">

        <div class="banner-overlay"></div>

        <!-- <div class="banner-content position-absolute top-50 start-50 translate-middle">
            <h2 class="fw-bold">Chợ Đồ Cũ 2HandHub</h2>
            <p>Mua bán đồ cũ chất lượng, giá rẻ – Nhanh chóng và an toàn</p>
        </div> -->
    </div>

    <h3 class="mb-4 text-center fw-bold">Sản phẩm mới nhất</h3>

    <div class="category-filter">
        <select class="form-select" aria-label="Category filter">
            <option value="">Tất cả danh mục</option>
            <option value="electronics">Đồ điện tử</option>
            <option value="clothing">Quần áo</option>
            <option value="furniture">Nội thất</option>
            <option value="others">Khác</option>
        </select>
    </div>

    <div class="row g-4">
        <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="/2handhub/publics/index.php?folder=user&controller=ProductDetail&action=detail&id=<?php echo $product['product_id']; ?>" class="text-decoration-none text-dark">
                    <div class="card product-card h-100">
                        <img src="./../uploads/images/<?php echo $product['image_url'] ?? 'default.jpg'; ?>" class="card-img-top" alt="Ảnh sản phẩm">
                        <div class="card-body">
                            <h5 class="product-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                            <p class="price">Giá: <?php echo number_format($product['price']); ?> ₫</p>
                            <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php renderPagination($totalProducts, $page, $limit, 'index.php?folder=user&controller=Home&action=index&'); ?>
</div>
