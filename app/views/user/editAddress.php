<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="/2handhub/publics/index.php?folder=user&controller=address&action=updateAddress" class="modal-content shadow-lg" style="border-radius: 15px;">
      <div class="modal-header" style="border-bottom: 2px solid #ff6f00; background-color: #fff;">
        <h5 class="modal-title" id="editAddressModalLabel" style="color: #ff6f00; font-weight: 700;">
          <i class="fas fa-edit me-2"></i>Sửa địa chỉ
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="address_id" id="edit_address_id">
        <div class="mb-4">
          <label class="form-label" style="color: #555; font-weight: 600;">Địa chỉ chi tiết</label>
          <input type="text" name="address_line" id="edit_address_line" class="form-control" required style="border-radius: 10px; border-color: #ddd;">
        </div>
        <div class="mb-4">
          <label class="form-label" style="color: #555; font-weight: 600;">Tỉnh / Thành phố</label>
          <select name="city" id="edit_city" class="form-select" required style="border-radius: 10px; border-color: #ddd;">
            <option value="">Chọn Tỉnh / Thành</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label" style="color: #555; font-weight: 600;">Quận / Huyện</label>
          <select name="district" id="edit_district" class="form-select" required style="border-radius: 10px; border-color: #ddd;">
            <option value="">Chọn Quận / Huyện</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label" style="color: #555; font-weight: 600;">Phường / Xã</label>
          <select name="ward" id="edit_ward" class="form-select" required style="border-radius: 10px; border-color: #ddd;">
            <option value="">Chọn Phường / Xã</option>
          </select>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 1px solid #eee;">
        <button type="button" class="btn btn-outline-secondary" id="btn-set-default" style="border-radius: 10px;">
          <i class="fas fa-star me-2"></i>Đặt làm mặc định
        </button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">
          <i class="fas fa-times me-2"></i>Hủy
        </button>
        <button type="submit" class="btn btn-primary" style="background-color: #ff6f00; border: none; border-radius: 10px; padding: 10px 25px; transition: background-color 0.3s ease;">
          <i class="fas fa-save me-2"></i>Lưu
        </button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let citiesData = [];

// Load danh sách tỉnh
async function loadCities() {
  const res = await fetch('https://provinces.open-api.vn/api/?depth=1');
  const data = await res.json();
  citiesData = data;

  const citySelect = document.getElementById('edit_city');
  citySelect.innerHTML = '<option value="">Chọn Tỉnh / Thành</option>';
  data.forEach(city => {
    citySelect.innerHTML += `<option value="${city.name}" data-code="${city.code}">${city.name}</option>`;
  });
}

// Load danh sách huyện theo cityCode
async function loadDistricts(cityCode) {
  if (!cityCode) return;
  const res = await fetch(`https://provinces.open-api.vn/api/p/${cityCode}?depth=2`);
  const data = await res.json();

  const districtSelect = document.getElementById('edit_district');
  districtSelect.innerHTML = '<option value="">Chọn Quận / Huyện</option>';
  document.getElementById('edit_ward').innerHTML = '<option value="">Chọn Phường / Xã</option>';

  data.districts.forEach(d => {
    districtSelect.innerHTML += `<option value="${d.name}" data-code="${d.code}">${d.name}</option>`;
  });
}

// Load danh sách xã theo districtCode
async function loadWards(districtCode) {
  if (!districtCode) return;
  const res = await fetch(`https://provinces.open-api.vn/api/d/${districtCode}?depth=2`);
  const data = await res.json();

  const wardSelect = document.getElementById('edit_ward');
  wardSelect.innerHTML = '<option value="">Chọn Phường / Xã</option>';
  data.wards.forEach(w => {
    wardSelect.innerHTML += `<option value="${w.name}">${w.name}</option>`;
  });
}

// Khi chọn tỉnh -> load huyện
document.getElementById('edit_city').addEventListener('change', function() {
  const code = this.selectedOptions[0].getAttribute('data-code');
  loadDistricts(code);
});

// Khi chọn huyện -> load xã
document.getElementById('edit_district').addEventListener('change', function() {
  const code = this.selectedOptions[0].getAttribute('data-code');
  loadWards(code);
});

// Khi bấm nút sửa -> load dữ liệu
async function loadAddress(btn) {
  document.getElementById('edit_address_id').value = btn.dataset.id;
  document.getElementById('edit_address_line').value = btn.dataset.addressLine;

  // Chọn tỉnh
  const cityOption = [...document.getElementById('edit_city').options]
                      .find(opt => opt.value === btn.dataset.city);
  if (cityOption) {
    cityOption.selected = true;
    await loadDistricts(cityOption.getAttribute('data-code'));
  }

  // Chọn huyện
  const districtOption = [...document.getElementById('edit_district').options]
                          .find(opt => opt.value === btn.dataset.district);
  if (districtOption) {
    districtOption.selected = true;
    await loadWards(districtOption.getAttribute('data-code'));
  }

  // Chọn xã
  const wardOption = [...document.getElementById('edit_ward').options]
                      .find(opt => opt.value === btn.dataset.ward);
  if (wardOption) {
    wardOption.selected = true;
  }
}

// Gắn sự kiện cho tất cả nút edit
document.querySelectorAll('.btn-edit-address').forEach(btn => {
  btn.addEventListener('click', () => loadAddress(btn));
});

// Load danh sách tỉnh ngay khi script chạy
loadCities();
</script>

<script>
document.querySelector('#editAddressModal form').addEventListener('submit', function(e) {
  e.preventDefault(); // chặn submit mặc định

  const formData = new FormData(this);

  fetch(this.action, {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      Swal.fire({
        icon: 'success',
        title: data.message,
        showConfirmButton: false,
        timer: 1500
      }).then(() => {
        let modal = bootstrap.Modal.getInstance(document.getElementById('editAddressModal'));
        modal.hide();
        location.reload();
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Lỗi',
        text: data.message
      });
    }
  })
  .catch(err => {
    Swal.fire({
      icon: 'error',
      title: 'Lỗi kết nối',
      text: err.message
    });
  });
});
</script>

<script>
document.getElementById('btn-set-default').addEventListener('click', function() {
  const addressId = document.getElementById('edit_address_id').value;

  fetch('/2handhub/publics/index.php?folder=user&controller=address&action=setDefaultAddress', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'address_id=' + encodeURIComponent(addressId)
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      Swal.fire({
        icon: 'success',
        title: data.message,
        showConfirmButton: false,
        timer: 1500
      }).then(() => {
        let modal = bootstrap.Modal.getInstance(document.getElementById('editAddressModal'));
        modal.hide();
        location.reload();
      });
    } else {
      Swal.fire({ icon: 'error', title: 'Lỗi', text: data.message });
    }
  })
  .catch(err => {
    Swal.fire({ icon: 'error', title: 'Lỗi kết nối', text: err.message });
  });
});
</script>