<?php
session_start();
if (isset($_SESSION['username'])) {
  include('header.html');
  include('adminside.html');
  include('db_connection.php');
  include('functions.php');
?>
<?php
if(isset($_POST["submit_booktype"])){
  $name = mysqli_real_escape_string($connection,$_POST['name']);
  $q1="INSERT INTO booktype(name) VALUES('$name')";
  mysqli_query($connection,"set names utf8");
  if (!mysqli_query($connection,$q1)) {
    echo "<script>alert('Oops! try again') </script>";
  } else {
    echo "<script>alert('Booktype record Is Added') </script>";
  }
}
?>
<section id="main-content">
  <section class="wrapper">
    <div class="row mt">
      <div class="form-panel" style="margin:200px; margin-top:1px; margin-bottom:6%;">
        <h1 class="mb"><center> Add Book Type </center></h1>
        <form class="form-horizontal style-form" method="POST" action="addBooktype.php">
          <div class="form-group">
            <div class="col-sm-10" style="margin-bottom: 10px; width: 100%;">
              <input type="text" name="name" class="form-control" autocomplete="off" placeholder="Name" required="required">
            </div>
            <button type="submit" name="submit_booktype" style="margin-bottom:10px; width: 96%; margin-left:15px;" class="btn btn-success btn-lg btn-block">Add</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</section>
<script src="assets/js/jquery.js"></script>
<script src="assets/js/jquery-1.8.3.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script class="include" type="text/javascript" src="assets/js/jquery.dcjqaccordion.2.7.js"></script>
<script src="assets/js/jquery.scrollTo.min.js"></script>
<script src="assets/js/jquery.nicescroll.js" type="text/javascript"></script>
<script src="assets/js/jquery.sparkline.js"></script>
<script src="assets/js/common-scripts.js"></script>
<script type="text/javascript" src="assets/js/gritter/js/jquery.gritter.js"></script>
<script type="text/javascript" src="assets/js/gritter-conf.js"></script>
<script>
  $(function(){
    $('select.styled').customSelect();
  });
</script>
<?php }else{
header('Location: index.php');
}?>
</body>
</html>