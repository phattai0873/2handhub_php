<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách sản phẩm</title>
</head>
<style>
    .status-form {
    display: inline-block;
    margin: 0;
    }

    .status-select {
        padding: 6px 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background-color: #fff;
        font-size: 14px;
        font-weight: 500;
        color: #333;
        outline: none;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        appearance: none; /* Ẩn mũi tên mặc định */
        background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20width%3D'12'%20height%3D'8'%20viewBox%3D'0%200%2012%208'%20fill%3D'none'%20xmlns%3D'http%3A//www.w3.org/2000/svg'%3E%3Cpath%20d%3D'M1%201L6%206L11%201'%20stroke%3D'%23333'%20stroke-width%3D'2'%20/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 12px;
        padding-right: 32px; /* Chừa chỗ cho icon */
    }

    .status-select:hover {
        border-color: #888;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .status-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0,123,255,0.25);
    }

    .status-select option[value="1"] {
        color: #28a745; /* xanh cho Available */
    }

    .status-select option[value="2"] {
        color: #dc3545; /* đỏ cho Sold */
    }

    .status-select option[value="3"] {
        color: #ffc107; /* vàng cho Pending */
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
<body>
    
    <form method="get" action="index.php" class="search-form">
        <input type="hidden" name="folder" value="admin">
        <input type="hidden" name="controller" value="product">
        <input type="hidden" name="action" value="index">

        <input type="text" name="search" placeholder="Nhập tên sản phẩm" 
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

        <button type="submit">Tìm kiếm</button>
    </form>
    <h1>Danh sách sản phẩm</h1>
    <a href="index.php?folder=admin&controller=product&action=add" class="btn-add">+ Thêm sản phẩm</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Ảnh chính</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                    <th>Cập nhật</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><?= $p['product_id'] ?></td>
                    <td><?= htmlspecialchars($p['product_name']) ?></td>
                    <td><?= htmlspecialchars($p['category_name']) ?></td>
                    <td><?= number_format($p['price']) ?>đ</td>
                    <td>
                       <img src="/2handhub/uploads/images/<?= $p['image_url'] ?>" width="60">
                    </td>
                    <td>
                        <?php
                            if ($p['status_id'] == 1) {
                                echo "Như mới";
                            } elseif ($p['status_id'] == 2) {
                                echo "Đã qua sử dụng";
                            } elseif ($p['status_id'] == 3) {
                                echo "Hư hỏng nhẹ";
                            }elseif ($p['status_id'] == 4) {
                                echo "Hư hỏng nặng";
                            }
                        ?>
                    </td>
                    <td>
                        <a class="btn-detail" href="index.php?folder=admin&controller=product&action=detail&id=<?= $p['product_id']  ?>">Chi tiết</a>
                        <a class="btn-edit" href="index.php?folder=admin&controller=product&action=edit&id=<?= $p['product_id'] ?>">Sửa</a>
                    </td>
                    <td>
                        <form method="POST" action="index.php?folder=admin&controller=product&action=updateStatus" class="status-form">
                            <input type="hidden" name="id" value="<?= $p['product_id'] ?>">
                            <select name="status_id" class="status-select" onchange="this.form.submit()">
                                <option value="1" <?= $p['status_id'] == 1 ? 'selected' : '' ?>>Như mới</option>
                                <option value="2" <?= $p['status_id'] == 2 ? 'selected' : '' ?>>Đã qua sử dụng</option>
                                <option value="3" <?= $p['status_id'] == 3 ? 'selected' : '' ?>>Hư hỏng nhẹ</option>
                                <option value="4" <?= $p['status_id'] == 4 ? 'selected' : '' ?>>Hư hỏng nặng</option>

                            </select>
                        </form>    
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="pagination-wrapper">
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="index.php?folder=admin&controller=product&action=index&page=<?= $i ?><?= $search ? '&search='.urlencode($search) : '' ?>"
                        class="page-link <?= $i == $page ? 'active' : '' ?>">
                        <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (!empty($_SESSION['success_message'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Thành công!',
    text: '<?= $_SESSION['success_message'] ?>',
    confirmButtonColor: '#ff6f00'
});
</script>
<?php unset($_SESSION['success_message']); endif; ?>

<?php if (!empty($_SESSION['error_message'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Thất bại!',
    text: '<?= $_SESSION['error_message'] ?>',
    confirmButtonColor: '#ff6f00'
});
</script>
<?php unset($_SESSION['error_message']); endif; ?>
</body>
</html>
