<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Invoice</title>
    
  
      <link rel="stylesheet" href="css/all.min.css">
      <link rel="stylesheet" href="css/bootstrap.min.css" >
      
    
</head>
<style>
 body {
        background-color: #f8f9fa;
        font-family: Lora, sans-serif;
    }   
    
.payment-form {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 0 9px rgba(0, 0, 0, 0.1);
}
.payment-form h3 {
    margin-bottom: 30px;
    text-align: center;
    color: #333;
}
.payment-form .form-group img {
    max-width: 50px;
    margin-right: 20px;
}
.payment-form .form-group input {
    margin: 10px auto;
    height: 40px;
    font-size: 18px;
}
.payment-form .btn-pay {
    width: 100%;
    height: 40px;
    background-color: #4CAF50;
    border: none;
    border-radius:2px;
    font-size: 18px;
    color: #fff;
    cursor: pointer;
    transition: background-color 0.3s ease;
}
.payment-form .btn-pay:hover {
    background-color: #396139;;
}
</style>
<?php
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
<script>
        function validateForm() {
  let amount = document.forms["myForm"]["amount"].value;
  let name = document.forms["myForm"]["name"].value;
  let card = document.forms["myForm"]["card"].value;
  let date = document.forms["myForm"]["date"].value;
  let code = document.forms["myForm"]["code"].value;
  if (amount == "") {
    alert("please enter your amount");
    return false;
  }
  if (name == "") {
    alert("please enter your name");
    return false;
  }
  
  if (card == "") {
    alert(" please enter your card number");
    return false;
  }
  if (date == "") {
    alert("please enter your card expair date");
    return false;
  }
  if (code == "") {
    alert("please enter your security code");
    return false;
  }
}
    </script>
<body>

<div class="payment-form">
    <h3>Pay Invoice</h3>
    <form name="myForm" action="" onsubmit="return validateForm()" method="POST">
        <div class="form-group text-center">
            <img src="bg-img/visa.svg" alt="Visa">
            <img src="bg-img/master.png.PNG" alt="MasterCard">
            <img src="bg-img/ameic.png" alt="American Express">
            <img src="bg-img/di.png" alt="Discover">
        </div>
        <div class="form-group">
            
            <label for="paymentAmount">Payment amount</label>
            <input <?php echo number_format($total_price, 2);?> type="text" class="form-control" id="paymentAmount" name="amount"  placeholder="amount" >
        </div>
        <div class="form-group">
            <label for="cardName">Name on card</label>
            <input type="text" class="form-control" id="cardName" name="name" placeholder="enter crad holder name" >
        </div>
        <div class="form-group">
            <label for="cardNumber">Card number</label>
            <input type="text" class="form-control" id="cardNumber" name="card" placeholder="xxxx xxxx xxxx 3456">
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="expiryDate">Expiry date</label>
                <input type="text" class="form-control" id="expiryDate" name="date" placeholder="MM/YY">
            </div>
            <div class="form-group col-md-4">
                <label for="securityCode">Security code</label>
                <input type="text" class="form-control" id="securityCode" name="code" placeholder="CVC">
            </div>
            
         
        </div>

        <button type="submit" class="btn-pay">Pay </button>
    </form>
</div>

</body>
</html>
