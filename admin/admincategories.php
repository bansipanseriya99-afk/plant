<?php include 'database.php'; 
$id=$_GET['id'];
$select="SELECT * FROM addproduct WHERE id='$id'";
$data=mysqli_query($con,$select);
$row=mysqli_fetch_array($data);
?>
<link rel="stylesheet" href="../css/bootstrap.min.css" >
<link rel="stylesheet" href="adminstyle.css" >

<body>

<div class="container">
    <h1>Product Category Manager</h1>

    <!-- Form to Add Products -->
    <form class="product-form" id="productForm" action="" method="POST" enctype="multipart/form-data">
    <div class="form-outline mb-4 w-50 m-auto">
	<label for="productImage">Product Image:</label>
        <input value="<?php echo $row['img'] ?>" class="form-control" type="file" id="image" name="img" accept="image/*">
        <img src="bg-img/<?php echo $img ?>" alt="Current Image" width="100">
</div>
<div class="form-outline mb-4 w-50 m-auto">
        <label for="productName">Product Name:</label>
        <input value="<?php echo $row['productname'] ?>"  type="text" id="productName" name="productname" placeholder="Enter product name" required>
</div>
<div class="form-outline mb-4 w-50 m-auto">
        <label for="productDescription">Description:</label>
        <input type="text" value="<?php echo $row['discription'] ?>" type="text"  id="productDescription" name="discription" rows="4" placeholder="Enter product description" required></textarea>
        

</div>
<div class="form-outline mb-4 w-50 m-auto">
        
        <input type="submit" name="submit" value="update">
</div>
    </form>

    
</body>
<?php include 'database.php';


if(isset($_POST['submit']))
{
    
    $con=mysqli_connect("localhost","root","","project");
    $img = $_FILES["img"]["name"];
    //$tempname = $_FILES["img"]["tmp_name"];
    
    //move_uploaded_file($tempname,"$img"); 
        // Default to existing image if no new image is uploaded
        $img = $row['img'];

        // Check if a new image is uploaded
        if (!empty($_FILES['img']['name'])) {
            $tempnameimg = $_FILES['img']['tmp_name'];
            $img = $_FILES['img']['name'];
            move_uploaded_file($tempname, "core-img/$img");
        }
    
	$productname = $_POST['productname'];
	$discription = $_POST['discription'];
	$update = "UPDATE  addproduct SET img='$img',productname='$productname',discription='$discription' WHERE id='$id'";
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

