<?php

include('header.php');


if (isset($_POST['submit'])) {

$name = 	$_POST['name'];
$subject = $_POST ['subject'];
$msgs =   $_POST ['message'];

$insert = "insert into feed_back (name, subject, msgs) values ('$name', '$subject', '$msgs')";	

$sql = mysqli_query ($con, $insert);

if ($sql) {
	
	echo "<script> window.alert ('Thanks Your Feed back has been Received..!!') </script>";
}

else {
	
	echo "not";
}


}	


?>

<style>

<style>


.form-area
{
    background-color: #FAFAFA;
	padding: 10px 40px 60px;
	margin: 10px 0px 60px;
	border: 1px solid GREY;
	}

</style>

</style>

      
<div class="container">
	<div class="row">
      <div class="col-md-6 col-md-offset-3">
        <div class="form-area" style="margin: 100px 0px 70px 0px; color: #000;">
          <form class="form-horizontal" action="" method="post">
          <fieldset>
            <legend class="text-center">Submit Report</legend>
    
            <!-- Name input-->
            <div class="form-group">
              <label class="col-md-3 control-label" for="name">User Name</label>
              <div class="col-md-9">
                <input id="name" name="name" type="text" value="<?php echo $_SESSION['name']; ?>" class="form-control" readonly>
              </div>
            </div>

                <div class="form-group">
              <label class="col-md-3 control-label" for="name">Report Type</label>
              <div class="col-md-9">
                <input id="name" name="subject" type="text" class="form-control">
              </div>
            </div>
			
			
            <!-- Message body -->
            <div class="form-group">
              <label class="col-md-3 control-label" for="message">Report Details</label>
              <div class="col-md-9">
                <textarea class="form-control" id="message" name="message" placeholder="Please enter your message here..." rows="5"></textarea>
              </div>
            </div>
    
            <!-- Form actions -->
            <div class="form-group">
              <div class="col-md-12 col-md-offset-6">
                <button type="submit" class="btn btn-primary btn-lg" name="submit">Submit</button>
              </div>
            </div>
          </fieldset>
          </form>
        </div>
      </div>
	</div>
</div>

    <?php include_once "../footer.php"; ?>