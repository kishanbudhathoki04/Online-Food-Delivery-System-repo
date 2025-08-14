<?php
include("connection.php");//for header
session_destroy();  // destroy all of the session variables if any exist
header('location:'.SITEURL.'index.php');   // redirect back to the login page
?>