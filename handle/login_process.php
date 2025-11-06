<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../functions/db_connection.php';
require_once __DIR__ . '/../functions/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    handleLogin();
}

function handleLogin() {
    $conn = getDbConnection();

    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';


    $user = authenticateUser($conn, $username, $password);

    if ($user) {
        // ✅ Lưu session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        require_once __DIR__ . '/../handle/user_process.php';
        $_SESSION['user_info'] = handleGetUser($user['username']);
        mysqli_close($conn);
        if ($_SESSION['role'] === 'admin') {
            header("Location: /BtlOpenSr/views/admin/admin.php");
        }
        if ($_SESSION['role'] === 'customer') {
            header('Location: ../index.php');
        }
        exit();
    } else {
        $_SESSION['error'] = 'Tên đăng nhập hoặc mật khẩu không đúng!';
        mysqli_close($conn);

        header('Location: ../views/login.php');

        exit();
    }
}
