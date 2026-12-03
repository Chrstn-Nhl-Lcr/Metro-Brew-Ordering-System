<?php
session_start();
include "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="menu.css">
    
    <title>Metro Brew</title>
</head>

<body>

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

<!-- HERO -->
<section class="d-flex align-items-center justify-content-center vh-100 text-center">
    <div class="container my-5 text-center">
        <h1 class="text-light">Welcome to Metro Brew</h1>
        <p class="text-light">Fresh Coffee Everyday</p>
    

<section class="container my-5 text-center">
    <a href="menu2.0.php" class="btn btn-join rounded-pill px-4 py-3 fw-bold text-white">Explore Menu!</a>
</div>
</section>
</section>

<!-- PRODUCTS -->
<section class="container my-5">
    <h2 class="text-center mb-4 text-light text-uppercase">Featured Coffee</h2>

    <div class="row g-4">
        <?php
        $result = $conn->query("SELECT * FROM products");
        if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>

        <div class="col-md-3 d-flex">
            <div class="card w-100 h-100">
                <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" style="height:220px; object-fit:cover;">
                <div class="card-body text-center d-flex flex-column">
                    <h5><?php echo $row['name']; ?></h5>
                    <p>₱<?php echo $row['price']; ?></p>

                    <form class="add-to-cart-form mt-auto" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <input type="number" name="quantity" value="1" min="1" class="form-control mb-2 text-center">
                        <button type="submit" class="btn btn-dark w-100">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>

        <?php endwhile; else: ?>
            <p class="text-center">No products available.</p>
        <?php endif; ?>
    </div>
</section>

<footer class="bg-dark text-light text-center p-3">
    <p>© 2026 Metro Brew</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- GLOBAL TOAST -->
<?php include "toast.php"; ?>

<script>
/* ADD TO CART */
document.querySelectorAll(".add-to-cart-form").forEach(form => {
    form.addEventListener("submit", function(e) {
        e.preventDefault();

        fetch("add_to_cart.php", {
            method: "POST",
            body: new FormData(this)
        })
        .then(res => res.text())
        .then(data => {
            if (data === "LOGIN_REQUIRED") {
                showToast("⚠️ Please login first!", "danger");
            } else {
                showToast("☕ Added to cart!", "success");
            }
        });
    });
});

/* LOGIN SUCCESS */
<?php if (isset($_SESSION['login_success'])): ?>
window.addEventListener("load", () => {
    showToast("☕ We're happy to serve you!", "primary");
});
<?php unset($_SESSION['login_success']); endif; ?>
</script>

</body>
</html>