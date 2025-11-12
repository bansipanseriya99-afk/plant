<?php
include 'connection.php';
session_start();
$total_price = 0;
$total_quantity = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $clean_price = floatval(preg_replace('/[^\d]/', '', $item['price']));
        $clean_quantity = intval($item['quantity']);
        $total_price += $clean_price * $clean_quantity;
        $total_quantity += $clean_quantity;
    }
}
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['product_name'] == $remove_id) {
            unset($_SESSION['cart'][$key]); 
            break; 
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}
// Check if the form is submitted
if (isset($_POST['checkout'])) {
    $name =  $_POST['name'];
    $email =  $_POST['email'];
    $payment_method = $_POST['payment_method'];
    $address =$_POST['address'];
    $city = $_POST['city'];
    $pincode =  $_POST['pincode'];
    $country =$_POST['country'];
  
    // Insert order details into the database
    $order_query = "INSERT INTO orders (name, email, payment_method, address, city, pincode, country,total_quantity,total_price,product_name) 
                    VALUES ('$name', '$email', '$payment_method', '$address', '$city', '$pincode', '$country','$total_quantity','$total_price','$product_name')";

    if (mysqli_query($con, $order_query)) {
        // Redirect to a success page or display a success message
        echo "<script>alert('Order placed successfully!'); window.location.href='success.php';</script>";
    } else {
        echo "<script>alert('Order failed. Please try again.');</script>";
    }
}

?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="js/bootstrap.min.css" rel="stylesheet"> <!-- Bootstrap CSS -->
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Checkout</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="payment_method">Payment Method:</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Debit Card">Debit Card</option>
                    <option value="PayPal">PayPal</option>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                </select>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" name="address" id="address" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label for="city">City:</label>
                <input type="text" name="city" id="city" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="pincode">Pincode:</label>
                <input type="text" name="pincode" id="pincode" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="country">Country:</label>
                <input type="text" name="country" id="country" class="form-control" required>
            </div>
            <div class="form-group">
            <h3 >Total Quantity: <span id="total_quantity"name=" product_name" name="total_quantity">(<?php echo $total_quantity; ?>)<?php echo htmlspecialchars($item['product_name']); ?></span>
            </h3>
            <h3>Total Price: RS. <span id="total_price" name="total_price"><?php echo number_format($total_price, 2);?></span></h3>
</div>


            <button type="submit" name="checkout" class="btn btn-primary" >Place Order</button>
        </form>
    </div>

    <script src="js/bootstrap.min.js"></script>
</body>
</html>
