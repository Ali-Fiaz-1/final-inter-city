<?php include ('header.php');

 ?>



     <div class="container">
     <div class="row">
     <div class="col-lg-12">
     
     
	 <div id="vehicle">
	   <h1 id="veh">Featured Cars</h1>
	 </div>
	 <br>
	
	 <div id="featured" align="justify">
	  
      <center><iframe src="Images/slider/wowslider.html" style="height: 305px; width: 100%; border-radius: 10px;"></iframe></center>
	</div>
	
</div>
     </div>
     </div>


<div class="container">
<div class="row">
<div class="col-lg-12">

<center><h2>Find the Best For You</h2></center>
<p>
	
Managing air and noise pollution is still considered one of the most challenging tasks nowadays. Several contributing factors make it to get severe day by day. One of the most contributing factors for air and noise pollution is that most people depend on private conveyance.
<br>
“Car Pooling System” is an application that allows several individuals to merge in a single-car, in this way it reduces air and noise pollution. Moreover, all the participants also share the fare resulting in financial benefits as well. The carpooling system allows people to share their economy as they share their rides with every member in the car.


</p>
</div>
</div>
</div>


<div class="container">
	<div class="row">
    <div class="col-lg-12">
    <center><h2>All Recomended Routes</h2></center>
   </div></div></div>
   <br><br>

   
   
<div class="container">
<div class="row">

<?php
		
		$xyz= "select * from events";
		
		$sql = mysqli_query($con, $xyz);
		
		while ($rows= mysqli_fetch_array($sql)) {
			$id       	= $rows['id'];
			$name		= $rows['title'];
			$img		= $rows['image'];
		
		?>


<div class="col-md-3">
	<figure class="card card-product">
		<div class="img-wrap"> 
			<img src="driver/upload/<?php echo $img; ?>">
		</div>
		<figcaption class="info-wrap">
			<h4 class="title text-dots" align="center"><?php echo $name; ?></h4>
			<div class="action-wrap">
				<a href="single_details.php?view=<?php echo $id;?>" class="btn btn-info btn-block">View Details</a>
				
			</div> <!-- action-wrap -->
		</figcaption>
	</figure> <!-- card // -->
</div> <!-- col // -->

		<?php } ?>

</div> <!-- row.// -->


</div> 
<!--container end-->


<br>
<br>
<br>






<?php include('footer.php'); ?>