<?php



include('header.php');



if (isset ($_POST['submit']))
{
	
$name      	= $_POST['name'];
$cnic      	= $_POST['cnic'];
$email 		= $_POST['email'];
$mobile 	= $_POST['mobile'];
$city 		= $_POST['city'];
$item 		= $_POST['item'];
$plan 		= $_POST['plan'];
$method 	= $_POST['method'];


$image =$_FILES['img']['name'];
	$image_tmp = $_FILES['img']['tmp_name'];
move_uploaded_file($image_tmp, "upload/$image");


$update = "insert into orders (name, cnic, email, mobile, city, book_item, installment_plan, method, copy, status) values ('$name', '$cnic', '$email', '$mobile', '$city', '$item', '$plan', '$method', '$image', 'Proceed')";
$set = mysqli_query ($con, $update);

if ($set) {

echo "<script> alert ('Your Order has been Proceed') </script>";	
	
}
	else {
	echo "<script> alert ('Error..!! please try gain ') </script>";
	
		
	}
	
}


?>
<div class="container">
<div class="row">
<div class="col-lg-12">



<form class="form-horizontal" method="post">
<fieldset>

<!-- Form Name -->
<center><legend><h1>Book your Order</h1></legend></center>

<!-- Text input-->

  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Full Name</label>  
  <div class="col-md-5">
  <input id="textinput" name="name" type="text" class="form-control input-md" value="<?php echo $_SESSION['name']; ?>" required readonly>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">CNIC Number</label>  
  <div class="col-md-5">
  <input id="textinput" name="cnic" type="text" class="form-control input-md" required>
    
  </div>
</div>


<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Email</label>  
  <div class="col-md-5">
<input id="textinput" name="email" type="email" class="form-control input-md" value="<?php echo $_SESSION['email']; ?>" required readonly>
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Mobile Number</label>  
  <div class="col-md-5">
  <input id="textinput" name="mobile" type="number" class="form-control input-md" placeholder="Enter Mobile Number">
    
  </div>
</div>




<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Address</label>  
  <div class="col-md-5">
  <input id="textinput" name="city" type="text" class="form-control input-md" required placeholder="Enter your Address">
    
  </div>
</div>

<?php


$con = mysqli_connect ("localhost", "root", "", "damas_m");


$name= $_GET['order'];

         $qry = "SELECT * FROM items where price='$name'";
          $run = mysqli_query($con, $qry);

          while($row = mysqli_fetch_array($run))
          {
			  
			 
			  
			  
			  
            $id = $row['id'];
            $title  = $row['title'];
            $price = $row['price'];
			$category = $row['category'];
			$image = $row['image'];

		  }
		 
		 
?>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Book Item</label>  
  <div class="col-md-5">
  <input id="textinput" name="item" type="text" class="form-control input-md" value="<?php echo $title ; ?>" required readonly>
  
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Select Installment Plan</label>  
  <div class="col-md-5">
  <select id="textinput" name="plan" class="form-control input-md" required>
  
  <option value="">Select Installment Plan
<option value="3 Months">3 Months </option>
<option value="6 Months">6 Months </option>
<option value="8 Months">8 Months </option>
<option value="12 Months">12 Months </option>
<option value="18 Months">18 Months </option>
<option value="Full Payment">Full Payment </option>
  </select>
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Payment Method</label>  
  <div class="col-md-5">
  <select class="form-control" name="method" required>
  <option value=""> Select Option
  <option value="Cash on Delivery">Cash on Delivery </option>
  </select>
  </div>
</div>



<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Upload CNIC or Bank Statements Copy</label>  
  <div class="col-md-5">
  <input id="textinput" name="img" type="file" class="form-control input-md" required>
    
  </div>
</div>


<div class="form-group">  
  <div class="col-md-4"></div>
  <div class="col-md-4">
<center> <input name="submit" type="submit" value="Submit" class=" input-md btn btn-success">
    </center>
  </div>
</div>

</fieldset>
</form>
</div>
</div>
</div>






<?php include('footer.php'); ?>