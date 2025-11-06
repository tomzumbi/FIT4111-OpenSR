


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết xe - Siêu Lướt Ô Tô</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <style>
        body {
            background: #f2f4f8;
            font-family: "Poppins", sans-serif;
            color: #222;
        }

        .main {
            padding: 40px;
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            color: #111;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #111, #333);
            color: #fff;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            margin-bottom: 25px;
        }

        .back-btn:hover {
            background: #e10600;
            transform: translateX(-4px);
            box-shadow: 0 4px 15px rgba(225, 6, 0, 0.4);
        }

        .car-detail {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 35px;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .car-detail img {
            width: 100%;
            height: 360px;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        label {
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
            display: block;
        }

        input, select, textarea {
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: all 0.3s ease;
            width: 100%;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #e10600;
            box-shadow: 0 0 0 3px rgba(225, 6, 0, 0.15);
            outline: none;
        }

        textarea {
            resize: none;
            height: 120px;
        }

        .actions {
            display: flex;
            gap: 14px;
            margin-top: 10px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn.save {
            background: linear-gradient(135deg, #e10600, #ff3d2b);
            color: #fff;
            box-shadow: 0 4px 10px rgba(225, 6, 0, 0.3);
        }

        .btn.save:hover {
            background: linear-gradient(135deg, #c80500, #e10600);
            transform: translateY(-2px);
        }

        .btn.delete {
            background: #f0f0f0;
            color: #333;
            border: 1px solid #ccc;
        }

        .btn.delete:hover {
            background: #ffefef;
            color: #e10600;
            border-color: #e10600;
            transform: translateY(-2px);
        }

        @media (max-width: 900px) {
            .car-detail {
                grid-template-columns: 1fr;
                padding: 25px;
            }

            .main {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<?php

require __DIR__ . '/../../../handle/car_process.php';
require __DIR__ . '/../../../handle/admin_process.php';

?>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_GET['id']);
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = floatval(str_replace(',', '', $_POST['price']));
    $transmission = $_POST['transmission'];
    $color = $_POST['color'];
    $engine = $_POST['engine'];
    $description = $_POST['description'];

    if (handleUpdateCar($id, $name, $brand, $price, $transmission, $color, $engine, $description)) {
        echo "<script>
                alert('✅ Cập nhật xe thành công!');
                window.location.href = '/BtlOpenSr/views/admin/car_list.php';
              </script>";
    } else {
        echo "<script>alert('❌ Có lỗi xảy ra khi cập nhật xe!');</script>";
    }
}
?>

<div class="admin-container">
    <div class="main">
        <h1><i class="fa-solid fa-car"></i> Chi tiết xe</h1>

        <a href="/BtlOpenSr/views/admin/car_list.php" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
        </a>
        <?php
        // Kiểm tra nếu có tham số id trong URL
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $car = handleGetCarById($id);

            if ($car) { // nếu tìm thấy xe
                ?>
                <div class="car-detail">
                    <div class="car-image">
                        <img src="/BtlOpenSr/img/<?= htmlspecialchars($car['img']) ?>" alt="<?= htmlspecialchars($car['name']) ?>">
                    </div>

                    <div class="car-info">
                        <form method="POST" action="">
                            <div>
                                <label for="name">Tên xe</label>
                                <input type="text" id="name" name="name" value="<?= htmlspecialchars($car['name']) ?>">
                            </div>

                            <div>
                                <label for="brand">Hãng xe</label>
                                <input type="text" id="name" name="brand" value="<?= htmlspecialchars($car['brand']) ?>" readonly>

                            </div>

                            <div>
                                <label for="price">Giá (VNĐ)</label>
                                <input type="text" id="price" name="price" value="<?= number_format($car['price']) ?>">
                            </div>

                            <div>
                                <label for="gear">Hộp số</label>
                                <input type="text" id="gear" name="transmission" value="<?= htmlspecialchars($car['Transmission']) ?>">
                            </div>

                            <div>
                                <label for="color">Màu sắc</label>
                                <input type="text" id="color" name="color" value="<?= htmlspecialchars($car['color']) ?>">
                            </div>
                            <div>
                                <label for="engine">Động cơ</label>
                                <input type="text" id="engine" name="engine" value="<?= htmlspecialchars($car['Engine']) ?>">
                            </div>

                            <div>
                                <label for="desc">Mô tả</label>
                                <textarea id="desc" name="description"><?= htmlspecialchars($car['description']) ?></textarea>
                            </div>

                            <div class="actions">
                                <button type="submit" class="btn save">
                                    <i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>
</div>
</body>
</html>
