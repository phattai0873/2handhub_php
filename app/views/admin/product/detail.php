<!DOCTYPE html>
<html>
<head>
    <title>Chi tiết sản phẩm</title>
    <style>
        .order-detail-container {
            max-width: 700px;
            margin: 30px auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #8FD6AA;
            margin-bottom: 20px;
        }
        img {
            max-width: 100%;
            border-radius: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="back-link">
    <a href="?folder=admin&controller=product&action=index">← Quay lại danh sách sản phẩm</a>
</div>
<div class="order-detail-container">
    <h2><?= htmlspecialchars($product['product_name']) ?></h2>
    <p><strong>Danh mục:</strong> <?= htmlspecialchars($product['category_name']) ?></p>
    <p><strong>Giá:</strong> <?= number_format($product['price']) ?>đ</p>
    <p><strong>Mô tả:</strong> <?= nl2br(htmlspecialchars($product['description'])) ?></p>

    <h3>Ảnh chính</h3>
    <img src="/2handhub/uploads/images/<?= htmlspecialchars($product['image_url'] ?? 'default.jpg') ?>" 
         alt="Ảnh chính" style="max-width:150px;margin-right:5px;">

    <?php if (!empty($productImages)): ?>
        <h3>Ảnh phụ</h3>
        <?php foreach ($productImages as $img): ?>
            <img src="/2handhub/uploads/images/<?= htmlspecialchars($img['image_url']) ?>" 
                 alt="Ảnh phụ" style="width:100px;height:100px;margin-right:5px;">
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
