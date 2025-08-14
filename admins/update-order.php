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
    display:flex;
    padding:15px;
}
.wrapper h1{
    font-size: 40px;

}
.tbl{
    width: 150%;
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
                <h1>Update Order</h1>
                <br><br>
                <?php
                //check whether id is set or not
                if(isset($_GET['id']))
                {
                    //Get order detail
                    $id= $_GET['id'];
                    //Get all order details based on this id
                    //SQL query to get order details
                    $sql = "SELECT * FROM tbl_order WHERE id=$id";
                    //execute query
                    $res = mysqli_query($conn, $sql);
                    //count rows
                    $count = mysqli_num_rows($res);
                    
                    $delivery_charge=50;

                    if($count==1)
                    {
                        //detail available
                        $row=mysqli_fetch_assoc($res);
                        $food = $row['food'];
                        $price = $row['price'];
                        $qty = $row['qty'];
                        $delivery_charge= $row['delivery_charge'];
                        $total = $row['total'];
                        $status = $row['status'];
                        $customer_name = $row['customer_name'];
                        $customer_contact = $row['customer_contact'];
                        $customer_email = $row['customer_email'];
                        $customer_address = $row['customer_address'];
                    }
                    else{
                        //detail not available and redirect to manage order page
                        header('location:'.SITEURL.'admins/manage-order.php');
                    }
                    
                }
                else{
                    //redirect to manage order page
                    header('location:'.SITEURL.'admins/manage-order.php');
                }
                ?>
                
                <form action="" method="POST">
                    <table class=tbl>
                        <tr>
                            <td>Food Name:</td>
                            <td><b><?php echo $food; ?></b></td>
                        </tr>

                        <tr>
                            <td>Price:</td>
                            <td><b>Rs.<?php echo $price; ?></b></td>
                        </tr>

                        <tr>
                            <td>Qty:</td>
                            <td>
                                <input type="number" name="qty" min="1" value="<?php echo $qty; ?>">
                            </td>
                        </tr>

                        <tr>
                            <td>Delivery Charge:</td>
                            <td>
                                <input type="text" name="delivery_charge" value=" 50 ">
                            </td>
                        </tr>

                        <tr>
                            <td>Status:</td>
                            <td>
                                <select name="status">
                                    <option <?php if($status=="Ordered"){echo "selected";}?> value="Ordered">Ordered</option>
                                    <option <?php if($status=="On-Delivery"){echo "selected";}?> value="On-Delivery">On-Delivery</option>
                                    <option <?php if($status=="Delivered"){echo "selected";}?> value="Delivered">Delivered</option>
                                    <option <?php if($status=="Cancelled"){echo "selected";}?> value="Cancelled">Cancelled</option>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td>Customer Name:</td>
                            <td>
                                <input type="text" name="customer_name" value="<?php echo $customer_name; ?>">
                            </td>

                        </tr>

                        <tr>
                            <td>Customer Contact:</td>
                            <td>
                                <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>">
                            </td>

                        </tr>

                        <tr>
                            <td>Customer Email:</td>
                            <td>
                                <input type="text" name="customer_email" value="<?php echo $customer_email; ?>">
                            </td>

                        </tr>

                        <tr>
                            <td>Customer Address:</td>
                            <td>
                                <textarea name="customer_address"  cols="30" rows="5"><?php echo $customer_address; ?></textarea>
                            </td>

                        </tr>

                        <tr>
                            <td colspan="2">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <input type="hidden" name="price" value="<?php echo $price; ?>">
                                <input type="hidden" name="total" id="total" value="">
                                <input type="submit" name="submit" value="Update Order" class="btn-secondary">

                            </td>
                        </tr>

                    </table>
                </form>

                <?php
                //check whether update button is clicked or not
                if(isset($_POST['submit']))
                {
                    //get all values from form
                    $id = $_POST['id'];
                    $price = $_POST['price'];
                    $qty = $_POST['qty'];
                    $delivery_charge = $_POST['delivery_charge'];

                    $total = ($price * $qty + $delivery_charge);

                    $status = $_POST['status'];

                    $customer_name = $_POST['customer_name'];
                    $customer_contact = $_POST['customer_contact'];
                    $customer_email = $_POST['customer_email'];
                    $customer_address = $_POST['customer_address'];

                    //uptade the values
                    $sql2= "UPDATE tbl_order SET
                    qty=$qty,
                    delivery_charge= $delivery_charge,
                    total=$total,
                    `status`='$status',
                    customer_name='$customer_name',
                    customer_contact='$customer_contact',
                    customer_email='$customer_email',
                    customer_address='$customer_address'
                    WHERE id=$id
                    ";
                    //execute the query
                    $res2 = mysqli_query($conn, $sql2);

                    //check whether update or not
                    //and redirect to manage order with message
                    if($res2==true)
                    {
                        //updated
                        $_SESSION['update'] = "Order Updated Successfully.";
                        header('location:'.SITEURL.'admins/manage-order.php');
                    }
                    else
                    {
                        //failed to update
                        $_SESSION['update'] = "Filed to update Order.";
                        header('location:'.SITEURL.'admins/manage-order.php');
                    }


                    //redirect to manage order with message
                }
                ?>
                

                  
            </div>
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
</script>
<section class="footer">
        <div class="develop">
            <h3>Developed by Kishan & Salina</h3>
            <p>©2024 Fastt Food Delivery,Ltd.All Rights Reserved.<br>Do not copy or misuse the design without authority of developers.</p>
        </div>
    </section>
</body>
</html>