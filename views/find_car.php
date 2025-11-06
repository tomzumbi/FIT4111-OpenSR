<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kết quả tìm kiếm | Siêu Lướt Ô Tô</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --red: #e10600;
            --black: #0b0b0b;
            --muted: #6b6b6b;
        }
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f7f7f7;
            color: var(--black);
        }
        header {
            background: var(--black);
            color: white;
            padding: 16px 0;
        }
        header h1 {
            font-size: 1.6rem;
            margin: 0;
        }
        .car-card {
            transition: all 0.3s ease;
        }
        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }
        .price {
            color: var(--red);
            font-weight: 600;
            font-size: 1.1rem;
        }
        .search-summary {
            background: white;
            padding: 16px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .btn-back {
            color: var(--red);
            text-decoration: none;
            font-weight: 500;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<header class="text-center">
    <h1>🔎 Kết quả tìm kiếm</h1>
</header>

<main class="container py-4">
    <div class="search-summary mb-4">
        <p>Kết quả hiển thị cho:
            <strong>Hãng:</strong> Audi &nbsp;|&nbsp;
            <strong>Giá:</strong> Dưới 500 triệu &nbsp;|&nbsp;
            <strong>Năm:</strong> 2020
        </p>
        <a href="index.html" class="btn-back">← Quay lại trang chủ</a>
    </div>

    <div class="row g-4">
        <!-- Mẫu xe 1 -->
        <div class="col-md-4">
            <div class="card car-card">
                <img src="https://cdn.oto360.net/upload/2023/10/audi-a4-2020.jpg" class="card-img-top" alt="Audi A4">
                <div class="card-body">
                    <h5 class="card-title">Audi A4 2020</h5>
                    <p class="card-text price">Giá: 480.000.000 VNĐ</p>
                    <p class="card-text text-muted">Số km: 25.000 | Hộp số: Tự động | Xăng</p>
                    <a href="#" class="btn btn-danger w-100">Xem chi tiết</a>
                </div>
            </div>
        </div>

        <!-- Mẫu xe 2 -->
        <div class="col-md-4">
            <div class="card car-card">
                <img src="https://cdn.oto360.net/upload/2023/08/audi-q3-2020.jpg" class="card-img-top" alt="Audi Q3">
                <div class="card-body">
                    <h5 class="card-title">Audi Q3 2020</h5>
                    <p class="card-text price">Giá: 450.000.000 VNĐ</p>
                    <p class="card-text text-muted">Số km: 30.000 | Hộp số: Tự động | Xăng</p>
                    <a href="#" class="btn btn-danger w-100">Xem chi tiết</a>
                </div>
            </div>
        </div>

        <!-- Mẫu xe 3 -->
        <div class="col-md-4">
            <div class="card car-card">
                <img src="https://cdn.oto360.net/upload/2024/02/audi-a6-2020.jpg" class="card-img-top" alt="Audi A6">
                <div class="card-body">
                    <h5 class="card-title">Audi A6 2020</h5>
                    <p class="card-text price">Giá: 495.000.000 VNĐ</p>
                    <p class="card-text text-muted">Số km: 28.000 | Hộp số: Tự động | Xăng</p>
                    <a href="#" class="btn btn-danger w-100">Xem chi tiết</a>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="text-center py-4 text-muted">
    © 2025 Siêu Lướt Ô Tô - Uy tín, chất lượng, giá tốt nhất
</footer>

</body>
</html>
