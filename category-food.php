<?php
include("connection.php");
include('login-check.php');
?>
<?php
//check whether id is passed or not
if(isset($_GET['category_id']))
{
    
    //category id is set and get the id
    $category_id= $_GET['category_id'];
    //get category title based on category id
    $sql= "SELECT title FROM tbl_category WHERE id=$category_id";
    //execute the query
    $res= mysqli_query($conn, $sql);
    //get the value from database
    $row= mysqli_fetch_assoc($res);
    //get the title
    $category_title= $row['title'];
}
else
{
    echo"no";
    //category not passed,redirect to home page
    header('location:'.SITEURL.'Project.php');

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
            min-height: 90vh;
            max-height: auto;
            width: 100%;
            background-color: #301862;
            position:relative;
        
        }
        /* nav bar home*/
        nav{
            display: flex;
            margin-bottom: 0.5%;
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
            position: relative;
            padding:0;
            margin:0;
            
        }
        ul li ul.dropdown{
            width: 100%;
            position: absolute;
            display: none;
            z-index: 999;
            
        }
        ul li:hover ul.dropdown{
            display: block;
            text-align:center;
            
            
            
        }
        .welc{
            font-family: 'Times New Roman', Times, serif;
            font-size: 40px;
            color: #fff;
        }
        /* for title */
        .title{
            color:white;
            font-size: 30px;
            text-align: center;
            background-color: #301862;
        }
        /* for cards */
        .text-white{
            color: white;
        }
        a{
            color:white;
        }
        .text-center{
            text-align: center;
        }
        .text-size{
            font-size:40px;
        }

        .food{
            background-color: #301862;
        }
        .container h2{
            text-align: center;
            color: white;
            font-size: 50px;
            margin-bottom: 2%;
        }
        .food-menu{
            border: 1px solid black;
            width: 45%;
            margin-left: 2%;
            margin-bottom: 2%;
            float: left;
            padding: 1%;
            background-color: white;
            border-radius: 10px;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        .btn-primary{
            padding: 1%;
            border: none;
            font-size: 20px;
            cursor: pointer;
            background-color: #f53325;
            color: white;
            border-radius: 5px;

        }
        .btn-primary:hover{
            background-color: #c70000;;
            transition: 0.5s;
        }
        a{
            text-decoration: none;
        }
        .food-menu-img{
            width: 20%;
            float: left;
        
        }
        .img-responsive{
            width: 100%;
            border-radius: 5px;
        }
        .food-menu-desc{
            width: 70%;
            float: left;
            margin-left: 8%;
        }
        .food-price{
            font-size: 20px;
            margin: 2% 0;
        }
        .food-detail{
            font-size: 23px;
            color: #777;
        }
        /* Footer */
        .footer{
            background-color: white;
            padding: 10px 0;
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
        a{
            text-decoration: none;
            color: #fff;
        }
    </style>
</head>
<body>
<section class="container-box">
        <nav>
            <a href="Project.html"><img src="./photos/run-chef-logo-fast-food-design-concept-templ-vector-20704501-removebg-preview.png" alt=""></a>
            <p class="welc">Welcome,<?php echo $_SESSION['name'] ?></p>
            <div class="nav-links">
                <ul>
                <li><a href="<?php echo SITEURL;?>Project.php">Home</a></li>
                    <li><a href="<?php echo SITEURL;?>categories.php">Categories</a></li>
                    <li><a href="<?php echo SITEURL;?>foods.php">Foods</a></li>
                    <li>
                        <a href="<?php echo SITEURL;?>order.php">Order</a>
                        <ul class="dropdown">
                            <li><a href="my-order.php">My Orders</a></li>
                        </ul>
                    </li>
                    <button class="btn-logout"><a href="<?php echo SITEURL;?>logout.php">Logout</a></button>
                </ul>
            </div>
        </nav>

<section class="title">
    <div class=title-h2>
    <h2>Your search based on <a href="">"<?php echo $category_title;?>"</a></h2>
    </div>
</section>


<section class="food">
    <div class="container">
        <br><br>
        <h2>Food menu</h2>
        <?php
        //create sql query to get food based on selected category
        $sql2= "SELECT * FROM tbl_food WHERE category_id=$category_id";

        //execute the query
        $res2= mysqli_query($conn,$sql2);

        //count the rows
        $count2= mysqli_num_rows($res2);
        //check whether food is available or not
        if($count2>0)
        {
            //food is available
            while($row2=mysqli_fetch_assoc($res2))
            {
                $id= $row2['id'];
                $title= $row2['title'];
                $price= $row2['price'];
                $description= $row2['description'];
                $image_name= $row2['image_name'];

                ?>

                    <div class="food-menu">
                            <div class="food-menu-img">

                <?php

                                    //check whether image available or not
                                    if($image_name=="")
                                    {
                                        //image not available
                                        echo"Image not available";
                                    }
                                    else
                                    {
                                        //image available
                                ?>
                                    <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt=" Chicken Pizza" class="img-responsive">

                                <?php
                                    }
                                ?>

                                </div>
                                <div class="food-menu-desc">
                                    <h1><?php echo $title; ?></h1>
                                    <p class="food-price">Rs.<?php echo $price; ?></p>
                                    <p class="food-detail"><?php echo $description?></p>
                                    <br>
                                    <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>" class="btn-primary">Order now</a>
                                </div>

                            </div>


                        <?php
                    }
                }
                else
                {
                    //food is not available
                    echo"<div class='text-white text-center text-size'>Food not Available!!!</div>";
                }
                ?>

                        
                <div class="clearfix"></div>
                  </div>

</section>
</section>
<section class="footer">
    <div class="develop">
        <h3>Developed by Kishan & Salina</h3>
        <p>©2024 Fastt Food Delivery,Ltd.All Rights Reserved.<br>Do not copy or misuse the design without authority of developers.</p>
    </div>


</section>


    
</body>
</html>