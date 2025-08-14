<?php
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
    height:35%;
    margin-top:0.5%;
    display: inline-block;
    display: flex;
    align-items: center;
    padding:15px;
}
.wrapper h1{
    font-size: 40px;

}
.tbl{
    width: 200%;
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
    color:black;
    background-color: #FFDF80 ;
    padding: 1%;
    font-weight: bold;
}
.btn-password:hover{
    background-color: #FFC825 ;
}
 /* footer */
.footer{
    color:white;
    background-color:#301862;
    padding: 10px 0;
    text-align: center;
}
.footer .develop p{
    color: white;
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
                <h1>Manage Admin</h1>
                <br><br>
                
                <?php
                if(isset($_SESSION['add']))
                {
                    echo $_SESSION['add']; // Displaying session message
                    unset($_SESSION['add']);//Removing session message
                }
                if(isset($_SESSION['delete']))
                {
                    echo $_SESSION['delete']; // Displaying session message
                    unset($_SESSION['delete']);//Removing session message
                }
                if(isset($_SESSION['update']))
                {
                    echo $_SESSION['update']; // Displaying session message
                    unset($_SESSION['update']);//Removing session message
                }
                if(isset($_SESSION['notfound']))
                {
                    echo $_SESSION['notfound']; // Displaying session message
                    unset($_SESSION['notfound']);//Removing session message
                }
                if(isset($_SESSION['notmatchpassword']))
                {
                    echo $_SESSION['notmatchpassword']; // Displaying session message
                    unset($_SESSION['notmatchpassword']);//Removing session message
                }
                if(isset($_SESSION['changepwd']))
                {
                    echo $_SESSION['changepwd']; // Displaying session message
                    unset($_SESSION['changepwd']);//Removing session message
                }
                ?>
                <br><br><br>

                <!-- Button to add admin -->
                <a href="add-admin.php" class="btn-primary">Add Admin</a>
                <br>
                <br><br>


                <table class="tbl">
                    <tr>
                        <th>S.N</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                    //Query to get all admin
                    $sql = "SELECT * FROM tbl_admin";
                    //Execute the query
                    $res = mysqli_query($conn,$sql);
                    //check whether the query executed or not
                    if($res==TRUE)
                    {
                        //COUNT ROWS to check  whether data is present in database or not
                        $count=mysqli_num_rows($res); //Function to get all rows in database

                        $sn=1;//create variable and assign the value
                        //check the number or rows
                        if($count>0 ) 
                        {
                            //we have data in db
                            while($rows =mysqli_fetch_assoc($res))
                            {
                                // using while loop  to fetch each row of data from database
                                //WHIle loop run as long as we have data in database
                                
                                //get individual data
                                $id=$rows['id'];
                                $full_name=$rows['full_name'];
                                $username=$rows['username'];

                                //Displaying Data on webpage table
                                ?>
                                   <tr>
                                      <td><?php echo $sn++;?>.</td>
                                     <td><?php echo $full_name;?></td>
                                     <td><?php echo $username;?></td>
                                    <td>
                                    <a href="<?php echo SITEURL;?>admins/update-password.php?id=<?php echo $id; ?>" class="btn-password">Update Password</a>
                                      <a href="<?php echo SITEURL;?>admins/update-admin.php?id=<?php echo $id; ?>" class="btn-secondary">Update admin</a>
                                      <a href="<?php echo SITEURL;?>admins/delete-admin.php?id=<?php echo $id; ?>" class="btn-danger">Delete admin</a>
                                    </td>
                                    </tr>


                                <?php
                            }
                        }
                        else{
                            //we donot have data in db
                        }
                    }
                    ?>


                    
                </table>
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