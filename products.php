<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "project";

$con = mysqli_connect($server, $username, $password, $database);

session_start();

$id = $_SESSION['email'];

if (!isset($id)) {
    header('location:login.php');
}
$select_profile = "SELECT * FROM register WHERE id = '$id'";
$data = mysqli_query($con, $select_profile);

$result = mysqli_fetch_assoc($data);
?>

<?php

include 'connection.php';

if(isset($_POST['add_to_cart'])){

   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = 1;

   $select_cart = mysqli_query($conn, "SELECT * FROM cart WHERE name = '$product_name'");

   if(mysqli_num_rows($select_cart) > 0){
      $message[] = 'product already added to cart';
   }else{
      $insert_product = mysqli_query($conn, "INSERT INTO cart(name, price, image, quantity) VALUES('$product_name', '$product_price', '$product_image', '$product_quantity')");
      $message[] = 'product added to cart succesfully';
}

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plant Nutrients</title>
    <!--bootstrap-->
  <!--bootstrap-->
  <link href="bootstrap.css" rel="stylesheet">
      <link rel="stylesheet" href="css/owl.carousel.min.css">
      <link rel="stylesheet" href="css/owl.theme.default.min.css">
      <link rel="stylesheet" href="css/all.min.css">
      <link rel="stylesheet" href="css/bootstrap.min.css" >
      <link rel="stylesheet" href="styles.css">
           
</head>
<body>
    <!--navbar stat-->
    <?php include 'navbar.php';?>
    <!--navbar end-->
    <!--home stat-->
	    <main>
        <section id="hero" >
       
            <h2>Products</h2>
            <p>Here are some selected plants from our showroom, all are in excellent shape and has a long life span. Buy and enjoy best quality.</p>
            <a style="width:6px;height:2px;color:black;" href="index.php">home</a>/<a style="width:6px;height:2px;color:black;" href="products.php">product</a>
        </section>
        </main>
        <div class="h-text"><h2>Featured Plants</h2></div> 
        <section class="price">
        

        <?php
// Start session to manage cart

$con = mysqli_connect("localhost", "root", "", "project");
$query = "SELECT * FROM newproduct";
$data = mysqli_query($con, $query);
$result = mysqli_num_rows($data);

if ($result) {
    while ($row = mysqli_fetch_array($data)) {
        ?>
        <div class="price">
            <img src='bg-img/<?php echo htmlspecialchars($row['image']); ?>' alt="<?php echo htmlspecialchars($row['productname']); ?>">
            <h2><?php echo htmlspecialchars($row['productname']); ?></h2>
            <p>Rs.<?php echo htmlspecialchars($row['price']); ?></p>
            <form action="add_to_cart.php" method="post">
            <div class="price">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['productname']); ?>">
                <input type="hidden" name="price" value="Rs.<?php echo $row['price']; ?>">
                <input type="hidden" name="image" value="<?php echo htmlspecialchars($row['image']); ?>">
                <button class="btn btn-light" type="submit" name="add_to_cart">Add to Cart</button>
    </div>
            </form>
        </div>
        <?php
    }
} else {
    echo "<p>No record found</p>";
}
?>


</div>

                </section>   

                <?php include 'footer.php';?>        

    <!--script state-->
    <script src="js/owl.carousel.min.js"></script>
   <script src="js/fontawesome.min.js"></script>
   <script src="js/jquery-2.2.4.min.js"></script> 
    <script src="js/script.js"></script>
 <!--script end-->    
</body>
</html>