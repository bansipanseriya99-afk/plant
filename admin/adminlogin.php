<?php
  $con=mysqli_connect("localhost","root","","project");
  session_start();
    if(isset($_POST['login'])){
      $email=$_POST['email'];
      $password=$_POST['password'];
      $result=mysqli_query($con,"SELECT * FROM register WHERE email='$email' or email='$email'");
      $row=mysqli_fetch_assoc($result);
        if(mysqli_num_rows($result)>0){
          if($password == $row['password']){
            $_SESSION['email']=$row['id'];
            header("location:dashboard.php");
          }
          else{
            echo "<script>alert('password does not match')</script>";
          }
        }
      else{
          echo "<script>alert('not registered')</script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
        <h2>LOGIN</h2>
        <form action="#" method="POST">
            <label for="username">username</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">password</label>
            <input type="password" id="password" name="password" required>

           

            <button type="submit" name="login">login</button>

            <div class="login-link">
                Already have an account? <a href="../reg.php">Log In</a>
            </div>
        </form>
    </div>
    
</body>
</html>

