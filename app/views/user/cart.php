<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php
$selectedProduct = isset($_GET['buyNow']) ? ($_GET['id'] ?? null) : ($_GET['selected'] ?? null);
?>

<div class="container my-5">
    <h2 class="mb-5 text-ff6f00"><i class="bi bi-cart-fill me-2"></i>Giỏ hàng</h2>

    <?php if (!empty($cartProducts)): ?>
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="cart-items card p-4">
                <form id="cartForm" action="/2handhub/publics/index.php?folder=user&controller=checkout&action=index" method="post">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>Sản phẩm</th>
                                    <th class="text-end" style="width: 150px;">Giá</th>
                                    <th class="text-center" style="width: 80px;">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartProducts as $product): ?>
                                <tr data-product-id="<?= $product['id'] ?>" data-price="<?= $product['price'] ?>">
                                    <td class="text-center">
                                        <input type="checkbox" name="selected_products[]" 
                                               value="<?= $product['id'] ?>" 
                                               class="product-checkbox"
                                               <?= ((string)$selectedProduct === (string)$product['id']) ? 'checked' : '' ?>>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="./../Uploads/images/<?= htmlspecialchars($product['image_url'] ?? '/2handhub/publics/assets/images/default-product.jpg') ?>" 
                                                 alt="<?= htmlspecialchars($product['name']) ?>" 
                                                 class="me-3 rounded" 
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                            <span class="text-dark"><?= htmlspecialchars($product['name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-end text-dark"><?= number_format($product['price'], 0, ',', '.') ?>₫</td>
                                    <td class="text-center">
                                        <a href="#" 
                                            class="btn btn-sm btn-ff6f00 remove-item" 
                                            data-id="<?= $product['id'] ?>">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="cart-summary card p-4">
                <h4 class="mb-4 text-ff6f00">Tóm tắt giỏ hàng</h4>
                <div id="total-summary" class="mb-4">
                    <p><strong class="text-dark">Tổng tiền:</strong> <span id="total-price" class="text-dark">0₫</span></p>
                </div>
                <button type="submit" form="cartForm" class="btn btn-ff6f00 w-100">Thanh toán</button>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-warning text-center" role="alert">Giỏ hàng trống.</div>
    <?php endif; ?>
</div>

<style>
 body { font-family: 'Open Sans', Arial, sans-serif; background-color: #fff; } h2 { font-size: 2.5rem; font-weight: 700; color: #ff6f00; padding-bottom: 10px; } .cart-items, .cart-summary { border-radius: 15px; background: #fff; border: 1px solid #eee; } .cart-items { padding: 25px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); } .cart-summary { padding: 25px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); } .cart-summary h4 { font-size: 1.8rem; font-weight: 600; } .cart-summary p { font-size: 1.3rem; margin-bottom: 20px; } .cart-summary .btn-ff6f00 { background-color: #ff6f00; color: #fff; border: none; padding: 12px; font-weight: 500; transition: background-color 0.3s ease; } .cart-summary .btn-ff6f00:hover { background-color: #e65100; } .table { border-radius: 12px; overflow: hidden; } .table thead { background: #ff6f00; color: #fff; } .table th, .table td { vertical-align: middle; padding: 15px; border-bottom: 1px solid #eee; } .table th { border-bottom: 2px solid #ff6f00; } .quantity-input { border-radius: 8px; border: 1px solid #dee2e6; transition: border-color 0.3s ease, box-shadow 0.3s ease; } .quantity-input:focus { border-color: #ff6f00; box-shadow: 0 0 6px rgba(255, 111, 0, 0.4); outline: none; } .btn-ff6f00 { color: #fff; background-color: #ff6f00; border: none; padding: 6px 12px; border-radius: 8px; transition: background-color 0.3s ease, transform 0.2s ease; } .btn-ff6f00:hover { background-color: #e65100; transform: translateY(-2px); } .alert-warning { border-radius: 12px; background-color: #fff; color: #ff6f00; font-size: 1.2rem; padding: 20px; border: 1px solid #ff6f00; } .text-ff6f00 { color: #ff6f00 !important; } .text-dark { color: #333 !important; } @media (max-width: 991px) { .row { flex-direction: column-reverse; } .col-lg-4, .col-lg-8 { flex: 0 0 100%; max-width: 100%; } .cart-summary { margin-top: 30px; } .table th, .table td { padding: 10px; font-size: 0.9rem; } .quantity-input { width: 60px; } h2 { font-size: 2rem; } } @media (max-width: 576px) { .table { font-size: 0.85rem; } .quantity-input { width: 50px; } .btn-ff6f00 { width: 100%; } }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(function() {
    const params = new URLSearchParams(window.location.search);
    const buyNow = params.get('buyNow');
    const productId = params.get('id');
    if (buyNow && productId) {
        $('.product-checkbox').prop('checked', false);
        $(`.product-checkbox[value="${productId}"]`).prop('checked', true);
    }

    // Chọn tất cả
    $('#selectAll').on('change', function() {
        $('.product-checkbox').prop('checked', $(this).is(':checked'));
        updateTotal();
    });

    // Tick chọn riêng
    $('.product-checkbox').on('change', function() {
        $('#selectAll').prop('checked', $('.product-checkbox').length === $('.product-checkbox:checked').length);
        updateTotal();
    });

    // Tính tổng tiền (không có quantity)
    function updateTotal() {
        let total = 0;
        $('.product-checkbox:checked').each(function() {
            const tr = $(this).closest('tr');
            const price = parseFloat(tr.data('price')) || 0;
            total += price;
        });
        $('#total-price').text(total.toLocaleString('vi-VN') + '₫');
    }

    updateTotal();

    $('#cartForm').on('submit', function(e) {
        if ($('.product-checkbox:checked').length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Chưa chọn sản phẩm',
                text: 'Vui lòng chọn ít nhất 1 sản phẩm để thanh toán.'
            });
        }
    });
});

$(document).on("click", ".remove-item", function(e) {
    e.preventDefault();
    let productId = $(this).data("id");
    let row = $(this).closest("tr");

    $.ajax({
        url: "/2handhub/publics/index.php?folder=user&controller=cart&action=remove",
        method: "POST",
        data: { id: productId },
        success: function(res) {
            try {
                let data = JSON.parse(res);
                if (data.success) {
                    row.remove();
                }
            } catch (err) {
                console.error("JSON parse error", err, res);
            }
        }
    });
});
</script>
