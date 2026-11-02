<?php

include('header.php');



if (isset ($_POST['submit']))
{
	
$name = $_POST['name'];
$category = $_POST['category'];
$from = $_POST['from'];
$to = $_POST['to'];

$fare = $_POST['fare'];


$driver = $_SESSION['name'];


$image =$_FILES['img']['name'];
$image_tmp = $_FILES['img']['tmp_name'];
move_uploaded_file($image_tmp, "upload/$image");



$update = "insert into routes (title, category, fromm, too, fare, driver, image) values ('$name', '$category', '$from', '$to', '$fare', '$driver', '$image')";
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
<center><legend><h1>Add New Route</h1></legend></center>

<!-- Text input-->

  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Title</label>  
  <div class="col-md-8">
  <input id="textinput" name="name" type="text" class="form-control input-md" required>
    
  </div>
</div>



<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Vehicle</label>  
  <div class="col-md-8">
  <select class="form-control" name="category">
<option value="">Choose Type

  <?php
$qry = "select * from items ";
    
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
  <label class="col-md-4 control-label" for="textinput">Seat Capacity</label>  
  <div class="col-md-8">
  <input id="textinput" name="seats" type="text" class="form-control input-md" required>
    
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
  <label class="col-md-4 control-label" for="textinput">Fare</label>  
  <div class="col-md-8">
  <input id="textinput" name="fare" type="text" class="form-control input-md" required>
    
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



