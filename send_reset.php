<?php
include "config.php";

$email = trim($_POST['email']);

$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");

if (!$stmt) {
    die("❌ Prepare failed (SELECT): " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: forgot.php?msg=not_found");
    exit();
}

$token = bin2hex(random_bytes(32));
$expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

$stmt = $conn->prepare("
    UPDATE users 
    SET reset_token=?, reset_expiry=? 
    WHERE email=?
");

if (!$stmt) {
    die("❌ Prepare failed (UPDATE): " . $conn->error);
}

$stmt->bind_param("sss", $token, $expiry, $email);

if (!$stmt->execute()) {
    die("❌ Execute failed: " . $stmt->error);
}

$resetLink = "http://localhost/metrobrew/reset_password.php?token=$token";

echo "
<h3>Reset Link Generated</h3>
<a href='$resetLink'>$resetLink</a>
";
?>