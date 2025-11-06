<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin - Siêu Lướt Ô Tô</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/admin.css">
</head>



<body>
<!-- ADMIN DASHBOARD -->
<div class="admin-container">
    <?php
    require __DIR__ . '/sidebar.php';
    ?>
    <?php
    require_once __DIR__ . '/../../handle/admin_process.php';
    ?>
    <!-- MAIN CONTENT -->
    <div class="main">
        <h1>Bảng điều khiển</h1>
        <div class="dashboard-cards">
            <div class="card">
                <i class="fa-solid fa-car"></i>
                <?php
                $countUsers = handleCountUsers();
                $countOrders = handleCountOrders();
                $countCars = handleCountCars();
                ?>

                <h3>
                    <?= $countCars ?>
                </h3>
                <p>Xe hiện có</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-file-invoice"></i>
                <h3><?= $countOrders ?></h3>
                <p>Đơn hàng mới</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-users"></i>
                <h3><?= $countUsers ?></h3>
                <p>Người dùng đăng ký</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-chart-line"></i>
                <h3>+12%</h3>
                <p>Tăng trưởng tháng</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
