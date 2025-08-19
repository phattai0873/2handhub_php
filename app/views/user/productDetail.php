<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .product-image {
        width: 100%;
        max-height: 450px;
        object-fit: contain;
        border-radius: 12px;
        border: 1px solid #e9ecef;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    .product-image:hover {
        transform: scale(1.03);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .thumbnail-list {
        display: flex;
        gap: 12px;
        margin-top: 20px;
        overflow-x: auto;
        padding-bottom: 12px;
        scrollbar-width: thin;
        scrollbar-color: #ff6f00 #f1f3f5;
    }
    .thumbnail {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #e9ecef;
        cursor: pointer;
        opacity: 0.7;
        transition: opacity 0.3s ease, transform 0.2s ease, border-color 0.3s ease;
    }
    .thumbnail:hover,
    .thumbnail.active {
        opacity: 1;
        border-color: #ff6f00;
        transform: scale(1.05);
    }
    .product-title {
        font-size: 2rem;
        font-weight: 600;
        color: #212529;
        margin-bottom: 20px;
    }
    .price {
        font-size: 2.2rem;
        font-weight: 700;
        color: #c62828;
        margin-bottom: 20px;
    }
    .btn-primary {
        background-color: #ff6f00;
        border: none;
        height: 52px;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 500;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-primary:hover {
        background-color: #e65100;
        transform: translateY(-2px);
    }
    .btn-outline-secondary {
        border: 2px solid #ff6f00;
        color: #ff6f00;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn-outline-secondary:hover {
        background-color: #ff6f00;
        color: #fff;
        transform: translateY(-2px);
    }
    .quantity-control {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
    }
    .quantity-control input {
        width: 80px;
        text-align: center;
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 8px;
        font-size: 1rem;
    }
    .quantity-control label {
        font-weight: 500;
        color: #495057;
    }
    .key-features {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 12px;
        margin-top: 20px;
    }
    .key-features ul {
        padding-left: 20px;
        font-size: 0.95rem;
        color: #495057;
    }
    .key-features li {
        margin-bottom: 10px;
    }
    @media (max-width: 768px) {
        .product-image { max-height: 350px; }
        .product-title { font-size: 1.6rem; }
        .price { font-size: 1.8rem; }
        .thumbnail { width: 70px; height: 70px; }
        .btn-primary, .btn-outline-secondary { padding: 10px 20px; }
    }
    @media (max-width: 576px) {
        .quantity-control input { width: 60px; }
    }

    /* Lightbox */
    .lightbox {
        display: none; 
        position: fixed; 
        z-index: 9999; 
        left: 0; top: 0; 
        width: 100%; height: 100%; 
        background: rgba(0,0,0,0.9); 
        justify-content: center; 
        align-items: center; 
        flex-direction: column;
    }
    .lightbox-content {
        position: relative;
        display: flex;
        align-items: center;
    }
    .lightbox img {
        max-width: 80%;
        max-height: 80vh;
    }
    .close {
        position: absolute; 
        top: 15px; 
        right: 35px; 
        color: white; 
        font-size: 40px; 
        cursor: pointer;
    }
    .prev, .next {
        cursor: pointer; 
        color: white; 
        font-size: 50px; 
        padding: 10px;
        user-select: none;
    }
    .lightbox-thumbnails {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }
    .lightbox-thumbnails img {
        width: 60px; 
        height: 60px; 
        object-fit: cover; 
        cursor: pointer; 
        border: 2px solid transparent;
    }
    .lightbox-thumbnails img.active {
        border-color: #007bff;
    }
</style>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-6 col-md-12">
            <img src="./../Uploads/images/<?php echo htmlspecialchars($productDetail['image_url'] ?? 'default.jpg'); ?>" 
                alt="<?php echo htmlspecialchars($productDetail['product_name']); ?>" 
                class="product-image shadow-sm" 
                id="mainImage"
                onclick="openLightbox(0)">
            
            <div id="lightbox" class="lightbox">
                <span class="close" onclick="closeLightbox()">&times;</span>
                <div class="lightbox-content">
                    <span class="prev" onclick="changeSlide(-1)">&#10094;</span>
                    <img id="lightbox-image" src="" alt="">
                    <span class="next" onclick="changeSlide(1)">&#10095;</span>
                </div>
                <div class="lightbox-thumbnails" id="lightbox-thumbnails"></div>
            </div>

            <div class="thumbnail-list">
                <?php
                $thumbnails = [];
                if (!empty($productDetail['image_url'])) {
                    $thumbnails[] = $productDetail['image_url'];
                }
                if (!empty($productDetailImages)) {
                    foreach ($productDetailImages as $img) {
                        $thumbnails[] = $img['image_url'];
                    }
                }
                ?>

                <?php foreach ($thumbnails as $index => $imgUrl): ?>
                    <img src="./../Uploads/images/<?= htmlspecialchars($imgUrl) ?? 'default.jpg' ?>"
                        alt="Thumbnail <?= $index + 1 ?>"
                        class="thumbnail rounded <?= $index === 0 ? 'active' : '' ?>"
                        onclick="changeImage(event, this.src);">
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-6 col-md-12">
            <h2 class="product-title"><?php echo htmlspecialchars($productDetail['product_name']); ?></h2>
            <div class="price"><?php echo number_format($productDetail['price'], 0, ',', '.'); ?>₫</div>

          <div class="d-flex gap-2">
                <form action="/2handhub/publics/index.php?folder=user&controller=cart&action=add&id=<?= $productDetail['product_id']; ?>"
                    method="post">
                <button type="button" class="btn btn-primary"
                        onclick="Addcart(<?= $productDetail['product_id']; ?>)">
                    <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
                </button>
                </form>

                <form action="/2handhub/publics/index.php?folder=user&controller=cart&action=buynow&id=<?= $productDetail['product_id']; ?>&buyNow=1"
                    method="post">
                    <button type="submit" class="btn btn-outline-secondary"
                        onclick="buynow(<?= $productDetail['product_id']; ?>)">
                        Mua ngay
                    </button>
                </form>
            </div>

        <div style="margin-top: 20px;">
            <h5>Tình trạng:</h5>
            <?php 
                $status = $productDetail['status_name'] ?? 'Chưa xác định';
                $icon = '';
                $statusClass = 'badge bg-secondary';

                switch ($status) {
                    case 'Mới 100%':
                        $statusClass = 'badge bg-success';
                        $icon = '<i class="fa-solid fa-star me-1"></i>';
                        break;
                    case 'Như mới':
                        $statusClass = 'badge bg-primary';
                        $icon = '<i class="fa-solid fa-gem me-1"></i>';
                        break;
                    case 'Đã qua sử dụng':
                        $statusClass = 'badge bg-warning text-dark';
                        $icon = '<i class="fa-solid fa-clock me-1"></i>';
                        break;
                    case 'Hư hỏng nhẹ':
                        $statusClass = 'badge bg-danger';
                        $icon = '<i class="fa-solid fa-triangle-exclamation me-1"></i>';
                        break;
                    case 'Hư hỏng nặng':
                        $statusClass = 'badge bg-dark';
                        $icon = '<i class="fa-solid fa-skull-crossbones me-1"></i>';
                        break;
                }
            ?>
            <span class="<?= $statusClass ?> px-3 py-2" style="font-size: 0.95rem;">
                <?= $icon ?><?= htmlspecialchars($status) ?>
            </span>
        </div>


        <div class="key-features">
        <h5>Chính sách đổi trả:</h5>
        <ul class="policy-list">
            <li>Đổi trả trong 7 ngày nếu sản phẩm bị lỗi.</li>
            <li>Không áp dụng cho sản phẩm đã qua sửa chữa.</li>
            <li>Khách chịu phí vận chuyển khi đổi trả.</li>
        </ul>
        </div>

        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="product-description p-4 bg-white rounded shadow-sm">
                <h5 class="mb-3">Mô tả sản phẩm</h5>
                <p>
                    <?php 
                        echo !empty($productDetail['description']) 
                            ? nl2br(htmlspecialchars($productDetail['description'])) 
                            : 'Sản phẩm hiện chưa có mô tả chi tiết.';
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="./assets/js/alerts.js"></script>
<script>
    // Lấy danh sách ảnh từ PHP
    const images = [
        <?php if (!empty($productDetailImages)): ?>
            <?php foreach ($productDetailImages as $img): ?>
                "./../uploads/images/<?= htmlspecialchars($img['image_url']) ?>",
            <?php endforeach; ?>
        <?php else: ?>
            "./../uploads/images/<?= htmlspecialchars($productDetail['image_url'] ?? 'default.jpg') ?>",
        <?php endif; ?>
    ];

    function changeImage(event, src) {
        document.getElementById('mainImage').src = src;
        document.querySelectorAll('.thumbnail').forEach(thumb => thumb.classList.remove('active'));
        event.target.classList.add('active');
    }

    let currentIndex = 0;

    function openLightbox(index) {
        currentIndex = index;
        document.getElementById("lightbox").style.display = "flex";
        updateLightbox();
    }

    function closeLightbox() {
        document.getElementById("lightbox").style.display = "none";
    }

    function changeSlide(step) {
        currentIndex = (currentIndex + step + images.length) % images.length;
        updateLightbox();
    }

    function updateLightbox() {
        document.getElementById("lightbox-image").src = images[currentIndex];

        const thumbContainer = document.getElementById("lightbox-thumbnails");
        thumbContainer.innerHTML = "";
        images.forEach((src, i) => {
            const img = document.createElement("img");
            img.src = src;
            img.className = i === currentIndex ? "active" : "";
            img.onclick = () => openLightbox(i);
            thumbContainer.appendChild(img);
        });
    }
</script>
<!-- <script >
function buyNow(e, isLoggedIn, productId) {
    e.preventDefault();

    if (!isLoggedIn) {
        Swal.fire({
            icon: 'warning',
            title: 'Bạn chưa đăng nhập',
            text: 'Vui lòng đăng nhập để mua sản phẩm.',
            confirmButtonText: 'Đăng nhập'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/2handhub/publics/index.php?folder=user&controller=login&action=index';
            }
        });
        return;
    }
    window.location.href = `/2handhub/publics/index.php?folder=user&controller=cart&action=add&id=${productId}&buyNow=1`;
}
</script> -->

<!-- <script>
function Addcart(isLoggedIn) {
    if (isLoggedIn) { // isLoggedIn là boolean
        alert('Sản phẩm đã được thêm vào giỏ hàng!');
        return true;
    } else {
        alert('Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.');
        return false;
    }
}
</script> -->