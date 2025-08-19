<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$flash = $_SESSION['flash2'] ?? null;
unset($_SESSION['flash2']);
?>

<style>
body {
    font-family: 'Roboto', sans-serif;
    background-color: #fff;
    color: #333;
}
h3 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #ff6f00;
    margin-bottom: 30px;
    border-bottom: 3px solid #ff6f00;
    padding-bottom: 10px;
}
.order-grid {
    display: grid;
    gap: 25px;
}
.order-card {
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    padding: 25px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.order-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
}
.order-header {
    background-color: #ff6f00;
    color: #fff;
    padding: 12px 15px;
    border-radius: 10px 10px 0 0;
    font-size: 1.3rem;
    font-weight: 600;
    margin: -25px -25px 20px -25px;
}
.order-body p {
    font-size: 1.1rem;
    color: #555;
    margin-bottom: 15px;
}
.product-list {
    list-style: none;
    padding: 0;
}
.product-item {
    display: flex;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}
.product-item:last-child {
    border-bottom: none;
}
.product-image {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 5px;
    margin-right: 15px;
}
.sort-select {
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 1.1rem;
    background-color: #fff;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.sort-select:focus {
    border-color: #ff6f00;
    box-shadow: 0 0 6px rgba(255, 111, 0, 0.4);
    outline: none;
}
.alert-info {
    border-radius: 15px;
    font-size: 1.2rem;
    text-align: center;
    padding: 25px;
    background-color: #fff3e6;
    color: #ff6f00;
    border: 1px solid #ff6f00;
}
.pagination {
    justify-content: center;
    margin-top: 30px;
}
.pagination .page-link {
    border-radius: 10px;
    color: #ff6f00;
    border: 1px solid #ddd;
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
/* Timeline */
.order-timeline {
    display: flex;
    justify-content: space-between;
    margin: 25px 0;
    position: relative;
    padding-bottom: 10px;
}
.timeline-step {
    flex: 1;
    text-align: center;
    font-size: 0.95rem;
    color: #999;
    position: relative;
}
.timeline-step::before {
    content: '';
    display: block;
    margin: 0 auto 10px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #ccc;
    transition: background-color 0.3s ease;
}
.timeline-step::after {
    content: '';
    position: absolute;
    top: 5px;
    left: 50%;
    right: -50%;
    height: 2px;
    background: #ccc;
    z-index: -1;
}
.timeline-step:first-child::after {
    left: 50%;
}
.timeline-step:last-child::after {
    right: 50%;
}
.timeline-step.active {
    color: #28a745;
}
.timeline-step.active::before {
    background: #28a745;
}
.timeline-step.active::after {
    background: #28a745;
}
.timeline-step.cancelled {
    color: #dc3545;
}
.timeline-step.cancelled::before {
    background: #dc3545;
}
.timeline-step.cancelled::after {
    background: #dc3545;
}
/* Status Filter Menu */
.status-filter {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}
.status-filter button {
    padding: 10px 20px;
    border: none;
    border-radius: 20px;
    font-size: 1rem;
    font-weight: 500;
    color: #fff;
    background-color: #ccc;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.status-filter button.active {
    background-color: #ff6f00;
    transform: scale(1.05);
}
.status-filter button:hover {
    background-color: #ff8f00;
    transform: scale(1.02);
}
</style>

<div class="container my-5">
    <h3 class="mb-4"><i class="fas fa-history me-2"></i>Lịch sử đơn hàng</h3>


    <div class="status-filter">
        <button class="filter-btn" data-status="all" onclick="filterOrders('all')">Tất cả</button>
        <button class="filter-btn" data-status="pending" onclick="filterOrders('pending')">Chờ xử lý</button>
        <button class="filter-btn" data-status="confirmed" onclick="filterOrders('confirmed')">Đang xử lý</button>
        <button class="filter-btn" data-status="shipping" onclick="filterOrders('shipping')">Đang giao</button>
        <button class="filter-btn" data-status="completed" onclick="filterOrders('completed')">Đã giao</button>
        <button class="filter-btn" data-status="cancelled" onclick="filterOrders('cancelled')">Đã hủy</button>
    </div>

    <div class="order-grid">
    <?php if (!empty($orders)): ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-card" data-status="<?= htmlspecialchars($order['status'] ?? 'Chưa cập nhật'); ?>">
                <div class="order-header d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-info text-dark"><?= htmlspecialchars($order['status'] ?? 'Chưa cập nhật'); ?></span>
                </div>

                <div class="order-body mb-3">
                    <p><strong><i class="fas fa-money-bill-wave me-2"></i>Tổng tiền:</strong> <?= number_format($order['total_price'] ?? 0); ?> ₫</p>
                    <div>
                        <p>
                            <i class="fas fa-map-marker-alt me-2" style="color:#ff4d4d;"></i>
                            <strong>Địa chỉ giao hàng:</strong> 
                            <?= htmlspecialchars($order['address']['address_line'] ?? '') ?>, 
                            <?= htmlspecialchars($order['address']['ward'] ?? '') ?>, 
                            <?= htmlspecialchars($order['address']['district'] ?? '') ?>, 
                            <?= htmlspecialchars($order['address']['city'] ?? '') ?>
                        </p>
                    </div>
                    <?php if (!empty($order['products'])): ?>
                        <ul class="product-list list-unstyled">
                            <?php foreach ($order['products'] as $item): ?>
                                <li class="product-item d-flex align-items-center mb-2">
                                    <img src="/2handhub/uploads/images/<?= htmlspecialchars($item['image_url'] ?? 'default.jpg') ?>" 
                                         alt="<?= htmlspecialchars($item['product_name'] ?? '') ?>" 
                                         class="product-image me-2" style="width:60px;height:60px;object-fit:cover;border-radius:5px;">
                                    <span><?= htmlspecialchars($item['product_name'] ?? 'Sản phẩm') ?> x <?= (int)($item['quantity'] ?? 1); ?></span>
                                    <span class="ms-auto"><?= number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1)); ?> ₫</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>Đơn hàng chưa có sản phẩm.</p>
                    <?php endif; ?>
                </div>

                <!-- Timeline trạng thái -->
                <div class="order-timeline mb-3 d-flex justify-content-between">
                    <div class="timeline-step <?= in_array($order['status'], ['pending','confirmed','shipping','completed']) ? 'active' : '' ?>">Chờ xử lý</div>
                    <div class="timeline-step <?= in_array($order['status'], ['confirmed','shipping','completed']) ? 'active' : '' ?>">Đang xử lý</div>
                    <div class="timeline-step <?= in_array($order['status'], ['shipping','completed']) ? 'active' : '' ?>">Đang giao</div>
                    <div class="timeline-step <?= $order['status'] == 'completed' ? 'active' : '' ?>">Đã giao</div>
                    <div class="timeline-step <?= $order['status'] == 'cancelled' ? 'cancelled' : '' ?>">Đã hủy</div>
                </div>

                <!-- Hành động: Đã nhận / Hủy đơn -->
                <div class="d-flex gap-3">
                    <?php if (($order['status'] ?? '') === 'shipping'): ?>
                        <form method="post" action="/2handhub/publics/index.php?folder=user&controller=order&action=markAsDelivered&id=<?= $order['order_id'] ?? 0; ?>" class="confirm-order-form">
                            <button type="submit" class="btn btn-success btn-sm">Đã nhận</button>
                        </form>
                    <?php endif; ?>

                    <?php if (($order['status'] ?? '') === 'pending'): ?>
                        <form method="post" action="/2handhub/publics/index.php?folder=user&controller=order&action=cancelOrder&id=<?= $order['order_id'] ?? 0; ?>" class="cancel-order-form">
                            <button type="submit" class="btn btn-danger btn-sm">Hủy đơn</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
    <?php endif; ?>
</div>



    <?php
    require_once __DIR__ . '/../../helpers/pagination.php';
    renderPagination($totalOrders, $page, $limit, '/2handhub/publics/index.php?folder=user&controller=order&action=history&');
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/2handhub/publics/assets/js/alerts.js"></script>
<script>
function sortOrders(sortOrder) {
    if (sortOrder) {
        window.location.href = '/2handhub/publics/index.php?folder=user&controller=order&action=history&sort=' + sortOrder;
    }
}

function filterOrders(status) {
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    const activeBtn = document.querySelector(`.filter-btn[data-status="${status}"]`);
    if (activeBtn) activeBtn.classList.add('active');

    const cards = document.querySelectorAll('.order-card');
    cards.forEach(card => {
        const cardStatus = card.getAttribute('data-status').toLowerCase();
        if (status === 'all' || cardStatus === status.toLowerCase()) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    filterOrders('all');
});
</script>
<?php if ($flash): ?>
<script>
    showAlert("<?= $flash['icon']; ?>","<?= addslashes($flash['text']); ?>",3000,null);
</script>
<?php endif; ?>
<script>
    applySweetConfirm(".confirm-order-form", "warning", "Xác nhận đơn hàng này đã được giao?", "Xác nhận", "Hủy");
    applySweetConfirm(".cancel-order-form", "warning", "Bạn có chắc muốn hủy đơn hàng này không?", "Có, hủy", "Không");
</script>