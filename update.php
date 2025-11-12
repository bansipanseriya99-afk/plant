<?php include 'connection.php'; 
$id=$_GET['id'];
$select="SELECT * FROM register WHERE id='$id'";
$data=mysqli_query($con,$select);
$row=mysqli_fetch_array($data);
?>
<style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .form-container {
            background-color: rgba(220, 214, 214, 0.85);
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(161, 140, 209, 0.5);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #8854d0;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        label {
            font-weight: bold;
            color: #6699cc;
        }
        input {
            padding: 0.75rem;
            border: 1px solid #a18cd1;
            border-radius: 4px;
            background-color: rgba(251, 194, 235, 0.1);
            transition: all 0.3s ease;
        }
        input:focus {
            background-color: rgba(251, 194, 235, 0.2);
            box-shadow: inset 0 2px 4px rgba(161, 140, 209, 0.3);
            outline: none;
            border-color: #8854d0;
        }
        button {
            margin-top: 1rem;
            padding: 0.75rem;
            background-color: #8854d0;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #6699cc;
        }
        .login-link {
            text-align: center;
            margin-top: 1rem;
            padding: 0.5rem;
            background-color: rgba(238, 183, 223, 0.3);
            border-radius: 4px;
        }
        .login-link a {
            color: #8854d0;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link a:hover {
            text-decoration: underline;
        }


    </style>
</head>
<body>
    <div class="form-container">
        <h2>Sign Up</h2>
        <form action="#" method="POST">
            <label for="first-name">username</label>
            <input value="<?php echo $row['username'] ?>" type="text" id="username" name="username" required>

            <label for="password">password</label>
            <input value="<?php echo $row['password'] ?>" type="password" id="password" name="password" required>

            <label for="confirm-password">Confirm Password</label>
            <input value="<?php echo $row['confirmpassword'] ?>" type="password" id="confirmpassword" name="confirmpassword" required>

            <label for="email">Email</label>
            <input value="<?php echo $row['email'] ?>" type="email" id="email" name="email" required>

            <label for="mobile">Mobile No</label>
            <input value="<?php echo $row['phone'] ?>" type="tel" id="phone" name="phone" required>

            <button type="submit" name="submit">update</button>
            <button onclick="window.location.href='view.php';">back</button>

            <div class="login-link">
                Already have an account? <a href="login.php">Log In</a>
            </div>
        </form>
    </div>

            
           

<?php
$con=mysqli_connect("localhost","root","","project");
if(isset($_POST['submit']))
{
	$username = $_POST['username'];
	$password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
	
	$update = "UPDATE  register SET username='$username',password='$password',confirmpassword='$confirmpassword',email='$email',phone='$phone' WHERE id='$id'";
	if(mysqli_query($con,$update))
	{
        echo"data update insert";
        
	}
	else
	{
       echo"please try again";
       
	}
}	
?>

