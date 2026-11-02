<?php include('header.php');
        include('connection.php');
?>



<div class="container">
	<div class="row">
		<div class="col-lg-12">

<style type="text/css">
	table{
		border-collapse: collapse;
		border:1px solid grey;
		width: 90%;
	}

	th, tr, td{
		border-collapse: collapse;
		border:1px solid grey;
		text-align: center;
		padding: 5px;
		
	}
tr:nth-child(1) {
    background-color: green;
    background-image: linear-gradient(green, lightgreen);

}
tr:nth-child(even){
	background-color: #dddddd;
}
#dte{
	margin-left: 100px;
}

</style>
	<div id='dte'>
		<form method="get" enctype="multipart/form-data" >
			<label>From:</label>
			<input type="date" name="strt">
			<label>To:</label>
			<input type="date" name="end">
			<input type="hidden" name="csh">
			<input type="submit" name="View">

		</form>
	</div>
	<br>
<?php 
	
	$from = @$_GET['strt'];
	$to =	@$_GET['end'];
	$total = 0;
	$qry = '';
	if(isset($_GET['strt']))
	{
		$qry = "SELECT * FROM orders WHERE order_date >= '$from' AND order_date <= '$to' ";
	}
	else
	{
		$qry = "SELECT * FROM orders";
	}
	$res = $con->query($qry);

	echo "<table><tr> <th> Date</th><th> Account</th><th> Description</th><th>Invoice Amount </th> </tr>";
	while ($row1 = $res->fetch_array())
	{

			$dat = $row1['order_date'];
			$dt = date("d F, Y",strtotime($dat));
			$desc = $row1['service_name'];
			$amt = $row1['payment'];
			$total-=$amt;
			$ldgr = $row1['name'];
			echo "<tr> <td> $dt </td><td> $ldgr</td><td> $desc </td><td>($amt)</td></tr>";
			
		}
	
	echo "<tr><td colspan='3'> Balance</td> <td>$total </td> </tr>";
	echo "</table>";
?>

