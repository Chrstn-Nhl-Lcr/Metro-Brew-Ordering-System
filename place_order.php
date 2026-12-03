<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$payment = $_POST['payment_method'];
$delivery = $_POST['delivery_type'];
$address = $_POST['address'] ?? "";

$sql = "
SELECT cart.product_id, cart.quantity, products.price, products.name
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = $user_id
";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    echo "Cart is empty!";
    exit();
}

$total = 0;
$items = [];

while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $items[] = $row + ['subtotal' => $subtotal];
}

$conn->query("
INSERT INTO orders (user_id, total_price, payment_method, delivery_type, address)
VALUES ($user_id, $total, '$payment', '$delivery', '$address')
");

$order_id = $conn->insert_id;

foreach ($items as $item) {
    $conn->query("
        INSERT INTO order_items 
        (order_id, product_id, product_name, quantity, price, subtotal)
        VALUES (
            $order_id,
            {$item['product_id']},
            '{$item['name']}',
            {$item['quantity']},
            {$item['price']},
            {$item['subtotal']}
        )
    ");
}

$conn->query("DELETE FROM cart WHERE user_id = $user_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="reciept.css">
</head>
<body class="bg-dark text-light">

<div class="receipt-wrapper text-center">
    <div class="receipt-header">
        <h2>Order Placed Successfully!</h2>
        <p>Order ID: <?php echo $order_id; ?></p>
    </div>

    <div class="receipt-details text-start">
        <p><strong>Total:</strong> ₱<?php echo $total; ?></p>
        <p><strong>Payment Method:</strong> <?php echo ucfirst($payment); ?></p>
        <p><strong>Delivery Type:</strong> <?php echo ucfirst($delivery); ?></p>
        <?php if (!empty($address)): ?>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
        <?php endif; ?>
    </div>

    <!-- Purchased items -->
    <table class="text-light text-start">
        <thead>
            <tr>
                <th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>₱<?php echo $item['price']; ?></td>
                <td>₱<?php echo $item['subtotal']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="menu2.0.php" class="btn btn-success btn-home">Back to Menu</a>

    <div class="receipt-footer">
        <p>© 2026 Metro Brew — Thank you for your order!</p>
    </div>
</div>

</body>
</html>
