<h1 class="page-title">Quản lý người dùng</h1>
<a href="/2handhub/publics/index.php?folder=admin&controller=user&action=create" class="btn-add">+ Thêm người dùng</a>

<div class="table-container">
    <table class="user-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tài khoản</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Vai trò</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['user_id'] ?></td>
                <td><?= $u['username'] ?></td>
                <td><?= $u['fullname'] ?></td>
                <td><?= $u['email'] ?></td>
                <td><?= $u['phone'] ?></td>
                <td>
                    <?php
                        switch ($u['role_id']) {
                            case 1:
                                echo 'Admin';
                                break;
                            case 2:
                                echo 'Người dùng';
                                break;
                            case 3:
                                echo 'Nhân viên';
                                break;
                            default:
                                echo 'Không xác định';
                        }
                    ?>
                </td>
                <td class="actions">
                    <a href="/2handhub/publics/index.php?folder=admin&controller=user&action=edit&id=<?= $u['user_id'] ?>" class="btn-edit">Sửa</a>
                   <a href="/2handhub/publics/index.php?folder=admin&controller=user&action=delete&id=<?= $u['user_id'] ?>" 
                    class="btn-delete" 
                    onclick="return confirmDelete(event, this.href)">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (!empty($_SESSION['success_message'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Thành công!',
    text: '<?= $_SESSION['success_message'] ?>'
});
<?php unset($_SESSION['success_message']); ?>
</script>
<?php endif; ?>

<?php if (!empty($_SESSION['error_message'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Lỗi!',
    text: '<?= $_SESSION['error_message'] ?>'
});
<?php unset($_SESSION['error_message']); ?>
</script>
<?php endif; ?>

<script>
function confirmDelete(event, url) {
    event.preventDefault(); // Chặn hành động mặc định
    Swal.fire({
        title: 'Bạn có chắc?',
        text: "Người dùng này sẽ bị xóa và không thể khôi phục!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url; // Chuyển đến link xóa nếu bấm "Xóa"
        }
    });
}
</script>
