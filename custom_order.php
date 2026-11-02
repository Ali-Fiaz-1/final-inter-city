<?php

include('header.php');

error_reporting(0);

if (isset ($_POST['submit']))
{
	
$name = $_POST['name'];
$category = $_POST['category'];
$model = $_POST['model'];
$brand = $_POST['brand'];
$manufactor = $_POST['manufactor'];
$color = $_POST['color'];
$user = $_SESSION['name'];




$update = "insert into custom_orders (title,  category, model, brand, manufactor, color, user, status) values ('$name', '$category', '$model', '$brand', '$manufactor', '$color', '$user', 'Pending')";
$set = mysqli_query ($con, $update);

if ($set) {

echo "<script> window.alert ('Your Record has been saved ') </script>";	
}
	else {
	echo "<script> alert ('Error..!! please try gain ') </script>";
	
		
	}
	
}


?>
<div class="container">
<div class="row">
<div class="col-lg-12">



<form class="form-horizontal" method="post" enctype="multipart/form-data">
<fieldset>

<!-- Form Name -->
<center><legend><h1>Book Custom Order </h1></legend></center>

<!-- Text input-->

  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Title</label>  
  <div class="col-md-8">
  <input id="textinput" name="name" type="text" class="form-control input-md" required>
    
  </div>
</div>



<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Show Room</label>  
  <div class="col-md-8">
  <select class="form-control" name="category">
<option value="">Choose Show Room

  <?php
$qry = "select * from categories ";
    
    $run = mysqli_query($con, $qry);
    $i = 0;
    
    
    while($row = mysqli_fetch_array($run))
    {

echo "<option value='".$row['title']."'> ".$row['title']." </option>";

    }


?>
  </select>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Model</label>  
  <div class="col-md-8">
  <input id="textinput" name="model" type="text" class="form-control input-md" required>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Brand</label>  
  <div class="col-md-8">
  <input id="textinput" name="brand" type="text" class="form-control input-md" required>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Manufactor</label>  
  <div class="col-md-8">
  <input id="textinput" name="manufactor" type="text" class="form-control input-md" required>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Color</label>  
  <div class="col-md-8">
  <input id="textinput" name="color" type="text" class="form-control input-md" required>
    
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

<?php include('../footer.php');?>



