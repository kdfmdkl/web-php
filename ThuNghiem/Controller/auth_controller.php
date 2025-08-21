<?php
session_start();
include_once(__DIR__ . '/../Model/auth_model.php');
$model = new AuthModel();

// Đăng nhập
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $result = $model->getUserByUsername($username);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: ../menu.php");
        exit();
    } else {
        $_SESSION['error'] = "Sai tài khoản hoặc mật khẩu.";
        header("Location: ../index.php");
        exit();
    }
}

// Đăng ký
if (isset($_POST['action']) && $_POST['action'] === 'register') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        $_SESSION['error'] = "Mật khẩu không khớp.";
    } else {
        $check_username = $model->getUserByUsername($username);
        $check_email = $model->getUserByEmail($email);
        if (mysqli_num_rows($check_username) > 0) {
                $_SESSION['error'] = "Tên tài khoản đã tồn tại.";
            } elseif (mysqli_num_rows($check_email) > 0) {
                $_SESSION['error'] = "Email đã được sử dụng.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $model->createUser($username, $email, $hashed);

                $_SESSION['success'] = "Đăng ký thành công. Hãy đăng nhập.";
                header("Location: ../index.php");
                exit();
            }
    }
    header("Location: ../View/register.php");
    exit();
}

// Khôi phục mật khẩu
if (isset($_POST['action']) && $_POST['action'] === 'forgot') {
    $email = trim($_POST['email']);
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $_SESSION['error'] = "Mật khẩu không trùng khớp.";
        header("Location: ../View/forgot_password.php");
        exit();
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $result = $model->updatePasswordByEmail($email, $hash);

        if (mysqli_affected_rows($GLOBALS['conn']) > 0) {
            $_SESSION['success'] = "Mật khẩu đã được cập nhật. Bạn có thể đăng nhập.";
            header("Location: ../index.php"); 
            exit();
        } else {
            $_SESSION['error'] = "Email không tồn tại.";
            header("Location: ../View/forgot_password.php");
            exit();
        }
    }
}
