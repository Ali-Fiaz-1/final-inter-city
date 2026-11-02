<?php include ('header.php');


 ?>
 
 
 
 
<div class="container">
<div class="row">
<div class="col-lg-12">
<h3>Search Result </h3>
<hr>
<?php

if (isset ($_POST['submit'])){

$cat = $_POST ['search'];

		
		$xyz= "select * from items where title like '%$cat%' OR category like '%$cat%' ";
		
		$sql = mysqli_query($con, $xyz);
		
		$sql2 = mysqli_num_rows ($sql);
		
		if (!$sql2 > 0) {
			
			echo "<h3 align='center'> Record not found..!</h3>";
		}
		else {
		
		while ($row= mysqli_fetch_array($sql)) {
	
		?>


<div class="col-md-3" style="text-align: center; background-color: whitesmoke; padding: 20px; border-radius: 10px; margin-bottom: 50px;text-align: center; background-color: whitesmoke; padding: 20px; border-radius: 10px; margin-bottom: 50px !important;     margin: 0px 30px">
				<form method="post" action="items.php?id=<?php echo $row["id"]; ?>">
					<div class="card">
						


	<table class="table table-bordered">
						<tr><td><h4 class="text-info" style="color:#000 !important"> Vehicle</h4></td><td><h4 class="text-info" style="color:#000 !important"><?php echo $row["title"]; ?></h4></td></tr>

						<tr><td><h4 class="text-info" style="color:#000 !important">Category</h4></td><td><h4 class="text-danger" style="color:#000 !important"><?php echo $row["category"]; ?></h4></td></tr>


						<tr><td><h4 class="text-info" style="color:#000 !important">Charges</h4></td><td><h4 class="text-info" style="color:#000 !important"><?php echo $row["price"]; ?></h4></td></tr>


						

					</table>



					</div>
				
			</div>
			<?php
					}
				}
			}
			?>
		
</div> <!-- row.// -->

</div>
</div> 
<!--container end-->


<br>
<br>
<br>


 
 
 
 
 
 
 
 
 
<?php include('footer.php'); ?>