<?php
include('../config/constants.php');
include('../config/check-login.php');
?>

 <?php
        //check whether submit button is clicked or not
        if(isset($_POST['submit']))
        {
            //echo "clicked";

            //1 get data from form
            
            $id= $_POST['id'];
            $current_password=md5($_POST['current_password']);
            $new_password=md5($_POST['new_password']);
            $confirm_password=md5($_POST['confirm_password']);

            //2 check current id and current password exist or not
            $sql= "SELECT * FROM tbl_rider WHERE id=$id AND password='$current_password'";
            //execute query
            $res=mysqli_query($conn,$sql);

            if($res==true)
            {
                //check data is available or not
            $count=mysqli_num_rows($res);

            if($count==1)
            {
                //user exists and password can be changed
                //echo "user found";
                if($new_password==$confirm_password)
                {
                    //update password
                    $sql2="UPDATE tbl_rider SET
                    password='$new_password'
                    WHERE id=$id
                    ";
                    //execute query
                    $res2 = mysqli_query($conn, $sql2);
                    //check whether query is executed or not
                    if($res2 == true)
                    {
                        //display success msg
                    $_SESSION['changepwd']="Password Changed  Successfully!";
                    header('location:'.SITEURL.'admins/manage-rider.php');
                    }
                    else{
                        //display error msg
                    $_SESSION['changepwd']="Failed to change password.";
                    header('location:'.SITEURL.'admins/manage-rider.php');
                    }
                }
                else{
                    $_SESSION['notmatchpassword']="Password didnot match! Please try again.";
                    header('location:'.SITEURL.'admins/manage-rider.php');
                }
            }
                else
                {
                //user donot exists and redirect
                $_SESSION['notfound']="User Not Found! Please try again.";
                header('location:'.SITEURL.'admins/manage-rider.php');
                }

            
            }

            //3 check newpassword & confirmpassword match or not

            //4 if all conditions are met then change the password

        }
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
    width: 100%;
}
table tr th{
    border-bottom: 1px solid black;
    padding: 1%;
    text-align: left;
}
table tr td{
    padding: 1%;

}
.btn-primary{
    background-color: #1e90ff;
    padding: 1%;
    font-weight: bold;
}
.btn-primary:hover{
    background-color: #3742fa;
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
.btn-danger{
    background-color: #ff6b81;
    padding: 1%;
    font-weight: bold;
}
.btn-danger:hover{
    background-color:#ff4757;
}
.btn-password{
    background-color: #FFDF80 ;
    padding: 1%;
    font-weight: bold;
}
.btn-password:hover{
    background-color: #FFC825 ;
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
                <h1>Update password</h1>
                <br><br>

                <?php
                if(isset($_GET['id']))
                {
                    $id = $_GET['id'];
                }
                ?>

                <form action="" method="POST">
                    <table class="tbl">
                        <tr>
                            <td>Current Password:</td>
                            <td><input type="password" name="current_password" placeholder="Current password"></td>
                        </tr>
                        <tr>
                            <td>New Password:</td>
                            <td><input type="password" name="new_password" placeholder="New password"></td>
                        </tr>
                        <tr>
                            <td>Confirm Password:</td>
                            <td><input type="password" name="confirm_password" placeholder="Confirm password"></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="submit" name="submit" value="Change Password" class="btn-secondary">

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