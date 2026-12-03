<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html?msg=login_required");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "
SELECT cart.id AS cart_id, products.name, products.price, cart.quantity
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = $user_id
";

$result = $conn->query($sql);
$total = 0;
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="menu.css">
    <title>Your Cart</title>
</head>

<body class="bg-dark text-light">

    <!-- NAVBAR (UNCHANGED) -->
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center brand-area" href="index2.0.php">
                <img src="dc.webp" class="logo">
                <span class="brand-item ms-2">Metro Brew</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navmenu">
                <ul class="navbar-nav ms-3">
                    <li class="nav-item"><a class="nav-link" href="menu2.0.php">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact2.0.html">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="about2.0.html">About</a></li>
                </ul>

                <div class="ms-auto d-flex gap-2">
                    <a href="cart.php" class="btn btn-light rounded-pill px-3 py-1 fw-bold">🛒 Cart</a>
                    <a href="index.php" class="btn btn-join rounded-pill px-3 py-1 fw-bold">Signout</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h2 class="text-center mb-4">🛒 Your Cart</h2>

        <table class="table table-warning table-bordered text-center table-stripped">
    <thead>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Action</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        

            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()):
                        $subtotal = $row['price'] * $row['quantity'];
                        $total += $subtotal;
                    ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td>₱<?php echo $row['price']; ?></td>

                            <td>
                                <form action="update_cart.php" method="POST" class="d-flex justify-content-center">
                                    <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                                    <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" min="1" class="form-control w-50 me-2">
                                    <button class="btn btn-warning btn-sm">Update</button>
                                </form>
                            </td>

                            <td>
                                <form action="remove_item.php" method="POST">
                                    <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                                    <button class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </td>

                            <td>₱<?php echo $subtotal; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Your cart is empty.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h4 class="text-end">Total: ₱<?php echo $total; ?></h4>

        <div class="text-end">
            <button class="btn btn-success" id="checkoutBtn">Checkout</button>
        </div>
    </div>

    <!-- EMPTY CART MODAL -->
    <div class="modal fade" id="emptyCartModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light">
                <div class="modal-body text-center">
                    ⚠️ Your cart is empty.
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- GLOBAL TOAST -->
    <?php include "toast.php"; ?>

    <script>
        document.getElementById("checkoutBtn").addEventListener("click", function() {

            let hasItems = <?php echo ($result && $result->num_rows > 0) ? 'true' : 'false'; ?>;

            if (!hasItems) {
                new bootstrap.Modal(document.getElementById("emptyCartModal")).show();
            } else {
                window.location.href = "checkout.php";
            }

        });
    </script>

</body>

</html>