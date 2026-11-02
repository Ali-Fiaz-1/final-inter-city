<?php 
include("header.php");
?>


  <!-- Mini-extra style to be apply to tables with the dataTable plugin  -->
    <style>
        .dataTable table tr {
            border: solid 1px black;
        }
		table, th, td {
	text-align: center;
}
    </style>



<div class="container">
	<div class="row">
	 <div class="col-md-12">
	
	<h3>All Registered Complaints</h3>
	<hr>
	<br>
	
		<table id="myTable" class="table table-bordered">
		    <thead>
		        <tr>
    		     <th>Serial Number</th>
    		      <th>User Name</th>
	<th>Subject</th> 
    <th>Message</th> 
	<th>Status</th>
	<th>Action</th>
		        </tr>
		    </thead>
		    <tbody>
		        <tr>
					
					<?php
					
					
					$xyz = "select * from feed_back";
					
					$query = mysqli_query($con, $xyz);
					
					$rows=mysqli_num_rows($query);
					$i=0;
					while($row= mysqli_fetch_array($query))
						
					{
$id = $row['id'];


						$i++;
						?>
						<td> <?php echo $i; ?> </td>
						<td> <?php echo $row['name']; ?> </td>
						<td> <?php echo $row['subject']; ?> </td>
					<td> <?php echo $row['msgs']; ?> </td>
					
					<td> <?php echo $row['status']; ?> </td>
				
					<td> <a href="approve_complain.php?approve=<?php echo $id; ?>" class="btn btn-warning">Approve</a></td>
						
					
					
				</tr>
				
				<?php } ?>
		    </tbody>
		</table>
	</div>
	</div>
</div>