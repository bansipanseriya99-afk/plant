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
    <title>Plant Nutrients Admin Panel</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css" >
    <link rel="stylesheet" href="adminstyle.css" >
</head>
<body>
    <div class="admin-panel" >
        <!-- Sidebar Navigation -->
        <aside class="sidebar" class="nav nav-pills flex-column">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="product.php">products</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="user.php">Users</a></li>
            ----------------------------------
                <li><a href="logout.php">LOGOUT</a></li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <main class="content">
            <!-- Header -->
            <header class="header">
                <h1>Dashboard</h1>
                <p></p>
            </header>

            <!-- Stats Section -->
            <section class="stats">
                <div class="stat-box">
                    <h3>Total Products</h3>
                    <?php 
                    include('database.php');
                    $qry="SELECT * FROM newproduct";
                    $r=mysqli_query($con,$qry);
                    $number_of_client=mysqli_num_rows($r);
                ?>
                <p><?php echo $number_of_client?></p>
                </div>
                <br/>
                <div class="stat-box">
                    <h3>Total Categories</h3>
                    <?php 
                    include('database.php');
                    $qry="SELECT * FROM addproduct";
                    $r=mysqli_query($con,$qry);
                    $number_of_client=mysqli_num_rows($r);
                ?>
                <p><?php echo $number_of_client?></p>
                </div>
                <div class="stat-box">
                    <h3>New Orders</h3>
                    
            <span class="ms-3">
                <?php 
                    include('database.php');
                    $qry="SELECT * FROM orders";
                    $r=mysqli_query($con,$qry);
                    $number_of_client=mysqli_num_rows($r);
                ?>
                <p><?php echo $number_of_client?></p>
            
            
            </span>

                    
                </div>
                
                <div class="stat-box">
                    <h3>Contact</h3>
                    <?php 
                    include('database.php');
                    $qry="SELECT * FROM contact";
                    $r=mysqli_query($con,$qry);
                    $number_of_client=mysqli_num_rows($r);
                ?>
                <p><?php echo $number_of_client?></p>
                </div>
</br>
                <div class="stat-box">
                    <h3>Total Users</h3>
                    <?php 
                    include('database.php');
                    $qry="SELECT * FROM register";
                    $r=mysqli_query($con,$qry);
                    $number_of_client=mysqli_num_rows($r);
                ?>
                <p><?php echo $number_of_client?></p>
                </div>
            </section>

            <!-- Management Sections -->
            

           
        </main>
    </div>
        <!--script state-->
   <script src="../js/owl.carousel.min.js"></script>
   <script src="../js/fontawesome.min.js"></script>
   <script src="../js/jquery-2.2.4.min.js"></script>
    <script src="../js/script.js"></script>
 <!--script end-->   
</body>
</html>
