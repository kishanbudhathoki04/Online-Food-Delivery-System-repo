<?php
//include constants file
include('../config/constants.php');
//echo "Delete page";
//check whether the id and image_name value is set or not
if(isset($_GET['id']) AND isset($_GET['image_name']))
{
    //get value and delete
    $id= $_GET['id'];
    $image_name= $_GET['image_name'];

    //remove the image if available 
    if($image_name != "")
    {
        //image is available. so remove it
        $path = "../images/category/".$image_name;
        //remove the image
        $remove = unlink($path);
        //if failed to remove image then add an error message and stop the process
        if($remove==false)
        {
            //set the session message
            //redirect to manage category page
            //stop the process
            $_SESSION['remove']= "Failed to remove category image.";
            header('location:'.SITEURL.'admins/manage-category.php');
            die();
        }
    }

    //delete data from database
    //sql query to delete data from database
    $sql = "DELETE FROM tbl_category WHERE id=$id";

    //execute the query
    $res = mysqli_query($conn, $sql);

    //check whether the data is deleted from database or not
    if($res=true)
    {
        //set success message and redirect
        $_SESSION['delete-cat'] = "Category deleted successfully.";
        //redirect to manage category
        header('location:'.SITEURL.'admins/manage-category.php');
        
    }
    else
    {
        //set fail message and redirect
        $_SESSION['delete-cat'] = "failed to delete category.";
        //redirect to manage category
        header('location:'.SITEURL.'admins/manage-category.php');
    }

    

}
else{
    //redirect to category page
    header('location:'.SITEURL.'admins/manage-category.php');
   
}
?>