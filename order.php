<?php
session_start(); 
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php'); 
    exit();
}

$total_price = 0;
$total_quantity = 0;

foreach ($_SESSION['cart'] as $item) {
    $clean_price = floatval(preg_replace('/[^\d]/', '', $item['price']));
    $quantity = intval($item['quantity']);
    
    $total_price += $clean_price * $quantity;
    $total_quantity += $quantity;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    echo "<h2>Order Confirmation</h2>";
    echo "<p>Thank you for your order!</p>";
    echo "<h3>Order Summary</h3>";
    echo "<p>Total Quantity: $total_quantity</p>";
    echo "<p>Total Price: Rs. " . number_format($total_price, 2) . "</p>";


    unset($_SESSION['cart']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> <!-- Bootstrap CSS -->
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Checkout</h1>

        <h3>Your Cart Items</h3>
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td>Rs. <?php echo htmlspecialchars($item['price']); ?></td>
                        <td><?php echo intval($item['quantity']); ?></td>
                        <td>
                            <?php 
                            $clean_price = floatval(preg_replace('/[^\d]/', '', $item['price'])); 
                            $quantity = intval($item['quantity']); 
                            echo htmlspecialchars(number_format($clean_price * $quantity, 2)); 
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Total Price: Rs. <?php echo number_format($total_price, 2); ?></h3>

        <h3>Shipping Information</h3>
        <form method="post" action="checkout.php">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <button type="submit" class="btn btn-success">Confirm Order</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
