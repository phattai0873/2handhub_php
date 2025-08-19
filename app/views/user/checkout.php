<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container my-5">
    <h3 class="mb-4" style="color: #ff6f00; font-weight: 700; border-bottom: 2px solid #ff6f00; padding-bottom: 10px;">
        <i class="fas fa-shopping-cart me-2"></i>Thông tin đặt hàng
    </h3>

    <form action="/2handhub/publics/index.php?folder=user&controller=checkout&action=processCheckout" method="post" class="shadow-lg p-4" style="border-radius: 15px; background-color: #fff;">
        <input type="hidden" name="user_id" value="<?= $_SESSION['user']['user_id'] ?? ''; ?>">

        <!-- Chọn địa chỉ giao hàng (Dropdown) -->
        <h5 class="mb-3" style="color: #555; font-weight: 600;">Chọn địa chỉ giao hàng</h5>
        <?php if (!empty($addresses)): ?>
            <select name="address_id" class="form-select mb-4" required style="border-radius: 10px; border-color: #ddd; font-size: 1rem;">
                <?php foreach ($addresses as $address): ?>
                    <option value="<?= $address['address_id']; ?>" <?= $address['is_default'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($address['address_line']) . ', ' . 
                             htmlspecialchars($address['ward']) . ', ' . 
                             htmlspecialchars($address['district']) . ', ' . 
                             htmlspecialchars($address['city']); ?>
                        <?= $address['is_default'] ? ' (Mặc định)' : ''; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <div class="alert alert-warning mb-4" style="border-radius: 10px;">
                Bạn chưa có địa chỉ giao hàng nào. 
                <a href="/2handhub/publics/index.php?action=addAddressForm" class="alert-link">Thêm địa chỉ mới</a>
            </div>
        <?php endif; ?>

        <h5 class="mb-3" style="color: #555; font-weight: 600;">Sản phẩm bạn đã chọn mua</h5>
        <ul class="list-group mb-4">
            <?php 
            $cartTotal = 0;
            foreach ($selectedProducts as $productId): 
                $product = $productModel->getProductBasic($productId);

                if ($product) {
                    $cartTotal += $product['price'];
                }
            ?>
                <li class="list-group-item d-flex align-items-center p-3" style="border-radius: 8px;">
                    <?php if ($product): ?>
                        <img src="./../uploads/images/<?= htmlspecialchars($product['image_url']) ?? 'default.jpg'; ?>" 
                             alt="<?= htmlspecialchars($product['product_name']); ?>" 
                             class="me-3" 
                             style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <div class="flex-grow-1">
                            <?= htmlspecialchars($product['product_name']); ?>
                        </div>
                        <input type="hidden" name="selected_products[<?= $productId; ?>]" value="1">
                        <span class="text-success fw-bold ms-3" style="font-size: 1.1rem;">
                            <?= number_format($product['price'], 0, ',', '.'); ?> đ
                        </span>
                    <?php else: ?>
                        <span class="text-danger">Sản phẩm không tồn tại (ID: <?= $productId; ?>)</span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Phương thức thanh toán -->
        <h5 class="mb-3" style="color: #555; font-weight: 600;">Chọn phương thức thanh toán</h5>
        <div class="mb-4">
            <div class="form-check mb-2">
                <input type="radio" name="payment_method" value="cod" checked class="form-check-input">
                <label class="form-check-label">COD</label>
            </div>
            <div class="form-check">
                <input type="radio" name="payment_method" value="momo" class="form-check-input">
                <label class="form-check-label">Momo</label>
            </div>
        </div>

        <div id="payment-icon" class="mb-4" style="display: none;">
            <img id="momo-icon" src="./../uploads/images/icon/momo.png" alt="Momo" style="height: 40px; margin-right: 10px; display: none;">
            <img id="cod-icon" src="./../uploads/images/icon/cod.png" alt="COD" style="height: 40px; display: none;">
        </div>

        <div id="momo-info" style="display: none;" class="alert alert-info" style="border-radius: 10px;">
            <p>Bạn đã chọn thanh toán qua <strong>Momo</strong>.</p>
            <p>Sau khi bấm "Xác nhận đặt hàng", hệ thống sẽ chuyển bạn sang trang thanh toán Momo.</p>
        </div>

        <!-- Tổng tiền -->
        <div class="alert alert-success mb-4" style="border-radius: 10px; font-size: 1.1rem;">
            <strong>Tổng tiền: </strong> <?= number_format($cartTotal, 0, ',', '.'); ?> VNĐ
        </div>
        <input type="hidden" name="total_price" value="<?= $cartTotal; ?>">

        <button type="submit" class="btn btn-success" style="background-color: #ff6f00; border: none; border-radius: 10px; padding: 12px 30px; font-weight: 600; transition: background-color 0.3s ease;">
            <i class="fas fa-check me-2"></i>Xác nhận đặt hàng
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
const momoInfo = document.getElementById('momo-info');
const momoIcon = document.getElementById('momo-icon');
const codIcon = document.getElementById('cod-icon');
const paymentIconContainer = document.getElementById('payment-icon');

function updatePaymentUI() {
    const checked = document.querySelector('input[name="payment_method"]:checked');
    if (!checked) return;

    const val = checked.value.toLowerCase();
    momoInfo.style.display = 'none';
    momoIcon.style.display = 'none';
    codIcon.style.display = 'none';
    paymentIconContainer.style.display = 'flex';

    if (val === 'momo') {
        momoIcon.style.display = 'inline-block';
        momoInfo.style.display = 'block';
    } else if (val === 'cod') {
        codIcon.style.display = 'inline-block';
    }
}

paymentRadios.forEach(radio => {
    radio.addEventListener('change', updatePaymentUI);
});
updatePaymentUI();
</script>