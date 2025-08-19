<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê doanh thu</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Import Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f4f6f8;
            color: #333;
        }

        h1 {
            margin-bottom: 20px;
            color: #222;
            text-align: center;
        }

        /* Box doanh thu hôm nay */
        .highlight-box {
            background: linear-gradient(135deg, #62bca7ff, #188778ff);
            color: #fff;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            margin: 0 auto 40px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            max-width: 600px;
        }
        .highlight-box h3 {
            margin-bottom: 10px;
            font-size: 22px;
            font-weight: 500;
        }
        .highlight-box .value {
            font-size: 38px;
            font-weight: 700;
        }

        /* Các box thống kê khác */
        .stats {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            flex: 1 1 220px;
            max-width: 250px;
            background: #fff;
            padding: 22px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .stat-box i {
            font-size: 28px;
            margin-bottom: 12px;
            color: #62bca7ff;
        }

        .stat-box h3 {
            margin-bottom: 8px;
            font-size: 18px;
            font-weight: 500;
            color: #666;
        }

        .stat-box .value {
            font-size: 22px;
            font-weight: 600;
            color: #222;
        }

        /* Biểu đồ */
        .chart-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        canvas {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            max-width: 900px;
            max-height: 500px;
        }
    </style>
</head>
<body>
    <!-- Doanh thu hôm nay -->
    <div class="highlight-box">
        <h3>Tổng doanh thu</h3>
        <div class="value"><?= number_format($totalRevenue) ?> đ</div>
    </div>

    <!-- Các box thống kê -->
    <div class="stats">
        <div class="stat-box">
            <i class="fa-solid fa-calendar-days"></i>
            <h3>Tổng doanh thu 30 ngày</h3>
            <div class="value"><?= number_format($total30Revenue) ?> đ</div>
        </div>
        <div class="stat-box">
            <i class="fa-solid fa-bowl-rice"></i>
            <h3>Tổng số lượng bán</h3>
            <div class="value"><?= $totalQuantity ?></div>
        </div>
        <div class="stat-box">
            <i class="fa-solid fa-fire"></i>
            <h3>Bán chạy nhất</h3>
            <div class="value"><?= htmlspecialchars($bestProduct['product_name']) ?> (<?= $bestProduct['qty'] ?>)</div>
        </div>
        <div class="stat-box">
            <i class="fa-solid fa-circle-down"></i>
            <h3>Bán ít nhất</h3>
            <div class="value"><?= htmlspecialchars($leastProduct['product_name']) ?> (<?= $leastProduct['qty'] ?>)</div>
        </div>
    </div>

    <h2 style="text-align:center; margin-top:40px;">Số lượng đơn hàng 7 ngày qua</h2>
    <div class="chart-container">
        <canvas id="orderChart"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('orderChart').getContext('2d');
        const orderChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($chartData, 'date')) ?>,
                datasets: [{
                    label: 'Số đơn hàng',
                    data: <?= json_encode(array_column($chartData, 'total_orders')) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderRadius: 6,
                    barPercentage: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>
