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

<!-- NAVBAR (UNCHANGED) -->
<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center brand-area" href="index.php">
            <img src="dc.webp" class="logo">
            <span class="brand-item ms-2">Metro Brew</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navmenu">
            <ul class="navbar-nav ms-3">
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
            </ul>

            <div class="ms-auto d-flex gap-2">
                <a href="login.html" class="btn btn-join rounded-pill px-3 py-1 fw-bold">Log in</a>
                <a href="signin.html" class="btn btn-join rounded-pill px-3 py-1 fw-bold">Join Now</a>
            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="d-flex align-items-center justify-content-center vh-100 text-center">
    <div class="container">
        <h1 class="text-light">Welcome to Metro Brew</h1>
        <p class="text-light">Fresh Coffee Everyday</p>
    


<section class="container my-5 text-center">
    <a href="menu.php" class="btn btn-join rounded-pill px-4 py-3 fw-bold text-white">Explore Menu!</a>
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
                        <a href="login.html" button type="submit" class="btn btn-dark w-100">Add to Cart</a>
                    </form>
                </div>
            </div>
        </div>

        <?php endwhile; else: ?>
            <p class="text-center">No products available.</p>
        <?php endif; ?>
    </div>
</section>
</div>

<footer class="bg-dark text-light text-center p-3">
    <p>© 2026 Metro Brew</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- GLOBAL TOAST -->
<?php include "toast.php"; ?>


</body>
</html>