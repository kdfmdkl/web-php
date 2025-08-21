<?php
include_once('connect.php');

class AuthModel {
    public function getUserByUsername($username) {
        global $conn;
        return mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");
    }

    public function getUserByEmail($email) {
        global $conn;
        return mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");
    }

    public function createUser($username, $email, $hashed_password) {
        global $conn;
        return mysqli_query($conn, "INSERT INTO admin (username, email, password) VALUES ('$username', '$email', '$hashed_password')");
    }

    public function updatePasswordByEmail($email, $new_hashed_password) {
        global $conn;
        return mysqli_query($conn, "UPDATE admin SET password = '$new_hashed_password' WHERE email = '$email'");
    }
}

