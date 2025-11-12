<!DOCTYPE html>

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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plant Nutrients</title>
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
       
            <h2>Categories</h2>
            <p></p>
            <a style="width:6px;height:2px;color:black;" href="index.php">home</a>/<a style="width:6px;height:2px;color:black;" href="categories.php">categories</a>
        </section>
        </main>
         <!--categories stat-->
         <div class="h-text"><h2>Categories</h2></div>
        <section class="products">
            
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
<?php 

$con=mysqli_connect("localhost","root","","project");
$query="SELECT * FROM addproduct";
$data=mysqli_query($con,$query);
$result=mysqli_num_rows($data);
if($result){
    while($row=mysqli_fetch_array($data)){
        ?>
        <div class="product">
            <img src='bg-img/<?php echo $row['img'];?>'>
            <h2><?php echo $row['productname']; ?>
    </h2> 
            <p><?php echo $row['discription']; ?></p>
      <p></p>      
    </div>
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
