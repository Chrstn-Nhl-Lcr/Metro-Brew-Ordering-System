<?php
include "config.php";

/* -----------------------------
   CHECK REQUEST
------------------------------*/
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

/* -----------------------------
   GET DATA
------------------------------*/
$token = $_POST['token'] ?? '';
$new_password = $_POST['password'] ?? '';

/* -----------------------------
   VALIDATION
------------------------------*/
if (empty($token) || empty($new_password)) {
    die("❌ Invalid request");
}

if (strlen($new_password) < 6) {
    die("❌ Password must be at least 6 characters");
}

/* -----------------------------
   CHECK TOKEN + EXPIRY
------------------------------*/
$stmt = $conn->prepare("
    SELECT id 
    FROM users 
    WHERE reset_token=? AND reset_expiry > NOW()
");

if (!$stmt) {
    die("❌ Query error: " . $conn->error);
}

$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Invalid or expired token");
}

$user = $result->fetch_assoc();
$user_id = $user['id'];

/* -----------------------------
   HASH PASSWORD
------------------------------*/
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

/* -----------------------------
   UPDATE PASSWORD + CLEAR TOKEN
------------------------------*/
$stmt = $conn->prepare("
    UPDATE users 
    SET password=?, reset_token=NULL, reset_expiry=NULL 
    WHERE id=?
");

if (!$stmt) {
    die("❌ Update error: " . $conn->error);
}

$stmt->bind_param("si", $hashed_password, $user_id);

/* -----------------------------
   EXECUTE
------------------------------*/
if ($stmt->execute()) {
    header("Location: login.html?msg=reset_success");
    exit();
} else {
    die("❌ Failed to update password");
}
?>