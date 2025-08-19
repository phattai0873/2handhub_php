<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    background-color: #fff;
    font-family: 'Roboto', sans-serif;
    color: #333;
}
.profile-card {
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); /* Enhanced shadow */
    background: #fff;
    padding: 35px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); /* Enhanced hover shadow */
}
.profile-card h4 {
    font-weight: 700;
    color: #ff6f00;
    border-bottom: 2px solid #ff6f00;
    padding-bottom: 10px;
    margin-bottom: 25px;
}
.form-label {
    font-weight: 600;
    color: #555;
}
.form-control {
    border-radius: 10px;
    border: 1px solid #ddd;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.form-control:focus {
    border-color: #ff6f00;
    box-shadow: 0 0 8px rgba(255, 111, 0, 0.3);
    outline: none;
}
.btn-save {
    background: #ff6f00;
    color: #fff;
    border: none;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-save:hover {
    background-color: #e65100;
    transform: translateY(-2px);
}
.address-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}
.address-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 15px;
    background: #f8f9fa;
    position: relative;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.address-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}
.address-card h6 {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}
.address-card small {
    color: #666;
    font-size: 0.9rem;
}
.address-actions {
    position: absolute;
    top: 15px;
    right: 15px;
}
.address-actions button,
.address-actions a {
    margin-left: 5px;
    padding: 5px 10px;
    font-size: 0.9rem;
    border-radius: 6px;
}
.btn-edit-address {
    background-color: #ffca28;
    color: #fff;
}
.btn-edit-address:hover {
    background-color: #ffb300;
}
.btn-danger {
    background-color: #dc3545;
    color: #fff;
}
.btn-danger:hover {
    background-color: #c82333;
}
.btn-outline-primary {
    border-color: #ff6f00;
    color: #ff6f00;
    border-radius: 8px;
    padding: 5px 15px;
    transition: background-color 0.3s ease, color 0.3s ease;
}
.btn-outline-primary:hover {
    background-color: #ff6f00;
    color: #fff;
}
</style>

<div class="container py-5">
    <div class="profile-card">
        <h4><i class="fas fa-user-circle me-2"></i>Thông tin cá nhân</h4>

        <form method="POST" id="profileForm">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Tên đầy đủ</label>
                    <input type="text" class="form-control" name="fullname" 
                           value="<?php echo htmlspecialchars($user['fullname']); ?>">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" class="form-control" name="phone" 
                           value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
                <div class="col-md-12 mb-4">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" name="email" 
                           value="<?php echo htmlspecialchars($user['email']); ?>" >
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-save">
                    <i class="fas fa-save me-2"></i>Lưu thay đổi
                </button>
            </div>
        </form>
            <h4 class="mt-4"><i class="fas fa-map-marker-alt me-2"></i>Danh sách địa chỉ</h4>

            <div class="address-grid">
                <?php if (!empty($addresses)): ?>
                    <?php foreach ($addresses as $addr): ?>
                        <div class="address-card">
                            <h6>
                                <i class="fas fa-home me-2"></i>
                                <?= htmlspecialchars($addr['address_line']); ?>
                                <?php if (!empty($addr['is_default']) && $addr['is_default'] == 1): ?>
                                    <span class="badge bg-primary ms-2">Mặc định</span>
                                <?php endif; ?>
                            </h6>
                            <small>
                                <?= htmlspecialchars($addr['ward']); ?>, 
                                <?= htmlspecialchars($addr['district']); ?>, 
                                <?= htmlspecialchars($addr['city']); ?>
                            </small>

                            <div class="address-actions">
                                <button 
                                    type="button"
                                    class="btn btn-edit-address btn-sm btn-edit-address" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editAddressModal"
                                    data-id="<?= $addr['address_id']; ?>"
                                    data-city="<?= htmlspecialchars($addr['city']); ?>"
                                    data-district="<?= htmlspecialchars($addr['district']); ?>"
                                    data-ward="<?= htmlspecialchars($addr['ward']); ?>"
                                    data-address-line="<?= htmlspecialchars($addr['address_line']); ?>"
                                >
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-danger btn-sm btn-delete-address" 
                                        data-id="<?= $addr['address_id']; ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-muted fst-italic">Chưa có địa chỉ nào được lưu.</div>
                <?php endif; ?>
            </div>

            <button type="button" class="btn btn-outline-primary mt-4" 
                    data-bs-toggle="modal" data-bs-target="#addressModal">
                <i class="fas fa-plus"></i> Thêm địa chỉ mới
            </button>


    </div>
</div>

<?php include __DIR__ . '/userAddress.php'; ?>
<?php include __DIR__ . '/editAddress.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.btn-delete-address').forEach(btn => {
    btn.addEventListener('click', function(event) {
        event.preventDefault(); 
        const addressId = this.dataset.id;
        const addressCard = this.closest('.address-card'); 

        Swal.fire({
            title: 'Bạn có chắc muốn xóa?',
            text: "Địa chỉ này sẽ bị xóa khỏi tài khoản!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('/2handhub/publics/index.php?folder=user&controller=address&action=deleteAddress', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'address_id=' + encodeURIComponent(addressId)
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                        icon: data.status === 'success' ? 'success' : 'error',
                        title: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    });

                    if (data.status === 'success') {
                        addressCard.remove();
                    }
                })
                .catch(err => {
                    Swal.fire('Lỗi!', 'Không thể kết nối server', 'error');
                });
            }
        });
    });
});
</script><script>
document.getElementById('profileForm').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch('/2handhub/publics/index.php?folder=user&controller=profile&action=updateInfo', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        Swal.fire({
            icon: data.status,
            title: data.message,
            timer: 1500,
            showConfirmButton: false
        });
    })
    .catch(err => {
        Swal.fire('Lỗi!', 'Không thể kết nối server', 'error');
    });
});
</script>