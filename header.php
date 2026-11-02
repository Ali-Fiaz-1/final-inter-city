<?php

session_start();

	error_reporting(0);
include('connection.php');

?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Final Project CS619</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
 

  
  <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="assets/js/bootstrap.min.js" rel="stylesheet" type="text/javascript">
  <link href="assets/js/jquery.js" rel="stylesheet" type="text/javascript">
  

  <style>
	/* carousel */
.media-carousel 
{
  margin-bottom: 0;
  padding: 0 40px 30px 40px;
  margin-top: 30px;
}
/* Previous button  */
.media-carousel .carousel-control.left 
{
  left: -12px;
  background-image: none;
  background: none repeat scroll 0 0 #222222;
  border: 4px solid #FFFFFF;
  border-radius: 23px 23px 23px 23px;
  height: 40px;
  width : 40px;
  margin-top: 30px
}
/* Next button  */
.media-carousel .carousel-control.right 
{
  right: -12px !important;
  background-image: none;
  background: none repeat scroll 0 0 #222222;
  border: 4px solid #FFFFFF;
  border-radius: 23px 23px 23px 23px;
  height: 40px;
  width : 40px;
  margin-top: 30px
}
/* Changes the position of the indicators */
.media-carousel .carousel-indicators 
{
  right: 50%;
  top: auto;
  bottom: 0px;
  margin-right: -19px;
}
/* Changes the colour of the indicators */
.media-carousel .carousel-indicators li 
{
  background: #c0c0c0;
}
.media-carousel .carousel-indicators .active 
{
  background: #333333;
}
.media-carousel img
{
  width: 250px;
  height: 100px
}
/* End carousel */
	
	  footer{background-color: #000; padding: 25px; color:#fff;}
       ul, li{list-style-type: none;}
       .list{margin-top: 15px;}
	  footer, a {
		  
		  text-decoration: none !important;
		  color: #fff !important;
	  }
	  
	  
	  .copyright {
		      
		  
   background-color: #000000e3;
    color: #fff;
    padding: 15px;
	  }
	  .section-heading h2{
	text-align:center;
	color:white;
	font-family:Monotype Corsiva;
	
}



  .card-product:after {
    content: "";
    display: table;
    clear: both;
    visibility: hidden; }
  .card-product .price-new, .card-product .price {
    margin-right: 5px; }
  .card-product .price-old {
    color: #999; }
  .card-product .img-wrap {
    border-radius: 3px 3px 0 0;
    overflow: hidden;
    position: relative;
    height: 220px;
    text-align: center; }
    .card-product .img-wrap img {
      max-height: 100%;
      max-width: 100%;
      object-fit: cover; }
      
      .card-product .info-wrap {
    overflow: hidden;
    padding: 15px;
    border-top: 1px solid #eee; }
  .card-product .action-wrap {
    padding-top: 4px;
    margin-top: 4px; }
  .card-product .bottom-wrap {
    padding: 15px;
    border-top: 1px solid #eee; }
  .card-product .title {
    margin-top: 0; }
	
	.col-lg-12 {
		
		border:1px solid#000;
		    padding: 15px;
	}
	
	</style>

</head>

<body>

<div class="container">
			<div class="row">
			<div class="col-lg-12">
            <marquee style="background-color:#607D8B"><h4 style="color:#fff; font-family:'Comic Sans MS', cursive">e-CarPool Final Year Project CS619 Virtual University of Pakistan</h4></marquee>

</div>
</div>
</div>



			<div class="container">
			<div class="row">
			<div class="col-lg-12">
			
<nav class="navbar navbar-inverse">
  
    <div class="navbar-header">
      <a class="navbar-brand" href="#">eCarPooL </a>
    </div>
   
    <ul class="nav navbar-nav">
		<li class="active"><a href="index.php">Home</a></li>
        
		 <li style="float: right;"><a href="#">					   <i class="fa fa-user" aria-hidden="true" style="margin-left: 25px;"></i>
<?php echo $_SESSION['name']; ?></a></li>
        
     
     <?php 
     if (isset($_SESSION['email'])) {
		
		
		echo '
			<li style="float: right;"><a href="logout.php">Logout</a></li>
			<li style="float: right;"><a href="feedback.php">Feedback</a></li>
     
		   <li style="float: right;"><a href="order_details.php">Booking Details</a></li>


		   
		   ';

      }
	  
	  else {
      
      echo '
	  <li><a href="admin/index.php">Admin Login</a></li>
    <li><a href="driver/index.php">Driver Login</a></li>
    
      <li><a href="login.php">Passenger Login</a></li>
      <li><a href="register.php">Register</a></li>';
	  }
		 ?>
		 
		 
    </ul>
     <form class="navbar-form navbar-left" method="POST" action="search.php">
      <div class="form-group">
        <input type="text" class="form-control" placeholder="Search" name="search">
      </div>
      <button type="submit" class="btn btn-default" name="submit">Submit</button>
    </form>
   
  </div>
</nav>

		</div>
	</div>
</div>


<div class="container">
      <div class="row">
      <div class="col-lg-12">
      <img src="images/jewellery.png" class="img-responsive"  style="width: 1145px; height: 300px;">
        </div>
  </div>
  </div>