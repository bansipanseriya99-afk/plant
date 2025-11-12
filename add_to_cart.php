<?php
session_start();

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $quantity = 1;

    // Check if the cart session is set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if the product is already in the cart
    $product_array_id = array_column($_SESSION['cart'], 'product_id');
    if (in_array($product_id, $product_array_id)) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $product_id) {
                $item['quantity'] += 1; // Increase quantity
                break;
            }
        }
    } else {
        // Add new product to the cart
        $product = [
            'product_id' => $product_id,
            'product_name' => $product_name,
            'price' => $price,
            'image' => $image,
            'quantity' => $quantity
        ];
        $_SESSION['cart'][] = $product;
    }
}

header('Location: products.php'); // Redirect to the cart page
exit;
?>
