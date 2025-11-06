<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi - Siêu Lướt Ô Tô</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        main {
            padding: 40px 0;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .order-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
            max-width: 960px;
            margin: 0 auto;
        }

        .order-card {
            background: #fff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            padding: 16px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            transition: all .2s;
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .order-card img {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 16px;
        }

        .order-info {
            flex: 1;
        }

        .order-info h4 {
            margin: 0 0 6px;
        }

        .order-info p {
            margin: 4px 0;
            color: #555;
        }

        .order-status {
            text-align: right;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .cancel {
            background: #f8d7da;
            color: #721c24;
        }

        .no-order {
            text-align: center;
            padding: 80px 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 600px;
            margin: 60px auto;
        }

        .no-order p {
            font-size: 18px;
            color: #666;
            margin-top: 16px;
        }


    </style>
</head>

<body>
<?php require __DIR__ . '/header.php'; ?>

<main>
    <section class="container">
        <h2>Đơn hàng của tôi</h2>
        <p class="lead" style="text-align:center;margin-bottom:32px;">Danh sách các xe bạn đã đặt mua qua Siêu Lướt Ô
            Tô.</p>

        <div class="order-list">

            <?php
            require __DIR__ . '/../handle/order_process.php';
            $userID = $_SESSION['user_id'];
            $orders = handleGetOrders($userID);


            if (empty($orders)) {
                ?>
                <div class="no-order">
                    <p>Hiện tại bạn chưa có đơn hàng nào</p>
                </div>

                <?php
            } else {
                foreach ($orders as $order) {
                    ?>
                    <div class="order-card">
                        <img src="<?= htmlspecialchars($order['img']) ?>" alt="<?= htmlspecialchars($order['car_name']) ?>">
                        <div class="order-info">
                            <h4><?= htmlspecialchars($order['car_name']) ?></h4>
                            <p>Giá: <strong><?= number_format($order['total_price'], 0, ',', '.') ?> đ</strong></p>
                            <p>Ngày đặt: <?= date('d/m/Y', strtotime($order['order_date'])) ?></p>
                        </div>
                        <div class="order-status">
                            <?php
                            if ($order['status'] === 'pending') {
                                echo '<span class="status pending">⏳ Đang chờ duyệt</span>';
                            } elseif ($order['status'] === 'completed') {
                                echo '<span class="status success">✅ Hoàn tất</span>';
                            } elseif ($order['status'] === 'cancelled') {
                                echo '<span class="status cancel">❌ Đã hủy</span>';
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>

        </div>
    </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
