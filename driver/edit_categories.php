<?php

include('header.php');


	$qry = "select * from categories where id ='".$_GET['edit_item']."'";
		
		$run = mysqli_query($con, $qry);
		$i = 0;
		
		
		while($row = mysqli_fetch_array($run))
		{
			
			$id = $row ['id'];
			$title = $row ['title'];
			$location = $row ['location'];

}


if (isset ($_POST['submit']))
{
	

$name = $_POST['name'];
$location = $_POST['location'];
$img = $_POST['img'];


$update = "update categories set title = '$title', location= '$location' where id ='".$_GET['edit_item']."'";

$set = mysqli_query ($con, $update);

if ($set) {

echo "<script> window.alert ('Your Record has been updated ') </script>";
echo "<script> window.open ('view_category.php', '_self') </script>";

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
<center><legend><h1>Update Brand Record</h1></legend></center>

<!-- Text input-->

  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Title</label>  
  <div class="col-md-8">
  <input id="textinput" name="name" type="text" class="form-control input-md" required value="<?php echo $title; ?>">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Location</label>  
  <div class="col-md-8">
  <input id="textinput" name="location" type="text" class="form-control input-md" required value="<?php echo $location; ?>">
    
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

