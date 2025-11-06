<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm xe mới - Siêu Lướt Ô Tô</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f5f7;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .main { padding: 40px 20px; max-width: 900px; margin: 0 auto; }
        h1 { color: #e10600; font-size: 26px; font-weight: 700; margin-bottom: 24px; text-align: center; }
        .add-car-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            padding: 30px; transition: all 0.3s ease;
        }
        .add-car-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        form { display: flex; flex-direction: column; gap: 18px; }
        label { font-weight: 600; margin-bottom: 4px; display: block; color: #444; }
        input, select, textarea {
            padding: 12px 14px; border: 1px solid #ddd; border-radius: 10px;
            font-size: 15px; transition: border-color 0.25s, box-shadow 0.25s; width: 100%;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #e10600; outline: none; box-shadow: 0 0 0 3px rgba(225,6,0,0.15);
        }
        textarea { height: 100px; resize: none; }
        .upload {
            display: flex; flex-direction: column; align-items: center; gap: 10px;
            border: 2px dashed #bbb; padding: 30px; border-radius: 12px;
            cursor: pointer; background: #fafafa;
        }
        .upload i { font-size: 40px; color: #999; }
        .upload span { color: #666; font-weight: 500; }
        .actions { display: flex; justify-content: space-between; margin-top: 20px; gap: 12px; }
        .btn {
            padding: 12px 18px; border-radius: 10px; border: none;
            cursor: pointer; font-weight: 600; transition: 0.25s; font-size: 15px;
        }
        .btn.save { background-color: #e10600; color: #fff; }
        .btn.save:hover { background-color: #c80500; }
        .btn.back { background-color: #eee; color: #333; }
        .btn.back:hover { background-color: #ddd; }
        @media (max-width: 768px) {
            .main { padding: 20px; }
            .add-car-card { padding: 20px; }
        }
    </style>
</head>

<body>
<div class="main">
    <h1>Thêm Xe Mới</h1>
    <div class="add-car-card">
        <form action="../../../handle/car_add_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="addCar">

            <div>
                <label for="name">Tên xe</label>
                <input type="text" name="name" id="name" placeholder="VD: Toyota Camry 2.5Q 2024" required>
            </div>

            <div>
                <label for="brand">Hãng xe</label>
                <select name="brand" id="brand" required>
                    <option value="">-- Chọn hãng --</option>
                    <option value="Toyota">Toyota</option>
                    <option value="Mercedes-Benz">Mercedes-Benz</option>
                    <option value="BMW">BMW</option>
                    <option value="Kia">Kia</option>
                    <option value="VinFast">VinFast</option>
                    <option value="Honda">Honda</option>
                    <option value="Ford">Ford</option>
                    <option value="Hyundai">Hyundai</option>
                    <option value="Mazda">Mazda</option>
                    <option value="Audi">Audi</option>
                    <option value="Mitsubishi">Mitsubishi</option>
                </select>
            </div>

            <div>
                <label for="year">Năm sản xuất</label>
                <input type="number" name="year" id="year" placeholder="VD: 2024" required>
            </div>

            <div>
                <label for="price">Giá (VNĐ)</label>
                <input type="number" name="price" id="price" placeholder="VD: 1200000000" required>
            </div>

            <div>
                <label for="color">Màu xe</label>
                <input type="text" name="color" id="color" placeholder="VD: Đen, Trắng, Xanh..." required>
            </div>

            <div>
                <label for="engine">Động cơ</label>
                <input type="text" name="engine" id="engine" placeholder="VD: 2.0L Turbo" required>
            </div>

            <div>
                <label for="transmission">Hộp số</label>
                <input type="text" name="transmission" id="transmission" placeholder="VD: Tự động 8 cấp" required>
            </div>

            <div>
                <label for="description">Mô tả</label>
                <textarea name="description" id="description" placeholder="Nhập mô tả chi tiết về xe..." required></textarea>
            </div>

            <div class="upload">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                <span id="fileLabel">Nhấn để chọn ảnh xe</span>
                <input type="file" name="image" id="image" accept="image/*" style="display:none;" required>
            </div>


            <div class="actions">
                <button type="button" class="btn back" onclick="window.location.href='../car_list.php'">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại
                </button>
                <button type="submit" class="btn save">
                    <i class="fa-solid fa-circle-check"></i> Thêm xe
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const upload = document.querySelector('.upload');
    const fileInput = document.querySelector('#image');
    const fileLabel = document.querySelector('#fileLabel');

    upload.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', () => {
        fileLabel.textContent = fileInput.files.length > 0 ? fileInput.files[0].name : "Nhấn để chọn ảnh xe";
    });
</script>
</body>
</html>
