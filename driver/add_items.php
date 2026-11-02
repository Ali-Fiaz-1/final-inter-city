<?php

include('header.php');

error_reporting(0);

if (isset ($_POST['submit']))
{
	
$name = $_POST['name'];
$category = $_POST['category'];
$model = $_POST['model'];
$payment = $_POST['payment'];
$color = $_POST['color'];
$image = $_POST['img'];

$image =$_FILES['img']['name'];
$image_tmp = $_FILES['img']['tmp_name'];
move_uploaded_file($image_tmp, "upload/$image");

$from = $_POST['from'];
$to = $_POST['to'];

$user = $_SESSION['name'];

$update = "insert into events (title,  category, model, color, image, fare, fromm, too, driver) values ('$name', '$category', '$model', '$color', '$image', '$payment', '$from', '$too', '$user')";
$set = mysqli_query ($con, $update);

if ($set) {

echo "<script> window.alert ('Your Record has been saved ') </script>";	
}
	else {
	echo "Error: " . $set . "<br>" . mysqli_error($con);
	
		
	}
	
}


?>
<div class="container">
<div class="row">
<div class="col-lg-12">



<form class="form-horizontal" method="post" enctype="multipart/form-data">
<fieldset>

<!-- Form Name -->
<center><legend><h1>Add New Vehicle Record</h1></legend></center>

<!-- Text input-->

  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Title</label>  
  <div class="col-md-8">
  <input id="textinput" name="name" type="text" class="form-control input-md" required>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Charges</label>  
  <div class="col-md-8">
  <input id="textinput" name="payment" type="text" class="form-control input-md" required>
    
  </div>
</div>



<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Vehicle Category</label>  
  <div class="col-md-8">
  <select class="form-control" name="category">
<option value="">Choose Category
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
  <label class="col-md-4 control-label" for="textinput">Color</label>  
  <div class="col-md-8">
  <input id="textinput" name="color" type="text" class="form-control input-md" required>
    
  </div>
</div>




<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Vehicle Image</label>  
  <div class="col-md-8">
  <input id="textinput" name="img" type="file" class="form-control input-md">
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Destination From</label>  
  <div class="col-md-8">
  <input id="textinput" name="from" type="text" class="form-control input-md" required>
    
  </div>
</div>



<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Destination To</label>  
  <div class="col-md-8">
  <input id="textinput" name="to" type="text" class="form-control input-md" required>
    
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



