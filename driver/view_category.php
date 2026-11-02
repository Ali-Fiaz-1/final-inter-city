<?php

include('header.php');
?>
<style>

</style>

<div class="container">
	<div class="row">
		<div class="col-lg-12">
		
<center>
<h2>Manage Categories</h2>

<br>
<table class="table table-bordered" style="width:100%">
  <tr>
    <th>Brand ID</th>
    <th>Title</th>
    <th>Location</th>

    <th>Image</th>
    <th colspan="2">Action</th>
    
  </tr>
  

  
	   
	<?php
		
		$qry = "select * from categories ";
		
		$run = mysqli_query($con, $qry);
		$i = 0;
		
		
		while($row = mysqli_fetch_array($run))
		{
			
			$id = $row ['id'];
			$title = $row ['title'];
			$location = $row ['location'];
			$img = $row ['image'];
			
			
			
			$i++

	?>
  <tr align="center">
	<td><?php echo $id;?> </td>
	<td><?php echo $title;?></td>
    <td><?php echo $location; ?></td>
	
	
    <td><img src="upload/<?php echo $img; ?>" height="50px" width="50px"></td>
    
   	
	<td><a href="edit_categories.php?edit_item=<?php echo $id;?>" class="btn btn-warning"> Edit </a></td>	

	<td><a href="delete_categories.php?delete_item=<?php echo $id;?>" onClick="return confirm('Are you sure to delete this item?');" class="btn btn-danger">Delete </a></td>	
	
	
  </tr>
  <?php } ?>
</table>




	</center>
		</div>
	</div>
</div>

<?php include('../footer.php');?>
