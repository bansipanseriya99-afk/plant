<?php include 'connection.php';
session_start();
if (isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $new_quantity = intval($_POST['quantity']);

    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $product_id) { 
                $item['quantity'] = $new_quantity > 0 ? $new_quantity : 1; 
                $_SESSION['total_price'] = $totalprice;
                break;
            }
        }
    }
}


if(isset($_POST['update_update_btn'])){
    $update_value = $_POST['update_quantity'];
    $update_id = $_POST['update_quantity_id'];
    $update_quantity_query = mysqli_query($con, "UPDATE cart SET quantity = '$update_value' WHERE id = '$update_id'");
    if($update_quantity_query){
       header('location:cart.php');
    };
 };
 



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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="js/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background-color: #f8f9fa;
    }
    .cart-title {
        margin-top: 20px;
        margin-bottom: 20px;
        text-align: center;
    }
    .cart-table th, .cart-table td {
        vertical-align: middle;
    }
    .btn-remove {
        background-color: #dc3545;
        color: white;
    }
</style>
<body>
    <div class="container mt-5">
        <h1 class="cart-title">Your Shopping Cart</h1>

        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Product Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="cart-table">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <tr>
                            <td><img src='bg-img/<?php echo htmlspecialchars($item['image']); ?>' alt='<?php echo htmlspecialchars($item['product_name']); ?>' style="width: 100px;"></td>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td class="price"> <?php echo htmlspecialchars($item['price']); ?></td>
                            <td>
                                <form method="post" action="cart.php" class="form-inline">
                                    <input type="hidden" name="product_id" value='<?php echo $item['id']; ?>'>
                                    <input type="number" name="quantity" value='<?php echo $item['quantity']; ?>' class="form-control mx-2 quantity-input" style="width: 70px;" min="1">
                                    <button type="submit" name="update_quantity" min="1"  value="<?php echo $fetch_cart['quantity']; ?>"  class="btn btn-info">Update</button>
                       
                 

                                </form>
         

                            </td>
                            <td class="item-total" name="itemTotal">
                                RS. 
                                <?php 
                                    $clean_price = floatval(preg_replace('/[^\d]/', '', $item['price']));
                                    $quantity = intval($item['quantity']); 
                                    echo htmlspecialchars(number_format($clean_price * $quantity, 2)); 
                                ?>
                            </td>
                            <td>
                                <a href='cart.php?remove=<?php echo $item['product_name']; ?>' class="btn btn-danger btn-sm">Remove</a>
                            </td>
   

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <h3>Total Quantity: <span id="total-quantity"><?php echo $total_quantity; ?></span></h3>
            <h3>Total Price: RS. <span id="total-price"><?php echo number_format($total_price, 2); ?></span></h3>
            <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
            <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        <?php else: ?>
            <div class="alert alert-warning">Your cart is empty.</div>
            <a href="products.php" class="btn btn-primary">Go to Products</a>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const quantityInputs = document.querySelectorAll('.quantity-input');


            function updateTotals() {
                let totalQuantity = 0;
                let totalPrice = 0;

                document.querySelectorAll('#cart-table tr').forEach(row => {
                    const quantity = parseInt(row.querySelector('.quantity-input').value);
                    const price = parseFloat(row.querySelector('.price').textContent.replace(/[^0-9]/g, ''));
                    const itemTotal = quantity * price;

                    row.querySelector('.item-total').textContent = 'RS. ' + itemTotal.toFixed(2);

                    totalQuantity += quantity;
                    totalPrice += itemTotal;
                });

                document.getElementById('total-quantity').textContent = totalQuantity;
                document.getElementById('total-price').textContent = totalPrice.toFixed(2);
            }

            quantityInputs.forEach(input => {
                input.addEventListener('input', updateTotals);
            });
        });
    </script>
</body>
</html>
