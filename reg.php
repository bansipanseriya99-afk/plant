<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
	<link rel="stylesheet" href="css/bootstrap.min.css" >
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
            max-width: 450px;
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
    <script>
        function regvalidateForm() {
  let username = document.forms["myForm"]["username"].value;
  let password = document.forms["myForm"]["password"].value;
  let confirmpassword = document.forms["myForm"]["confirmpassword"].value;
  let email = document.forms["myForm"]["email"].value;
  let phone = document.forms["myForm"]["phone"].value;


  if (username == "") {
    alert("username must be filled out");
    return false;
  }
  if (password == "") {
    alert("password must be filled out");
    return false;
  }
  if (password !== confirmpassword) {
    alert("password does not match");
    return false;
  }
  
  if (email == "") {
    alert("email must be filled out");
    return false;
  }
  if (phone == "") {
    alert("phone must be filled out");
    return false;
  }
}
    </script>
</head>
<body>
    <div class="form-container">
<?php
$con=mysqli_connect("localhost","root","","project");
if(isset($_POST['submit']))
{
	$username = $_POST['username'];
	$password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "insert into register(username,password,confirmpassword,email,phone)values('$username','$password','$confirmpassword','$email','$phone')";
    if(mysqli_query($con,$sql))
	{
        echo"record inserted suceesfully";
        header ("location:login.php");    
	}
	else 
	{
       echo"Record not inserted";
	}                                       
}	
?>

        <h2>Sign Up</h2>
        <form name="myForm" action="" onsubmit="return regvalidateForm()" method="POST">
            <label for="username">username</label>
            <input type="text" id="username" name="username" >

            <label for="password">password</label>
            <input type="password" id="password" name="password" >

            <label for="confirm-password">Confirm Password</label>
            <input type="password" id="confirmpassword" name="confirmpassword" >

            <label for="email">Email</label>
            <input type="email" id="email" name="email" >

            <label for="mobile">Mobile No</label>
            <input type="tel" id="phone" name="phone" >

            <button type="submit" name="submit">sign up</button>

            <div class="login-link">
                Already have an account? <a href="#">Log In</a>
            </div>
        </form>
    </div>

</body>
</html>