<?php
include "config.php";

/* -----------------------------
   CHECK REQUEST
------------------------------*/
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin.php");
    exit();
}

/* -----------------------------
   GET FORM DATA
------------------------------*/
$name = trim($_POST['name']);
$price = trim($_POST['price']);
$category = trim($_POST['category']); // hot / cold
$label = isset($_POST['label']) ? trim($_POST['label']) : null; // best / new / none

/* -----------------------------
   VALIDATION
------------------------------*/
if ($name === "" || $price === "" || $category === "") {
    die("❌ All fields are required!");
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
    die("❌ Image upload failed!");
}

/* -----------------------------
   IMAGE UPLOAD
------------------------------*/
$targetDir = "uploads/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$fileName = time() . "_" . basename($_FILES["image"]["name"]);
$targetFile = $targetDir . $fileName;

if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
    die("❌ Failed to upload image!");
}

/* -----------------------------
   INSERT INTO DATABASE (SAFE)
------------------------------*/
$stmt = $conn->prepare("
    INSERT INTO products (name, price, image, category, label)
    VALUES (?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("❌ Prepare failed: " . $conn->error);
}

/* FIX: label should NOT equal category */
if ($label === "" || $label === "none") {
    $label = NULL;
}

$stmt->bind_param("sssss", $name, $price, $fileName, $category, $label);

/* -----------------------------
   EXECUTE
------------------------------*/
if ($stmt->execute()) {
    header("Location: admin.php?success=product_added");
    exit();
} else {
    die("❌ Database error: " . $stmt->error);
}
?>