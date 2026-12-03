<?php
session_start();
include "config.php";

$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// check password match
if ($password !== $confirm) {
    echo "Passwords do not match!";
    exit();
}

// hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// check if email exists
$check = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($check && $check->num_rows > 0) {
    echo "Email already registered!";
    exit();
}

// insert user
$sql = "INSERT INTO users (fullname, email, password)
        VALUES ('$fullname', '$email', '$hashed_password')";

if ($conn->query($sql)) {

    /* ✅ GET NEW USER ID */
    $new_user_id = $conn->insert_id;

    /* ✅ AUTO LOGIN AFTER SIGNUP */
    $_SESSION['user_id'] = $new_user_id;
    $_SESSION['fullname'] = $fullname;

    /* ✅ TRIGGER TOAST */
    $_SESSION['login_success'] = true;

    header("Location: index.php");
    exit();

} else {
    echo "Error: " . $conn->error;
}
?>