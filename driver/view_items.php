<?php

include('header.php');
?>
<style>

</style>

<div class="container">
	<div class="row">
		<div class="col-lg-12">
		
<center>
<h2>Manage Vehicle Record</h2>

<br>
<table class="table table-bordered" style="width:100%">
  <tr>
    <th>Serial Number</th>
    <th>Title</th>
    <th>Category</th>
    <th>Model</th>
    <th>Color</th>
    <th>Image</th>
    <th colspan="2">Action</th>
    
  </tr>
  

  
	   
	<?php
		
		$qry = "select * from events where driver = '".$_SESSION['name']."' ";
		
		$run = mysqli_query($con, $qry);
		$i = 0;
		
		
		while($row = mysqli_fetch_array($run))
		{
			
			$id = $row ['id'];
			$title = $row ['title'];
			$category = $row ['category'];
			$model = $row ['model'];
		
			$color = $row ['color'];
			$img = $row ['image'];
			
			
			
			$i++

	?>
  <tr align="center">
	<td><?php echo $i;?> </td>
	<td><?php echo $title;?></td>
	<td><?php echo $category;?></td>
	<td><?php echo $model;?></td>
	<td><?php echo $color;?></td>

	
	
    <td><img src="upload/<?php echo $img; ?>" height="50px" width="50px"></td>
    
   	
		
	<td><a href="delete_ads.php?delete_item=<?php echo $id;?>" onClick="return confirm('Are you sure to delete this item?');" class="btn btn-danger">Delete </a></td>	
	
	
  </tr>
  <?php } ?>
</table>




	</center>
		</div>
	</div>
</div>

<?php include('../footer.php');?>
