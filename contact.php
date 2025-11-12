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

            <h2>Contect-Us</h2>
            <p>Our team of Customer Care ninjas is ready to hear from you.</p>
            <a style="width:6px;height:2px;color:black;" href="index.php">home</a>/<a style="width:6px;height:2px;color:black;" href="contact.php">contact</a>
        </section>
        </main>
        <!--contect state-->
     <div class="h-text">
        <h2>Contect-Us</h2>
    </div>
                        
    <section>
        <div class="container">
        <!-- Contact Information Section -->
        <div class="contact-info">
        <div class="info-item" >

            <i class="icon-location"><img src="core-img/location.png"></i>
            <h3>Our Office Address</h3>
            <p>TGB,hariom nagar,
            society,<br/>adajan gam,atman park,
            L.P.savani,<br/>surat,Gujarat395009<br/>+91 8154094622</a></p>
        </div>
        <div class="info-item">
            <i class="icon-location"><img src="core-img/a.png"></i>
            <h3>General Enquiries</h3>
            <p>websupport@justdial.com</p>
        </div>
        <div class="info-item">
            <i class="icon-location"><img src="core-img/b.png"></i>
            <h3>Call Us</h3>
            <p>+91-8154094622</p>
        </div>
            <div class="info-item">
                <i class="icon-location"><img src="core-img/c.png"></i>
                <h3>Our Timings</h3>
                <p>Mon - Sun: 10:00 AM - 07:00 PM</p>
        </div>
    </div>   
                        

    <div class="contact-form">
        <form id="contactForm" method="POST" >
        <?php include 'connection.php';
$con=mysqli_connect("localhost","root","","project");
if(isset($_POST['submit']))
{
	$fullname = $_POST['fullname'];
	$email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $msg = $_POST['msg'];

    $sql = "insert into contact(fullname,email,mobile,msg) values('$fullname','$email','$mobile','$msg')";
    if(mysqli_query($con,$sql))
	{
        echo"record inserted suceesfully";
          
	}
	else 
	{
       echo"record not inserted";
	}
}	
?> 
                <input type="text" id="name" name="fullname" placeholder="Full Name" required>
                <input type="email" id="email" name="email" placeholder="Email ID" required>
                <input  type="tel" id="phone" name="mobile" placeholder="Mobile Number"  required>
                <textarea id="msg" name="msg" placeholder="Message" required></textarea>
                <button type="submit" name="submit">Submit</button>

            </form>
        </div>
    </div>   
                        </section>
                        <!--contect end-->


        
                        <?php include 'footer.php';?>
    
        

    <!--script state-->
   <script src="js/owl.carousel.min.js"></script>
   <script src="js/fontawesome.min.js"></script>
   <script src="js/jquery-2.2.4.min.js"></script>
   
   
    
    <script src="js/script.js"></script>
 <!--script end-->    
</body>
</html>