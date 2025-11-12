<?php include 'database.php'; 
$id=$_GET['id'];
$select="SELECT * FROM newproduct WHERE id='$id'";
$data=mysqli_query($con,$select);
$row=mysqli_fetch_array($data);
?>
<link rel="stylesheet" href="../css/bootstrap.min.css" >
<link rel="stylesheet" href="adminstyle.css" >

<body>
<?php include 'database.php';
if(isset($_POST['submit']))
{
    
    $con=mysqli_connect("localhost","root","","project");
    $image = $_FILES["image"]["name"];
    //$tempname = $_FILES["image"]["tempname"];
    $image = $row['image'];

    // Check if a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $tempname = $_FILES['image']['tempname'];
        $image = $_FILES['image']['name'];
        move_uploaded_file($tempname, "bg-img/$image");
    }
    //move_uploaded_file($tempname,$image); 
	$productname = $_POST['productname'];
	$price = $_POST['price'];
	$update = "UPDATE  newproduct SET image='$image',productname='$productname',price='$price' WHERE id='$id'";
	if(mysqli_query($con,$update))
	{
        echo"data update insert";
	}
	else
	{
        echo"please tey again";
	}
}	
?>
<div class="container">
    <h1>Product Manager</h1>

    <!-- Form to Add Products -->
    <form class="product-form" id="productForm" action="" method="POST" enctype="multipart/form-data">
    <div class="form-outline mb-4 w-50 m-auto">
	<label for="productImage">Product Image:</label>
        <input value="bg-img/<?php echo $row['image'] ?>" class="form-control"   type="file" id="image" name="image" accept="image/*">
</div>
		
<div class="form-outline mb-4 w-50 m-auto">
        <label for="productName">Product Name:</label>
        <input value="<?php echo $row['productname'] ?>"  type="text" id="productName" name="productname" placeholder="Enter product name" required>
</div>
<div class="form-outline mb-4 w-50 m-auto">
        <label for="productDescription">price:</label>
        <input  type="price" value="Rs.<?php echo $row['price'] ?>"  id="price" name="price"  placeholder="Enter product price" required></textarea>
</div>
<div class="form-outline mb-4 w-50 m-auto">
        
        <input type="submit" name="submit" value="update">
</div>
    </form>

    
</body>




