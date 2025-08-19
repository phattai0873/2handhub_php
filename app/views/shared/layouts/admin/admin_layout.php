<!DOCTYPE html>
<lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? $title : 'Trang quản trị' ?></title>
    <link rel="stylesheet" href="/2handhub/publics/assets/css/admin/admin.css">
    <script src="/2handhub/publics/assets/js/chart.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/2handhub/publics/assets/css/admin/form_user.css">
    <link rel="stylesheet" href="/2handhub/publics/assets/css/admin/order.css">

</head>
<style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f4f6f8;
            color: #333;
        }

        h1, h2, h3 {
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        /* .sidebar {
            position: fixed;
        } */

</style>
<body>
    <div class="admin-wrapper">
        
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>2HandHub Admin</h2>
            </div>
           <ul class="sidebar-menu">
                <li>
                    <a href="/2handhub/publics/index.php?folder=admin&controller=dashboard&action=index" 
                    class="<?= $title == 'Trang chính' ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-line"></i> Trang chính
                    </a>
                </li>
                <li>
                    <a href="/2handhub/publics/index.php?folder=admin&controller=order&action=index" 
                    class="<?= $title == 'Quản lý hóa đơn' ? 'active' : '' ?>">
                    <i class="fa-solid fa-file-invoice-dollar"></i> Quản lý hóa đơn
                    </a>
                </li>
                <li>
                    <a href="/2handhub/publics/index.php?folder=admin&controller=user&action=index" 
                    class="<?= $title == 'Quản lý người dùng' ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i> Quản lý người dùng
                    </a>
                </li>
                 <li>
                    <a href="/2handhub/publics/index.php?folder=admin&controller=product&action=index" 
                    class="<?= $title == 'Quản lý người dùng' ? 'active' : '' ?>">
                   <i class="fa-solid fa-shirt"></i> Quản lý sản phẩm
                    </a>
                </li>
                <li>
                    <a href="/2handhub/publics/index.php?folder=admin&controller=report&action=index" 
                    class="<?= $title == 'Thống kê' ? 'active' : '' ?>">
                    <i class="fa-solid fa-chart-area"></i> Thống kê
                    </a>
                </li>
            </ul>
        </aside>

        <div class="main-content">
            <header class="admin-header">
                <img style="height: 100px;" src="/2handhub/uploads/images/logo.png" alt="Logo" />
                <h1>2HAND HUB</h1>
                <div class="user-info">
                    <span>Xin chào, <?= $title ?></span>
                    <a href="/2handhub/publics/index.php?folder=auth&controller=logout&action=index" class="logout-btn">Đăng xuất</a>
                </div>
            </header>
            <section class="admin-body">
                <?php include $view; ?>
            </section>
        </div>
    </div>
</body>
</html>
