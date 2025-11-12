<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Category Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .product-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        .product-form label {
            font-weight: bold;
        }
        .product-form img{
            height:3px;  
        }

        .product-form input[type="text"],
        .product-form textarea,
        .product-form select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
        }

        .product-form input[type="file"] {
            padding: 9px;
        }

        .product-form input[type="submit"] {
            padding: 10px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .product-form input[type="submit"]:hover {
            background-color: #4CAF54;
        }

        .product-list {
            list-style: none;
            padding: 0;
        }

        .product-item {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
        }


        .product-item img {
            max-width: 10px;
            max-height: 10px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        
    </style>
</head>
<body>

<div class="container">
    <h1>Product Category Manager</h1>

    <!-- Form to Add Products -->
    <form class="product-form" id="productForm" action="" method="POST" enctype="multipart/form-data">
	<label for="productImage"  class="img" >Product Image:</label>
        <input  type="file" id="image" name="image" accept="image/*" required>
		
        <label for="productName">Product Name:</label>
        <input  type="text" id="productName" name="productname" placeholder="Enter product name" required>

        <label for="productDescription">Description:</label>
        <textarea  id="productDescription" name="discription" rows="4" placeholder="Enter product description" required></textarea>

        
        <input type="submit" name="submit" value="Add Product">
    </form>
    <?php


if(isset($_POST['submit']))
{
    
    $con=mysqli_connect("localhost","root","","project");
    $image = $_FILES["image"]["name"];
    $tempname = $_FILES["image"]["tmp_name"];
    
    move_uploaded_file($tempname,$image); 
   
	$productname = $_POST['productname'];
	$discription = $_POST['discription'];
  
	$sql = "insert into addproduct(image,productname,discription)values('$image','$productname','$discription')";
	if(mysqli_query($con,$sql))
	{
        echo"record insert";
	}
	else
	{
       echo"please try again";
	}
}	
?>
    
</body>
</html>
<!--insert-->

           