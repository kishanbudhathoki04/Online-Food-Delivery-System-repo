<?php
include('../config/constants.php');
if(isset($_GET['id']) AND isset($_GET['image_name']))
{
    //process to delete
    //echo"process to delete";
    //1.Get id and imagename
    $id=$_GET['id'];
    $image_name=$_GET['image_name'];
    
    //2.Remove the image if available
    //check whether image is available or not and delete only if available
    if($image_name!="")
    {
        //it has image and need to remove from folder
        //get the image path
        $path="../images/food/".$image_name;
        //remove image file from folder
        $remove=unlink($path);
        //check whether the image is removed or not
        if($remove==false)
       {
        //failed to remove image
        $_SESSION['upload']="Failed to remove image file";
        //redirect to manage food
        header('location:'.SITEURL.'admins/manage-food.php');
        die();
       }
        
    }    

    //3.Delete food from database
    $sql="DELETE FROM tbl_food WHERE id=$id";
    //execute the query
    $res=mysqli_query($conn,$sql);
    //check whether the query executed or not and set the session message respectively
    if($res==true)
    {
        //food deleted
        $_SESSION['delete']="Food deleted successfully";
        header('location:'.SITEURL.'admins/manage-food.php');
    }
    else
    {
        //failed to delete food
        $_SESSION['delete']="Failed to delete Food";
        header('location:'.SITEURL.'admins/manage-food.php');
    }
    

    //4.Redirect to manage food page with message

}
else
{
    //redirect to manage category page
    $_SESSION['unauthorize']="Unauthorized access";
    header('location:'.SITEURL.'admins/manage-food.php');
}
?>