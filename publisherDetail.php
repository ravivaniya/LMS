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
  $s_id = $_POST['name'];
  $query = "SELECT * FROM publisher WHERE  CONCAT(`id`, `name`, `email`, `mobile`) LIKE '%".$s_id."%'";
  mysqli_query($connection,"set names utf8");   
  $filter_Result = mysqli_query($connection, $query);
  $search_result = $filter_Result;
} else {
  $query = "SELECT * FROM publisher ORDER BY name";
  mysqli_query($connection,"set names utf8");
  $filter_Result = mysqli_query($connection, $query);
  $search_result = $filter_Result;
}
?>     
<section id="main-content">
  <section class="wrapper">
    <div class="row mt">
      <div class="col-md-12">
        <div class="content-panel">
          <div class="row" style="float: right;">
            <form action="publisherDetail.php" method="post">
              <div class="col-md-4" style="width: 200px;">
                <input type="text" class="form-control" name="name" id="search_text" value="<?php if(isset($_POST['submit'])){ echo $s_id; }?>" autocomplete="off" placehoder="Search..." >
              </div>
              <div class="col-md-2" style="width: 200px;">
                <input type="submit" name="submit" value="Search" style="width: 50%;" class="btn btn-success ">
                <button class="btn btn-info"><a href="addPublisher.php" style="color: inherit;">ADD</a></button>
              </div>
            </form>
          </div>
          <table class="table table-striped table-advance table-hover">
            <h4><i class="fa fa-angle-right"></i>Publisher</h4><hr>
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email ID</th>
                <th>Mobile No</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $srno = 0;
              while($row = mysqli_fetch_array($search_result)){
              ?>
              <tr>
                <td><?php echo ++$srno; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['mobile']; ?></td>
                <td>
                  <a href="editPublisher.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                  <a href="deletePublisher.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to remove?');">Delete</a>
                </td>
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