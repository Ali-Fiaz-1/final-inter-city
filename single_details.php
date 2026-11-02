<?php include ('header.php'); ?>


<div class="top">
<div class="container">
			<div class="row">
			<div class="col-lg-12">
	
		<div class='list-group gallery'>
		
		
		
           
      <?php 
	  
	  $id = $_GET ['view'];
	  
            $qry = "select * from events where id = '$id'  ";
		
		$run = mysqli_query($con, $qry);
		$i = 0;
		

		
		while($row = mysqli_fetch_array($run))
		{
			
		$id = $row ['id'];
			$title = $row ['title'];
			$category = $row ['category'];
		$driver = $row ['driver'];
			$fare = $row ['fare'];
			$img = $row ['image'];
	
			
			$from = $row ['fromm'];
			$to = $row ['too'];
			
			
			$i++



?>
<h3 align="center"><?php echo $title; ?> Details</h3>
<hr>
            <div class='col-sm-3 thumbnail fancybox' style=" margin: 20px;">
               
  <img class="img-responsive " alt="" src="driver/upload/<?php echo $img ;?>" style="height: 200px; padding: 5px;"/>
					</div>
                    <div class='text-center col-xs-3'>
					<h3>Vehicle:</h3></div>
           <h3 class="col-lg-4"><?php echo $title; ?></h3></div>
						
						<div class='text-center col-xs-3'>
					<h3>Fare:</h3>
					<h3>Destination From:</h3>
					<h3>Destination To:</h3>

					<h3>Driver:</h3>
			
				</div>
					
					<h3 class="col-lg-3"><?php echo $fare; ?> PKR</h3>
					<h3 class="col-lg-3"> <?php echo $from; ?></h3>
					<h3 class="col-lg-3"><?php echo $to; ?></h3>
						<h3 class="col-lg-3"><?php echo $driver; ?></h3>
				
					<br>
					<br>
<?php 

if ($_SESSION['name']) {
echo '
<div class="col-xs-6">
					<a href="owner_ship.php?view='.$id.'" class="btn btn-info btn-md" style="float: right">Book Now</a></div>
				</div>';
				        }       
			else {

			}

				?>
            </div> <!-- col-6 / end -->
            


                <?php  }?>
            
            <br>
            <br>
            
            
        </div> <!-- list-group / end -->
	</div> <!-- row / end -->
</div> <!-- container / end -->

</div>



<?php include ('footer.php') ?>