<h1>Thêm người dùng</h1>
<div class="form-container">
    <div class="form-container">
    <form method="post" class="user-form" onsubmit="return validateForm()">
        <label>Tài khoản:</label>
        <input type="text" name="username" required>

        <label>Mật khẩu:</label>
        <input type="password" name="password" minlength="6" required>

        <label>Họ tên:</label>
        <input type="text" name="fullname">

        <label>Email:</label>
        <input type="email" name="email" required 
               pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
               title="Nhập đúng định dạng email (vd: example@gmail.com)">

        <label>SĐT:</label>
        <input type="text" name="phone" required
               pattern="^0[0-9]{9}$"
               title="Số điện thoại phải bắt đầu bằng 0 và có 10 chữ số">

        <label>Vai trò:</label>
        <select name="role_id">
            <option value="3">Nhân viên</option>
            <option value="2">Người dùng</option>
        </select>

        <button type="submit">Lưu</button>
    </form>
    <div class="back-link">
        <a href="/2handhub/publics/index.php?folder=admin&controller=user&action=index">← Quay lại danh sách người dùng</a>
    </div>
</div>
</div>
<script>
function validateForm() {
    const password = document.querySelector('input[name="password"]').value;
    if (password.length < 6) {
        alert("Mật khẩu phải có ít nhất 6 ký tự");
        return false;
    }
    return true;
}
</script>