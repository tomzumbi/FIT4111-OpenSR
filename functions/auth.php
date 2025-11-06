<?php
function authenticateUser($conn, $username, $password) {
    $sql = "SELECT * FROM users WHERE username = ? LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        die("❌ Lỗi prepare SQL: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        die("❌ Lỗi khi lấy kết quả: " . mysqli_error($conn));
    }

    if ($user = mysqli_fetch_assoc($result)) {
        // Nếu bạn chưa mã hoá mật khẩu
        if ($password === $user['password']) {
            return $user;
        }

        // Nếu dùng password_hash
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }

    return false;
}

