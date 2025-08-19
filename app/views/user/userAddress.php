<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="addressForm" method="post" class="modal-content shadow-lg" style="border-radius: 15px;">
      <div class="modal-header" style="border-bottom: 2px solid #ff6f00; background-color: #fff;">
        <h5 class="modal-title" id="addressModalLabel" style="color: #ff6f00; font-weight: 700;">
          <i class="fas fa-map-marker-alt me-2"></i>Thêm địa chỉ
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div id="addressAlert" class="alert d-none" style="border-radius: 10px;"></div>
        <input type="hidden" id="user_id" name="user_id" value="<?= $_SESSION['user']['user_id'] ?>">

        <div class="mb-4">
          <label class="form-label" style="color: #555; font-weight: 600;">Tỉnh / Thành phố</label>
          <select name="city" id="city" class="form-select" required style="border-radius: 10px; border-color: #ddd;">
            <option value="">Chọn Tỉnh / Thành</option>
          </select>
        </div>

        <div class="mb-4">
          <label class="form-label" style="color: #555; font-weight: 600;">Quận / Huyện</label>
          <select name="district" id="district" class="form-select" required style="border-radius: 10px; border-color: #ddd;">
            <option value="">Chọn Quận / Huyện</option>
          </select>
        </div>

        <div class="mb-4">
          <label class="form-label" style="color: #555; font-weight: 600;">Phường / Xã</label>
          <select name="ward" id="ward" class="form-select" required style="border-radius: 10px; border-color: #ddd;">
            <option value="">Chọn Phường / Xã</option>
          </select>
        </div>

        <div class="mb-4">
          <label class="form-label" style="color: #555; font-weight: 600;">Địa chỉ chi tiết</label>
          <input type="text" name="address_line" id="address_line" class="form-control" required style="border-radius: 10px; border-color: #ddd;">
        </div>
      </div>
      <div class="modal-footer" style="border-top: 1px solid #eee;">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Load danh sách tỉnh
fetch('https://provinces.open-api.vn/api/?depth=1')
  .then(res => res.json())
  .then(data => {
    let citySelect = document.getElementById('city');
    data.forEach(city => {
      citySelect.innerHTML += `<option value="${city.name}" data-code="${city.code}">${city.name}</option>`;
    });
  });

// Khi chọn tỉnh -> load huyện
document.getElementById('city').addEventListener('change', function() {
  let code = this.selectedOptions[0].getAttribute('data-code');
  fetch(`https://provinces.open-api.vn/api/p/${code}?depth=2`)
    .then(res => res.json())
    .then(data => {
      let districtSelect = document.getElementById('district');
      districtSelect.innerHTML = '<option value="">Chọn Quận / Huyện</option>';
      document.getElementById('ward').innerHTML = '<option value="">Chọn Phường / Xã</option>';
      data.districts.forEach(d => {
        districtSelect.innerHTML += `<option value="${d.name}" data-code="${d.code}">${d.name}</option>`;
      });
    });
});

// Khi chọn huyện -> load xã
document.getElementById('district').addEventListener('change', function() {
  let code = this.selectedOptions[0].getAttribute('data-code');
  fetch(`https://provinces.open-api.vn/api/d/${code}?depth=2`)
    .then(res => res.json())
    .then(data => {
      let wardSelect = document.getElementById('ward');
      wardSelect.innerHTML = '<option value="">Chọn Phường / Xã</option>';
      data.wards.forEach(w => {
        wardSelect.innerHTML += `<option value="${w.name}">${w.name}</option>`;
      });
    });
});

// Submit form qua AJAX
$(document).ready(function(){
  $(document).on("submit", "#addressForm", function(e){
    e.preventDefault();
    console.log("Submit triggered!");

    let formData = {
      user_id: $("input[name='user_id']").val(),
      address_line: $("input[name='address_line']").val(),
      ward: $("select[name='ward']").val(),
      district: $("select[name='district']").val(),
      city: $("select[name='city']").val()
    };

    $.ajax({
      url: "/2handhub/publics/index.php?folder=user&controller=address&action=add",
      method: "POST",
      data: formData,
      dataType: "json",
      success: function(res){
        console.log("Server trả về:", res);
        Swal.fire({
          icon: 'success',
          title: 'Đã lưu địa chỉ!',
          text: res.message || 'Thành công'
        }).then(() => {
          location.reload();
        });
        $('#addressModal').modal('hide'); 
      },
      error: function(xhr){
        console.log("Lỗi:", xhr.responseText);
        Swal.fire({
          icon: 'error',
          title: 'Thất bại!',
          text: xhr.responseJSON?.message || 'Không thể lưu địa chỉ'
        });
      }
    });
  });
});
</script>