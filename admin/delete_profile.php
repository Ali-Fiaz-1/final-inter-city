<?php
session_start();
include('connection.php');

$id=$_GET['delete_item'];

$dell="delete from manufacturer where id='$id'";
$sql=mysqli_query($con, $dell);


if ($sql) {

echo"<script>alert('Your record has been deleted')</script>";
	echo "<script> window.open('view_profile.php', '_self')</script>";	
	
}

else {

echo "not";	
	
}


?>