<?php
include("connection.php");
include('login-check.php');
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
        .container-box2{
            height: auto;
            width: 100%;
            background-color: #301862;
            position:relative;
        
        }
        /* nav bar home*/
        nav{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0% 2%;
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
        a{
            text-decoration: none;
            color: #fff;
        }
        .welc{
            font-family: 'Times New Roman', Times, serif;
            font-size: 40px;
            color: #fff;
        }
        /* For search bar */
        .food-search{
            background-color: #301862;
        }
        .text-size{
            font-size: 24px;
            color: white;
        }
        .text-center{
            text-align: center;
        }
        .text-white{
            color:white;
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

        /* for cards */
        .text-center{
            text-align: center;
        }

        .order{
            background-color: #301862;
        }
        .order-container h2{
            text-align: center;
            color: white;
            font-size: 50px;
            margin-bottom: 2%;
        }
        .order-list{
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
        .order-list-img{
            width: 20%;
            float: left;
        
        }
        .img-responsive{
            width: 100%;
            border-radius: 5px;
        }
        .order-list-desc{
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
    </style>
</head>
<body>
<section class="container-box2">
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

</section>



<section class="order">
    <div class="order-container">
        <br><br>
        <h2>Order List</h2>
        <?php
        
        // Check if $_SESSION['username'] is set
            if(isset($_SESSION['username'])) {
                // Get the username from the session
                $username = $_SESSION['username'];

                // SQL to select orders for the logged-in user
                $sql = "SELECT * FROM tbl_order WHERE username='$username'";
                
                // Execute the query
                $res = mysqli_query($conn, $sql);
                
                // Count rows
                $count = mysqli_num_rows($res);

                // Check whether orders are available or not
                if($count > 0) {
                    // Orders available
                    while($row = mysqli_fetch_assoc($res)) {
                        // Get the values
                        $id = $row['id'];
                        $food = $row['food'];
                        $order_date = $row['order_date'];
                        $status = $row['status'];
                        $total = $row['total'];
                        $image_name = $row['image_name'];

                        ?> 
                        <div class="order-list">
                            <div class="order-list-img">
                                <?php
                                // Check whether image available or not
                                if($image_name == "") {
                                    // Image not available
                                    echo "Image not available";
                                } else {
                                    // Image available
                                    ?>
                                    <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Chicken Pizza" class="img-responsive">
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="order-list-desc">
                                <p class="food-price">Item Name: <?php echo $food; ?></p>
                                <p class="food-price">Order Date & Time: <?php echo $order_date; ?></p>
                                <p class="food-price">
                                    <?php
                                    // Check the status and display accordingly
                                    if($status == "Ordered") {
                                        echo "Status: <label>$status</label>";
                                    } elseif($status == "On-Delivery") {
                                        echo "Status: <label style='color:orange;'>$status</label>";
                                    } elseif($status == "Delivered") {
                                        echo "Status: <label style='color:green;'>$status</label>";
                                    } elseif($status == "Cancelled") {
                                        echo "Status: <label style='color:red;'>$status</label>";
                                    }
                                    ?>
                                </p>
                                <p class="food-detail">Total: Rs.<?php echo $total; ?></p>
                                <br>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    // No orders
                    echo "<div class='text-center text-white text-size'>No orders yet.</div>";
                }
            } else {
                // Handle the case where $_SESSION['username'] is not set
                echo "<div class='text-center text-white text-size'>Please login to view orders.</div>";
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


    
</body>
</html>