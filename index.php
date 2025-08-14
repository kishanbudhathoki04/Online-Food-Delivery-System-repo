<?php
include("connection.php");
if(isset($_POST['submit']))
{
    //process for login
    //1. get data from form
    $username= $_POST['username'];
    $password = md5($_POST['password']);

    //2.SQL to check whether username & pass exist ot not
    $sql="SELECT * FROM users WHERE username='$username' AND password='$password'";

    //3.Execute the query
    $res=mysqli_query($conn,$sql);

    //4.count rows to check user exists or not
    $count= mysqli_num_rows($res);
    if($count==1)
    {
         //user available
         $_SESSION['log-in'] = "Login successful !";
         $_SESSION['usr'] = $username;
         $_SESSION['name']=$username;

          // Add this line to store username in database
          $_SESSION['username'] = $username;

         header('location:'.SITEURL.'project.php');

    }
    else
    {
        //user not available
        $_SESSION['log-in'] = "Username or password not match !";
        header('location:'.SITEURL.'index.php');
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <form action="" method="post">
    <section class="container">
        <div class="text">
            <h1>Login</h1>
            
            <?php
              if (isset($_SESSION['log-in'])) 
              {
                echo $_SESSION['log-in'];
                unset($_SESSION['log-in']);
                 
                }
                if(isset($_SESSION['nologinmsg']))
                {
                    echo $_SESSION['nologinmsg']; // Displaying session message
                    unset($_SESSION['nologinmsg']);//Removing session message
                }
                
                 if(isset($_SESSION['exist']))
                {
                    echo $_SESSION['exist']; // Displaying session message
                    unset($_SESSION['exist']);//Removing session message
                }
                if(isset($_SESSION['register']))
                {
                    echo $_SESSION['register']; // Displaying session message
                    unset($_SESSION['register']);//Removing session message
                }
                ?>
            
            <br><br><br>
            <input class="inp1" type="text" name="username" placeholder="Username"><br>
            <input class="inp2" type="password" name="password" placeholder="Password"><br>
            <button type="submit" value="login" name="submit">Login</button>
            <p>Not a member?</p>
            <a href="registration.php" class="register">Register here.</a>
        </div>
    </section>
 </form>
    
</body>
</html>