<!DOCTYPE html>
<html>
<head>
    <title>Thêm sản phẩm</title>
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
            width: 500px;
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
    <div class="back-link">
        <a href="?folder=admin&controller=product&action=index">← Quay lại danh sách sản phẩm</a>
    </div>
    <div class="form-container">
        <h2>Thêm Sản Phẩm</h2>
        <form action="index.php?folder=admin&controller=product&action=create" method="POST" enctype="multipart/form-data" class="product-form">
            <label for="product_name">Tên sản phẩm</label>
            <input type="text" name="product_name" required>

            <label for="description">Mô tả</label>
            <textarea name="description" rows="4"></textarea>

            <label for="price">Giá</label>
            <input type="number" name="price" required>
            <label for="status_id">Trạng thái</label>
            <select name="status_id" required>
                <option value="1">Như mới</option>
                <option value="2">Đã qua sử dụng</option>
                <option value="3">Hư hỏng nhẹ</option>
                <option value="4">Hư hỏng nặng</option>
            </select>
            <label for="category_id">Danh mục</label>
            <select name="category_id" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="main_image">Ảnh chính</label>
            <label class="file-upload" for="main_image">
               <i class="fa-solid fa-image"></i> Thêm ảnh chính
            </label>
            <input type="file" id="main_image" name="main_image" accept="image/*" required>
            <div class="preview-images" id="preview-main"></div>

            <label for="other_images">Ảnh phụ</label>
            <label class="file-upload" for="other_images">
                <i class="fa-solid fa-images"></i> Thêm ảnh phụ
            </label>
            <input type="file" id="other_images" name="other_images[]" accept="image/*" multiple>
            <div class="preview-images" id="preview-others"></div>

            <div class="form-actions">
                <button type="submit">Thêm sản phẩm</button>
            </div>
        </form>
    </div>

    <script>
        // Hiển thị preview ảnh chính
        document.getElementById('main_image').addEventListener('change', function(e) {
            const preview = document.getElementById('preview-main');
            preview.innerHTML = ''; // Xoá preview cũ
            const file = e.target.files[0];
            if (file) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                preview.appendChild(img);
            }
        });

        // Hiển thị preview ảnh phụ
        document.getElementById('other_images').addEventListener('change', function(e) {
            const preview = document.getElementById('preview-others');
            preview.innerHTML = ''; // Xoá preview cũ
            Array.from(e.target.files).forEach(file => {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                preview.appendChild(img);
            });
        });
    </script>

</body>
</html>
