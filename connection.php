<?php
session_start();
define('SITEURL','http://localhost/Project/');
define('LOCALHOST','localhost');
define('DB_USERNAME', 'root'); //username
define('DB_PASSWORD','');    //
define('DB_NAME','admin');


//execute query and save in database
$conn = mysqli_connect(LOCALHOST,DB_USERNAME,DB_PASSWORD)or die(mysqli_error());//database connection
$db_select = mysqli_select_db($conn,DB_NAME) or die(mysqli_error());

?>
