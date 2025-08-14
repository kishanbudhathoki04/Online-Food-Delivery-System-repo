<?php
include("connection.php");
include('login-check-rider.php');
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
    width: 145%;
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
.footer{
            background-color: white;
            padding: 10px 0;
            text-align: center;
        }
        .footer .develop p{
            color: #777;
        }
    </style>
</head>
<body>
    <section class="container-box">
        <nav>
            <a href=""><img src="./photos/run-chef-logo-fast-food-design-concept-templ-vector-20704501-removebg-preview.png" alt=""></a>
            <p class="welc">Welcome,<?php echo $_SESSION['rname'] ?></p>
            <div class="nav-links">
                <ul>
                    <button class="btn-logout"><a href="logout.php">Logout</a></button>
                </ul>
            </div>
        </nav>

    

        

        

        <div class="function">
            <div class="wrapper">
                <h1>Deliveries</h1>
                <br><br>
                <?php
                if(isset($_SESSION['update']))
                {
                    echo $_SESSION['update'];
                    unset($_SESSION['update']);
                }
                ?>
                <?php
                if(isset($_SESSION['delete']))
                {
                    echo $_SESSION['delete'];
                    unset($_SESSION['delete']);
                }
                ?>
                
                
                


                <table class="tbl">
                    <tr>
                        <th>S.N</th>  
                        <th>Customer Name</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Order Date</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                    //Get all orders from database
                    $sql= "SELECT * FROM tbl_order ";
                    //Execute the query
                    $res = mysqli_query($conn, $sql);
                    //Count the rows
                    $count = mysqli_num_rows($res);
                    //create a serial number and set its initial value as 1
                    $sn = 1;
                    if($count>0)
                    {
                        //order available 
                        while($row=mysqli_fetch_assoc($res))
                        {
                            //get all order details
                            $id = $row['id'];
                            $food = $row['food'];
                            $price = $row['price'];
                            $qty = $row['qty'];
                            $payment = $row['payment'];
                            $total = $row['total'];
                            $order_date = $row['order_date'];
                            $status = $row['status'];
                            $customer_name = $row['customer_name'];
                            $customer_contact = $row['customer_contact'];
                            $customer_email = $row['customer_email'];
                            $customer_address = $row['customer_address'];

                            ?>

                                <tr>
                                    <td><?php echo $sn++; ?>.</td>
                                    <td><?php echo $customer_name; ?></td>
                                    <td><?php echo $customer_contact; ?></td>                                    
                                    <td><?php echo $customer_email; ?></td>
                                    <td><?php echo $customer_address; ?></td>
                                    <td><?php echo $order_date; ?></td>
                                    <td><?php echo $payment; ?></td>
                                    <td><?php echo $total; ?></td>
                                    

                                    <td>
                                        <?php
                                        //ordered,on-delivery,delivered,cancelled
                                        if($status=="Ordered")
                                        {
                                            echo "<label>$status</label>";
                                        }
                                        elseif($status=="On-Delivery")
                                        {
                                            echo "<label style='color:orange;'>$status</label>";

                                        }
                                        elseif($status=="Delivered")
                                        {
                                            echo "<label style='color:green;'>$status</label>";

                                        }
                                        elseif($status=="Cancelled")
                                        {
                                            echo "<label style='color:red;'>$status</label>";

                                        }
                                        ?>
                                    </td>

                                    
                                    
                                    <td>
                                    
                                    
                                        <a href="<?php echo SITEURL; ?>delivery-complete.php?id=<?php echo $id; ?>" class="btn-primary" type="submit" name="submit">Delivery Completed</a>
                                        
                                    </td>
                                </tr>


                            <?php

                        }

                    }
                    else
                    {
                        //order not available
                        echo"<tr><td colspan='12' class='error'> Orders not Available </td></tr>";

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