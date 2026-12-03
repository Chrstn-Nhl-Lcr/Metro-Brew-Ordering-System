<?php
include "config.php";

$id = $_POST['id'];
$price = $_POST['price'];

$conn->query("UPDATE products SET price='$price' WHERE id=$id");

header("Location: admin.php");
exit();
?>