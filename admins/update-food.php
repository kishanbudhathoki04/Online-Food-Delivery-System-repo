<?php
ob_start();
include('../config/constants.php');
include('../config/check-login.php');
?>

<?php
if (isset($_GET['id']))
{
    //Get all the details
    $id=$_GET['id'];

    //SQL query to get the selected food
    $sql2 = "SELECT * FROM tbl_food WHERE id=$id";
    //execute the query
    $res2 = mysqli_query($conn,$sql2);
    //get the value based on query executed
    $row2=mysqli_fetch_assoc($res2);

    //get the individual values of selected food
    $title = $row2['title'];
    $description = $row2['description'];
    $price = $row2['price'];
    $current_image = $row2['image_name'];
    $current_category = $row2['category_id'];
    $featured = $row2['featured'];
    $active = $row2['active'];




}
else
{
    //redirect to manage food
    header('location:'.SITEURL.'admins/manage-food.php');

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
    display:flex;
    padding:15px;
}
.wrapper h1{
    font-size: 40px;

}
.tbl{
    width: 130%;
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
                <h1>Update Food</h1>
                <br><br>

                <form action="" method="POST" enctype="multipart/form-data">
                    <table class="tbl">
                        <tr>
                            <td>Title: </td>
                            <td>
                                <input type="text" name="title" value=<?php echo $title; ?>>
                            </td>
                        </tr>

                        <tr>
                            <td>Description: </td>
                            <td>
                                <textarea name="description" cols="30" rows="5"  placeholder="Food Description"> <?php echo $description; ?></textarea>
                            </td>
                        </tr>

                        <tr>
                            <td>Price: </td>
                            <td>
                                <input type="number" name="price" value="<?php echo $price; ?>">
                            </td>
                        </tr>

                        <tr>
                            <td>Current Image:</td>
                            <td>
                                <?php
                                    if($current_image=="")
                                    {
                                        //image not available
                                        echo"Image is not Available!!";
                                    }
                                    else
                                    {
                                        //image available
                                ?>
                                      <img src="<?php echo SITEURL; ?>images/food/<?php echo $current_image; ?>" width="150px">

                                <?php
                                     }
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td>Select New Image:</td>
                            <td>
                                <input type="File" name="image">
                            </td>
                        </tr>

                        <tr>
                            <td>Category</td>
                            <td>
                                <select name="category" >

                                    <?php
                                    //Query to get active categories
                                    $sql="SELECT * FROM tbl_category WHERE active='Yes'";
                                    //execute the query
                                    $res=mysqli_query($conn,$sql);
                                    //count rows
                                    $count=mysqli_num_rows($res);
                                    //check whether category available or not
                                    if($count>0)
                                    {
                                        //category available
                                        while($row=mysqli_fetch_assoc($res))
                                        {
                                            $category_title=$row['title'];
                                            $category_id=$row['id'];

                                            
                                            ?>
                                            <option <?php if($current_category==$category_id) { echo "selected";}?> value="<?php echo $category_id; ?>"><?php echo $category_title; ?></option>
                                            <?php

                                        }
                                    }
                                    else
                                    {
                                        //category not available
                                        echo "<option value='0'> Category Not Available</option>";
                                    }
                                    ?>

                                    <option value="0">Test category</option>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td>Featured:</td>
                            <td>
                                <input <?php if($featured=="Yes") {echo "checked";}?> type="radio" name="featured" value="Yes">Yes
                                <input <?php if($featured=="No") {echo "checked";}?> type="radio" name="featured" value="No">No
                            </td>
                        </tr>

                        <tr>
                            <td>Active:</td>
                            <td>
                                <input <?php if($active=="Yes") {echo "checked";}?> type="radio" name="active" value="Yes">Yes
                                <input <?php if($active=="No") {echo "checked";}?> type="radio" name="active" value="No">No
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">                               
                                <input type="submit" name="submit" value="Update Food" class="btn-secondary">
                            </td>
                        </tr>
                    </table>
                </form>

                
                <?php
                if(isset($_POST['submit']))
                {
                    //echo"Button Clicked";
                    //1. Get all the details from the form
                    $id = $_POST['id'];
                    $title= $_POST['title'];
                    $description= $_POST['description'];
                    $price= $_POST['price'];
                    $current_image = $_POST['current_image'];
                    $category= $_POST['category'];

                    $featured= $_POST['featured'];
                    $active= $_POST['active'];

                    //2. Upload the image if selected
                    //CHeck whether upload button is clicked or not
                    if(isset($_FILES['image']['name']))
                    {
                        //upload button clicked
                        $image_name= $_FILES['image']['name']; //New Image Name

                        //Check whether the file is available or not
                        if($image_name!="")
                        {
                            //Image is Available
                            //A. Uploading New Image

                            //rename the image
                            $parts = explode('.', $image_name);

                            // Get the last element of the array, which is the file extension
                            $ext = end($parts);

                            // Rename the image
                            $image_name = "Food_Category_" . rand(000, 999) . '.' . $ext; // e.g Food_Category_834.jpg


                            //Get the Source Path and Destination path
                            $src_path= $_FILES['image']['tmp_name']; //Source Path

                            $dest_path="../images/food/".$image_name; //Destination Path

                            //upload the image
                            $upload=move_uploaded_file($src_path,$dest_path);

                            //check whether the image is uploaded or not
                            if($upload==false)
                            {
                                //failed to upload
                                $_SESSION['upload']="Failed to Upload Image.";
                                header('location:'.SITEURL.'admins/manage-food.php');

                                die();
                            }
                            //3.remove the image if new image is uploaded and current image exists
                            //B.Remove current image if available
                            if($current_image!="")
                            {
                                //current image is available
                                //remove the image
                                $remove_path="../images/food/".$current_image;
                                $remove=unlink($remove_path);

                                //check whether image is removed or not
                                if($remove==false)
                                {
                                    //failed to remove image
                                    $_SESSION['remove-failed']="Failed to remove current image.";
                                    header('location:'.SITEURL.'admins/manage-food.php');
                                    die();
                                    
                                }

                            }
                        } else {
                            $image_name = $current_image;
                        }
                    } else {
                        $image_name = $current_image;
                    }   
                           

                    
                                      
                
                    //4. Update the database
                    $sql3 = "UPDATE tbl_food SET
                        title='$title',
                        description='$description',
                        price=$price,
                        image_name='$image_name',
                        category_id='$category',
                        featured='$featured',
                        active='$active'
                        WHERE id='$id'
                    ";

                    //execute the sql query
                    $res3=mysqli_query($conn,$sql3);

                    //check whether the query is executed or not
                    if($res3==true){
                        //query executed and food updated
                        $_SESSION['update']="Food Updated Successfully.";
                        //redirect to manage food page
                        header('location:'.SITEURL.'admins/manage-food.php');

                    }
                    else
                    {
                        //Failed to update
                        $_SESSION['update']="Failed to update Food.";
                        //redirect to manage food page
                        header('location:'.SITEURL.'admins/manage-food.php');

                    }    

                }
                ?>
                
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
