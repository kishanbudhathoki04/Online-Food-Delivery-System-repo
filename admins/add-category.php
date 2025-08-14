<?php
include('../config/constants.php');
include('../config/check-login.php');
if(isset($_POST['submit']))
{
    //echo"clicked";
    //1.Get value from category form
    $title=$_POST['title'];
    //FOR radio,check whether button is selected or not.
    if(isset($_POST['featured']))
    {
        //get value from form
        $featured=$_POST['featured'];

    }
    else
    {
        $featured="No";
    }
    if(isset($_POST['active']))
    {
        //get value from form
        $active=$_POST['active'];

    }
    else
    {
        $active="No";
    }
    //check whwther image is selected or not &select value for image name accordingly
    // print_r($_FILES['image']);
    // die();
    if(isset($_FILES['image']['name']))
    {
        //upload image
        //to uploaad image we need imagename,source path and destination path
        $image_name=$_FILES['image']['name'];
        //upload image only if image is selected
        if($image_name!="")
        {
    
        //auto rename image
        //get the extention of our image(jpg,png,gif,etc)e.g "specialfood1.jpg
        $ext=end(explode('.',$image_name));
        //renamae the image
        $image_name="Food_Category_".rand(000,999).'.'.$ext;// e.g Food_Category_834.jpg//random number will be added in starting to make it unique


        $source_path= $_FILES['image'][ 'tmp_name'];//temporary source
        $destination_path= "../images/category/".$image_name;//destination
        //upload a image
        $upload=move_uploaded_file($source_path,$destination_path);
        //check whether the image is uploaded or not
        //if the image is not uploaded then we will stop the process and redirect with error msg
        if($upload==false)
        {
            //set msg
            $_SESSION['upload']="Failed to upload image";
            header('location:'.SITEURL.'admins/add-category.php');
            //stop the process
            die();
        }
    }
    }
    else
    {
        //dont upload image and set image_name value as blank
        $image_name="";
    }
    //2.Create query to insert data in database
    $sql= "INSERT INTO tbl_category SET
    title='$title',
    image_name='$image_name',
    featured='$featured',
    active='$active' ";
    
    //3.Execute the query
    $res = mysqli_query($conn,$sql);
    //4.Check query executed or not.
    if($res==true)
    {
        //Query executed and category added
        //create a session variable to display message
        $_SESSION['add-cat']="Category added successfully";
        //redirect to manage category page
        header('Location:' . SITEURL . 'admins/manage-category.php');    
    }
    else
    {
        //failed to add category
        $_SESSION['add-cat']="Failed to add category";
        //redirect to manage category page
        header('Location: ' . SITEURL . 'admins/add-category.php');
    }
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
    width: 150%;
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
                <h1>Add category</h1>
                <br><br>
               <?php
               if(isset($_SESSION['add']))
               {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
               }
               if(isset($_SESSION['upload']))
               {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
               }
               ?>
                <br><br>
                <form action="" method="POST" enctype="multipart/form-data">
                    <table class="tbl">
                        <tr>
                            <td>Title:</td>
                            <td> 
                                <input type="text" name="title" placeholder="Category Title">

                            </td>
                        </tr>
                        <tr>
                            <td>Select Image:</td>
                            <td> 
                                <input type="file" name="image" >

                            </td>
                        </tr>
                        <tr>
                            <td>Featured:</td>
                            <td> 
                                <input type="radio" name="featured" value="Yes">Yes
                                <input type="radio" name="featured" value="No">No
                            </td>
                        </tr>
                        <tr>
                            <td>Active:</td>
                            <td> 
                                <input type="radio" name="active" value="Yes">Yes
                                <input type="radio" name="active" value="No">No
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <input type="submit" name="submit" value="Add Category" class="btn-secondary">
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
<?php

?>

