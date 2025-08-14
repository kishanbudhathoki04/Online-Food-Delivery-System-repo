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
                <h1>Manage Category</h1>
                <br><br>

                <?php
                if(isset($_SESSION['add-cat']))
                {
                    echo $_SESSION['add-cat'];
                    unset($_SESSION['add-cat']);
                }
                if(isset($_SESSION['remove']))
                {
                    echo $_SESSION['remove'];
                    unset($_SESSION['remove']);
                }
                if(isset($_SESSION['delete-cat']))
                {
                    echo $_SESSION['delete-cat'];
                    unset($_SESSION['delete-cat']);
                }
                if(isset($_SESSION['no-category-found']))
                {
                    echo $_SESSION['no-category-found'];
                    unset($_SESSION['no-category-found']);
                }
                if(isset($_SESSION['update']))
                {
                    echo $_SESSION['update'];
                    unset($_SESSION['update']);
                }
                if(isset($_SESSION['upload']))
                {
                    echo $_SESSION['upload'];
                    unset($_SESSION['upload']);
                }
                if(isset($_SESSION['failed-remove']))
                {
                    echo $_SESSION['failed-remove'];
                    unset($_SESSION['failed-remove']);
                }


                ?>
                 
                

                
                
               <br><br>

                <!-- Button to add category -->
                <a href="<?php echo SITEURL;?>admins/add-category.php" class="btn-primary">Add Category</a>
                <br>
                <br><br>


                <table class="tbl">
                    <tr>
                        <th>S.N</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                    <?php
                      //query to get all category from database
                      $sql = "SELECT * FROM tbl_category";
                      //execute query
                      $res = mysqli_query($conn,$sql);
                      //count rows
                      $count=mysqli_num_rows($res);
                      //create serial number variable and assign the value as 1
                      $sn=1;
                      //check whether we have data in database or not
                      if($count>0)
                      {
                          //we have data in database
                          //get data and display
                          while($row=mysqli_fetch_assoc($res))
                          {
                              $id=$row['id'];
                              $title=$row['title'];
                              $image_name=$row['image_name'];
                              $featured=$row['featured'];
                              $active=$row['active'];


                    ?>
                        <tr>
                             <td><?php echo $sn++;?></td>
                             <td><?php echo $title; ?></td>

                             <td>
                                <?php 
                                //check whether image name is available or not
                                if($image_name!="")
                                {
                                    //display the image
                                    ?>

                                    <img src="<?php echo SITEURL;?>images/category/<?php echo $image_name; ?>" width=100px>

                                    <?php

                                }
                                else
                                {
                                    //display the msg
                                    echo "No Image Available.." ;

                                }
                                ?>
                            </td>

                             <td><?php echo $featured; ?></td>
                             <td><?php echo $active; ?></td>
                             <td>
                              <a href="<?php echo SITEURL; ?>admins/update-category.php?id=<?php echo $id; ?>" class="btn-secondary">Update Category</a>
                              <a href="<?php echo SITEURL; ?>admins/delete-category.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-danger">Delete Category</a>
                        
                            </td>
                        </tr>


                    <?php
                        }
                    }
                    else{
                        //we donot have data
                        //we will display the message inside table
                        ?>
                        <tr>
                            <td colspan="6">No category added</td>
                        </tr>
                        <?php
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