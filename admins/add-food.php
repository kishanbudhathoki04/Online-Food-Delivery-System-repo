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
                <h1>Add Food</h1>
                <br><br>
                <?php
                if(isset($_SESSION['upload']))
                {
                    echo $_SESSION['upload'];
                    unset($_SESSION['upload']);
                }
                ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <table class="tbl">
                        <tr>
                            <td>Title: </td>
                            <td>
                                <input type="text" id="title" name="title" placeholder="Title of the food">
                            </td>
                        </tr>

                        <tr>
                            <td>Description: </td>
                            <td>
                                <textarea name="description" cols="30" rows="5" placeholder="Description of the food"></textarea>
                            </td>
                        </tr>

                        <tr>
                            <td>Price: </td>
                            <td>
                                <input type="number" name="price">
                            </td>
                        </tr>

                        <tr>
                            <td>Select Image: </td>
                            <td>
                                <input type="file" name="image">
                            </td>
                        </tr>

                        <tr>
                            <td>Category: </td>
                            <td>
                                <select name="category">

                                  <?php
                                  //create php code to display categories from database
                                  //1.create sql to get all active categories from database
                                  
                                  $sql = "SELECT * FROM tbl_category WHERE active='Yes'";

                                  //execute the query
                                  $res=mysqli_query($conn, $sql);

                                  //count rows to check whether we have categories or not
                                  $count = mysqli_num_rows($res);

                                  //if count is greater than zero, we have categories else we do not have categories

                                  if($count>0)
                                  {
                                    //we have category
                                    while($row=mysqli_fetch_assoc($res))
                                    {
                                        //get the details of categories
                                        $id = $row['id'];
                                        $title = $row['title'];

                                        ?>

                                        <option value="<?php echo $id; ?>"><?php echo $title; ?></option>

                                        <?php
                                    }
                                  }
                                  else
                                  {
                                    //we donot have category
                                    ?>
                                    <option value="0">No Categories Found</option>
                                    <?php
                                  }
 
                                  //2.display on dropdown

                                  ?>

                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td>Featured: </td>
                            <td>
                                <input type="radio" name="featured" value="Yes">Yes
                                <input type="radio" name="featured" value="No">No
                            </td> 
                        </tr>

                        <tr>
                            <td>Active: </td>
                            <td>
                                <input type="radio" name="active" value="Yes">Yes
                                <input type="radio" name="active" value="No">No
                            </td> 
                        </tr>

                        <tr>
                            <td colspan="2">
                                <input type="submit" name="submit" value="Add Food" class="btn-secondary">
                            </td>
                        </tr>
                    </table>

                </form>

                <?php
                //check whether the button is clicked or not
                if(isset($_POST['submit']))
                {
                    //add the food in database
                    // echo"clicked";
                    //1.Get the data from form
                    $title = $_POST['title'];
                    $description = $_POST['description'];
                    $price= $_POST['price'];
                    $category = $_POST['category'];
                    //check whether radio button for featured and active are checked or not
                    if(isset($_POST['featured']))
                    {
                    $featured= $_POST['featured'];
                    }
                    else
                    {
                    $featured= "No";//setting default value
                    }
                    if(isset($_POST['active']))
                    {
                    $active= $_POST['active'];
                    }
                    else
                    {
                    $active= "No";//setting default value
                    }

                    


                    //2.upload image if selected
                    //check whether the select image is clicked or not and upload the image only if the image is selected
                    if(isset($_FILES['image']['name']))
                    {
                        //get the details of the selected image
                        $image_name=$_FILES['image']['name'];

                        //check whether the image is selected or not and upload image only if selected
                        if($image_name!="")
                        {
                            //image is selected
                            //1.rename the image
                            //get the extension of selected image(jpg,png,gif,etc)"kishan-budha.jpg" kishan-budha jpg
                            $image_info = explode (".", $image_name);
                            $ext = end ($image_info);
                            //create new name for image
                            $image_name="Food-Name-".rand(0000,9999).".".$ext;//new image name may be "Food-Name-657.jpg"
                            //2.upload the image
                            //get the src path and destination path
                            //source path is the current location of the image
                            $src=$_FILES['image']['tmp_name'];
                            //destination path for the image to be uploaded
                            $dst="../images/food/".$image_name;
                            //finally upload the food image
                            $upload=move_uploaded_file($src,$dst);
                            //check whether image uploaded or not
                            if($upload==false)
                            {
                                //failed to upload the image
                                //redirect to add food page
                                $_SESSION['upload']="Failed to upload image";
                                header('location:'.SITEURL.'admins/add-food.php');
                                //stop the process
                                die();
                            }
                            else
                            {
                                //
                            }
                            
                        }
                    }
                    else
                    {
                        //don't upload image and set the image_name value as blank
                        $image_name="";
                    }


                    //3.insert into database
                    //create sql query to save or add food
                    //for numerical we do not need to pass value inside quotes '' but for string value it is compulsory to add quotes ''
                    $sql2 = "INSERT INTO tbl_food SET
                        title='$title',
                        description='$description',
                        price=$price,
                        " . ($image_name ? "image_name='$image_name'," : "") . "
                        category_id=$category,
                        featured='$featured',
                        active='$active'
                    ";

                    

                    //execute the query
                    $res2=mysqli_query($conn,$sql2);
                

                    //check whether data inserted or not
                    //4.redirect with message to manage food page
                    if($res2==true)
                    {
                        //data inserted successfully
                        //create a session variable to display message
                        $_SESSION['add']="Food Added Successfully.";
                        header('location:'.SITEURL.'admins/manage-food.php');
                        
                        
                    }
                    else
                    {
                        $_SESSION['add']="Failed to add Food.";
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

</script>
</body>
</html>



