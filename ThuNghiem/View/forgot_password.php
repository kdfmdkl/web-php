<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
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

        .auth-box .links {
            text-align: center;
            margin-top: 15px;
        }

        .auth-box .links a {
            color: #2980b9;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="auth-box">
    <h2>Khôi phục mật khẩu</h2>

    <?php
    if (!empty($_SESSION['error'])) echo "<div class='error'>{$_SESSION['error']}</div>";
    if (!empty($_SESSION['success'])) echo "<div class='success'>{$_SESSION['success']}</div>";
    unset($_SESSION['error'], $_SESSION['success']);
    ?>

    <form method="POST" action="../Controller/auth_controller.php">
        <input type="hidden" name="action" value="forgot">
        <input type="email" name="email" placeholder="Email đã đăng ký" required>
        <input type="password" name="new_password" placeholder="Mật khẩu mới" required>
        <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" required>
        <button type="submit">Đổi mật khẩu</button>
    </form>

    <div class="links">
        <a href="../index.php">Quay lại đăng nhập</a>
    </div>
</div>

</body>
</html>
