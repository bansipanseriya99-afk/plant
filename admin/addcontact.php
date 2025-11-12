
<?php include 'database.php'; 
$id=$_GET['id'];
$select="SELECT * FROM contact WHERE id='$id'";
$data=mysqli_query($con,$select);
$row=mysqli_fetch_array($data);
?>
<link rel="stylesheet" href="../css/bootstrap.min.css" >
<link rel="stylesheet" href="adminstyle.css" >

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles.css">
    <link href="../js/bootstrap.min.css" rel="stylesheet"> 
</head>
<body>
  
        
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
<?php 
$con=mysqli_connect("localhost","root","","project");
if(isset($_POST['submit']))
{
	$fullname = $_POST['fullname'];
	$email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $msg = $_POST['msg'];

    $update = "UPDATE  contact SET fullname='$fullname',email='$email',mobile='$mobile',msg='$msg' WHERE id='$id'";
    if(mysqli_query($con,$update))
	{
        header('location:contact.php');
        echo"";
          
	}
	else 
	{
       echo"record not inserted";
	}
}	
?> 
                <input value="<?php echo $row['fullname'] ?>" type="text" id="name" name="fullname" placeholder="Full Name" required>
                <input value="<?php echo $row['email'] ?>" type="email" id="email" name="email" placeholder="Email ID" required>
                <input value="<?php echo $row['mobile'] ?>"  type="tel" id="mobile" name="mobile" placeholder="Mobile Number"  required>
                <input value="<?php echo $row['msg'] ?>"  type="text" name="msg" placeholder="Message" required></textarea>
                <button type="submit"  name="submit">Submit</button>

            </form>
        </div>
    </div>   
                        </section>
                        <!--contect end-->


        
    
        

    <!--script state-->
   <script src="js/owl.carousel.min.js"></script>
   <script src="js/fontawesome.min.js"></script>
   <script src="js/jquery-2.2.4.min.js"></script>
   
   
    
    <script src="js/script.js"></script>
 <!--script end-->    
</body>
</html>
