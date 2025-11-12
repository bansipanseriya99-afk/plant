<link rel="stylesheet" href="bootstrap.min.css" >
  <!-- Google Fonts -->
  <link href="font.css" rel="stylesheet">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="all.min.css" />
  <link rel="stylesheet" href="adminstyle.css" >

<!--categories-->
<?php include 'database.php'; 
$con=mysqli_connect("localhost","root","","project");
$id=$_GET['id'];
$query="DELETE FROM addproduct WHERE id='$id'";
$data=mysqli_query($con,$query);
if($data){
    ?>
    <script type="text/javascript">
        alert("data deleted sucessfully");
        window.open("http://localhost//project//plant//admin//categories.php","_self")
        </script>
    <?php
}
else{
    ?>
    <script type="text/javascript">
        alert("pleaseb try again");
        </script>
    <?php
    
}
?>

<?php include 'database.php'; 
$con=mysqli_connect("localhost","root","","project");
$id=$_GET['id'];
$query="DELETE FROM register WHERE id='$id'";
$data=mysqli_query($con,$query);
if($data){
    ?>
    <script type="text/javascript">
        alert("data deleted sucessfully");
        window.open("http://localhost/project/plant/admin/user.php","_self")
        </script>
    <?php
}
else{
    ?>
    <script type="text/javascript">
        alert("pleaseb try again");
        </script>
    <?php
    
}
?>

<?php include 'database.php'; 
$con=mysqli_connect("localhost","root","","project");
$id=$_GET['id'];
$query="DELETE FROM newproduct WHERE id='$id'";
$data=mysqli_query($con,$query);
if($data){
    ?>
    <script type="text/javascript">
        alert("data deleted sucessfully");
        window.open("http://localhost//project//plant//admin//product.php","_self")
        </script>
    <?php
}
else{
    ?>
    <script type="text/javascript">
        alert("pleaseb try again");
        </script>
    <?php
    
}
?>


<?php include 'database.php'; 
$con=mysqli_connect("localhost","root","","project");
$id=$_GET['id'];
$query="DELETE FROM orders WHERE id='$id'";
$data=mysqli_query($con,$query);
if($data){
    ?>
    <script type="text/javascript">
        alert("data deleted sucessfully");
        window.open("http://localhost//project//plant//admin//orders.php","_self")
        </script>
    <?php
}
else{
    ?>
    <script type="text/javascript">
        alert("pleaseb try again");
        </script>
    <?php
    
}
?>



<?php include 'database.php'; 
$con=mysqli_connect("localhost","root","","project");
$id=$_GET['id'];
$query="DELETE FROM contact WHERE id='$id'";
$data=mysqli_query($con,$query);
if($data){
    ?>
    <script type="text/javascript">
        alert("data deleted sucessfully");
        window.open("","_self")
        </script>
    <?php
}
else{
    ?>
    <script type="text/javascript">
        alert("pleaseb try again");
        </script>
    <?php
    
}
?>

