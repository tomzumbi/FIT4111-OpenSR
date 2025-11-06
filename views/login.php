<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Đăng nhập - Siêu Lướt Ô Tô</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: var(--white);
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        .logo {
            font-weight: 700;
            color: var(--red);
            font-size: 26px;
            margin-bottom: 24px;
        }
        h2 {
            margin: 0 0 10px;
            font-size: 22px;
        }
        p {
            color: var(--muted);
            margin-bottom: 24px;
            font-size: 14px;
        }
        form {
            text-align: left;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: var(--black);
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }
        input:focus {
            border-color: var(--red);
            outline: none;
            box-shadow: 0 0 0 3px rgba(225, 6, 0, 0.1);
        }
        .btn {
            width: 100%;
            background: var(--red);
            color: var(--white);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn:hover {
            background: #c70500;
        }
        .extra {
            margin-top: 16px;
            font-size: 14px;
            color: var(--muted);
        }
        .extra a {
            color: var(--red);
            text-decoration: none;
            font-weight: 500;
        }
        .extra a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo">SIÊU LƯỚT Ô TÔ</div>
    <h2>Đăng nhập tài khoản</h2>
    <p>Vui lòng nhập thông tin của bạn để tiếp tục</p>
    <form action="/BtlOpenSr/handle/login_process.php" method="POST">
        <div class="form-group">
            <label>Tài khoản</label>
            <input type="text" id="username" name="username" placeholder="Nhập tài khoản..." required>
        </div>
        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" id="password" name="password" placeholder="Nhập mật khẩu..." required>
        </div>
        <button class="btn" type="submit" name="login">Đăng nhập</button>
    </form>
    <div class="extra">
        Chưa có tài khoản? <a href="register.html">Đăng ký ngay</a>
    </div>
</div>

</body>
</html>
