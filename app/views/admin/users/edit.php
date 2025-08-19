<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<h1>Sửa người dùng</h1>
<div class="form-container">
    <form method="post" class="user-form">
        <label>Tài khoản:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label>Mật khẩu (để trống nếu không đổi):</label>
        <input type="password" name="password">

        <label>Họ tên:</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>">

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">

        <label>SĐT:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">

        <label>Vai trò:</label>
        <select name="role_id">
            <option value="3" <?= $user['role_id'] == 1 ? 'selected' : '' ?>>Nhân viên</option>
            <option value="2" <?= $user['role_id'] == 2 ? 'selected' : '' ?>>Người dùng</option>
        </select>

        <button type="submit">Cập nhật</button>
    </form>

    <div class="back-link">
        <a href="/2handhub/publics/index.php?folder=admin&controller=user&action=index">← Quay lại danh sách người dùng</a>
    </div>
</div>
