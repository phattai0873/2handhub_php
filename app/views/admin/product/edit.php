<!DOCTYPE html>
<html>
<head>
    <title>Sửa sản phẩm</title>
    <style>
        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 80vh;
        }
        .product-form {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 600px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        h2 {
            color: #8FD6AA;
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
        }
        .file-upload {
            display: inline-block;
            padding: 10px 15px;
            background-color: #8FD6AA;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            width: 30%;
            font-size: 14px;
            margin-top: 8px;
            text-align: center;
        }
        input[type="file"] {
            display: none;
        }
        .preview-images {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }
        .preview-images img {
            max-width: 100px;
            max-height: 100px;
            border-radius: 8px;
            border: 1px solid #ccc;
            object-fit: cover;
        }
        .form-actions {
            text-align: center;
            margin-top: 25px;
        }
        button {
            background: #8FD6AA;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            min-width: 150px;
        }
        button:hover {
            background: #7ec799;
        }
    </style>
</head>
<body>
    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if(isset($_SESSION['flash_message'])){
        echo '<div class="alert alert-success">'.$_SESSION['flash_message'].'</div>';
        unset($_SESSION['flash_message']); // xóa sau khi hiển thị
    }
    ?>
    <div class="back-link">
        <a href="?folder=admin&controller=product&action=index">← Quay lại danh sách sản phẩm</a>
    </div>
    <div class="form-container">
        <h2>Sửa Sản Phẩm</h2>
        <form action="index.php?folder=admin&controller=product&action=update&id=<?= $product['product_id'] ?>" method="POST" enctype="multipart/form-data" class="product-form">
            <label for="product_name">Tên sản phẩm</label>  
            <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>

            <label for="description">Mô tả</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>

            <label for="price">Giá</label>
            <input  name="price" value="<?= $product['price'] ?>">
            <label for="status_id">Trạng thái</label>
            <select name="status_id" required>
                <option value="1" <?= $product['status_id'] == 1 ? 'selected' : '' ?>>Còn hàng</option>
                <option value="2" <?= $product['status_id'] == 2 ? 'selected' : '' ?>>Hết hàng</option>
                <option value="3" <?= $product['status_id'] == 3 ? 'selected' : '' ?>>Chờ xử lý</option>
            </select>

            <label for="category_id">Danh mục</label>
            <select name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['category_id'] ?>" <?= $cat['category_id'] == $product['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="main_image">Ảnh chính</label>
            <?php if (!empty($product['image_url'])): ?>
                <div class="preview-images" id="current-main">
                    <img src="/2handhub/uploads/images/<?= $product['image_url'] ?>" alt="Ảnh chính">
                </div>
            <?php endif; ?>
            <label class="file-upload" for="main_image">
                <i class="fa-solid fa-image"></i> Chọn ảnh mới
            </label>
            <input type="file" id="main_image" name="main_image" accept="image/*">
            <div class="preview-images" id="preview-main"></div>

            <label for="other_images">Ảnh phụ</label>
            <div class="preview-images" id="current-others">
                   <?php if (!empty($productImages)): ?>
                    <?php foreach ($productImages as $img): ?>
                        <img src="/2handhub/uploads/images/<?= htmlspecialchars($img['image_url']) ?>" 
                            alt="Ảnh phụ" style="width:100px;height:100px;margin-right:5px;">
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <label class="file-upload" for="other_images">
                <i class="fa-solid fa-images"></i> Thêm ảnh phụ mới
            </label>
            <input type="file" id="other_images" name="other_images[]" accept="image/*" multiple>
            <div class="preview-images" id="preview-others"></div>

            <div class="form-actions">
                <button type="submit">Cập nhật sản phẩm</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('main_image').addEventListener('change', function(e) {
            // Xóa ảnh cũ nếu có
            const oldImage = document.getElementById('current-main');
            if (oldImage) {
                oldImage.remove();
            }
            
            const preview = document.getElementById('preview-main');
            preview.innerHTML = '';

            const file = e.target.files[0];
            if (file) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                preview.appendChild(img);
            }
        });


        document.getElementById('other_images').addEventListener('change', function(e) {
            // Xóa ảnh phụ cũ nếu có
            const oldOthers = document.getElementById('current-others');
            if (oldOthers) {
                oldOthers.remove();
            }

            const preview = document.getElementById('preview-others');
            preview.innerHTML = '';

            Array.from(e.target.files).forEach(file => {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                preview.appendChild(img);
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
<?php if (!empty($_SESSION['success_message'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Thành công!',
        text: '<?= $_SESSION['success_message'] ?>'
    });
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error_message'])): ?>
    Swal.fire({
        icon: 'error',
        title: 'Thất bại!',
        text: '<?= $_SESSION['error_message'] ?>'
    });
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>
</script>
</body>
</html>
