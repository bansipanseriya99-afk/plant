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

    .bg-inventory { background: linear-gradient(135deg,#009999 60%, #e6e6ff 40%); }
    .bg-active { background: linear-gradient(135deg,#009999 60%, #e6e6ff 40%); }
    .bg-cancel { background: linear-gradient(135deg,#009999 60%, #e6e6ff 40%); }
    .bg-sales { background: linear-gradient(135deg,#009999 60%, #e6e6ff 40%); }
 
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

      <!-- Main Content -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content">
        <h1>Dashboard</h1>
        <!-- Stats Cards -->
        <div class="row mb-4">
          <div class="col-md-3">
            <div class="card stats-card bg-inventory">
            <div class="stat-box">
                    <h3>Total Products</h3>
                    <?php 
                    include('database.php');
                    $qry="SELECT * FROM newproduct";
                    $r=mysqli_query($con,$qry);
                    $number_of_client=mysqli_num_rows($r);
                ?>
                <p><?php echo $number_of_client?></p></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stats-card bg-active">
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
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stats-card bg-cancel">
            <div class="stat-box">
                    <h3>New Orders</h3>
                    
           
                <?php 
                    include('database.php');
                    $qry="SELECT * FROM orders";
                    $r=mysqli_query($con,$qry);
                    $number_of_client=mysqli_num_rows($r);
                ?>
                <p><?php echo $number_of_client?></p>

                    
                </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stats-card bg-sales">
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
            </div>
          </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-inventory">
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
          </div>
        <!-- Chart Section -->
                 </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
