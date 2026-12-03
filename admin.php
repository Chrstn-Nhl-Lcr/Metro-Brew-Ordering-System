<?php
include "config.php";

/* -----------------------------
   DASHBOARD STATS
------------------------------*/
$total_orders_result = $conn->query("SELECT COUNT(*) as total FROM orders");
$total_orders = $total_orders_result ? $total_orders_result->fetch_assoc()['total'] : 0;

$total_sales_result = $conn->query("SELECT SUM(total_price) as total FROM orders");
$total_sales = $total_sales_result ? $total_sales_result->fetch_assoc()['total'] : 0;

$total_products_result = $conn->query("SELECT COUNT(*) as total FROM products");
$total_products = $total_products_result ? $total_products_result->fetch_assoc()['total'] : 0;

/* -----------------------------
   GET ORDERS (FIXED)
------------------------------*/
$orders = $conn->query("
    SELECT * FROM orders 
    WHERE status != 'Completed'
    ORDER BY created_at DESC
");

/* -----------------------------
   GET PRODUCTS
------------------------------*/
$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Metro Brew</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="admin.css" rel="stylesheet">
</head>

<body class="text-light">

<div class="container py-4">

    <!-- HEADER -->
    <div class="dashboard-header text-center mb-4">
        <div class="text-center mb-3">
            <a href="index.php">
                <img src="dc.webp" class="logo-login" height="80px" width="80px">
            </a>
            <h2>Metro Brew Admin Dashboard</h2>
        </div>
    </div>

    <!-- STATS -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <h5>Total Orders</h5>
                <h2><?php echo $total_orders; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h5>Total Sales</h5>
                <h2>₱<?php echo number_format($total_sales, 2); ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <h5>Products</h5>
                <h2><?php echo $total_products; ?></h2>
            </div>
        </div>

    </div>

    <!-- ADD PRODUCT -->
    <div id="products" class="glass-card mb-4">
        <h4>Add Product</h4>

        <form action="add_product.php" method="POST" enctype="multipart/form-data">

            <input type="text" name="name" placeholder="Product Name" class="form-control mb-2" required>

            <input type="number" name="price" placeholder="Price" class="form-control mb-2" required>

            <input type="file" name="image" class="form-control mb-2" required>

            <!-- FIXED CATEGORY -->
            <select name="category" class="form-control mb-2" required>
                <option value="">Select Category</option>
                <option value="hot">Hot Drinks</option>
                <option value="cold">Cold Drinks</option>
            </select>

            <!-- LABEL -->
            <select name="label" class="form-control mb-2">
                <option value="">No Label</option>
                <option value="best">Best Seller</option>
                <option value="new">New</option>
            </select>

            <button class="btn btn-gold w-100">Add Product</button>

        </form>
    </div>

    <!-- PRODUCT LIST -->
    <div class="glass-card mb-4">
        <h3 class="text-center">Product List</h3>

        <table class="table table-dark table-bordered text-center">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($p = $products->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <img src="uploads/<?php echo $p['image']; ?>" width="60">
                        </td>
                        <td><?php echo $p['name']; ?></td>
                        <td>₱<?php echo $p['price']; ?></td>

                        <td>
                            <a href="delete_product.php?id=<?php echo $p['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this product?');">
                                Remove
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- ORDERS -->
    <div id="orders" class="glass-card mb-4">
        <h3 class="text-center">Orders</h3>

        <table class="table table-dark table-bordered text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Delivery</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($o = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $o['id']; ?></td>
                        <td><?php echo $o['user_id']; ?></td>
                        <td>₱<?php echo $o['total_price']; ?></td>
                        <td><?php echo $o['payment_method']; ?></td>
                        <td><?php echo $o['delivery_type']; ?></td>
                        <td><?php echo $o['status']; ?></td>

                        <td>
                            <a href="update_status.php?id=<?php echo $o['id']; ?>&status=Completed"
                               class="btn btn-success btn-sm"
                               onclick="return confirm('Mark this order as completed?');">
                                Complete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- MESSAGES -->
        <?php
        $msgs = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
        ?>

        <h3 class="text-center mt-4">💬 Customer Messages</h3>

        <table class="table table-dark table-bordered text-center mt-3">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
            </tr>

            <?php while ($m = $msgs->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $m['name']; ?></td>
                    <td><?php echo $m['email']; ?></td>
                    <td><?php echo $m['message']; ?></td>
                    <td><?php echo $m['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

    </div>

</div>

<!-- TOAST -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div id="orderToast" class="toast align-items-center text-bg-success border-0">
        <div class="d-flex">
            <div class="toast-body">
                ✅ Order marked as completed!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const urlParams = new URLSearchParams(window.location.search);

if (urlParams.get("success") === "order_completed") {
    let toast = new bootstrap.Toast(document.getElementById("orderToast"));
    toast.show();

    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

</body>
</html>