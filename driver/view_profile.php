<?php

include('header.php');
?>
<style>

</style>

<div class="container">
  <div class="row">
    <div class="col-lg-12">
    
<center>
<h2>Registered Manufacturer Detail</h2>

<br>
<table class="table table-bordered" style="width:70%">
  <tr>
    <th>Employee ID</th>
    <th>Name</th> 
    <th>Email</th> 
    <th>Mobile</th> 
    <th>City</th>
  
    <th colspan="2">Action</th>
    
  </tr>
  

  
   <?php 
     
     
$xyz = "select * from manufacturer";

$sql=mysqli_query($con, $xyz);


while ($row=mysqli_fetch_array($sql)) {
  
  
$i = 0;
$id= $row ['id'];
$name = $row ['name'];
      $email = $row ['email'];
      $mobile = $row ['mobile'];
      $city = $row ['city'];
    
      $i++

      
      
      
  ?>
  <tr align="center">
  <td><?php echo $id;?> </td>
  <td><?php echo $name;?></td>  
  <td><?php echo $email; ?></td>
    <td><?php echo $mobile; ?></td>
    <td><?php echo $city; ?></td>
      
    <td><a href="delete_profile.php?delete_item=<?php echo $id;?>" onClick="return confirm('Are you sure to delete this item?');" class="btn btn-danger">Delete </a>
    </td> 
    <td> 
  </tr>
<?php }

 ?>

   
</table>


  </center>
    </div>
  </div>
</div>


<?php include('../footer.php');?>