<?php

include ('connection.php');

if (isset($_POST['login']))
{
	
	
	$email=$_POST['email'];
	$pass=$_POST['password'];
	
	$xyz="select * from users where email='$email' and password='$pass' and role='Passenger'";
	
	$sql =mysqli_query($con, $xyz);
		
	$rows = mysqli_num_rows($sql);
	$row = mysqli_fetch_array($sql);

	if ($rows == 1 && $row) {

		session_regenerate_id(true);
		$_SESSION['email'] = $row['email'];
		$_SESSION['name'] = $row['name'];
		$_SESSION['role'] = 'passenger';
		echo "<script> window.open ('index.php', '_self') </script>";

	}

	else {

		echo"<script>alert('Email/Password is incorrect.')</script>";

	}
	
	
}

?>


<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<!------ Include the above in your HEAD tag ---------->

<style>
	body {
		
		background-color: #47525d;
		
	}


.main{
    margin-top: 100px;
}

.main-content {
    background-color:#009edf !important;
    border: 2px solid #009edf;
    margin: 0 auto;
    max-width: 500px;
    padding: 20px 40px;
    color: #ccc;
    text-shadow: none;

}


.input-group{
	margin: 20px 0px;
}
.input-group-addon {
    color: #009edf ;
    font-size: 17px;
}
.login-button{
    margin: 0px auto;
    max-width: 200px;;
    
}


.form-header{
    max-width: 500px;
    margin: 0 auto;
    background-color:rgba(0,0,0,.75);
    color: #fff;
    width: 100% ;
    padding: 20px 0px;
    border-top-right-radius:10px ;
    border-top-left-radius:10px 
}
.remember{
    color: black;
}



</style>



<section class="login-info">
<div class="container">
  <div class="row main">
       <div class="form-header">
          <h1 class="text-center">Passenger Login </h1>
        </div>
    <div class="main-content">
            
            <form method="post">
            
          <div class="input-group ">
            <span class="input-group-addon"><span class="glyphicon glyphicon-envelope" aria-hidden="true"></span></span>
            <input id="email" type="email" class="form-control" name="email" placeholder="Enter your Email">
          </div>
          <div class="input-group">
            <span class="input-group-addon"><span class="glyphicon glyphicon-lock" aria-hidden="true"></span></span>
            <input id="password" type="password" class="form-control" name="password" placeholder="Enter your Password">
          </div>
      
          
          <div class="form-group ">
              <input type="submit" name="login"  class="btn btn-success btn-lg btn-block login-button" value="Login">
			  <a href="index.php" id="button" class="btn btn-danger btn-lg btn-block login-button">Cancel</a>

          </div>
          
</form>
      
      </div>
    </div>
</div>
</section>