<?php



include('header.php');


$id = $_GET['view'];

$select = "select * from events where id = '$id'";
  $sql5 = mysqli_query ($con, $select);

while ($last= mysqli_fetch_assoc($sql5)) {
  
  $id = $last ['id'];
  $a = $last ['title'];
  $b = $last ['fare'];
  $c = $last ['driver'];
}

?>
<div class="container">
<div class="row">
<div class="col-lg-12">



<form class="form-horizontal" method="post">
<fieldset>

<!-- Form Name -->
<center><legend><h1>Book your Order</h1></legend></center>

<!-- Text input-->

  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Full Name</label>  
  <div class="col-md-5">
  <input id="textinput" name="name" type="text" class="form-control input-md" value="<?php echo $_SESSION['name']; ?>" required readonly>
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Email</label>  
  <div class="col-md-5">
<input id="textinput" name="email" type="email" class="form-control input-md" value="<?php echo $_SESSION['email']; ?>" required readonly>
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Mobile Number</label>  
  <div class="col-md-5">
  <input id="textinput" name="mobile" type="number" class="form-control input-md" placeholder="Enter Mobile Number">
    
  </div>
</div>




<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Address</label>  
  <div class="col-md-5">
  <input id="textinput" name="city" type="text" class="form-control input-md" required placeholder="Enter your Address">
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Vehicle</label>  
  <div class="col-md-5">

  <input id="textinput" name="sname" type="text" class="form-control input-md" required value="<?php echo $a; ?>" readonly>
    
  </div>
</div>

<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Driver</label>  
  <div class="col-md-5">

  <input id="textinput" name="driver" type="text" class="form-control input-md" required value="<?php echo $c; ?>" readonly>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Charges</label>  
  <div class="col-md-5">

  <input id="textinput" name="payment" type="text" class="form-control input-md" required value="<?php echo $b; ?>" readonly>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Pickup Date</label>  
  <div class="col-md-5">

  <input id="textinput" name="p_date" type="date" class="form-control input-md" required>
    
  </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Return Date</label>  
  <div class="col-md-5">

  <input id="textinput" name="r_date" type="date" class="form-control input-md" required>
    
  </div>
</div>




<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Payment Method</label>  
  <div class="col-md-5">


<select name="category" class="form-control">
   <option value="">Choose any Method

    <option value="Bank">Bank Account</option>
    <option value="Card">Debit or Credit or Visa Card</option>
     </select>

 </div>
</div>


<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Acoount or Card Number</label>  
  <div class="col-md-5">

  <input id="textinput" name="card" type="text" class="form-control input-md" required>
    
  </div>
</div>

<div class="form-group">  
  <div class="col-md-4"></div>
  <div class="col-md-4">
<center> <input name="submit" type="submit" value="Submit" class=" input-md btn btn-success">
    </center>
  </div>
</div>

</fieldset>
</form>
</div>
</div>
</div>

<?php


if (isset ($_POST['submit']))
{
  
$name       = $_POST['name'];
$email    = $_POST['email'];
$mobile   = $_POST['mobile'];
$city   = $_POST['city'];
$sname   = $_POST['sname'];
$driver   = $_POST['driver'];
$pay    = $_POST['payment'];
$cat = $_POST['category'];
$card = $_POST['card'];

$p_date = $_POST['p_date'];
$r_date = $_POST['r_date'];


$update = "insert into orders (name, email, mobile, city, service_name, payment, card, p_method, status, p_date, r_date, mechanic) values ('$name', '$email', '$mobile', '$city', '$sname', '$pay', '$card',  '$cat', 'Proceed', '$p_date', '$r_date', '$driver')";
$set = mysqli_query ($con, $update);

if ($set) {

echo "<script> alert ('Your Order has been Proceed') </script>";
echo "<script>window.open('order_details.php','_self')</script>";  
  
}
  else {
 
  echo "Error: " . $set . "<br>" . mysqli_error($con);
  
    
  }
  
}

?>




<?php include('footer.php'); ?>