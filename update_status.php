<?php
include "config.php";

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: admin.php");
    exit();
}

$id = intval($_GET['id']);
$status = $_GET['status'];

// update order status
$stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    header("Location: admin.php?success=order_completed");
    exit();
} else {
    die("Error updating order: " . $conn->error);
}
?>