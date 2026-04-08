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
    $f_id = $_POST['name'];
    $query = "SELECT * FROM faculty WHERE  CONCAT(`f_id`, `name`) LIKE '%".$f_id."%'";    
    $search_result = mysqli_query($connection, $query);
} else {
    $query = "SELECT f_id,name,mobile FROM faculty ORDER BY name";
    $search_result = mysqli_query($connection, $query);
}
?>
<section id="main-content">
  <section class="wrapper">
    <div class="row mt">
      <div class="col-md-12">
        <div class="content-panel">
          <div class="row" style="float: right;">
            <form action="deleteFaculty.php" method="post">  
              <div class="col-md-4" style="width: 200px;">
                <input type="text" class="form-control" name="name" id="search_text" value="<?php if(isset($_POST['submit'])){ echo $f_id; }?>" autocomplete="off" placehoder="Search..." >
              </div>
              <div class="col-md-2" style="width: 200px;">
                <input type="submit" name="submit" value="Search" style="width: 50%;" class="btn btn-success">
              </div>
            </form>
          </div>
          <table class="table table-striped table-advance table-hover">
            <h4><i class="fa fa-angle-right"></i>Manage Sadhu</h4>
            <hr>
            <thead>
              <tr>
                <th>Sadhu ID</th>
                <th>Name</th>
                <th>Mobile No.</th>                                  
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              while($row = mysqli_fetch_array($search_result)){
              ?>
              <tr>
                <td><?php echo $row['f_id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['mobile']; ?></td>
                <td><a href="delFaculty.php?id=<?php echo $row['f_id']; ?>" onclick="return confirm('Are you sure you want to remove?');">Delete</a></td>
              </tr>                             
              <?php } ?>
            </tbody>
          </table>
        </div>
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
<?php }else{
  header('Location: index.php');
}?>