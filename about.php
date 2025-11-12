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
       
            <h2>About-Us</h2>
            <p></p>
            <a style="width:6px;height:2px;color:black;" href="index.php">home</a>/<a style="width:6px;height:2px;color:black;" href="about.php">about</a>
        </section>
        </main>
        <!--services-->
        <div class="h-text"><h2>About-Us</h2>
    <h5>We are leading in the plants service fields.</h5></div> 
<section class="services">
    <div class="service-card">
        <img src="core-img/b1.png" alt="Quality Products Icon">
        <h3>Quality Products</h3>
        <p>Intiam eu sagittis est, at commodo lacin libero. Praesent dignissim sed odio vel aliquam manta lagorn.</p>
    </div>
    <div class="service-card">
        <img src="core-img/b1.png" alt="Perfect Service Icon">
        <h3>Perfect Service</h3>
        <p>Intiam eu sagittis est, at commodo lacin libero. Praesent dignissim sed odio vel aliquam manta lagorn.</p>
    </div>
    <div class="service-card">
        <img src="core-img/b3.png" alt="100% Natural Icon">
        <h3>100% Natural</h3>
        <p>Intiam eu sagittis est, at commodo lacin libero. Praesent dignissim sed odio vel aliquam manta lagorn.</p>
    </div>
    
</section>
        <!--about stat-->
        
        <section class="about-us">
                
                <div class="about">
                    <img src="bg-img/about.png" alt="about" class="pic">
                    <div class="text">
                    <div class="text" ><h2>About-us</h2></div>
                    <h5>Plant Supplying Services</h5>
                    <p>We, dummy company, situated at area, city, state, aim to promote environmental sustainability and make our country pollution-free and encourage our customers to purchase more plants to be one with nature. We aim at building an excellent reputation and growing our business by selling beautiful plants that you can decorate your home or veranda with. Greenery is the best form of decoration and we thus have plenty of scented and wonderful plants to choose from. </p>
                    <div class="data">
                        <a href="#" class="hire">Hire Me</a>
                    </div>
                </div>
                </div>
                </section>
                <!--about end-->
                <!--review stat-->
                <section>
                            <div class="testimonials-container">
                            <h1>Testimonials</h1>
                            <div class="slider">
                            <div class="slide">
                                <img src="bg-img/13.jpg" alt="Testimonial 1">
                                <p>"Recently I have renovated my home. I wanted some plants to make it look more vibrant. One of my friends recommended them to me. They are literally the best in terms of customer service!."</p>
                                <p>— Mr. Nick Jonas</p>
                            </div>
                            <div class="slide">
                                <img src="bg-img/14.jpg" alt="Testimonial 2">
                                <p>"They offer a wide range of fresh planst and sapplings at affordable rates."</p>
                                <p>— Jane Smith</p>
                            </div>
                            <div class="slide">
                                <img src="bg-img/15.jpg" alt="Testimonial 3">
                                <p>"Their staff is professionally trained. They provide you with different and unique landscape design ideas."</p>
                                <p>— Bob Johnson</p>
                            </div>
                            </div>
                            <div class="dots">
                                <span class="dot active"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                            </div>
                            </div>
                        </section>
                        <!--review end-->

                        <?php include 'footer.php';?>
    
        

    <!--script state-->
   <script src="js/owl.carousel.min.js"></script>
   <script src="js/fontawesome.min.js"></script>
   <script src="js/jquery-2.2.4.min.js"></script>
   
   
    
    <script src="js/script.js"></script>
 <!--script end-->    
</body>
</html>