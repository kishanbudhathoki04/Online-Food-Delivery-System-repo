<?php
include("connection.php");
include('login-check.php');  // Check if user is logged in or not. If not, redirect to login page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initialscale=1.0">
    <title>Document</title>   
    <style>
       *{
        margin: 0;
        padding: 0;
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    
        }
        .header{
            height: 100vh;
            width: 100%;
            background-image: linear-gradient(rgba(4,9,30,0.7),rgba(4,9,30,0.7)),url(./photos/lily-banse--YHSwy6uqvk-unsplash.jpg);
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
        /* For search bar */
        .text-center{
            text-align: center;
        }
        .text-white{
            color: white;

        }
        .text-center{
            text-align: center;
        }
        .inp1{
            width: 50%;
            padding: 1%;
            font-size: 24px;
            border: none; 
            border-radius: 5px;   
        }
        .inp2{
            padding: 1%;
            border: none;
            font-size: 24px;
            cursor: pointer;
            background-color: #f53325;
            color: white;
            border-radius: 5px;

        }
        .inp2:hover{
            background-color: #c70000;;
            transition: 0.5s;
        }



        /* Body home*/
        .text-box{
            width: 90%;
            color: #fff;
            position: absolute;
            top: 50%;
            margin:4%;
            left: 50%;
            transform: translate(-50%,-50%);
            text-align: center;
        }
        .text-box h1{
            font-size: 60px;
        }
        .text-box p{
            margin: 10px 0 40px;
            font-size: 15px;
        }
        .learn-btn{
            display: inline-block;
            text-decoration: none;
            color: #fff;
            border: 1px solid #fff;
            padding:  12px 34px;
            font-size: 15px;
            background: transparent;
            position: relative;
            cursor: pointer;
        }
        .learn-btn:hover{
            border: 1px solid #f44336;
            background: #f44336;
            transition: 1s;
        }
        /* for category */
        .containers{
            color: black;
            border-radius:10px;
            margin:2%;
            padding:1%;
            background-color:#E5E5E5 ; 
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
        /* for food menu */
        .food{
            border-radius:10px;
            margin: 2% ;
            background-color:#E5E5E5 ;
        }
        .food.container{
            border: 1px solid black;
            
        }
        .container h2{
            padding:2%;
            font-size:45px;
        }
        .food.container h2{
            text-align: center;
            
        }
        .food-menu{
            border: 1px solid black;
            width: 45%;
            margin: 1%;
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

        /* Footer home */
        .offer{
            width: 80%;
            margin: 5% 10%;
            text-align: center;
            
        }
        .offer h1{
            font-size: 50px;
            font-weight: 600;

        }
        .offer p{
            font-size: 20px;
        }
        .offer-column p{
            color: white;
            font-size: 20px;
            font-weight: 300;
            line-height: 22px;
            padding: 10px;
        }
        .offer-row{
            margin-top: 5%;
            display:flex;
            justify-content: space-between;
        }
        .offer-column{
            flex-basis: 31%;
            background:#f44336;
            border-radius: 10px;
            margin-bottom: 5%;
            padding: 20px 12px;
            box-sizing: border-box; 
            transition: 0.5s;
        }
        h2{
            text-align: center;
            font-size: 35;
            font-weight: 600;
            margin: 10px 0;;
        }
        .offer-column:hover{
            box-shadow: 0 0 20px 0px red;
        }
       
        /* socials */
        .contact{
            
            background-color: #d7d4d4;
            margin: 2%;
            border-radius: 10px;
        }
        .content p{
            text-align: center;
        }
        .content h2{
            font-size: 45px;
        }
        .social-box{
            margin: 2%;
            padding-left:6%;
            width: 23%;
            float:left;
        }
        .icon{
            padding-left: 2%;
            padding-top: 0.3%;
            width:15%;
            float: left;
            
        }
        .social-box .text{
            float: left;
            margin-left: 2%;
            font-size: 25px;
        }

        /* footer */
        .footer{
            padding:2%;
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
       
    <section class="food-search text-center">
        <div class="search">
            <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
                <input type="text" class="inp1" name="search" placeholder="Search for food...">
                <input type="submit" class="inp2"name="submit" value="search">

            </form>
        </div>
    </section>
    <?php
    if(isset($_SESSION['order']))
    {
        echo $_SESSION['order'];
        unset($_SESSION['order']);
    }
    ?>
     
        <div class="text-box">
            <h1>Fastt Food Delivery</h1>
            <p>Fastt Food Delivery promises lightning-fast service and delicious meals right to your doorstep, ensuring satisfaction with every order.</p>
            <a href="" class="learn-btn">Learn more</a>
        </div>
        

    </section>
    <section class="categories">
        <div class="containers">
                <h2 class="text-center">Categories</h2>
                <?php
                //create sql query to display categoty from database
                $sql="SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes' LIMIT 3";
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
    
    
    <section class="food">
        <div class="container">
            <h2>Food Menu</h2>
            <?php
            //Getting foods from database that are active and featured
            //sql query
            $sql2 = "SELECT * FROM tbl_food WHERE active='Yes' AND featured='Yes' LIMIT 6";
            //EXECUTE query
            $res2=mysqli_query($conn,$sql2);
            //count rows
            $count2=mysqli_num_rows($res2);
            //check whether food available or not
            if($count2>0)
            {
                //food available
                while($row=mysqli_fetch_assoc($res2))
                {
                    //get all the values
                    $id=$row['id'];
                    $title=$row['title'];
                    $price=$row['price'];
                    $description=$row['description'];
                    $image_name=$row['image_name'];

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
                                <img src="<?php echo SITEURL;?>images/food/<?php echo $image_name; ?>" alt=" Chicken Pizza" class="img-responsive">

                                <?php
                            }    
                            ?>
                            
                        </div>
                        <div class="food-menu-desc">
                            <h1><?php echo $title; ?></h1>
                            <p class="food-price">Rs.<?php echo $price; ?></p>
                            <p class="food-detail"><?php echo $description; ?></p>
                            <br>
                            <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id;?>" class="btn-primary">Order now</a>         
                            
                        </div>
                

                    </div>


                    <?php
                }
            }
            else
            {
                //food not available
                echo"Food not Available";

            }    
            ?>
            

            


            

            <div class="clearfix"></div>


        </div>

    </section>

   
    <section class="offer">

        <h1>We Offer</h1><br>
        <p>We offer you the following services.</p>

        <div class="offer-row">
            <div class="offer-column">
                <h2>Custom Creation</h2>
                <p>At Fastt Food Delivery, we understand that every customer is unique, and so are their dietary preferences. Our custom creation service allows you to design your perfect meal. Choose from a wide array of fresh ingredients, proteins, vegetables, grains, and sauces to build a meal that suits your taste and nutritional needs.</p>

            </div>
            <div class="offer-column">
                <h2>Variety of options</h2>
                <p>Fastt Food Delivery offers a diverse array of options to satisfy every craving and dietary preference. From classic comfort foods like burgers and pizzas to healthier alternatives such as salads and grain bowls, our extensive menu ensures there's something for everyone. Customers can customize their orders with a variety of toppings, sauces, and sides, allowing them to tailor their meal to their exact tastes.</p>

            </div>
            <div class="offer-column">
                <h2>Delivery</h2>
                <p>Fastt Food Delivery ensures swift and reliable delivery options to bring your favorite meals right to your doorstep. With our dedicated delivery team, we guarantee prompt and convenient service, allowing you to enjoy your food with minimal wait time.</p>

            </div>
        </div>
        
    </section>

    <section class="contact">
        <div class="content">
            <h2>Contact Us</h2>
            <p>Please contact us on following information.</p>
        </div>
        <div class="social-menu">
            <div class="social">
                <div class="social-box">
                    <div class="icon"><img src="./photos/home.png" alt="" class="img-responsive"></div>
                    <div class="text">
                        <h3>Address</h3>
                        <p>Butwal-10,Rupandehi</p>
                    </div>
                    
                </div>
                <div class="social-box">
                    <div class="icon"><img src="./photos/contact.png" alt="" class="img-responsive"></div>
                    <div class="text">
                        <h3>Phone</h3>
                        <p>9777777777</p>
                    </div>
                    
                </div>
                <div class="social-box">
                    <div class="icon"><img src="./photos/email-removebg-preview.png" alt="" class="img-responsive"></div>
                    <div class="text">
                        <h3>Email</h3>
                        <p>fasttfood@gmail.com</p>
                    </div>
                    
                    
                </div>
                
                <div class="clearfix"></div>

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