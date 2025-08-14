<?php
include('../config/constants.php');//for header
session_destroy();  // destroy all of the session variables if any exist
header('location:'.SITEURL.'admins/login.php');   // redirect back to the login page
?>