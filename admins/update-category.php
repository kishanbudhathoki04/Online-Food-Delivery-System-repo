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
                <h1>Update Category</h1>
                <br><br>

                <?php
                //check whether id is set or not
                if(isset($_GET['id']))
                {
                    //get the id and all other details
                    //echo "Getting the data";
                    $id = $_GET['id'];

                    //create sql query to get all other details
                    $sql = "SELECT * FROM tbl_category WHERE id=$id";

                    //execute the query
                    $res=mysqli_query($conn, $sql);

                    //count the rows to check whether the id is valid or not
                    $count = mysqli_num_rows($res);

                    if($count==1)
                    {
                        //get the data
                        $row = mysqli_fetch_assoc($res);
                        $title = $row['title'];
                        $current_image = $row['image_name'];
                        $featured = $row['featured'];
                        $active = $row['active'];
                    }
                    else
                    {
                        //redirect to manage category page with session message
                        //echo"not happening";
                        $_SESSION['no-category-found'] = "Category not found.";
                        header('location:'.SITEURL.'admins/manage-category.php');
                        ob_end_flush();
                    }
                }
                else
                {
                    //redirect to manage category page
                    
                    header('location:'.SITEURL.'admins/manage-category.php');
                    
                }
                ?>

                <form action="" method="POST" enctype="multipart/form-data">
                <table class="tbl">
                    <tr>
                        <td>Title</td>
                        <td>
                            <input type="text" name="title" value="<?php echo $title; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Current image</td>
                        <td>
                            <?php
                            if($current_image!="")
                            {
                                //display the image
                                ?>
                                <img src="<?php echo SITEURL; ?>images/category/<?php echo $current_image; ?>" width="150px">
                                <?php
                            }
                            else
                            {
                                //display message
                                echo"image not Added";
                            }
                            ?>
                        </td>
                    </tr> 

                    <tr>
                        <td>New image</td>
                        <td>
                            <input type="file" name="image">
                        </td>
                    </tr>

                    <tr>
                        <td>Featured: </td>
                        <td>
                            <input <?php if($featured=="Yes"){echo"checked";}?> type="radio" name="featured" value="Yes">Yes

                            <input <?php if($featured=="No"){echo"checked";}?> type="radio" name="featured" value="No">No
                            
                        </td>
                    </tr>

                    <tr>
                        <td>Active: </td>
                        <td>
                            <input <?php if($active=="Yes"){echo"checked";}?> type="radio" name="active" value="Yes">Yes
                            <input <?php if($active=="No"){echo"checked";}?> type="radio" name="active" value="No">No
                            
                        </td>
                    </tr>

                    <tr>
                        <td>
                         <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                         <input type="hidden" name="id" value="<?php echo $id; ?>">
                         <input type="submit" name="submit" value="Update Category" class="btn-secondary">
                        </td>
                    </tr>


                </table>
                </form>

                <?php
                 if(isset($_POST['submit']))
                 {
                    // echo"clicked";
                    //1.get all the values from our form
                    $id=$_POST['id'];
                    $title= $_POST['title'];
                    $current_image=$_POST['current_image'];
                    $featured=$_POST['featured'];
                    $active=$_POST['active'];

                    //2.updating new image if selected
                    //check whether the image is selected or not
                    if(isset($_FILES['image']['name']))
                    {
                        //Get image details
                        $image_name=$_FILES['image']['name'];

                        //check whether the image is available or not
                        if($image_name!="")
                        {
                            //image available
                            //A.upload the new image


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
                            header('location:'.SITEURL.'admins/manage-category.php');
                            //stop the process
                            die();
                            }


                            //B.remove the current image if available
                            if($current_image!="")
                            {
                                $remove_path= "../images/category/".$current_image;
                                $remove=unlink($remove_path);
                                //check whether the image is removed or not
                                //if failed to remove then display message and stop the process
                                if($remove==false)
                                {
                                    //failed to remove image
                                    $_SESSION['failed-remove']="Failed to remove current image";
                                    header('location:'.SITEURL.'admins/manage-category.php');
                                    die();//stop the process
                                }

                            }
                            

                        }
                        else{
                            $image_name=$current_image;
                        }

                    }
                    else
                    {
                        $image_name=$current_image;
                    }


                    //3.update the database
                    $sql2= "UPDATE tbl_category SET
                    title='$title',
                    image_name='$image_name',
                    featured='$featured',
                    active='$active'
                    WHERE id= $id
                    ";

                    //execute the query
                    $res2= mysqli_query($conn,$sql2);

                    //4.redirect to manage category with message
                    //check whether query executed or not.
                    if($res2==true)
                    {
                        //category updated
                        $_SESSION['update']="Category updated successfully!!";
                        header('location:'.SITEURL.'admins/manage-category.php');
                    }
                    else
                    {
                        //failed to update category
                        $_SESSION['update']="Failed to update Category!!";
                        header('location:'.SITEURL.'admins/manage-category.php');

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
