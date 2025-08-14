<?php
include("connection.php");
include('login-check.php');  // Check if user is logged in or not. If not, redirect to login page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/fontawesome.min.css" integrity="sha384-BY+fdrpOd3gfeRvTSMT+VUZmA728cfF9Z2G42xpaRkUGu2i3DyzpTURDo5A6CaLK" crossorigin="anonymous">
    <style>
            *{
            margin: 0;
            padding: 0;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            
        }
        .header{
            height: 100vh;
            width: 100%;
            background-color: #301862;
            background-size: cover;
            background-position: center;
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
        .wel{
            font-family: 'Times New Roman', Times, serif;
            font-size: 40px;
            color: white;
        }
        /* for cards */
        .text-center{
            text-align: center;
        }

        .food{
            background-color: #301826;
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
        /* for categories */
        .containers{
            color: white;
            padding:1%;
            background-color: #301862; 
            text-align: center;

        }
        .containers h2{
            font-size: 40px;
            
        }
        .box{
            margin-top: 2%;
            border: 1px solid black;
            width: 28%;
            float: left;
            border: none;
            margin-left: 4%;
            
        }
        .box img{
            width: 100%;
            border-radius: 5px;
            
        }
        .float-container{
            position: relative;
        }
        .float-text{
            position: absolute;
            bottom: 20%;
            left: 40%;
            font-size: 40px;
            color: whitesmoke;
            cursor: pointer;
            
        }

        /* footer */
        .footer{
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
    <section class="header">
        <nav>
            <a href="Project.html"><img src="./photos/run-chef-logo-fast-food-design-concept-templ-vector-20704501-removebg-preview.png" alt=""></a>
            <p class="wel">Welcome,<?php echo $_SESSION['name'] ?></p>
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
        <section class="categories">
        <div class="containers">
                <h2 class="text-center">Categories</h2>
                <?php
                //create sql query to display categoty from database
                $sql="SELECT * FROM tbl_category WHERE active='Yes'";
                //execute the query
                $res=mysqli_query($conn,$sql);
                //count rows to check whether the category is available or not
                $count=mysqli_num_rows($res);

                if($count>0)
                {
                    //categories available
                    while($row=mysqli_fetch_assoc($res))
                    {
                        //Get the values like title,id,image_name
                        $id=$row['id'];
                        $title=$row['title'];
                        $image_name=$row['image_name'];
                        ?>
                        <a href="<?php echo SITEURL; ?>category-food.php?category_id=<?php echo $id; ?>">
                            <div class="box float-container">
                                <?php 
                                //check whether image is available or not
                                if($image_name=="")
                                {
                                    //Display message
                                    echo "Image not Available";
                                }
                                else
                                {
                                    //image available
                                    ?>
                                    <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="Pizza" class="img">

                                    <?php
                                }
                                ?>
                                <h3 class="float-text"><?php echo $title; ?></h3>
                    
                            </div>
                            </a>
                        <?php
                    }
                }
                else
                {
                    //categories not available
                    echo "Category not Added.";
                }
                ?>
                <div class="clearfix"></div>

            
        </div>
</section>

<section class="footer">
    <div class="develop">
        <h3>Developed by Kishan & Salina</h3>
        <p>©2024 Fastt Food Delivery,Ltd.All Rights Reserved.<br>Do not copy or misuse the design without authority of developers.</p>
    </div>


</section>
    </section>   
    
    
</body>
</html>