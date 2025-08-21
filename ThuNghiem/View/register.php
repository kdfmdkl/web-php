<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom right, #2980b9, #6dd5fa);
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-box {
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        .auth-box h2 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }

        .auth-box input {
            width: 100%;
            padding: 10px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: border 0.3s;
        }

        .auth-box input:focus {
            border-color: #2980b9;
            outline: none;
        }

        .auth-box button {
            width: 100%;
            padding: 12px;
            background-color: #2980b9;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            margin-top: 10px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .auth-box button:hover {
            background-color: #1e6a98;
        }

        .auth-box .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }

        .auth-box .success {
            color: green;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="auth-box">
    <h2>Đăng ký tài khoản</h2>

    <?php
    if (!empty($_SESSION['error'])) echo "<div class='error'>" . $_SESSION['error'] . "</div>";
    if (!empty($_SESSION['success'])) echo "<div class='success'>" . $_SESSION['success'] . "</div>";
    unset($_SESSION['error'], $_SESSION['success']);
    ?>

    <form method="POST" action="../Controller/auth_controller.php">
        <input type="hidden" name="action" value="register">
        <input type="text" name="username" placeholder="Tên đăng nhập" required>
        <input type="email" name="email" placeholder="Email (tùy chọn)">
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <input type="password" name="confirm" placeholder="Nhập lại mật khẩu" required>
        <button type="submit">Đăng ký</button>
    </form>
</div>

</body>
</html>
