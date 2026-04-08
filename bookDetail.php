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
    $search_by = $_POST['search_by'];
    if($search_by == "all"){
      $query = "SELECT * FROM book WHERE  CONCAT(`id`, `title`, `author`,`category`) LIKE '%{$s_id}%'";
    }else{
      $query = "SELECT * FROM book WHERE {$search_by} LIKE '%{$s_id}%'";
    }
    mysqli_query($connection,"set names utf8");   
    $filter_Result = mysqli_query($connection, $query);
} else {
    $query = "SELECT * FROM book ORDER BY title";
    mysqli_query($connection,"set names utf8");
    $filter_Result = mysqli_query($connection, $query);
}
?>     
<section id="main-content">
          <section class="wrapper">
              <div class="row mt">
                  <div class="col-md-12">
                      <div class="content-panel">
                       <div class="row" style="float: right;">
                          <form action="bookDetail.php" method="post">
                            <div class="col-md-2" style="width: 140px;">
                              <select class="form-control" name="search_by">
                                <option <?php if (isset($_POST['submit']) && $_POST['search_by'] == 'all') { ?>selected="true" <?php }; ?> value="all">All</option>
                                <option <?php if (isset($_POST['submit']) && $_POST['search_by'] == 'id') { ?>selected="true" <?php }; ?> value="id">ID</option>
                                <option <?php if (isset($_POST['submit']) && $_POST['search_by'] == 'title') { ?>selected="true" <?php }; ?> value="title">Title</option>
                                <option <?php if (isset($_POST['submit']) && $_POST['search_by'] == 'author') { ?>selected="true" <?php }; ?> value="author">Author</option>
                                <option <?php if (isset($_POST['submit']) && $_POST['search_by'] == 'category') { ?>selected="true" <?php }; ?> value="category">Category</option>
                              </select>
                            </div>
                          	<div class="col-md-4" style="width: 200px;">
                              <input type="text" class="form-control" name="name" id="search_text" autofocus="on" autocomplete="off" value="<?php if(isset($_POST['submit'])){ echo $s_id; }?>" placehoder="Search..." >
                          	</div>
                          	<div class="col-md-2" style="width: 200px;">
                          		<input type="submit" name="submit" value="Search" style="width: 50%;" class="btn btn-success ">
                          	</div>
                          </form>
                      </div>
                     <table class="table table-striped table-advance table-hover">
	                  	  	  <h4><i class="fa fa-angle-right"></i>Book</h4>
                             <hr> 
                             <thead>
                              <tr>
                                  <th>ID</th>
                                  <th>Title</th>
                                  <th>Author</th>
                                  <th>Category</th>
                                  <th>Action</th>
                              </tr>
                              </thead>
                              <tbody>
                                 <?php
                                  while($row = mysqli_fetch_array($filter_Result)){
                                ?>
                              <tr>
                                  <td><?php echo $row['id']; ?></td>
                                  <td><?php echo $row['title']; ?></td>
                                  <td><?php echo $row['author']; ?></td>
                                  <td><?php echo $row['category']; ?></td>
                                  <td>
                                  	<a href="editBook.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                                    <a href="delBook.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to remove?');">Delete</a>
                                  </td>
                              </tr>                             
                              <?php
                                                                     }
                                  ?>
                              </tbody>
                          </table>

                      </div><!-- /content-panel -->
                  </div>
                  <!-- /col-md-12 -->
              </div><!-- /row -->

		</section><! --/wrapper -->
      </section><!-- /MAIN CONTENT -->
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
