<?php
//authorization-access control
//check whether the user is logged in or not
if(!isset($_SESSION['user'])){
//user is not login
//redirect to loginpage with msg
$_SESSION['no-login-msg']="You must be logged in to view this page. Please Login.";
header('location:'.SITEURL.'admins/login.php');
}
?>