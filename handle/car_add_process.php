<?php
require_once __DIR__ . '/admin_process.php'; // Gọi các hàm xử lý sẵn có

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $year = intval($_POST['year']);
    $price = floatval($_POST['price']);
    $color = trim($_POST['color']);
    $status = 'available';
    $description = trim($_POST['description']);
    $engine = trim($_POST['engine']);
    $transmission = trim($_POST['transmission']);

    // Xử lý upload ảnh
    $targetDir = __DIR__ . "/../img/";
    $imgName = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $imgName;

    // Kiểm tra file
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check === false) {
        echo "<script>alert('File tải lên không phải ảnh!'); window.history.back();</script>";
        exit;
    }

    // Nếu trùng tên ảnh
    if (file_exists($targetFile)) {
        $imgName = time() . "_" . $imgName;
        $targetFile = $targetDir . $imgName;
    }

    // Giới hạn dung lượng ảnh
    if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
        echo "<script>alert('Ảnh quá lớn (tối đa 5MB)!'); window.history.back();</script>";
        exit;
    }

    // Định dạng cho phép
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Chỉ chấp nhận JPG, PNG, WEBP!'); window.history.back();</script>";
        exit;
    }

    // Upload file
    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        echo "<script>alert('Không thể tải ảnh lên máy chủ!'); window.history.back();</script>";
        exit;
    }

    // Gọi hàm thêm xe (trong admin_process.php)
    $result = handleAddCar($name, $brand, $year, $price, $color, $status, $imgName, $description, $engine, $transmission);

    if ($result) {
        echo "<script>alert('✅ Thêm xe thành công!'); window.location.href='../views/admin/car_list.php';</script>";
    } else {
        echo "<script>alert('❌ Lỗi khi thêm xe!'); window.history.back();</script>";
    }
} else {
    header("Location: ../views/admin/car_list.php");
    exit;
}
