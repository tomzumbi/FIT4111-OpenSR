<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header style="background:#fff;position:sticky;top:0;z-index:999;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .nav-container {
            max-width: 1200px;
            margin: auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'Poppins', sans-serif;
        }

        /* --- Logo --- */
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 700;
            color: #111;
            text-transform: uppercase;
        }

        .logo img {
            width: 42px;
            height: 42px;
            border-radius: 8px;
        }

        /* --- Navigation --- */
        nav ul {
            list-style: none;
            display: flex;
            gap: 28px;
            margin: 0;
            padding: 0;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.25s ease;
            font-size: 15px;
        }

        nav ul li a:hover {
            color: #e10600;
        }

        /* --- Hotline --- */
        .phone {
            font-weight: 600;
            color: #111;
            font-size: 14px;
        }

        .phone i {
            color: #e10600;
            margin-right: 6px;
        }

        /* --- Nút chính --- */
        .btn {
            background-color: #e10600;
            color: white;
            padding: 10px 18px;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn:hover {
            background-color: #c80500;
            transform: translateY(-2px);
        }

        /* --- Dropdown user --- */
        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-btn {
            background-color: #e10600;
            color: #fff;
            padding: 10px 16px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
        }

        .user-btn:hover {
            background-color: #c80500;
            transform: translateY(-1px);
        }

        .dropdown-content {
            visibility: hidden;
            opacity: 0;
            position: absolute;
            right: 0;
            background-color: #fff;
            min-width: 210px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-top: 10px;
            transition: all 0.25s ease;
            z-index: 999;
        }

        .dropdown-content a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            padding: 12px 18px;
            text-decoration: none;
            font-size: 15px;
            transition: background 0.2s, color 0.2s;
        }

        .dropdown-content a:hover {
            background-color: #f9f9f9;
            color: #e10600;
        }

        .user-menu:hover .dropdown-content {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
        }

        /* --- CTA (phần phải) --- */
        .cta {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav ul {
                display: none;
            }

            .hamburger {
                display: block;
                cursor: pointer;
                font-size: 24px;
            }
        }
    </style>

    <div class="nav-container">
        <!-- Logo -->
        <div class="logo">
            <img src="https://cdn-icons-png.flaticon.com/512/743/743131.png" alt="Logo">
            Siêu Lướt Ô Tô
        </div>

        <!-- Menu -->
        <nav>
            <ul id="menu">
                <li><a href="/BtlOpenSr/index.php?page=1">Trang chủ</a></li>
                <li><a href="#cars">Mua xe</a></li>
                <li><a href="#services">Dịch vụ</a></li>
                <li><a href="#news">Tin tức</a></li>
                <li><a href="#contact">Liên hệ</a></li>
            </ul>
        </nav>
        <?php require __DIR__ . '/../handle/user_process.php'; ?>
        <!-- CTA: Hotline + User -->
        <div class="cta">
            <div class="phone"><i class="fa-solid fa-phone"></i> 0909 123 456</div>

            <?php if (isset($_SESSION['username'])): ?>
                <div class="user-menu">
                    <div class="user-btn">
                        <i class="fa-solid fa-user-circle"></i>
                        <?php
                        $user = $_SESSION['user_info'] ?? handleGetUser($_SESSION['username']);
                        ?>
                        <?php echo htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8'); ?>
                        <i class="fa-solid fa-chevron-down" style="font-size: 13px;"></i>
                    </div>
                    <div class="dropdown-content">
                        <a href="/BtlOpenSr/views/profile.php"><i class="fa-solid fa-id-card"></i> Thông tin cá nhân</a>
                        <a href="/BtlOpenSr/views/oder.php"><i class="fa-solid fa-car"></i> Đơn hàng của tôi</a>
                        <a href="/BtlOpenSr/handle/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="/BtlOpenSr/views/login.php" class="btn"><i class="fa-solid fa-right-to-bracket"></i> Đăng nhập</a>
            <?php endif; ?>
        </div>
    </div>
</header>
