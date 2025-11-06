<div class="sidebar">
    <div>
        <div class="logo"><i class="fa-solid fa-gear"></i> Admin Panel</div>
        <ul>
            <li><a href="/BtlOpenSr/views/admin/admin.php"><i class="fa-solid fa-chart-line"></i> Tổng quan</a></li>
            <li><a href="/BtlOpenSr/views/admin/car_list.php"><i class="fa-solid fa-car"></i> Quản lý xe</a></li>
            <li><a href="/BtlOpenSr/views/admin/order_list.php"><i class="fa-solid fa-file-invoice"></i> Đơn hàng</a></li>
            <li><a href="/BtlOpenSr/views/admin/user_list.php"><i class="fa-solid fa-users"></i> Người dùng</a></li>
        </ul>
    </div>
    <div style="padding:16px 24px;border-top:1px solid #eee;">
        <a href="/BtlOpenSr/handle/logout.php" style="color:#e10600;font-weight:600;text-decoration:none;">
            <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
        </a>
    </div>
</div>

<script>
    // Chọn tất cả các liên kết trong sidebar
    const links = document.querySelectorAll('.sidebar ul li a');
    const currentPath = window.location.pathname;

    links.forEach(link => {
        if (link.href.includes(currentPath)) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
</script>
