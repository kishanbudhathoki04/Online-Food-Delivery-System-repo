<?php
include("connection.php");

if(isset($_POST['submit'])){
	$username=$_POST['username'];
	$email=$_POST['email'];
	$phone=$_POST['phone'];
	$password=md5($_POST['password']);
	$cpassword=md5($_POST['cpassword']);
	$full_name=$_POST['fullname'];

	$sql="select * from users where username='$username'";
	$result=mysqli_query($conn,$sql);
	$count_user=mysqli_num_rows($result); 

	if($count_user==0){
		if ($password==$cpassword){
			$sql ="insert into users(username,email,phone,full_name,password) values('$username','$email','$phone','$full_name','$password')";
			$result=mysqli_query($conn,$sql);
            $_SESSION['register'] = "Registration successful!";
			header('location:'.SITEURL.'index.php');

		}
		else{
			$_SESSION['register'] = "Password doesnot match!!";
			header('location:'.SITEURL.'registration.php');
			
		}
	}
	else{
		$_SESSION['exist'] = "User already exist!!";
		header('location:'.SITEURL.'index.php');
		
	}
	 

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="registration.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>REGISTRATION FORM</h2>
        </div>
        
        <?php
             if(isset($_SESSION['register']))
                {
                    echo $_SESSION['register']; // Displaying session message
                    unset($_SESSION['register']);//Removing session message
                }
                ?>
                
        <form action="registration.php" method="POST" class="form" id="form"  onsubmit="return myFun()">
            <div class="form-control">
                <label>Full name</label>
                <input type="text" name="fullname" id="fullname" placeholder="Enter your full name">
                <span id="err_name"></span>
            </div>

            <div class="form-control">
                <label>Username</label>
                <input type="text" name="username" id="username" placeholder="Enter your username">
                <span id="err_username"></span>
            </div>

            <div class="form-control">
                <label>Email</label>
                <input type="text" name="email" id="email" placeholder="Enter your Email">
                <span id="err_email"></span>
            </div>

            <div class="form-control">
                <label>Phone</label>
                <input type="text" name="phone" id="phone" placeholder="Enter your Phone number">
                <span id="err_phone"></span>
            </div>

            <div class="form-control">
                <label>Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your Password">
                <span id="err_password"></span>
            </div>

            <div class="form-control">
                <label>Confirm Password</label>
                <input type="password" name="cpassword" id="cpassword" placeholder="Enter your Confirm Pssword">
                <span id="err_cpassword"></span>
            </div>
            <input type="submit" value="Submit" name="submit" class="button">
            <a href="index.php"><p>I already have account</p></a>
        </form>

    </div>
    <script>
        function myFun(){
           var isValid=true;

           var fullname=document.getElementById("fullname").value;
           var password=document.getElementById("password").value;
           var cpassword=document.getElementById("cpassword").value;
           var phone=document.getElementById("phone").value;
           var email=document.getElementById("email").value;
           var username=document.getElementById("username").value;

           var correct_way= /^[A-Za-z]+(?: [A-Za-z]+){0,2}$/;
           var password_regex=/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?!.*\s).{6,20}$/;
           var email_regex=/^[a-zA-Z][a-zA-Z0-9._%+-]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
           var username_regex=/^[a-zA-Z][a-zA-Z0-9_\.]{2,19}$/

            //for Fullname
           if (fullname == "") {
                document.getElementById("err_name").innerHTML = "Please enter your name";
                isValid = false;
            } else if (fullname.length < 3) {
                document.getElementById("err_name").innerHTML = "Name must be 3 character";
                isValid = false;
            } else if (fullname.length > 30) {
                document.getElementById("err_name").innerHTML = "Name must be less than 30 character";
                isValid = false;
            } else if (!fullname.match(correct_way)) {
                document.getElementById("err_name").innerHTML = "No only spaces,no special characters,only alphabets are allowed";
                isValid = false;
            } else {
                document.getElementById("err_name").innerHTML = ""; // Clear error message
            }
            
            //for Password and confirm password

            if (password == "") {
                document.getElementById("err_password").innerHTML = "Please enter your password";
                isValid = false;
            } else if (password.length < 6) {
                document.getElementById("err_password").innerHTML = "Password length must be more than 6 characters";
                isValid = false;
            } else if (password.length > 20) {
                document.getElementById("err_password").innerHTML = "Password length must be less than 20 characters";
                isValid = false;
            } else if (!password.match(password_regex)) {
                document.getElementById("err_password").innerHTML = "Password must contains at least one uppercase letter, one lowercase letter, one digit, and no spaces:";
                isValid = false;    
            } else if (password != cpassword) {
                document.getElementById("err_cpassword").innerHTML = "Password does not match";
                isValid = false;
            } else {
                document.getElementById("err_password").innerHTML = ""; // Clear error message
                document.getElementById("err_cpassword").innerHTML = ""; // Clear error message
            }

            //for phone number
            if (phone == "") {
                document.getElementById("err_phone").innerHTML = "Please enter your phone number";
                isValid = false;
            } else if (isNaN(phone)) {
                document.getElementById("err_phone").innerHTML = "Enter only numbers";
                isValid = false;
            } else if (phone.length < 10) {
                document.getElementById("err_phone").innerHTML = "Phone number length must be 10 digits";
                isValid = false; 
            } else if (phone.length > 10) {
                document.getElementById("err_phone").innerHTML = "Phone number length must be 10 digits";
                isValid = false;        
            } else if (phone.charAt(0)!=9) {
                document.getElementById("err_phone").innerHTML = "Phone number must start with 9";
                isValid = false;        
            } else {
                document.getElementById("err_phone").innerHTML = ""; // Clear error message
            }   
            
            //for email
            if (email == "") {
                document.getElementById("err_email").innerHTML = "Please enter your email";
                isValid = false;
            } else if (!email.match(email_regex)) {
                document.getElementById("err_email").innerHTML = "Enter valid email";
                isValid = false;
            } else {
                document.getElementById("err_email").innerHTML = ""; // Clear error message
            } 

            //for username
            if (username == "") {
                document.getElementById("err_username").innerHTML = "Please enter username";
                isValid = false;
            } else if (username.length < 3) {
                document.getElementById("err_username").innerHTML = "Username must be 3 character";
                isValid = false;
            } else if (username.length > 20) {
                document.getElementById("err_username").innerHTML = "Name must be less than 30 character";
                isValid = false;
            } else if (!username.match(username_regex)) {
                document.getElementById("err_username").innerHTML = "Any spaces, special characters, or underscores are not allowed as the first character.";
                isValid = false;
            } else {
                document.getElementById("err_username").innerHTML = ""; // Clear error message
            }

            return isValid;
       }
        
    </script>
    
</body>
</html>