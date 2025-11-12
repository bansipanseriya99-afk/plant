<?php include 'connection.php'; 
$con=mysqli_connect("localhost","root","","project");
$id=$_GET['id'];
$query="DELETE FROM register WHERE id='$id'";
$data=mysqli_query($con,$query);
if($data){
    ?>
    <script type="text/javascript">
        alert("data deleted sucessfully");
        window.open("http://localhost//project//plant//view.php","_self")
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


<?php include 'connection.php'; 
$con=mysqli_connect("localhost","root","","project");
$id=$_GET['id'];
$query="DELETE FROM addproduct WHERE id='$id'";
$data=mysqli_query($con,$query);
if($data){
    ?>
    <script type="text/javascript">
        alert("data deleted sucessfully");
        window.open("http://localhost//project//plant//view.php","_self")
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