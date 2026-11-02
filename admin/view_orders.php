<?php include ('header.php'); ?>


<div class="container">
	<div class="row">
		<div class="col-lg-12">
		
<h2>Manage Bookings</h2>

<br>
<table class="table table-bordered table-responsive">
  <thead>
  <tr>    
  
     <th>Name</th> 
    <th>Email</th> 
    <th>Mobile</th> 
    <th>Address</th>
	<th>Route Title </th>

	<th>Payment Plan</th>
	<th>Account or Card Number</th>
    <th>Order Date</th>
	<th>Order Status</th>	
	<th colspan="2"> Action </th>

    
  </tr>
  
</thead>
  
	   
	<?php
		
		$qry = "select * from orders";
		
		$run = mysqli_query($con, $qry);
		$i = 0;
		
		
		while($row = mysqli_fetch_array($run))
		{
			
		$id 	= $row ['id'];
			$name 	= $row ['name'];
			$email 	= $row ['email'];
			$mobile = $row ['mobile'];
			$city 	= $row ['city'];
			$item 	= $row ['service_name'];
			
			$bill = $row ['payment'];
	
			$card = $row ['card'];
			$date 	= $row ['order_date'];
			$status = $row ['status']; 
			
			
			$i++

	?>
	<tbody>
  <tr align="center">

		<td><?php echo $name;?></td>	
    <td><?php echo $email; ?></td>
    <td><?php echo $mobile; ?></td>
    <td><?php echo $city; ?></td>
	<td><?php echo $item; ?></td>

	<td><?php echo $bill; ?></td>
	
	<td><?php echo $card; ?></td>
	
	<td><?php echo $date; ?></td>
	<td> <span class="btn btn-info"><?php echo $status; ?> </span> </td>
    <td> 
 <a href="approve.php?approve=<?php echo $id ?>" class="btn btn-success">Approve</a> </td>
 
   <td> 
 <a href="reject.php?reject=<?php echo $id ?>" class="btn btn-warning">Reject</a> </td>
 
  
	
   	
	
  </tr>
  </tbody>
  <?php } ?>
</table>
</div>
<?php include('../footer.php');?>


