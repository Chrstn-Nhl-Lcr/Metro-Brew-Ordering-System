<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Forgot Password</h2>

    <form action="send_reset.php" method="POST" class="p-4 bg-secondary rounded">

        <label>Email Address</label>
        <input type="email" name="email" class="form-control mb-3" required>

        <button class="btn btn-warning w-100">Send Reset Link</button>

    </form>
</div>

</body>
</html>