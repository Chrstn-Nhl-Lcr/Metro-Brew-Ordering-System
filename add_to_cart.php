<?php
session_start();
include "config.php";

/* 🚫 BLOCK if not logged in */
if (!isset($_SESSION['user_id'])) {
    echo "LOGIN_REQUIRED";
    exit();
}

$user_id = $_SESSION['user_id'];

/* validate */
if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
    echo "INVALID";
    exit();
}

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

/* check existing */
$sql = "SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $conn->query("UPDATE cart SET quantity = quantity + $quantity WHERE user_id=$user_id AND product_id=$product_id");
} else {
    $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)");
}

echo "ADDED";