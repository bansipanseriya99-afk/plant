<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "project";
$con = mysqli_connect($server, $username, $password, $database);
session_start();

$id = $_SESSION['email'];

if (!isset($id)) {
    header('location:adminlogin.php');
}
$select_profile = "SELECT * FROM register WHERE id = '$id'";
$data = mysqli_query($con, $select_profile);

$result = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <!-- Bootstrap CSS -->
  
  <link rel="stylesheet" href="bootstrap.min.css" >
  <!-- Google Fonts -->
  <link href="font.css" rel="stylesheet">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="all.min.css" />
  <link rel="stylesheet" href="adminstyle.css" >
  <!-- Custom CSS -->
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #f5f7fb;
    }

    .sidebar {
      background-color: #2c3e50;
      min-height: 100vh;
      padding-top: 20px;
    }

    .sidebar a {
      color: #ffffff;
      padding: 15px;
      display: block;
      text-decoration: none;
    }

    .sidebar a:hover {
      background-color: #34495e;
    }

    .content {
      padding: 30px;
    }

    .card {
      border: none;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .stats-card {
      color: white;
    }

    .bg-inventory { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .bg-active { background: linear-gradient(135deg, #5ee7df 0%, #b490ca 100%); }
    .bg-cancel { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    .bg-sales { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }

 
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <nav class="col-md-3 col-lg-2 d-md-block sidebar">
      <h1 style="color:aliceblue;"><i  class="fa-sharp-duotone fa-solid fa-seedling mt-4 fs-2">  Plant Nutrients</i></h1>
      <a href="dashboard.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
        <a href="categories.php" class="nav-link"><i class="fas fa-calendar"></i> Categories</a>
        <a href="product.php" class="nav-link"><i class="fas fa-calendar"></i> Product</a>
        <a href="contact.php" class="nav-link"><i class="fa fa-volume-control-phone"></i> Contact</a>
        <a href="orders.php" class="nav-link"><i class="fa fa-first-order"></i> Orders</a>
        <a href="user.php" class="nav-link"><i class="fa fa-user-circle "></i> User</a>
        ------------------------
        <a href="logout.php" class="nav-link"><i class="fa fa-sign-out"></i> LOGOUT</a>
       
        <!-- Add more links as needed -->
      </nav>

      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content">

<div class="container"  class="form-outline mb-4 w-50 m-auto">

    <h1>Category Manager</h1>

    <!-- Form to Add Products -->
    <form  class="product-form" id="productForm" action="" method="POST" enctype="multipart/form-data">
	
   
        <div >
        <div class="form-outline mb-4 w-50 m-auto">
        <label  class="form-label" for="productImage"  class="img" >Product Image:</label>
        <input class="form-control"  type="file" class="form-control" id="img" name="img" accept="image/*">
        </div>

        <div class="form-outline mb-4 w-50 m-auto">
        <label for="productName">Categories Name:</label>
        <input   type="text" id="productName" name="productname" placeholder="Enter categories name" required>
  </div>
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="mealPrice" class="form-label">Description:</label>
            <textarea  class="form-control" id="discription"  name="discription" rows="4" placeholder="Enter description" required></textarea>

        </div>
        <div class="form-outline mb-4 w-50 m-auto">
        <input type="submit" name="submit" value="Add Product">
  </div>
<?php
if(isset($_POST['submit']))
{
    
    $con=mysqli_connect("localhost","root","","project");
    $img = $_FILES["img"]["name"];
    $tempname = $_FILES["img"]["tmp_name"];
    
    move_uploaded_file($tempname, "$img");

   
	$productname = $_POST['productname'];
	$discription = $_POST['discription'];
  
	$sql = "insert into addproduct(img,productname,discription)values('$img','$productname','$discription')";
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
<table border="1px" cellpadding="10px" cellspacing="0" >
    <tr>
        <th>image</th>
        <th>product name</th>
        <th>discription</th>
        <th colspan="2">Action</th>
</tr>
<?php 

$con=mysqli_connect("localhost","root","","project");
$query="SELECT * FROM addproduct";
$data=mysqli_query($con,$query);
$result=mysqli_num_rows($data);
if($result){
    while($row=mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><img style="width:65px;height:65px;" src='bg-img/<?php echo $row['img'];?>'>
            </td> 
            <td><?php echo $row['productname']; ?>
            </td> 
            <td><?php echo $row['discription']; ?>
            </td>
            
            <td><a href="admincategories.php?id=<?php echo $row['id']; ?>">Edit</a></td>
            </td> 
            <td><a style="background-color: #cb2525;" onclick="return confirm('are you  sure,you want delete')" href="deleteadd.php?id=<?php echo $row['id']; ?>">delete</a></td>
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
</table>

</section>
</div>
  </div>

  <!-- Bootstrap JS -->

<!--insert-->
