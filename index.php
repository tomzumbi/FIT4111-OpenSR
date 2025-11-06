<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/style.css">
    <title>Siêu Lướt Ô Tô</title>
    <style>
        /* 👇 CSS nhỏ cho phần phân trang */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 8px;
        }

        .pagination a {
            padding: 8px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
            transition: all 0.2s;
        }

        .pagination a:hover {
            background: #e10600;
            color: #fff;
        }

        .pagination a.active {
            background: #e10600;
            color: #fff;
            border-color: #e10600;
            pointer-events: none;
        }
    </style>
</head>

<body>
<?php require __DIR__ . '/views/header.php'; ?>

<main>
    <section class="hero">
        <div class="container inner">
            <div style="flex:1;max-width:720px">
                <h1>SIÊU LƯỚT Ô TÔ – UY TÍN, CHẤT LƯỢNG, GIÁ TỐT NHẤT</h1>
                <p class="lead">Hàng nghìn xe đã qua sử dụng, được kiểm định chất lượng 100% và hỗ trợ trả góp.</p>
                <div class="search-card" role="search">
                    <select id="brand">
                        <option value="">Tất cả hãng</option>
                        <?php
                        require __DIR__ . '/handle/car_process.php';
                        $brands = getAllBrand();
                        if (!empty($brands)) {
                            for ($i = 0; $i < count($brands); $i++) {
                                ?>
                                <option value="<?= htmlspecialchars($brands[$i]['brand']) ?>">
                                    <?= htmlspecialchars($brands[$i]['brand']) ?>
                                </option>
                                <?php
                            }
                        }
                        ?>
                    </select>
                    <select id="price">
                        <option value="">Khoảng giá</option>
                        <option value="0-200">Dưới 200 triệu</option>
                        <option value="200-500">200–500 triệu</option>
                        <option value="500+">Trên 500 triệu</option>
                    </select>
                    <select id="year">
                        <option value="">Năm</option>
                        <?php
                        for ($j = 2000;
                             $j < 2026;
                             $j++) {
                            ?>
                            <option value="<?= $j ?>" ><?= $j ?></option>
                            <?php
                        }
                        ?>
                    </select>
                    <button type="button" class="search-btn" onclick="findCar()" >Tìm xe ngay</button>

                </div>
            </div>

            <div style="width:360px">
                <div style="background:rgba(255,255,255,0.06);padding:16px;border-radius:12px;color:#fff">
                    <strong>Ưu đãi tháng này</strong>
                    <p style="margin:8px 0 0">Giảm tới 5% cho khách hàng thanh toán ngay.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="cars" class="container">
        <h2>Xe nổi bật</h2>
        <p class="lead">Khám phá những mẫu xe tốt nhất được chọn lọc bởi Siêu Lướt Ô Tô.</p>

        <div class="grid" id="carGrid">
            <?php
            require_once __DIR__ . '/handle/car_process.php';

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
                    <article class="card">
                        <img src="/BtlOpenSr/images/<?= htmlspecialchars($car['img']) ?>" alt="<?= htmlspecialchars($car['brand']) ?>"/>
                        <div class="card-body">
                            <div style="display:flex;justify-content:space-between;align-items:center">
                                <div>
                                    <strong><?= htmlspecialchars($car['name']) ?></strong>
                                    <div class="meta"><?= htmlspecialchars($car['year']) ?></div>
                                </div>
                                <div class="price"><?= number_format($car['price']) ?>đ</div>
                            </div>
                            <div style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end">
                                <a href="./views/car_details.php?id=<?= $car['id'] ?>" class="btn-sm">Xem chi tiết</a>
                            </div>
                        </div>
                    </article>
                <?php }
            } ?>
        </div>

        <!-- 👇 PHÂN TRANG -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>">« Trước</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>">Sau »</a>
            <?php endif; ?>
        </div>
    </section>

    <section id="services" class="container">
        <h2>Vì sao chọn Siêu Lướt Ô Tô?</h2>
        <p class="lead">Cam kết dịch vụ chuyên nghiệp và an tâm cho khách hàng.</p>
        <div class="icons">
            <div class="icon-card">🔧<h4>Bảo hành</h4>
                <p class="meta">Bảo hành toàn diện</p></div>
            <div class="icon-card">✅<h4>Kiểm định</h4>
                <p class="meta">Xe đã qua kiểm tra kỹ lưỡng</p></div>
            <div class="icon-card">💰<h4>Trả góp</h4>
                <p class="meta">Hỗ trợ vay lãi suất thấp</p></div>
            <div class="icon-card">🚗<h4>Giao xe</h4>
                <p class="meta">Giao xe toàn quốc</p></div>
        </div>
    </section>

    <section id="contact" class="container">
        <h2>Liên hệ</h2>
        <div class="cols">
            <form onsubmit="event.preventDefault();alert('Đã gửi!');">
                <input placeholder="Họ tên" required/>
                <input placeholder="Số điện thoại" required/>
                <textarea rows="4" placeholder="Nội dung"></textarea>
                <button class="btn" type="submit">Gửi ngay</button>
            </form>
            <div style="background:#fff;padding:12px;border-radius:10px">
                <div style="height:220px;background:#e6e6e6;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#666">
                    <iframe style="height:220px;background:#e6e6e6;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#666"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.833727512605!2d105.7388723!3d20.999301199999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3134538681c65eb9%3A0x64fd2e737aa9ba64!2sImperia%20Smart%20City%20-%20S%E1%BA%A3nh%20I4!5e0!3m2!1svi!2s!4v1761746346261!5m2!1svi!2s"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div style="margin-top:12px">
                    <strong>Địa chỉ:</strong> 123 Đường Demo, Quận X, TP. HCM<br>
                    <strong>Hotline:</strong> 0909 123 456
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/views/footer.php'; ?>

<script src="js/app.js"></script>
</body>
</html>
