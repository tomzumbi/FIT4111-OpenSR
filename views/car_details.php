<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Chi tiết xe - Siêu Lướt Ô Tô</title>
    <style>
        :root {
            --red: #e10600;
            --black: #0b0b0b;
            --muted: #6b6b6b;
            --bg: #f7f7f8;
            --white: #fff;
        }

        body {
            font-family: Inter, system-ui, Arial, sans-serif;
            background: var(--bg);
            margin: 0;
            color: var(--black);
        }

        header {
            position: sticky;
            top: 0;
            background: var(--white);
            z-index: 10;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
        }

        .logo {
            font-weight: 700;
            color: var(--red);
            font-size: 22px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
        }

        nav a {
            text-decoration: none;
            color: var(--black);
            font-weight: 500;
        }

        nav a:hover {
            color: var(--red);
        }

        .btn {
            background: var(--red);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn:hover {
            background: #c70500;
        }

        /* --- MAIN DETAIL --- */
        .detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin: 40px 0;
            align-items: start;
        }

        .image-viewer {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            text-align: center;
        }

        .image-viewer img {
            width: 100%;
            height: auto;
            border-radius: 12px;
        }

        .thumbs {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            justify-content: center;
        }

        .thumbs img {
            width: 70px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: 0.2s;
        }

        .thumbs img:hover {
            border-color: var(--red);
        }

        .info {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
        }

        .info h1 {
            margin-top: 0;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .price {
            font-size: 22px;
            font-weight: 700;
            color: var(--red);
            margin-bottom: 16px;
        }

        .features {
            margin: 16px 0;
        }

        .features div {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        .actions {
            margin-top: 24px;
            display: flex;
            gap: 10px;
        }

        .desc {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 60px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
        }

        /* Footer */
        footer {
            background: #0b0b0b;
            color: #fff;
            padding: 28px 0
        }

        .footer-grid {
            display: grid;
            grid-template-columns:2fr 1fr 1fr;
            gap: 18px
        }

        .social a {
            margin-right: 10px;
            color: #fff
        }

        @media (max-width: 900px) {
            .detail {
                grid-template-columns: 1fr;
            }
        }

        /* --- MODAL --- */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #fff;
            padding: 24px 32px;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            text-align: left;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .modal-content h2 {
            margin-top: 0;
            color: var(--red);
        }

        .modal-content ul {
            list-style: none;
            padding: 0;
            margin: 16px 0;
        }

        .modal-content li {
            margin: 6px 0;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 20px;
        }

    </style>
</head>


<body>
<?php
require __DIR__ . '/header.php';
require __DIR__ . '/../handle/car_process.php';
?>

<main class="container">
    <?php
    // Kiểm tra nếu có tham số id trong URL
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $car = handleGetCarById($id);

        if ($car) { // nếu tìm thấy xe
            ?>
            <div class="detail">
                <!-- Hình ảnh xe -->
                <div class="image-viewer">
                    <img id="main-img"
                         src="/BtlOpenSr/images/<?= htmlspecialchars($car['img']) ?>"
                         alt="<?= htmlspecialchars($car['name']) ?>">
                </div>

                <!-- Thông tin xe -->
                <div class="info">
                    <h1><?= htmlspecialchars($car['name']) ?></h1>
                    <div class="price"><?= number_format($car['price'], 0, ',', '.') ?>₫</div>
                    <div class="features">
                        <div><span>Năm sản xuất</span><span><?= htmlspecialchars($car['year']) ?></span></div>
                        <div><span>Hãng</span><span><?= htmlspecialchars($car['brand']) ?></span></div>
                        <div><span>Động cơ</span><span><?= htmlspecialchars($car['Engine']) ?></span></div>
                        <div><span>Hộp số</span><span><?= htmlspecialchars($car['Transmission']) ?></span></div>
                        <div><span>Màu xe</span><span><?= htmlspecialchars($car['color']) ?></span></div>
                        <div><span>Tình trạng</span><span><?= htmlspecialchars($car['status']) ?></span></div>
                    </div>
                    <div class="actions">
                        <form method="POST" id="orderForm">
                            <input type="hidden" name="car_id" value="<?= htmlspecialchars($car['id']) ?>">
                            <input type="hidden" name="price" value="<?= htmlspecialchars($car['price']) ?>">
                            <button type="button" class="btn" onclick="openModalBtn()">Đặt hàng ngay</button>
                            <button class="btn" style="background:#0b0b0b" type="button" onclick="addFavorite()">Liên hệ
                                với chúng tôi
                            </button>
                        </form>


                    </div>
                </div>
            </div>

            <!-- Mô tả -->
            <div class="desc">
                <h2>Mô tả chi tiết</h2>
                <p><?= nl2br(htmlspecialchars($car['description'])) ?></p>
            </div>

            <?php
        } else {
            echo "<p>Không tìm thấy xe có ID = {$id}.</p>";
        }
    } else {
        echo "<p>Thiếu tham số ID trong URL.</p>";
    }


    ?>
</main>


<div id="orderModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:12px; padding:24px; width:400px; position:relative;">
        <span id="closeModalBtn"
              style="position:absolute; right:12px; top:8px; cursor:pointer; font-weight:bold;">✖</span>
        <h2>Xác nhận đặt xe</h2>
        <form method="POST">
            <input type="hidden" name="car_id" value="<?= htmlspecialchars($car['id']) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($car['price']) ?>">
            <p><strong>Tên xe:</strong> <?= htmlspecialchars($car['name']) ?></p>
            <p><strong>Giá:</strong> <?= number_format($car['price'], 0, ',', '.') ?>₫</p>
            <p><strong>Hãng:</strong> <?= htmlspecialchars($car['brand']) ?></p>
            <p><strong>Màu:</strong> <?= htmlspecialchars($car['color']) ?></p>
            <div style="margin-top:20px; text-align:right;">
                <button name="order_now" class="btn" type="submit" data-bs-toggle="modal" data-bs-target="#myModal">Xác nhận</button>
            </div>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_now'])) {
            $user_id = $_SESSION['user_id'];
            $car_id = $_POST['car_id'];
            $total_price = $_POST['price'];
            $status = 'pending';

            if (orderCar($user_id, $car_id, $total_price, $status)) {
                echo "
<script>
alert('✅ Đặt hàng thành công!');
window.location = './oder.php';
</script>";
            } else {
                echo "<script>alert('Đăng nhập trước khi đặt!');
window.location = '../index.php';
</script>";
            }
        }

        ?>

    </div>
</div>
<div id="alertContainer" class="position-fixed top-0 start-50 translate-middle-x mt-3" style="z-index:9999;"></div>


<?php
require __DIR__ . '/footer.php';

?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>

    const orderModal = document.getElementById('orderModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const confirmOrderBtn = document.getElementById('confirmOrderBtn');
    const orderForm = document.getElementById('orderForm');

    // ✅ Hàm mở modal (được gọi bằng onclick)
    function openModalBtn() {
        orderModal.style.display = 'flex';
    }

    closeModalBtn.addEventListener('click', () => {
        orderModal.style.display = 'none';
    });


    window.addEventListener('click', (e) => {
        if (e.target === orderModal) orderModal.style.display = 'none';
    });

</script>


</body>
</html>

