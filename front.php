<!DOCTYPE html>
<html>
<head>
    <title>front</title>
    
	<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: sans-serif;
}

html, body {
    height: 100%;
}

body {
    display: flex;
    flex-direction: column;
}

header {
    height: 60px;
    width: 100%;
    position: absolute;
    top: 0;
    z-index: 2;
}

#logo {
    line-height: 60px;
    margin-left: 40px;
    display: inline-block;
    cursor: pointer;
    font-size: 50px;
    font-weight: bold;
    color: rgb(231, 99, 11); /* orange */
}

#logo:hover {
    color: #eef9ff; /* white */
}

#logo-s {
    color: #eef9ff; /* white */
    margin-left: 5px;
}

#logo:hover #logo-s {
    color: rgb(231, 99, 11); /* orange */
}

.sign {
    float: right;
    line-height: 60px;
    margin-right: 40px;
}

.sign a {
    color: #fff;
    font-weight: bold;
    text-decoration: none;
}

.act {
    border: 2px solid #fff;
    border-radius: 50px;
    padding: 6px 15px;
}

.sign a:hover {
    color: #f44336;
    border-color:  #f44336; 
}
/* Slider */
.slider {
    position: relative;
    width: 100%;
    height: 100vh;
    background: #2c3e50; /* dark blue */
    flex-grow: 1;
}

.myslide {
    height: 100%;
    display: none;
    overflow: hidden;
}

.prev, .next {
    position: absolute;
    top: 50%;
    transform: translate(0, -50%);
    font-size: 50px;
    padding: 15px;
    cursor: pointer;
    color: #fff;
    transition: 0.1s;
    user-select: none;
}

.prev:hover, .next:hover {
    color: #00a7ff; /* blue */
}

.next {
    right: 0;
}

.dotsbox {
    position: absolute;
    left: 50%;
    transform: translate(-50%);
    bottom: 20px;
    cursor: pointer;
}

.dot {
    display: inline-block;
    width: 15px;
    height: 15px;
    border: 3px solid #fff;
    border-radius: 50%;
    margin: 0 10px;
    cursor: pointer;
}

/* Active and Dot Hover */
.active, .dot:hover {
    border-color: #00a7ff; /* blue */
}

/* Fade Animation */
.fade {
    -webkit-animation-name: fade;
    -webkit-animation-duration: 1.5s;
    animation-name: fade;
    animation-duration: 1.5s;
}

@-webkit-keyframes fade {
    from {opacity: 0.8}
    to {opacity: 1}
}

@keyframes fade {
    from {opacity: 0.8}
    to {opacity: 1}
}

/* Text Animation */
.txt {
    position: absolute;
    color: #fff;
    letter-spacing: 2px;
    line-height: 35px;
    top: 25%;
    left: 15%;
    -webkit-animation-name: posi;
    -webkit-animation-duration: 2s;
    animation-name: posi;
    animation-duration: 2s;
    z-index: 1;
}

@-webkit-keyframes posi {
    from {left: 25%;}
    to {left: 15%;}
}

@keyframes posi {
    from {left: 25%;}
    to {left: 15%;}
}

.txt h1 {
    color: #f44336;
    font-size: 50px;
    margin-bottom: 20px;
}

.txt p {
    font-weight: bold;
    font-size: 20px;
}

/* Image Zoom Animation */
img {
    transform: scale(1.5, 1.5);
    -webkit-animation-name: zoomin;
    -webkit-animation-duration: 40s;
    animation-name: zoomin;
    animation-duration: 40s;
}

@-webkit-keyframes zoomin {
    from {transform: scale(1, 1);}
    to {transform: scale(1.5, 1.5);}
}

@keyframes zoomin {
    from {transform: scale(1, 1);}
    to {transform: scale(1.5, 1.5);}
}
	</style>
</head>
<body >
	<header>
		<div id="logo">Fastt<span id="logo-s">Food</span></div>
		<span class="sign"><a class="act" href="index.php">Login</a></span>
		<span class="sign"><a class="act" href="registration.php">Register</a></span>
		
	</header>
	
    <div class="slider">
		<!-- fade css -->
		<div class="myslide fade">
			<div class="txt">
				<h1>We Offer</h1>
				<p>Fastt Food Delivery Company has established itself as a premier choice for food enthusiasts seeking quick, <br> reliable, and delicious meal options.Renowned for its exceptional service,Fastt Food consistently delivers a wide <br> variety of culinary delights from restaurant to your doorstep.The company prides itself on its punctuality, <br> ensuring that every order arrives fresh and hot, no matter the distance.</p>
			</div>
			<img src="./photos/1000_F_240904946_9CKWwRDHqwXSWIAXvUj1GnpNLfv0tiNs.jpg" style="width: 100%; height: 150%;">
		</div>
		
		<div class="myslide fade">
			<div class="txt">
				<h1>Our Achievment</h1>
				<p>Fastt Food Delivery Company has achieved remarkable success in the food delivery industry, <br> becoming a market leader through its commitment to excellence and innovation. <br> Fastt Food Delivery's achievements are a testament to their unwavering focus on quality, innovation, <br> and customer-centricity.</p>
			</div>
			<img src="./photos/1000_F_279757406_PjHAMPHNAEyf5NvyEYlC7mJNRKHHkmCz.jpg" style="width: 100%; height: 150%;">
		</div>
		
		<div class="myslide fade">
			<div class="txt">
				<h1>Our Goal</h1>
				<p>Fastt Food Delivery Company is driven by a clear and ambitious goal: <br> to revolutionize the dining experience for its customers by providing unparalleled convenience, <br>variety, and quality. At the heart of this mission is a commitment to ensuring that every customer <br>can enjoy their favorite meals from the comfort of their home or office with just a few clicks.<br>  Fastt Food Delivery seeks to make every meal special, <br>aiming to become an indispensable part of their customers' lives.</p>
			</div>
			<img src="./photos/victoria-shes-UC0HZdUitWY-unsplash.jpg" style="width: 100%; height: 200%;">
		</div>
		
		
		
		
		<!-- /fade css -->
		
		<!-- onclick js -->
		<a class="prev" onclick="plusSlides(-1)">&#10094;</a>
  		<a class="next" onclick="plusSlides(1)">&#10095;</a>
		
		<div class="dotsbox" style="text-align:center">
			<span class="dot" onclick="currentSlide(1)"></span>
			<span class="dot" onclick="currentSlide(2)"></span>
			<span class="dot" onclick="currentSlide(3)"></span>
			
		</div>
		<!-- /onclick js -->
	</div>
	
<script src="front.js"></script>
</body>
</html>


