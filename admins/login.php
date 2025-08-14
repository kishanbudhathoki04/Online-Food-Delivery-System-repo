<?php
include('../config/constants.php');
if(isset($_POST['submit']))
{
    //process for login
    //1. get data from form
    $username= $_POST['username'];
    $password = md5($_POST['password']);

    //2.SQL to check whether username & pass exist ot not
    $sql="SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'";

    //3.Execute the query
    $res=mysqli_query($conn,$sql);

    //4.count rows to check user exists or not
    $count= mysqli_num_rows($res);
    if($count==1)
    {
         //user available
         $_SESSION['log-in'] = "Login successful !";
         $_SESSION['user'] = $username;
         $_SESSION['aname'] = $username;

         header('location:'.SITEURL.'admins/index.php');

    }
    else
    {
        //user not available
        $_SESSION['log-in'] = "Username or password not match !";
        header('location:'.SITEURL.'admins/login.php');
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
    <style>
        *{
    margin: 0;
    padding: 0;
    font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
}
.success{
    color:white;
}
.container{
    height: 80vh;
    width: 100%;
    padding-top: 10%;
    background-image: linear-gradient(rgba(4,9,30,0.7),rgba(4,9,30,0.7)),url(./photos/brooke-lark-HlNcigvUi4Q-unsplash.jpg);
    background-size: cover;
    background-position: center;
    background-color:Blue;
    position: relative;
    text-align: center;
    color: #fff;
   

    
    
}
.text{
    box-shadow:0 0 20px 0px rgba(0,0,0,0.2);;
    display: inline-block;
    background: transparent;
    position: relative;
    padding: 3% 2% 5% 2% ;
    border-radius: 10%;
    border: 2px solid rgb(156, 156, 156);
    backdrop-filter: blur(10px);

}
.text h1{
    font-size: 50px;
}
.inp1{
    height: 60px;
    padding: 0 15px;
    border: 2px solid white;
    margin-top: 35px;
    background-color:transparent;
    font-size: 30px;
    outline: none;
    border-radius: 20px; 
    color: #fff;
}
.inp1::placeholder{
    position: relative;
    left: 5px;
    color: #fff;
}
.inp2{
    height: 60px;
    padding: 0 15px;
    border: 2px solid white;
    margin: 20px;
    background-color:transparent;
    font-size: 30px;
    outline: none;
    border-radius: 20px;
    color: #fff;
}
.inp2::placeholder{
    position: relative;
    left: 5px;
    color: #fff;
}
.text button{
    height: 60px;
    width: 50%;
    background-color: transparent;
    color: white;
    border: 2px solid white;
    outline: none;
    font-size: 30px;
    margin-top: 5%;
    transition: 0.5s;
    
}
.text button:hover{
    background-color: #f44336;
    border: 2px solid #f44336;
}

    </style>
</head>
<body>
    
    <section class="container">
        <div class="text">
        
            <h1>Admin-Login</h1>
            <?php
                if (isset($_SESSION['log-in'])) {
                echo $_SESSION['log-in'];
                unset($_SESSION['log-in']);
                 
                }
                if(isset($_SESSION['no-login-msg']))
                {
                    echo $_SESSION['no-login-msg']; // Displaying session message
                    unset($_SESSION['no-login-msg']);//Removing session message
                }
                
            ?>

            
            <br><br><br>
            <form action="" method="POST">    
            <input class="inp1" type="text" name="username" placeholder="Username"><br>
            <input class="inp2" type="password" name="password" placeholder="Password"><br>
            <button type="submit" value="login" name="submit">Login</button>
        </form>
        </div>
       
    </section>
</body>
</html>