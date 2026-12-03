<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout - Metro Brew</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="checkout.css">

</head>

<body class="bg-dark text-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg custom-navbar">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="index2.0.php">
            <img src="dc.webp" class="logo">
            <span class="ms-2">Metro Brew</span>
        </a>

        <div class="ms-auto">
            <a href="cart.php" class="btn btn-light rounded-pill px-3">🛒 Cart</a>
            <a href="index.php" class="btn btn-light rounded-pill px-3">Signout</a>
        </div>

    </div>
</nav>

<!-- CHECKOUT -->
<div class="container my-5 text-center">

    <h2 class="text-center mb-4">Checkout</h2>

    <form id="checkoutForm" action="place_order.php" method="POST">

        <!-- DELIVERY OPTION -->
        <div class="card p-4 mb-4">
            <h5>Delivery Option</h5>

            <select name="delivery_type" id="deliveryType" class="form-control mt-2">
                <option value="">Select</option>
                <option value="pickup">Pickup</option>
                <option value="delivery">Delivery</option>
            </select>

            <div id="addressField" class="mt-3" style="display:none;">
                <label>Delivery Address</label>
                <input type="text" name="address" class="form-control">
            </div>
        </div>

        <!-- PAYMENT METHOD -->
        <div class="card p-4 mb-4">
            <h5>Payment Method</h5>

            <select name="payment_method" id="paymentMethod" class="form-control mt-2">
                <option value="">Select</option>
                <option value="qr">QR Code</option>
                <option value="card">Card</option>
                <option value="cod">Cash on Delivery</option>
            </select>

            <div id="qrSection" class="text-center mt-4" style="display:none;">
                <p>Scan to Pay</p>
                <img src="scan.png" width="200">
            </div>

            <div id="cardSection" class="mt-3" style="display:none;">
                <input type="text" class="form-control mb-2" placeholder="Card Number">
                <input type="text" class="form-control mb-2" placeholder="Card Holder Name">
                <input type="text" class="form-control mb-2" placeholder="Expiry Date">
                <input type="text" class="form-control" placeholder="CVV">
            </div>

        </div>

        <!-- PLACE ORDER -->
         <div class="text-center">
        <button type="submit" class="btn btn-success w-50 justify-content-center">
            Place Order
        </button></div>

    </form>

</div>

<!-- ✅ TOAST NOTIFICATION -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
  <div id="checkoutToast" class="toast align-items-center text-bg-danger border-0">
    <div class="d-flex">
      <div class="toast-body">
        ⚠️ Please fill up all required fields before checkout!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<!-- SCRIPT -->
<script>
document.getElementById("deliveryType").addEventListener("change", function() {
    let address = document.getElementById("addressField");

    if (this.value === "delivery") {
        address.style.display = "block";
    } else {
        address.style.display = "none";
    }
});

document.getElementById("paymentMethod").addEventListener("change", function() {
    let qr = document.getElementById("qrSection");
    let card = document.getElementById("cardSection");

    qr.style.display = "none";
    card.style.display = "none";

    if (this.value === "qr") {
        qr.style.display = "block";
    } else if (this.value === "card") {
        card.style.display = "block";
    }
});

document.getElementById("deliveryType").addEventListener("change", function() {
    let address = document.getElementById("addressField");

    if (this.value === "delivery") {
        address.style.display = "block";
    } else {
        address.style.display = "none";
    }
});

document.getElementById("paymentMethod").addEventListener("change", function() {
    let qr = document.getElementById("qrSection");
    let card = document.getElementById("cardSection");

    qr.style.display = "none";
    card.style.display = "none";

    if (this.value === "qr") {
        qr.style.display = "block";
    } else if (this.value === "card") {
        card.style.display = "block";
    }
});

document.getElementById("checkoutForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let delivery = document.getElementById("deliveryType").value;
    let payment = document.getElementById("paymentMethod").value;

    let addressInput = document.querySelector("input[name='address']");
    let address = addressInput ? addressInput.value.trim() : "";

    // card fields
    let cardNumber = document.querySelector("#cardSection input[placeholder='Card Number']").value.trim();
    let cardName = document.querySelector("#cardSection input[placeholder='Card Holder Name']").value.trim();
    let expiry = document.querySelector("#cardSection input[placeholder='Expiry Date']").value.trim();
    let cvv = document.querySelector("#cardSection input[placeholder='CVV']").value.trim();

    // basic checks
    if (delivery === "" || payment === "") {
        showToast();
        return;
    }

    if (delivery === "delivery" && address === "") {
        showToast();
        return;
    }

    // ✅ CARD VALIDATION (NEW FIX)
    if (payment === "card") {
        if (cardNumber === "" || cardName === "" || expiry === "" || cvv === "") {
            showToast();
            return;
        }
    }

    this.submit();
});

/* toast function */
function showToast() {
    let toast = new bootstrap.Toast(document.getElementById("checkoutToast"));
    toast.show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>