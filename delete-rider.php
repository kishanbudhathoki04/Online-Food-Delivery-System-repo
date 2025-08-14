<?php
// include constants
include('../config/constants.php');
include('../config/check-login.php');
//1.Get the id of admin to delete
$id = $_GET['id'];
//2.create SQL Query todelete admin
$sql="DELETE FROM tbl_rider WHERE id=$id";
//3.Execute query using mysqli_query
$res=mysqli_query($conn,$sql);
//check query is executed or not 
if($res=TRUE)
{
    //succesful and deletye admin
    //echo"admin deleted";
    //create session variable to display message
    $_SESSION['delete']="Rider Deleted Successfully!";
    //redirect to manage admin page
    header("location:".SITEURL.'admins/manage-rider.php');
}
else{
    //failed to delete admin
    //echo"Failed";
    $_SESSION['delete']="Failed to delete Rider ";
    header("location:".SITEURL.'admins/manage-rider.php');
}



?>
