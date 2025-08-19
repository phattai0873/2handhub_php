<div class="order-detail-container">
    <h2>Chi tiết đơn hàng #<?= $order['order_id'] ?></h2>
    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($order['fullname']) ?> (<?= $order['username'] ?>)</p>
    <p><strong>Email:</strong> <?= $order['email'] ?></p>
    <p><strong>Điện thoại:</strong> <?= $order['phone'] ?></p>
    <p><strong>Địa chỉ giao hàng:</strong>  
        <?= htmlspecialchars($order['ward']) ?>, 
        <?= htmlspecialchars($order['district']) ?>, 
        <?= htmlspecialchars($order['city']) ?>
    </p>
    <p><strong>Tổng tiền:</strong> <?= number_format($order['total_price']) ?> VNĐ</p>
    <p><strong>Phương thức thanh toán:</strong> 
        <?= $order['payment_method'] === 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'Momo' ?>
    </p>
    <p><strong>Trạng thái thanh toán:</strong> 
        <?= $order['is_paid'] ? '<span style="color:green;">Đã thanh toán</span>' : '<span style="color:red;">Chưa thanh toán</span>' ?>
    </p>
    <p><strong>Trạng thái đơn hàng:</strong> 
        <?php
            switch ($order['status']) {
                case 'pending': echo "Chưa duyệt"; break;
                case 'confirmed': echo "Đã duyệt"; break;
                case 'shipping': echo "Đang giao"; break;
                case 'completed': echo "Hoàn thành"; break;
                case 'cancelled': echo "Đã hủy"; break;
                default: echo "Không xác định";
            }
        ?>
    </p>
    <p><strong>Ngày đặt:</strong> <?= $order['created_at'] ?></p>

    <h3>Sản phẩm</h3>
    <table>
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá tiền</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price']) ?> VNĐ</td>
                    <td><?= number_format($item['price']* $item['quantity']) ?> VNĐ</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h3 style="text-align:right;">Tổng cộng: <?= number_format($order['total_price'], 0, ',', '.') ?>₫</h3>
    <div class="back-link">
        <a href="?folder=admin&controller=order&action=index">← Quay lại danh sách đơn hàng</a>
    </div>
</div>
