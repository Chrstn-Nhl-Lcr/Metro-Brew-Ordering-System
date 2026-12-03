<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="menu.css">
    <title>Menu - Metro Brew</title>

    <style>
        .badge-custom {
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 12px;
        }

        .card {
            position: relative;
        }

        .category-wrapper {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 18px;
            backdrop-filter: blur(10px);
        }

        .category-title {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .category-btn {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            font-weight: 500;
            transition: 0.3s ease;
        }

        .category-btn:hover {
            background: #ffffff;
            color: #000;
            transform: translateX(5px);
        }

        .category-btn.active {
            background: #ffc107;
            color: #000;
            font-weight: bold;
        }

        .menu-item {
            transition: 0.3s ease;
        }

        .menu-item.hide {
            display: none !important;
        }
    </style>
</head>

<body class="bg-dark text-light">

    <!-- NAVBAR -->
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
                    <a href="login.html" class="btn btn-join rounded-pill px-3 py-1 fw-bold">Signout</a>
                </div>

            </div>
        </div>
    </nav>

    <!-- HERO -->
    <div class="container text-center py-5">
        <h1>Fresh Flavors in Full Bloom</h1>
        <p>Crafting your perfect cup, one bean at a time.</p>
    </div>

    <!-- MENU SECTION -->
    <div class="container my-5">

        <h2 class="text-center mb-4">MENU</h2>

        <div class="row">

            <!-- CATEGORY -->
            <div class="col-md-3 mb-4">

                <div class="category-wrapper sticky-top" style="top: 100px;">

                    <div class="category-title">Categories</div>

                    <button class="category-btn active" onclick="filterMenu('all', this)">All Drinks</button>
                    <button class="category-btn" onclick="filterMenu('hot', this)">Hot Drinks</button>
                    <button class="category-btn" onclick="filterMenu('cold', this)">Cold Drinks</button>
                    <button class="category-btn" onclick="filterMenu('best', this)">Best Seller</button>
                    <button class="category-btn" onclick="filterMenu('new', this)">New</button>

                </div>

            </div>

            <!-- PRODUCTS -->
            <div class="col-md-9">

                <div class="row g-4">

                    <?php
                    $result = $conn->query("SELECT * FROM products");

                    if ($result && $result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):

                            $category = $row['category'] ?: "hot";
                            $label = $row['label'];
                    ?>

                            <div class="col-md-4 d-flex menu-item"
                                data-category="<?php echo $category . ' ' . $label; ?>">

                                <div class="card w-100 h-100">

                                    <?php if ($label == "best"): ?>
                                        <span class="badge bg-warning text-dark badge-custom">⭐ Best Seller</span>
                                    <?php endif; ?>

                                    <?php if ($label == "new"): ?>
                                        <span class="badge bg-success badge-custom" style="top:40px;">New</span>
                                    <?php endif; ?>

                                    <img src="uploads/<?php echo $row['image']; ?>"
                                        class="card-img-top"
                                        style="height: 220px; object-fit: cover;">

                                    <div class="card-body text-center d-flex flex-column">

                                        <h5><?php echo $row['name']; ?></h5>
                                        <p>₱<?php echo $row['price']; ?></p>

                                        <form class="add-to-cart-form mt-auto" action="add_to_cart.php" method="POST">
                                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

                                            <input type="number" name="quantity" value="1" min="1"
                                                class="form-control mb-2 text-center">

                                            <button type="submit" class="btn btn-dark w-100">
                                                Add to Cart
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center">No products available.</p>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

    <!-- TOAST -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
        <div id="cartToast" class="toast align-items-center text-bg-success border-0">
            <div class="d-flex">
                <div class="toast-body">
                    ✅ Added to cart!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-light text-center p-3">
        <p>© 2026 Metro Brew</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <?php include "toast.php"; ?>

    <script>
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

        function filterMenu(category, btn) {
            let items = document.querySelectorAll(".menu-item");
            let buttons = document.querySelectorAll(".category-btn");

            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            items.forEach(item => {
                let categories = item.dataset.category.split(" ");

                if (category === "all" || categories.includes(category)) {
                    item.classList.remove("hide");
                } else {
                    item.classList.add("hide");
                }
            });
        }
    </script>

</body>

</html>