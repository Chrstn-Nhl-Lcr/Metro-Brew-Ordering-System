<?php
include "config.php";

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // get image first (optional cleanup)
    $result = $conn->query("SELECT image FROM products WHERE id=$id");
    $row = $result->fetch_assoc();

    if ($row) {
        $imagePath = "uploads/" . $row['image'];

        // delete product
        $conn->query("DELETE FROM products WHERE id=$id");

        // delete image file (optional but clean)
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
}

header("Location: admin.php?deleted=1");
exit();
?>