<h1>Danh sách đơn hàng</h1>
<div style="margin-top: 10px;">
    <!-- <a href="index.php?folder=admin&controller=order&action=add" class="btn btn-add"><i class="fa-solid fa-plus"></i> Tạo đơn hàng</a> -->
</div>
<!-- Form tìm kiếm -->
<form method="get" action="index.php" class="search-form">
    <input type="hidden" name="folder" value="admin">
    <input type="hidden" name="controller" value="order">
    <input type="hidden" name="action" value="index">

    <input type="text" name="search" placeholder="Tìm mã đơn hàng..." 
           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

    <button type="submit">Tìm kiếm</button>
</form>


<div class="filter-buttons">
    <a href="index.php?folder=admin&controller=order&action=index" class="btn">Tất cả</a>
    <a href="index.php?folder=admin&controller=order&action=index&status=pending" class="btn">Chưa duyệt</a>
    <a href="index.php?folder=admin&controller=order&action=index&status=confirmed" class="btn">Đã duyệt</a>
    <a href="index.php?folder=admin&controller=order&action=index&status=shipping" class="btn">Đã vận chuyển</a>
    <a href="index.php?folder=admin&controller=order&action=index&status=completed" class="btn">Đã hoàn thành</a>
    <a href="index.php?folder=admin&controller=order&action=index&status=cancelled" class="btn">Đã từ chối</a>
</div>

<table class="order-table">
    <thead>
        <tr>
            <th>Mã đơn</th>
            <th>Khách hàng</th>
            <th>Tổng tiền</th>
            <th>Phương thức thanh toán</th>
            <th>Trạng thái thanh toán</th>
            <th>Trạng thái đơn hàng</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= $order['order_id'] ?></td>
            <td><?= htmlspecialchars($order['username']) ?></td>
            <td><?= number_format($order['total_price'], 0, ',', '.') ?>₫</td>
            <td>
                <?= $order['payment_method'] === 'cod' ? 'COD (Thanh toán khi nhận hàng)' : 'Momo' ?>
            </td>
            <td>
                <?= $order['is_paid'] ? '<span style="color:green;">Đã thanh toán</span>' : '<span style="color:red;">Chưa thanh toán</span>' ?>
            </td>
            <td>
                <?php
                    if ($order['status'] == "pending") echo "Chưa duyệt";
                    elseif ($order['status'] == "confirmed") echo "Đã duyệt";
                    elseif ($order['status'] == "shipping") echo "Đã vận chuyển";
                    elseif ($order['status'] == "completed") echo "Đã hoàn thành";
                    elseif ($order['status'] == "cancelled") echo "Đã hủy";
                ?>
            </td>
            <td>
                <a href="index.php?folder=admin&controller=order&action=detail&id=<?= $order['order_id'] ?>" class="btn btn-view" style="border-radius: 5px;padding: 3px 7px;text-decoration: none;">Xem</a>
                <?php if ($order['status'] == "pending"): ?>
                    <a href="index.php?folder=admin&controller=order&action=approve&id=<?= $order['order_id'] ?>" class="btn btn-approve" style="border-radius: 5px;padding: 3px 7px;text-decoration: none;">Duyệt</a>
                    <a href="index.php?folder=admin&controller=order&action=reject&id=<?= $order['order_id'] ?>" class="btn btn-reject" style="border-radius: 5px;padding: 3px 7px;text-decoration: none;">Từ chối</a>
                <?php elseif ($order['status'] == "confirmed"): ?>
                    <a href="index.php?folder=admin&controller=order&action=shipping&id=<?= $order['order_id'] ?>" class="btn btn-complete" style="border-radius: 5px;padding: 3px 7px;text-decoration: none;">Vận chuyển</a>
                <?php endif; ?>
                <?php if ($order['status'] == "shipping"): ?>
                    <a href="index.php?folder=admin&controller=order&action=complete&id=<?= $order['order_id'] ?>" class="btn btn-complete" style="border-radius: 5px;padding: 3px 7px;text-decoration: none;">Hoàn thành</a>
                <?php endif; ?>
                <?php if ($order['status'] == "completed"): ?>
                    <a href="index.php?folder=admin&controller=order&action=invoice&id=<?= $order['order_id'] ?>" 
                    class="btn btn-invoice" style="background:#673ab7;color:white;border-radius:5px;padding:3px 7px;text-decoration:none;">Xuất hóa đơn</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<!-- Phân trang -->
<div class="pagination-wrapper">
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="index.php?folder=admin&controller=order&action=index&page=<?= $i ?><?= $status ? '&status='.$status : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>"
                   class="page-link <?= $i == $page ? 'active' : '' ?>">
                   <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
<style>
    .filter-buttons {
        margin-bottom: 15px;
    }
    .filter-buttons .btn {
        padding: 8px 12px;
        margin-right: 5px;
        background: #ddd;
        text-decoration: none;
        border-radius: 5px;
    }
    .order-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }
    .order-table th, .order-table td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: center;
    }
    .btn-view { background: #4cafef; color: white; }
    .btn-approve { background: #4caf50; color: white; }
    .btn-complete { background: #ff9800; color: white; }
    .pagination-wrapper {
    margin-top: 20px;
    text-align: center;
}

    .pagination-wrapper {
        margin-top: 20px;
        text-align: center;
        font-family: 'Montserrat', sans-serif;
    }

    .pagination {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 0px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
        text-decoration: none;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fff;
        transition: all 0.2s ease-in-out;
    }

    .page-link:hover {
        background: #f4f6f8;
        border-color: #bbb;
        color: #000;
    }

    .page-link.active {
        background: #8FD6AA;  /* xanh Google */
        color: #fff;
        /* border-color: #1a73e8; */
        cursor: default;
        pointer-events: none;
    }

    .page-link.disabled {
        color: #ccc;
        border-color: #eee;
        background: #f9f9f9;
        pointer-events: none;
    }
    form.search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        max-width: 300px;
        margin-bottom: 35px;

    }

    /* Ô input */
    form.search-form input[type="text"] {
        flex: 1;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s ease-in-out;
    }

    form.search-form input[type="text"]:focus {
        border-color: #1a73e8;
        box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.2);
        outline: none;
    }

    /* Nút submit */
    form.search-form button {
        padding: 8px 16px;
        background: #1a73e8;
        border: none;
        border-radius: 8px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s ease-in-out;
    }

    form.search-form button:hover {
        background: #0c5fcb;
    }
</style>
