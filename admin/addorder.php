<?php include 'database.php'; 

$id=$_GET['id'];
$select="SELECT * FROM orders WHERE id='$id'";
$data=mysqli_query($con,$select);
$row=mysqli_fetch_array($data);
?>
<link rel="stylesheet" href="../css/bootstrap.min.css" >
<link rel="stylesheet" href="adminstyle.css" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="../js/bootstrap.min.css" rel="stylesheet"> <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../styles.css" class="">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Checkout</h1>
<?php
include 'database.php';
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
if (isset($_POST['checkout'])) {
    $name =  $_POST['name'];
    $email =  $_POST['email'];
    $payment_method = $_POST['payment_method'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $pincode =  $_POST['pincode'];
    $country =$_POST['country'];
    $update = "UPDATE  orders SET name='$name',email='$email',payment_method='$payment_method',address='$address',city='$city',pincode='$pincode',country='$country',total_quantity='$total_quantity',total_price='$total_price' WHERE id='$id'";
	if(mysqli_query($con,$update))
	{
        echo"data update insert";
        
	}
	else
	{
       echo"please try again";
       
	}
}
?>
        <form  method="POST">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input value="<?php echo $row['name'] ?>" type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input value="<?php echo $row['email'] ?>" type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="payment_method">Payment Method:</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                    <option  value="Credit Card">Credit Card</option>
                    <option value="Debit Card">Debit Card</option>
                    <option value="PayPal">PayPal</option>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                </select>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <input  value="<?php echo $row['address'] ?>" type="text" name="address" id="address" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label for="city">City:</label>
                <input  value="<?php echo $row['city'] ?>" type="text" name="city" id="city" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="pincode">Pincode:</label>
                <input  value="<?php echo $row['pincode'] ?>" type="text" name="pincode" id="pincode" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="country">Country:</label>
                <input  value="<?php echo $row['country'] ?>" type="text" name="country" id="country" class="form-control" required>
            </div>
            <div class="form-group">
            <h3 >Total Quantity: <span id="total_quantity" name="total_quantity"><?php echo $total_quantity; ?></span>
            </h3>
            <h3>Total Price: RS. <span id="total_price" name="total_price"><?php echo number_format($total_price, 2);?></span></h3>
</div>
            <button type="submit" name="checkout" class="btn btn-primary">Place Order</button>
        
        </form>
    </div>

    <script src="../js/bootstrap.min.js"></script>
</body>