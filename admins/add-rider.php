<?php
ob_start();
include('../config/constants.php');
include('../config/check-login.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }
        .container-box{
            height: auto;
            width: 100%;
            background-color: #301862;
            position:relative;
        
        }
        /* nav bar home*/
        nav{
            display: flex;
            padding: 2%;
            justify-content: space-between;
            align-items: center;
            padding-top: 0%;
        }
        nav img{
            width: 250px;
            
        }
        .nav-links{
            flex: 1;
            text-align: right;
            
        }
        .nav-links ul li{
        list-style: none;
        display: inline-block;
        padding: 8px 12px;  
        position: relative;
        }
        .nav-links ul li a{
            color: #fff;
            text-decoration: none;
            font-size: 30px;

        }
        .nav-links ul li::after{
            content: '';
            width: 0%;
            height: 2px;
            background: #f44336;
            display: block;
            margin: auto;
            transition: 0.5s;
        }
        .nav-links ul li:hover::after{
            width: 100%;
        }
        ul li ul.dropdown li{
            display: block;
        }
        ul li ul.dropdown{
            width: 100%;
            position: absolute;
            display: none;
            z-index: 999;
        }
        ul li:hover ul.dropdown{
            display: block;
            text-align: center;
        }
        .welc{
            font-family: 'Times New Roman', Times, serif;
            font-size: 40px;
            color: #fff;
        }
        /* mId section */
        .head{
            text-align: center;
            color: white;
            font-size: 30px;
        }
        /* main sec */
        .main{
            background-color: #fff;
            display: inline-block;
            display: flex;
            align-items: center;
        }
        .cards{
            display: inline-block;
            width: 15%;
            margin: 45px;
            background-color: #fff;
            border-radius: 10px; 
            
        }
        .image img{
            width: 100%;
            border-top-right-radius: 10px;
            border-top-left-radius: 10px;

        }
        .admin {
            text-align: center;
            padding: 5px;
        }
        .button{
            text-align: center;
            background-color:  #301862;
            border: 2px solid #F7691C ;
            font-size: 30px;
            text-decoration: none;
            padding: 5px;
            border-radius: 5px;

        }
        .btn{
            text-align: center;
            margin-left:18%;
            padding:5%;
            
        }
        a{
            text-decoration: none;
            color: white;
        }
        /* For admins table */
        .function{
            background-color:white;
            height:auto;
            margin-top:0.5%;
            display: inline-block;
            display: flex;
            padding:15px;
            
        }
        .wrapper h1{
            font-size: 40px;


        }
        .tbl{
            width: 150%;
        }
        .btn-secondary{
            background-color: #7bed9f;
            padding: 1%;
            color: black;
            font-weight: bold;
        }
        .btn-secondary:hover{
            background-color:#2ed573;
        }
        /* footer */
        .footer{
            padding: 10px 0;
            background-color:#E5E5E5 ;
            text-align: center;
        }
        .footer .develop p{
            color: #777;
        }    
        .btn-logout{
            background-color: #ff6b81;
            padding: 1%;
            font-size:20px;
            border-radius:10px;
            font-weight: bold;
        }
        .btn-logout:hover{
            background-color:#ff4757;
        }
    </style>
</head>
<body>
    <section class="container-box">
        <nav>
            <a href=""><img src="./photos/run-chef-logo-fast-food-design-concept-templ-vector-20704501-removebg-preview.png" alt=""></a>
            <p class="welc">Welcome,<?php echo $_SESSION['aname'] ?></p>
            <div class="nav-links">
                <ul>
                <li><a href="index.php">Dashboard</a></li> 
                <button class="btn-logout"><a href="logout.php">Logout</a></button>
                </ul>
            </div>
        </nav>

    

        <div class="head">
            <h3>Manage details</h3>
        </div>

        <div class="main">
            
            <div class="btn">
                <button class="button"><a href="manage-food.php">Manage food</a></button>
                <button class="button"><a href="manage-category.php">Manage Category</a></button>
                <button class="button"><a href="manage-order.php">Manage Orders</a></button>
                <button class="button"><a href="manage-rider.php">Manage rider</a></button>
                <button class="button"><a href="manage-admin.php">Manage Admin</a></button>
            </div>
            
            
        </div>

        <div class="function">
            <div class="wrapper">
                <h1>Add Rider</h1>
                <br><br>
                <?php
               if(isset($_SESSION['add']))
               {
                   echo $_SESSION['add']; // Displaying session message
                   unset($_SESSION['add']);//Removing session message
               }
               ?>
                <br><br>
                <form action="" method="POST">

                    <table class="tbl">
                        <tr>
                            <td>Full Name</td>
                            <td><input type="text" name="full_name" placeholder="Enter your name"></td>
                        </tr>

                        <tr>
                            <td>Username</td>
                            <td><input type="text" name="username" placeholder="Enter your Username"></td>
                        </tr>

                        <tr>
                            <td>Password</td>
                            <td><input type="password" name="password" placeholder="Enter your password"></td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <input type="submit" name="submit" value="Add Rider" class="btn-secondary">

                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </section>
    <section class="footer">
        <div class="develop">
            <h3>Developed by Kishan & Salina</h3>
            <p>©2024 Fastt Food Delivery,Ltd.All Rights Reserved.<br>Do not copy or misuse the design without authority of developers.</p>
        </div>
    </section>

</body>
</html>

<?php
if(isset($_POST['submit']))
{
    $full_name=$_POST["full_name"];
    $username=$_POST["username"];
    $password=md5($_POST["password"]) ;  //encrypt password using md5 function

    // sql query for database
    $sql="INSERT INTO tbl_rider SET
    full_name='$full_name',
    username='$username',
    password='$password'
    ";
    
    //   execution queryand saving data in database
    $res=mysqli_query($conn,$sql) or die(my_sqli_error());
    // check (query executed)data is inserted or not
    if($res==TRUE)
    {
        // echo "Data inserted";
        $_SESSION['add']="Rider added succesfully";
        // redirect page
        header('Location:' . SITEURL . 'admins/manage-rider.php');



}
else{
    // echo "Data not inserted";
    $_SESSION['add']="Failed to add rider";
    // redirect page
    header('Location: ' . SITEURL . 'admins/add-rider.php');
}
}

?>