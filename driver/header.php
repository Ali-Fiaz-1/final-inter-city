<?php

session_start();

include('connection.php');


?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Driver Panel</title>

 <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="assets/js/bootstrap.min.js" rel="stylesheet" type="text/javascript">
  <link href="assets/js/jquery.js" rel="stylesheet" type="text/javascript">

<style>
	
	.top {
		
    background-color: #47525d;
    color: #fff;
    font-weight: bold;
    font-size: 20px;
    font-family: cursive;
		
	}

	.form-control { 
		
		
		margin-bottom: 10px;
		    width: 50%;
		
}
	
	
	
	.navbar-right {
    float: right!important;
    margin-right: 0px !important;
	}
	
	.col-lg-12 {
		
		    border: 1px solid;
    padding: 30px;
	}
	
	
	</style>

</head>

<body>

<div class="container-fluid">
	<div class="row">
		<div class="col-lg-12">
		
<nav class="navbar navbar-inverse">
   
    <ul class="nav navbar-nav">
      <li class="active"><a href="dashboard.php">Home</a></li>
     
<li><a href="add_category.php">Add Category  </a></li>
<li><a href="view_category.php">Manage Categories  </a></li>

     	<li><a href="add_items.php">Add Vehicles </a></li>
        <li><a href="view_items.php">Manage Vehicles</a></li>
   

          <li><a href="view_orders.php">Manage Bookings</a></li>
	 
     
   <li><a href="view_users.php" class="dropdown-toggle">Manage Users</a></li>

   <li><a href="view_reports.php" class="dropdown-toggle">Reports</a></li>


      
    </ul>
    <ul class="nav navbar-nav navbar-right">
     
     
     
   
    <?php
    if(isset($_SESSION['email']))
    {?>
    
    <li class="active"><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span>Logout</a></li>
    
    <?php }
    else {?>
  <li class="active"><a href="index.php"><span class="glyphicon glyphicon-log-in"></span>login</a></li>
    <?php }?>

		  
		  </ul>
  </div>
</nav>
</div>
	</div>
</div>


</body>
</html>