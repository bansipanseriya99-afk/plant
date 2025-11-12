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
       
            <h1 class="fade-out">Welcome to Plant Nutrients</h1>
            <br/>
            
            <p>Your one-stop source for all information on plant nutrients.</p>
            <button class="click"  >Learn More</button>
        </section>
        </main>
        <!--home end-->
        <!--categories stat-->
        <div class="h-text" ><h2>Categories</h2></div>
        <section class="products" action="add.php" >
            
            <div class="product">
                <img src="bg-img/1.jpg" class="border border-success" alt="Product 1">
                <h2>Succulents</h2>
                <p>Buy the largest collection of cactus and succulents plants online. Our cactus and succulent plants are a true delight for the cactus plants collectors</p>
              

            </div>
            
            <div class="product">
                <img src="bg-img/2.jpg" class="border border-success" alt="Product 2">
                <h2>Bonsai Plants</h2>
                <p>Browse from a wide variety of bonsai plants which purify the air around you and creates a positive environment.                                          
                </p>
                <br/>
            
                
            </div>
            <div class="product">
                <img src="bg-img/3.jpg" class="border border-success" alt="Product 2">
                <h2>Flowering Plants</h2>
                <p>Buy flowering plants, largest online nursery for flowering plants including all flowering plants, lilies n bulbous plants, orchids, plumeria plants.
                </p>
                <p></p>
            
            </div>
            <div class="product">
                <img src="bg-img/4.jpg" class="border border-success" alt="Product 2">
                <h2>Creepers</h2>
                <p>Opt for climbing plants as they add color to dull fences, walls or trellises, we are offering online services for buying climbers and creeper plants.</p>
                <p></p>
           
            </div>
            
               </section>   
               <br/>
               <!--categories end-->
               <!--services stat-->
               <section class="products">
               <div class="h-text"><h2>Services</h2></div></section>
               <section class="products">
               
                   <div class="product">
                       <img src="bg-img/l.png" alt="Product 1">
                       <h2>Plant Supplying Services</h2>
                       <p>Our skilled and experienced team offers a wide range of plants and saplings to our reputed clients as per their requirements and at affordable rates.</p>
                       
                       
                   </div>
                   
                   <div class="product">
                    
                       <img src="bg-img/k.png" alt="Product 2">
                       <h2>Nursery Services</h2>
                       <p>Using the vast industrial knowledge, which we have amassed over the years, we constantly provide various nursery services to our clients as and when requested.
                       </p>
                       
                       
                   </div>
                   <div class="product">
                       <img src="bg-img/j.png" alt="Product 2">
                       <h2>Landscape Design</h2>
                       <p>Looking for beautiful landscape ideas? Count on our plants, garden flowers to be healthy and thriving. We bring you stunning examples of garden design from properties around the world.
                       </p>
                       <p></p>
                       
                   </div>
                   <div class="product">
                       <img src="bg-img/p.png" alt="Product 2">
                       <h2>Garden Maintenance</h2>
                       <p>Create the perfect background for your life to happen with the perfect selection of houseplants, home decor, home fragrance and gift items for everyone you know.
                       </p>
                       <p></p>
                       
                   </div>
                   </section>
                   <!--services end-->
                   <!--featured plant stat-->
                   <div class="h-text"><h2>Featured Plants</h2></div> 
               <section class="price">
               
                <div class="price">
                    
                    <img  src="bg-img/bg15.jpg" alt="Price 1">
                    <h2>Snake Plant</h2>                   
                    <p>₹350.00</p>
                    <button class="btn btn-light"  >Add to Cart</button>
                </div>
                
                <div class="price" a href="#">
                    <img src="bg-img/bg16.jpg" alt="Price 2">
                    <h2>Ficus Bonsai Plant</h2>                   
                    <p>₹999.00</p>
                    <button class="btn btn-light" >Add to Cart</button>
                </div>
                <div class="price">
                    <img src="bg-img/bg17.jpg" alt="Price 2">
                    <h2>Calathea Sanderiana Plant</h2>                   
                    <p>₹700.00</p>
                    <button class="btn btn-light" >Add to Cart</button>
                </div>
                <div class="price">
                    <img src="bg-img/bg18.jpg" alt="Price 2">
                    <h2>Philodendron Pluto Golden Plant</h2>                  
                    <p>₹2,249.00</p>
                    <button class="btn btn-light" >Add to Cart</button>
                </div>
                <div class="price">
                    <img src="bg-img/bg19.jpg" alt="Price 2">
                    <h2>Aloe Vera Plant-Medium</h2>                   
                    <p>₹950.00</p>
                    <button class="btn btn-light">Add to Cart</button>
                </div>
               
                </section>
                <!--featured plant end-->
                <!--about stat-->
                <section class="about-us">
                
                    <div class="about">
                        <img src="bg-img/about.png" alt="about" class="pic" action="#">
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
                    <!--gallery stat-->
                    <section>
                        <div class="text-1"></div><h2>Gallery</h2></div>
                        <div class="gallery">
                            <div class="gallery-item">
                                <img src="bg-img/18.jpg" alt="Image 1">
                            </div>
                            <div class="gallery-item">
                                <img src="bg-img/19.jpg" alt="Image 2">
                            </div>
                            <div class="gallery-item">
                                <img src="bg-img/20.jpg" alt="Image 3">
                            </div>
                          
                        
                            <div class="gallery-item">
                                <img src="bg-img/21.jpg" alt="Image 8">
                            </div>
                            <div class="gallery-item">
                                <img src="bg-img/22.jpg" alt="Image 5">
                            </div>
                            <div class="gallery-item">
                                <img src="bg-img/23.jpg" alt="Image 6">
                            </div>
                        </div>
                        </section>
                        <!--gallery end-->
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
     <!--contect stat-->
     <div class="h-text">
        <h2>Contect-Us</h2>
    </div>
                        
    <section>
        <div class="container">
        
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
                        
<!-- Contact Form Section -->
    <div class="contact-form">
        <form id="contactForm" method="POST">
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
                <input type="text" id="name" name="name" placeholder="Full Name" required>
                <input type="email" id="email" name="email" placeholder="Email ID" required>
                <input type="tel" id="phone" name="phone" placeholder="Mobile Number" required>
                <textarea id="message" name="message" placeholder="Message" required></textarea>
                <button type="submit">Submit</button>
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