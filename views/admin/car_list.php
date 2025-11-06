<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý xe - Siêu Lướt Ô Tô</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <style>
        .brand-filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .brand-filter button {
            border: 1px solid #ccc;
            background: #fff;
            border-radius: 8px;
            padding: 8px 14px;
            cursor: pointer;
            transition: .2s;
            font-weight: 500;
        }

        .brand-filter button.active,
        .brand-filter button:hover {
            background: #e10600;
            color: #fff;
            border-color: #e10600;
        }

        .car-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 20px;
        }

        /* Màn hình tablet */
        @media (max-width: 1024px) {
            .car-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Màn hình nhỏ */
        @media (max-width: 768px) {
            .car-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Điện thoại */
        @media (max-width: 480px) {
            .car-grid {
                grid-template-columns: 1fr;
            }
        }


        .car-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: .2s;
        }

        .car-card:hover {
            transform: translateY(-4px);
        }

        .car-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .car-info {
            padding: 14px;
        }

        .car-info h3 {
            margin: 0;
            font-size: 18px;
        }

        .car-info small {
            color: #666;
        }

        .car-info p {
            color: #e10600;
            font-weight: 600;
            margin: 6px 0;
        }

        .car-info button {
            border: 1px solid #111;
            background: transparent;
            border-radius: 6px;
            padding: 6px 10px;
            cursor: pointer;
            transition: .2s;
        }

        .car-info button:hover {
            background: #111;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="admin-container">
    <?php
    require __DIR__ . '/sidebar.php';
    require_once __DIR__ . '/../../handle/car_process.php';
    require_once __DIR__ . '/../../handle/admin_process.php';
    ?>

    <div class="main">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h1>Quản lý xe</h1>
            <a href="/BtlOpenSr/views/admin/car_details/car_add.php"
               class="btn"
               style="background:#e10600;color:#fff;padding:10px 18px;border-radius:8px;
                  text-decoration:none;font-weight:600;display:flex;align-items:center;gap:8px;">
                <i class="fa fa-plus"></i> Thêm mới xe
            </a>
        </div>

        <!-- Bộ lọc theo hãng -->
        <div class="brand-filter" style="margin-top:20px;">
            <button class="active" data-brand="all">Tất cả</button>
            <button data-brand="toyota">Toyota</button>
            <button data-brand="honda">Honda</button>
            <button data-brand="mazda">Mazda</button>
            <button data-brand="hyundai">Hyundai</button>
            <button data-brand="kia">Kia</button>
        </div>

        <!-- Danh sách xe -->
        <div class="car-grid">

            <?php


            // Phân trang
            $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
            $limit = 9;
            $offset = ($page - 1) * $limit;

            // Lấy danh sách xe
            $cars = handleGetCarsByPage($limit, $offset);
            $totalCars = handleGetTotalCars();
            $totalPages = ceil($totalCars / $limit);

            if (empty($cars)) {
                echo "<p>Không tìm thấy xe nào.</p>";
            } else {
                foreach ($cars as $car) {
                    ?>

                    <div class="car-card" data-brand="honda">
                        <img src="/BtlOpenSr/img/<?= htmlspecialchars($car['img']) ?>" alt="<?= htmlspecialchars($car['brand']) ?>">
                        <div class="car-info">
                            <h3><?= htmlspecialchars($car['name']) ?></h3>
                            <small>2023</small>
                            <p><?= number_format($car['price']) ?>đ</p>
                            <div class="action-buttons">
                                <button class="edit-btn"
                                        onclick="window.location.href=`/BtlOpenSr/views/admin/car_details/car_details_edit.php?id=${<?= htmlspecialchars($car['id']) ?>} `">
                                    <i class="fa fa-pen"></i> Sửa
                                </button>
                                <button class="delete-btn" onclick="deleteById(<?= htmlspecialchars($car['id']) ?>)">
                                    <i class="fa fa-trash"></i> Xóa
                                </button>

                            </div>
                        </div>
                    </div>
                <?php }
            } ?>
        </div>

    </div>

</div>

<script>
    // Lọc xe theo hãng
    const buttons = document.querySelectorAll('.brand-filter button');
    const cards = document.querySelectorAll('.car-card');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const brand = btn.getAttribute('data-brand');

            cards.forEach(card => {
                if (brand === 'all' || card.getAttribute('data-brand') === brand) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    })
    function deleteById(id) {
        if (confirm("Bạn có chắc chắn muốn xóa xe này không?")) {
            // Gửi yêu cầu xóa qua PHP
            window.location.href = `/BtlOpenSr/handle/admin_process.php?action=deleteCar&id=${id}`;
        }
    }


</script>
</body>
</html>
