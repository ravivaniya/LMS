<?php
session_start();
if (isset($_SESSION['username'])) {
  include('header.html');
  include('adminside.html');
  include('db_connection.php');
  include('functions.php');
  
  $id = $_GET['id'];

  if (!empty($id)) {

  $query = "SELECT * FROM publisher WHERE id = '$id'";
  mysqli_query($connection,"set names utf8");
  $result = mysqli_query($connection,$query);
		
	if (mysqli_num_rows($result) > 0){
		while($row = mysqli_fetch_assoc($result)) {
      $name = $row['name'];
      $email = $row['email'];
      $mobile = $row['mobile'];

      $old_name = $name;
    }
  }
  if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    $new_name = $name;
    
    $query = "UPDATE book SET publisher = '$new_name' WHERE publisher = '$old_name'";
    mysqli_query($connection,"set names utf8");
    $result = mysqli_query($connection,$query);
    
		$query = "UPDATE publisher SET name = '$name',email = '$email',mobile = '$mobile' WHERE id = $id";
    mysqli_query($connection,"set names utf8");
    $result = mysqli_query($connection,$query);

    if ($result){
      echo "<script>alert('Data updated');</script>";
    }else{
      echo "<script>alert('Sorry! couldn't able to update');</script>";
    }
  }
?>
<section id="main-content">
  <section class="wrapper">
    <div class="row mt">
      <div class="col-lg-12">
        <div class="form-panel" style="margin:200px; margin-top:10px;">
          <h1 class="mb"><center> Edit Publisher</center></h1>
          <form class="form-horizontal style-form" method="post" action="editPublisher.php?id=<?php echo $id;?>">
            <div class="form-group">
              <label class="col-sm-2 col-sm-2 control-label">Publisher ID</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" name="id" autocomplete="off" required="required" value="<?php echo $id; ?>" disabled="on"><br>
              </div><br>
              <label class="col-sm-2 col-sm-2 control-label">Name</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" autocomplete="off" name="name" required="required" value="<?php echo $name; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Email ID</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="email" class="form-control" autocomplete="off" name="email" required="required" value="<?php echo $email; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Mobile No.</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" autocomplete="off" pattern="[6789][0-9]{9}" name="mobile" required="required" value="<?php echo $mobile; ?>">
              </div>
              <input type="submit" style="margin-bottom:10px; width: 96%; margin-left:15px;" class="btn btn-success btn-lg btn-block" name="submit" value="UPDATE">
            </div>
          </div>
        </div>
      </div>
    </section>
  </section>
</section>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js" ></script>
<script type="text/javascript">
  $(function(){
    $('select.styled').customSelect();
  });
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="assets/js/jquery.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery-ui-1.9.2.custom.min.js"></script>
<script src="assets/js/jquery.ui.touch-punch.min.js"></script>
<script class="include" type="text/javascript" src="assets/js/jquery.dcjqaccordion.2.7.js"></script>
<script src="assets/js/jquery.scrollTo.min.js"></script>
<script src="assets/js/jquery.nicescroll.js" type="text/javascript"></script>
<script src="assets/js/common-scripts.js"></script>
<script>
  $(function(){
    $('select.styled').customSelect();
  });
  $("#files").change(function() {
    filename = this.files[0].name
    console.log(filename);
  });
</script>
<?php
} else {
  header('Location: index.php');
}
}else{
  header('Location: index.php');
}
?>
</body>
</html>