<?php
include "config.php";

/* -----------------------------
   CHECK TOKEN
------------------------------*/
if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("Invalid request.");
}

$token = $_GET['token'];

/* -----------------------------
   SECURE + EXPIRY CHECK
------------------------------*/
$stmt = $conn->prepare("
    SELECT * FROM users 
    WHERE reset_token=? AND reset_expiry > NOW()
");

if (!$stmt) {
    die("Query error: " . $conn->error);
}

$stmt->bind_param("s", $token);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Invalid or expired token");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

<div class="container mt-5">

    <h2 class="text-center">Reset Password</h2>

    <form action="update_password.php" method="POST" class="p-4 bg-secondary rounded">

        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

        <label>New Password</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <button class="btn btn-success w-100">Update Password</button>

    </form>

</div>

</body>
</html>