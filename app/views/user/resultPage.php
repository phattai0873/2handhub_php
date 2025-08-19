<?php require_once __DIR__ . '/../../helpers/pagination.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body { font-family: 'Open Sans', Arial, sans-serif; background-color: #f1f3f5; }

    /* Banner */
    .banner {
        background: linear-gradient(135deg, #ff6f00, #ff3d00);
        color: #fff;
        padding: 60px 20px;
        border-radius: 16px;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .banner h2 { font-size: 2.2rem; font-weight: 700; margin-bottom: 10px; }
    .banner p { font-size: 1.1rem; opacity: 0.9; }
    .banner::before {
        content: '';
        position: absolute; top: 0; left: 0;
        width: 100%; height: 100%;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
        opacity: 0.3;
    }

    /* Product Card */
    .product-card {
        transition: all 0.3s ease-in-out;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .product-card img {
        height: 250px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .product-card:hover img { transform: scale(1.08); }
    .product-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.15); transform: translateY(-8px); }
    .product-title { font-size: 1.2rem; font-weight: 600; color: #212529; min-height: 48px; margin-bottom: 10px; }
    .price { font-size: 1.1rem; font-weight: 700; color: #e74c3c; margin-bottom: 10px; }
    .description { font-size: 0.9rem; color: #6c757d; height: 45px; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }

    /* Pagination */
    .pagination { justify-content: center; margin-top: 40px; }
    .pagination .page-link { border-radius: 8px; color: #ff6f00; border: 1px solid #dee2e6; margin: 0 5px; transition: all 0.3s ease; }
    .pagination .page-link:hover { background-color: #ff6f00; color: #fff; border-color: #ff6f00; }
    .pagination .page-item.active .page-link { background-color: #ff6f00; border-color: #ff6f00; color: #fff; }

    @media (max-width: 768px) {
        .banner h2 { font-size: 1.8rem; }
        .banner p { font-size: 1rem; }
        .product-card img { height: 200px; }
        .product-title { font-size: 1rem; min-height: 40px; }
        .price { font-size: 1rem; }
        .description { font-size: 0.85rem; height: 40px; }
    }
    @media (max-width: 576px) {
        .banner { padding: 40px 15px; }
        .product-card img { height: 180px; }
    }
</style>

<div class="container my-5">
    <!-- Banner -->
    <div class="banner mb-5">
        <h2><i class="fas fa-search me-2"></i>Kết quả tìm kiếm</h2>
        <p>
            <?php if (!empty($searchQuery)): ?>
                Kết quả cho từ khóa: <strong><?php echo htmlspecialchars($searchQuery); ?></strong>
            <?php else: ?>
                Danh sách sản phẩm
            <?php endif; ?>
        </p>
    </div>

    <?php if (!empty($products)): ?>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="/2handhub/publics/index.php?folder=user&controller=ProductDetail&action=detail&id=<?php echo $product['product_id']; ?>" class="text-decoration-none text-dark">
                        <div class="card product-card h-100">
                            <img src="/2handhub/uploads/images/<?php echo $product['image_url'] ?? 'default.jpg'; ?>" class="card-img-top" alt="Ảnh sản phẩm">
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

        <?php renderPagination($totalProducts, $page, $limit, "index.php?folder=user&controller=Search&action=result&query=" . urlencode($searchQuery) . "&"); ?>
    <?php else: ?>
        <div class="alert alert-warning text-center mt-4">
            <i class="fas fa-exclamation-circle me-2"></i>Không tìm thấy sản phẩm nào phù hợp.
        </div>
    <?php endif; ?>
</div>
