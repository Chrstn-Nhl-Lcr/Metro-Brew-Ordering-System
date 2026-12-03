<?php
session_start();
include "config.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];

        $_SESSION['login_success'] = true;

        header("Location: index2.0.php");
        exit();
    } else {
        header("Location: login.html?error=wrong_password");
        exit();
    }
} else {
    header("Location: login.html?error=user_not_found");
    exit();
}
