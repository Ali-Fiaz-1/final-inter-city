<?php include ('header.php'); ?>

<style>

th, td {
	
	text-align:center;
}

table {
	
	width:100%;
}

</style>


<div class="container">
	<div class="row">
		<div class="col-lg-12">
		
<center>
<h2>Booking Summary</h2>

<br>
<table class="table table-bordered" style="width:100%">
  <tr>
    
    <th>Name</th> 
    <th>Email</th> 
    <th>Mobile</th> 
    <th>Address</th>
	<th>Vehicle </th>
	<th>Driver</th>
	<th>Charges</th>
	<th>Payment Plan</th>
	<th>Account or Card Number</th>
  
	<th>Order Status</th>
    
  </tr>
  

  
	   
	<?php
		
		$qry = "select * from orders where email = '" . $_SESSION['email'] . "'  ";
		
		$run = mysqli_query($con, $qry);
		$i = 0;
		
		
		while($row = mysqli_fetch_array($run))
		{
			
		
			$name 	= $row ['name'];
			$email 	= $row ['email'];
			$mobile = $row ['mobile'];
			$city 	= $row ['city'];
			$item 	= $row ['service_name'];
			$driver 	= $row ['mechanic'];
			$bill = $row ['payment'];
			$mname = $row ['p_method'];
			$card = $row ['card'];
		
			$status = $row ['status']; 
			
			
			
			$i++

	?>
  <tr align="center">
	<td><?php echo $name;?></td>	
    <td><?php echo $email; ?></td>
    <td><?php echo $mobile; ?></td>
    <td><?php echo $city; ?></td>
	<td><?php echo $item; ?></td>
	<td><?php echo $driver; ?></td>
	<td><?php echo $bill; ?></td>
	<td><?php echo $mname; ?></td>
	<td><?php echo $card; ?></td>
	
	<td> <span class="btn btn-info"><?php echo $status; ?> </span> </td>
   	
	
  </tr>
  <?php } ?>
</table>






<?php include ('footer.php'); ?>
