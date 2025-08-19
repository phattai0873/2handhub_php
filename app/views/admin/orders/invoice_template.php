<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hóa đơn #<?= $order['order_id'] ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>HÓA ĐƠN MUA HÀNG</h2>
    <p><strong>Mã đơn:</strong> <?= $order['order_id'] ?></p>
    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($order['fullname']) ?> (<?= $order['username'] ?>)</p>
    <p><strong>Email:</strong> <?= $order['email'] ?></p>
    <p><strong>Điện thoại:</strong> <?= $order['phone'] ?></p>
    <p><strong>Ngày đặt:</strong> <?= $order['created_at'] ?></p>
    <p><strong>Địa chỉ giao hàng:</strong>  
        <?= htmlspecialchars($order['ward']) ?>, 
        <?= htmlspecialchars($order['district']) ?>, 
        <?= htmlspecialchars($order['city']) ?>
    </p>
     <p><strong>Phương thức thanh toán:</strong> 
        <?= $order['payment_method'] === 'cod' ? 'Thanh toán khi nhận hàng (COD)' : 'Momo' ?>
    </p>
    <p><strong>Trạng thái thanh toán:</strong> 
        <?= $order['is_paid'] ? '<span style="color:green;">Đã thanh toán</span>' : '<span style="color:red;">Chưa thanh toán</span>' ?>
    </p>
    <h3>Danh sách sản phẩm</h3>
    <table>
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($order['items'] as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price'], 0, ',', '.') ?>₫</td>
                <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>₫</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h3 style="text-align:right;">Tổng cộng: <?= number_format($order['total_price'], 0, ',', '.') ?>₫</h3>
</body>
</html>
