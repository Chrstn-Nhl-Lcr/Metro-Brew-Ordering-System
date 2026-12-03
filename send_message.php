<?php
include "config.php";

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

if ($name === "" || $email === "" || $message === "") {
    die("❌ Please fill all required fields.");
}

$stmt = $conn->prepare("
    INSERT INTO messages (name, email, subject, message)
    VALUES (?, ?, ?, ?)
");

if (!$stmt) {
    die("❌ Prepare failed: " . $conn->error);
}

$stmt->bind_param("ssss", $name, $email, $subject, $message);

if ($stmt->execute()) {
    header("Location: contact.html?success=1");
    exit();
} else {
    die("❌ Database error: " . $stmt->error);
}
?>