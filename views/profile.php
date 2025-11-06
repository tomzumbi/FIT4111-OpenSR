<?php
session_start();
require __DIR__ . '/header.php';
require_once __DIR__ . '/../handle/user_process.php';

// Nếu người dùng chưa đăng nhập
if (!isset($_SESSION['username'])) {
    die("Bạn cần đăng nhập để xem trang này.");
}

$username = $_SESSION['username'];
$user = handleGetUser($username);
$message = "";

// Khi người dùng ấn nút cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phonenumber = $_POST['phonenumber'] ?? '';
    $address = $_POST['address'] ?? '';
    $gender = $_POST['gender'] ?? 'other';

    if (handleUpdateUser($username, $full_name, $email, $phonenumber, $address, $gender)) {
        $message = "Cập nhật thông tin thành công!";
        $user = handleGetUser($username); // load lại thông tin mới
        $_SESSION['user_info'] = handleGetUser($username);
    } else {
        $message = "Cập nhật thất bại. Vui lòng thử lại.";
    }
}
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân - Siêu Lướt Ô Tô</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        main {
            padding: 60px 0;
            font-family: 'Poppins', sans-serif;
            background: #f5f6f8;
        }

        .profile-container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            padding: 40px 50px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 24px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 32px;
        }

        .profile-header h2 {
            margin: 0;
            font-size: 1.6rem;
        }

        .profile-header p {
            color: #666;
            margin-top: 4px;
        }

        .profile-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 40px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-item label {
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
        }

        .info-item input, .info-item select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 15px;
            transition: border 0.2s;
        }

        .info-item input:focus, .info-item select:focus {
            border-color: #e10600;
            outline: none;
        }

        .btn-update {
            display: inline-block;
            margin-top: 32px;
            background: #e10600;
            color: #fff;
            font-weight: 600;
            border: none;
            padding: 10px 28px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-update:hover {
            background: #c50500;
            transform: translateY(-1px);
        }

        .message {
            margin-top: 20px;
            color: green;
            font-weight: 600;
        }

        @media (max-width: 700px) {
            .profile-info {
                grid-template-columns: 1fr;
            }
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>
<main>
    <div class="profile-container">
        <div class="profile-header">
            <div>
                <h2><?= htmlspecialchars($username) ?></h2>
                <p>Tài khoản cá nhân</p>
            </div>
        </div>

        <form method="post" action="">
            <div class="profile-info">
                <div class="info-item">
                    <label>Họ và tên</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>">
                </div>

                <div class="info-item">
                    <label>Số điện thoại</label>
                    <input type="text" name="phonenumber" value="<?= htmlspecialchars($user['phonenumber']) ?>">
                </div>

                <div class="info-item">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">
                </div>

                <div class="info-item">
                    <label>Địa chỉ</label>
                    <input type="text" name="address" value="<?= htmlspecialchars($user['address']) ?>">
                </div>

                <div class="info-item">
                    <label>Giới tính</label>
                    <select name="gender">
                        <option value="male" <?= $user['gender'] === 'male' ? 'selected' : '' ?>>Nam</option>
                        <option value="female" <?= $user['gender'] === 'female' ? 'selected' : '' ?>>Nữ</option>
                        <option value="other" <?= $user['gender'] === 'other' ? 'selected' : '' ?>>Khác</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn-update">Cập nhật thông tin</button>

            <?php if ($message): ?>
                <div class="message"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
        </form>
    </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
