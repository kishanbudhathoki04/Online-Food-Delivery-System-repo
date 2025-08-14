<?php
ob_start();
include("connection.php");
include('login-check.php');
?>

<?php
if(isset($_GET['food_id']))
{
    // Get the username from the session
    $username = $_SESSION['username'];
    //get the food id and details of selected food
    $food_id=$_GET['food_id'];
    //get the details of selected food
    $sql="SELECT * FROM tbl_food WHERE id=$food_id";
    //execute the query
    $res=mysqli_query($conn,$sql);
    //count the rows
    $count=mysqli_num_rows($res);
    //check whether data is available or not
    if($count==1)
    {
     //have data
     //get data from database
     $row=mysqli_fetch_assoc($res);
     $title=$row['title'];
     $price=$row['price'];
     $image_name=$row['image_name'];

    }
    else
    {
        //foodnot available
        //redirect to home page
        header('location:'.SITEURL.'Project.php');

    }
}
else{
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
        .header{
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
        /* for order */
        .success{
            color: green;
            font-size: 20px;
            font-weight: bold;
        }
        .error{
            color: red;
            font-size: 20px;
            font-weight: bold;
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
        .food-order{
            color: white;
            backdrop-filter: blur(10px);
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            
        }
        .order-container{
            width: 80%;
            margin: 0 auto;
            padding: 1%;
        }
        .text-center{
            text-align: center;
        }
        .text-white{
            color: white;

        }
        .food-menu-img{
            width: 20%;
            float: left;
            padding: 2%;
        
        }
        .img-responsive{
            width: 100%;
            border-radius: 5px;
        }
        .food-menu-desc{
            width: 70%;
            float: left;
            padding: 1%;
            
        }
        .food-menu-desc h3{
            margin-left:3%;
        }
        .food-menu-desc p{
            margin-left:3%;
        }
        .food-menu-desc .btn-primary{
            margin-left:3%;
            margin-top:2%;
            margin-bottom: 2%;
        }
        .total-price{
            margin-left:3%;
            
        }
        .food-price{
            font-size: 20px;
            margin: 2% 0;
        }
        .image-curve{
            border-radius: 10px;
        }
        .order{
            width: 50%;
            margin: 0 auto;
        }
        .input-responsive{
            width: 92%;
            padding: 1%;
            
            margin-left: 2%;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
        }
        label{
            margin-left: 2%;
            font-weight: bold;
        }

        .order-label input{
            width: 92%;
            padding: 1%;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
        }
        .order-label{
            margin-bottom: 3%; 
            font-weight: bold;
            margin-left:2%;
        }
        .btn-primary{
            padding: 1%;
            
            border: none;
            font-size: 15px;
            cursor: pointer;
            background-color: #f53325;
            color: white;
            border-radius: 5px;

        }
        .btn-primary:hover{
            background-color: #c70000;;
            transition: 0.5s;
        }
        .btn{
            text-align: center;
            margin-bottom: 2%;
        }
        span{
            margin-left: 2%;
            font-size: 15px;
            color: #f53325;
        }
        .forms{
            padding-top:2%;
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
       
    
        
        <section class="food-order">
            <div class="order-container">
                
                <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

                <form action="" method="POST" class="order" onclick="calculateTotal()" onsubmit="return validate()">
                    <fieldset>
                        <legend>Selected Food</legend>

                        <div class="food-menu-img">
                            <?php
                            //check whether the image is available or not
                            if($image_name=="")
                            {
                                //Image not available
                                echo "Image not available.";
                            }
                            else
                            {
                                //image is available
                                ?>
                                <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
                        
                                <?php
                            }
                            ?>
                            
                        </div>
        
                        <div class="food-menu-desc">
                            <h3><?php echo $title; ?></h3>
                            <input type="hidden" name="food" value="<?php echo $title; ?>">
                            <input type="hidden" name="image_name" value="<?php echo $image_name; ?>"> <!-- Add this hidden input for image_name -->
                            <p class="food-price">Rs.<?php echo $price; ?></p>
                            <input type="hidden" name="price" value="<?php echo $price; ?>">

                            <div class="order-label">
                            <label>Quantity:</label>
                            <input type="number" id="qty" name="qty" class="input-responsive" value="1" min="1" required>
                            <span id="err_qty"></span>
                            </div>
                            <div class="order-label">
                            <label>Customize the order <i>(Optional)</i> :</label><br>
                            <input type="text" name="custom" id="custom" placeholder="You can change the basic ingredients according to your choice" class="input-responsive">
                            
                            </div>
                            <!-- Container to display total price -->
                            <div id="total-price" class="total-price">Total Price:</div>
                            <!-- Button to calculate total price -->
                            <button type="button" class="btn-primary" onclick="calculateTotal()">Calculate Total Price</button>
                             
                            <p><i>Note:Delivery charge will be Rs.50 inside the valley.</i></p>
                        </div>

                    </fieldset>
                    
                    <fieldset>
                        <legend>Delivery Details</legend>
                        <div class="forms">
                            <div class="order-label">
                            <label>Full name:</label><br>
                            <input type="text" name="full-name" id="fullname" placeholder="Enter your name   'e.g-Kishan Budhathoki'" class="input-responsive" required>
                            <span id="err_name"></span>
                            </div>

                            <div class="order-label">
                            <label>Phone Number:</label><br>
                            <input type="tel" name="contact" id="phone" placeholder="Enter your phone number   'e.g-98xxxxxxxx'" class="input-responsive" required>
                            <span id="err_phone"></span>
                            </div>

                            <div class="order-label">
                            <label>Email:</label><br>
                            <input type="email" name="email" id="email" placeholder="Enter your Email   'e.g-abc@gmail.com'" class="input-responsive" required>
                            <span id="err_email"></span>
                            </div>

                            <div class="order-label">
                            <label>Address:</label><br>
                            <textarea name="address" rows="5" id="address" placeholder="Enter your valid address   'e.g-Street name,Butwal-....'" class="input-responsive" required></textarea>
                            <span id="err_address"></span>
                            </div>

                            <div class="order-label">
                            <label>Payment Type:</label><br>
                            <select name="payment" class="input-responsive" required>
                                <option>Cash on Delivery</option>
                                <option>Esewa</option>
                                <option>Khalti</option>
                            </select>
                            </div>

                            <div class="btn">
                            <input type="hidden" name="total" id="total" value="">
                            <input type="submit" name="submit" value="Confirm Order" class="btn-primary">
                            </div>
                        </div>
                    </fieldset>

                </form>
                <?php
                
                //check whether submit button is clicked or not
                if(isset($_POST['submit']))
                {
                    //Get all the details from the form
                    $food=$_POST['food'];
                    $image_name=$_POST['image_name'];
                    $price= $_POST['price'];
                    $qty= $_POST['qty'];
                    $custom=$_POST['custom'];
                    $total=$_POST['total'];//total is sent through hidden

                    $order_date=date("Y-m-d h:i:sa");//order date
                    $status="Ordered";//ordered,on delivery,delivered,cancelled
                    $customer_name=$_POST['full-name'];
                    $customer_contact=$_POST['contact'];
                    $customer_email=$_POST['email'];
                    $customer_address=$_POST['address'];
                    $payment= $_POST['payment'];
                    // Check if payment option is Esewa or Khalti
                    if ($payment == "Esewa" || $payment == "Khalti") {
                        // Payment method is currently not available
                        echo "<div class='text-white text-center'>Payment method '$payment' is currently not available. Please choose 'Cash on Delivery'.</div>";
                    } 
                    else 
                    {
                        //save the order in database
                        //create sql to save the data
                        $sql2= "INSERT INTO tbl_order SET
                            food='$food',
                            image_name='$image_name',
                            price=$price,
                            qty=$qty,
                            custom='$custom',
                            total=$total,
                            order_date='$order_date',
                            `status`='$status',
                            customer_name='$customer_name',
                            customer_contact='$customer_contact',
                            customer_email='$customer_email',
                            customer_address='$customer_address',
                            payment='$payment',
                            username='$username'
                        ";

                        //echo $sql2 ; die();

                        //execute the query
                        $res2=mysqli_query($conn,$sql2);
                        //check whether query executed successfully or not
                        if($res2==true)
                        {
                            //query executed and order saved
                            $_SESSION['order']="<div class='text-white text-center'>Food Ordered Successfully!!!</div>";
                            header('location:'.SITEURL.'Project.php');
                        }
                        else
                        {
                            //failed to save order
                            $_SESSION['order']="<div class='text-white text-center'>Failed to order Food!!!</div>";
                            header('location:'.SITEURL.'Project.php');
                        }
                    }

                }
                ?>

            </div>
        </section>
        
        

    </section>
    

    <section class="footer">
        <div class="develop">
            <h3>Developed by Kishan & Salina</h3>
            <p>©2024 Fastt Food Delivery,Ltd.All Rights Reserved.<br>Do not copy or misuse the design without authority of developers.</p>
        </div>
    </section>

    <script>
    function calculateTotal() {
        // Get the price and quantity
        var delivery=50;
        var price = <?php echo $price; ?>;
        var quantity = document.getElementById("qty").value;
        
        
        var totalPrice;
        if (quantity > 0) {
            totalPrice = (price * quantity) + delivery;
        } else {
            totalPrice = 0;
        }
        
        // Display total price
        document.getElementById("total-price").innerHTML = "Total Price: Rs." + totalPrice;
        // Display total price in the hidden input field
        document.getElementById("total").value = totalPrice;
        
    }

    function validate(){
        var isValid=true;

           var fullname=document.getElementById("fullname").value;
           var phone=document.getElementById("phone").value;
           var email=document.getElementById("email").value;
           var address=document.getElementById("address").value;
           

           var correct_way= /^(?!.*\s{2,})[A-Za-z]+(?: [A-Za-z]+){0,2}$/;
           var email_regex=/^([A-Za-z0-9\.-]+)@([A-Za-z0-9-]+).([A-Za-z]){2,4}$/;
           var address_regex=/^[A-Za-z0-9]+(?:[\s,.'-]*[A-Za-z0-9]+)*$/


            //for Fullname
           if (fullname == "") {
                document.getElementById("err_name").innerHTML = "Please enter your name";
                isValid = false;
            } else if (fullname.length < 3) {
                document.getElementById("err_name").innerHTML = "Name must be 3 character";
                isValid = false;
            } else if (fullname.length > 30) {
                document.getElementById("err_name").innerHTML = "Name must be less than 30 character";
                isValid = false;
            } else if (!fullname.match(correct_way)) {
                document.getElementById("err_name").innerHTML = "Only alphabets are allowed";
                isValid = false;
            } else {
                document.getElementById("err_name").innerHTML = ""; // Clear error message
            }
            
            
            //for phone number
            if (phone == "") {
                document.getElementById("err_phone").innerHTML = "Please enter your phone number";
                isValid = false;
            } else if (isNaN(phone)) {
                document.getElementById("err_phone").innerHTML = "Enter only numbers";
                isValid = false;
            } else if (phone.length < 10) {
                document.getElementById("err_phone").innerHTML = "Phone number length must be 10 digits";
                isValid = false; 
            } else if (phone.length > 10) {
                document.getElementById("err_phone").innerHTML = "Phone number length must be 10 digits";
                isValid = false;        
            } else if (phone.charAt(0)!=9) {
                document.getElementById("err_phone").innerHTML = "Phone number must start with 9";
                isValid = false;        
            } else {
                document.getElementById("err_phone").innerHTML = ""; // Clear error message
            }   
            
            //for email
            if (email == "") {
                document.getElementById("err_email").innerHTML = "Please enter your email";
                isValid = false;
            } else if (!email.match(email_regex)) {
                document.getElementById("err_email").innerHTML = "Enter valid email";
                isValid = false;
            } else {
                document.getElementById("err_email").innerHTML = ""; // Clear error message
            } 

            //for address
            if (address == "") {
                document.getElementById("err_address").innerHTML = "Please enter your address";
                isValid = false;
            } else if (address.length < 5) {
                document.getElementById("err_address").innerHTML = "Address must be 5 character";
                isValid = false;
            } else if (!address.match(address_regex)) {
                document.getElementById("err_address").innerHTML = "Enter valid address";
                isValid = false;
            } else {
                document.getElementById("err_address").innerHTML = ""; // Clear error message
            } 


            return isValid;
    }
</script>
    
</body>
</html>