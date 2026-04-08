<?php
session_start();
if (isset($_SESSION['username'])) {
  include('header.html');
  include('adminside.html');
  include('db_connection.php');
  include('functions.php');
?>
<?php
if(isset($_POST['submit'])){
  $s_id = mysqli_real_escape_string($connection,$_POST['s_id']);
  $name = mysqli_real_escape_string($connection,$_POST['name']);
  $mobile = mysqli_real_escape_string($connection,$_POST['mob']);
  $address = mysqli_real_escape_string($connection,$_POST['address']);
  $study = mysqli_real_escape_string($connection,$_POST['study']);
    
  $query="INSERT INTO student (s_id,name,mobile,address,study) VALUES ('$s_id','$name','$mobile','$address','$study')";
  if (mysqli_query($connection,$query)) {
    echo "<script>alert('Student added') </script>";
  }
}
?>
<script>
  function getuserdata() {
    $("#loaderIcon").show();
    jQuery.ajax({
      url: "get_user_add.php",
      data:'userid='+$("#userid").val(),
      type: "POST",
      success:function(data){
        $("#get_user_name").html(data);
        $("#loaderIcon").hide();
      },
      error:function (){}
    });
  }
</script>
<section id="main-content">
  <section class="wrapper">
    <h3><i class="fa fa-angle-right"></i> Add Student</h3>
    <div class="row mt">
      <div class="col-lg-12">
        <div class="form-panel" style="margin:200px; margin-top:10px;">
          <h1 class="mb"><center> Add Student</center></h1>
          <form class="form-horizontal style-form" method="post">
            <div class="form-group">
              <label class="col-sm-2 col-sm-2 control-label">Roll No.</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" name="s_id" id="userid" autocomplete="off" required="required" onBlur="getuserdata()" class="form-control">
                <br>
                <span id="get_user_name" style="font-size:16px;"></span>
              </div>
              </br>
              <label class="col-sm-2 col-sm-2 control-label">Name</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" name="name" autocomplete="off" required="required" class="form-control">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Mobile No</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" name="mob" autocomplete="off" pattern="[6-9]{1}[0-9]{9}" required="required" class="form-control">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Room No.</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" name="address" autocomplete="off" required="required" class="form-control">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Study</label>
              <select class="form-control" name="study" style="margin-bottom:10px; width: 78.9%; margin-left:140px;">
                <option >Choose option</option>
                <option>BTech/BE</option>
                <option>MTech/ME</option>
                <option>BSc</option>
                <option>MSc</option>
                <option>BCom</option>
                <option>MCom</option>
                <option>BA</option>
                <option>MA</option>
                <option>MBA</option>
                <option>MBBS/MD</option>
                <option>BAMS</option>
                <option>BHMS</option>
                <option>BPharm</option>
                <option>MPharm</option>
                <option>Other</option>
              </select>
              <button type="submit" name="submit" style="margin-bottom:10px; width: 96%; margin-left:15px;" class="btn btn-success btn-lg btn-block">Add</button></td>
            </div>
          </div>
        </div>
      </div>
    </section>
  </section>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js" ></script>
<script type="text/javascript">
  $(function(){
    $('select.styled').customSelect();
  });
</script>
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