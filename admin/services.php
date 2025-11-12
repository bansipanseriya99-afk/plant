<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Manager</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css" >
    <link rel="stylesheet" href="adminstyle.css" >
    </head>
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
            box-shadow:  0 10px rgba(0, 0, 0, 0.1);
        }
        </style>
<body>
<div class="admin-panel" >
        <!-- Sidebar Navigation -->
        <aside class="sidebar" class="nav nav-pills flex-column">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="#dashboard">Dashboard</a></li>
                
                <li><a href="categories.php">Categories</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="product.php">products</a></li>
                <li><a href="#orders">Orders</a></li>
                <li><a href="user.php">Users</a></li>
                
            </ul>
        </aside>
<div class="container">
    <h1>Services Manager</h1>

    <!-- Form to Add Products -->
    <form class="product-form" id="productForm" action="" method="POST" enctype="multipart/form-data">
	<label for="productImage"  class="img" >Product Image:</label>
        <input  type="file" id="image" name="image" accept="image/*" required>
		
        <label for="productName">Services Name:</label>
        <input  type="text" id="productName" name="servicename" placeholder="Enter product name" required>

        <label for="productDescription">Description:</label>
        <input type="text"  id="productDescription" name="discription" rows="4" placeholder="Enter product description" required>

        
        <input type="submit" name="submit" value="Add Product">
    </form>
<?php
if(isset($_POST['submit']))
{
    
    $con=mysqli_connect("localhost","root","","project");
    $image = $_FILES["image"]["name"];
    $tempname = $_FILES["image"]["tmp_name"];
    
    move_uploaded_file($tempname,$image); 
   
	$servicename = $_POST['servicename'];
	$discription = $_POST['discription'];
  
	$sql = "insert into services(image,servicename,discription)values('$image','$servicename','$discription')";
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



<section class="management-section">
<table border="1px" cellpadding="10px" cellspacing="0">
    <tr>
        <th>image</th>
        <th>product name</th>
        <th>discription</th>
        <th colspan="2">Action</th>
</tr>
<?php 

$con=mysqli_connect("localhost","root","","project");
$query="SELECT * FROM services";
$data=mysqli_query($con,$query);
$result=mysqli_num_rows($data);

 
if($result){
    while($row=mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><img style="width:65px;height:65px;" src="<?php echo $row['image'];?>">
            </td> 
            <td><?php echo $row['servicename']; ?>
            </td> 
            <td><?php echo $row['discription']; ?>
            </td>
            
            <td><a href="addservice.php?id=<?php echo $row['id']; ?>">Edit</a></td>
            </td> 
            <td><a style="background-color: #cb2525;" onclick="return confirm('are you sure,you want delete')" href="deleteadd.php?id=<?php echo $row['id']; ?>">delete</a></td>
        </tr>
        <?php
    }
}
else{
    ?>
    <tr>
        <td>no record found</td>
</tr>
    <?php
}
?>
</div>
</table>

</section>
</div>
</body>
</html>