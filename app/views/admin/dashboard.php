<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê doanh thu</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap&subset=vietnamese" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        h2.title {
            margin-top: 30px;
            margin-bottom: 15px;
            color: #333;
            font-size: 24px;
            text-align: center;
            letter-spacing: 0.5px;
        }

        /* Box doanh thu hôm nay + các box thống kê */
        .stats {
            display: flex;
            justify-content: center; /* căn giữa */
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-box, .highlight-box {
            flex: 1 1 220px; /* để box co giãn đều nhau */
            max-width: 250px;
            min-height: 100px;
            background: #fff;
            padding: 22px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .highlight-box {
            background: linear-gradient(135deg, #62bca7ff, #188778ff);
            color: #fff;
        }

        .stat-box:hover, .highlight-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .stat-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .stat-box h3, .highlight-box h3 {
            margin-bottom: 8px;
            font-size: 18px;
            font-weight: 500;
        }

        .value {
            font-size: 22px;
            font-weight: 600;
        }

        .highlight-box .value {
            font-size: 28px;
            font-weight: 700;
        }

        /* Biểu đồ */
        canvas {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .chart-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
        }

        #orderChart {
            max-width: 700px;
            max-height: 450px;
        }
         .stat-box i {
            font-size: 28px;
            margin-bottom: 12px;
            color: #62bca7ff;
        }
    </style>
</head>
<body>

    <div class="stats">
        <div class="highlight-box">
             <i class="fa-solid fa-sack-dollar stat-icon"></i>
            <h3>Doanh thu ước tính</h3>
            <div class="value"><?= number_format($totalRevenuebydate) ?> đ</div>
        </div>
        <div class="stat-box">
            <i class="fa-solid fa-shirt"></i>
            <h3>Số món đã đặt</h3>
            <div class="value"><?= $totalQuantity ?></div>
        </div>
        <div class="stat-box">
           <i class="fa-solid fa-fire"></i>
            <h3>Bán chạy nhất</h3>
            <div class="value"><?= htmlspecialchars($bestProduct['product_name']) ?> (<?= $bestProduct['qty'] ?>)</div>
        </div>
    </div>

    <h2 class="title">Thống kê đơn hàng</h2>
    <div class="chart-container">
        <canvas id="orderChart"></canvas>
    </div>

<script>
    const ctx = document.getElementById('orderChart').getContext('2d');
    const orderChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Chưa duyệt', 'Đã duyệt', 'Đang giao', 'Hoàn thành', 'Đã hủy'],
            datasets: [{
                label: 'Số đơn hàng',
                data: [
                    <?= $orderStats['pending'] ?>,
                    <?= $orderStats['confirmed'] ?>,
                    <?= $orderStats['shipping'] ?>,
                    <?= $orderStats['completed'] ?>,
                    <?= $orderStats['cancelled'] ?>
                ],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',   // pending
                    'rgba(54, 162, 235, 0.7)',   // confirmed
                    'rgba(255, 206, 86, 0.7)',   // shipping
                    'rgba(75, 192, 192, 0.7)',   // completed
                    'rgba(153, 102, 255, 0.7)'   // cancelled
                ],
                borderRadius: 6,
                borderWidth: 0,
                barPercentage: 0.5  
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        callback: function(value) {
                            return Number.isInteger(value) ? value : null;
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        font: {
                            family: 'Montserrat',
                            size: 14,
                            weight: '500'
                        }
                    }
                }
            }
        }
    });
</script>
</body>
</html>
