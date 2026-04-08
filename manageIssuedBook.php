<?php
  session_start();
  if (isset($_SESSION['username'])) {
      include('header.html');
      include('adminside.html');
      include('db_connection.php');
      include('functions.php');   
?>
<?php
function getMobileNumber($userid){
  $mobile = 0;
  global $connection;
  if(preg_match('/^S[0-9]{2}/',$userid)){
    $query = "SELECT * FROM faculty WHERE f_id = '$userid'";
    $result = mysqli_query($connection,$query);
    while($row = mysqli_fetch_assoc($result)) {
        $mobile = $row['mobile'];
    }
  }else{
    $query = "SELECT * FROM student WHERE s_id = '$userid'";
    $result= mysqli_query($connection,$query);
    mysqli_query($connection,"set names utf8");
    if(mysqli_num_rows($result) > 0){
      while($row = mysqli_fetch_assoc($result)) {
        $mobile = $row['mobile'];
      }
    }
  }
  return $mobile;
}
if(isset($_POST['submit'])){
  $s_id = $_POST['name'];
  $search_by = $_POST['search_by'];
  if (empty($s_id)) {
    $q1="SELECT bookissue.id,bookissue.userid,bookissue.returnStatus,book.title,book.id,bookissue.issueDate,bookissue.returnDate FROM bookissue JOIN book ON book.id=bookissue.bookid ORDER BY bookissue.issueDate";
    $connection->query("set names utf8");
    $e1=$connection->query($q1);
  } elseif(preg_match('/^[0-9]{3,5}/',$s_id) || preg_match('/^S[0-9]{2}/',$s_id)) {
    if ($search_by == "userid") {
      $q1="SELECT bookissue.id,bookissue.userid,bookissue.returnStatus,book.title,book.id,bookissue.issueDate,bookissue.returnDate FROM bookissue JOIN book ON book.id=bookissue.bookid WHERE bookissue.userid = $s_id ORDER BY bookissue.issueDate";
    }elseif($search_by == "bookid"){
      $q1="SELECT bookissue.id,bookissue.userid,bookissue.returnStatus,book.title,book.id,bookissue.issueDate,bookissue.returnDate FROM bookissue JOIN book ON book.id=bookissue.bookid WHERE book.id = $s_id ORDER BY bookissue.issueDate";
    }else{
      $q1="SELECT bookissue.id,bookissue.userid,bookissue.returnStatus,book.title,book.id,bookissue.issueDate,bookissue.returnDate FROM bookissue JOIN book ON book.id=bookissue.bookid WHERE bookissue.userid = $s_id ORDER BY bookissue.issueDate";
    }
    $connection->query("set names utf8");
    $e1=$connection->query($q1);
  } else {
    error_reporting(0);
  }
} else {
  $q1="SELECT bookissue.id,bookissue.userid,bookissue.returnStatus,book.title,book.id,bookissue.issueDate,bookissue.returnDate FROM bookissue JOIN book ON book.id=bookissue.bookid ORDER BY bookissue.issueDate";
  $connection->query("set names utf8");
  $e1=$connection->query($q1);
}
?>
<section id="main-content">
          <section class="wrapper">
              <div class="row mt">
                  <div class="col-md-12">
                      <div class="content-panel">
                        <div class="row" style="float: right;">
                          <form action="manageIssuedBook.php" method="post">
                            <div class="col-md-2" style="width: 140px;">
                              <select class="form-control" name="search_by">
                                <option <?php if (isset($_POST['submit']) && $_POST['search_by'] == 'userid') { ?>selected="true" <?php }; ?> value="userid">User ID</option>
                                <option <?php if (isset($_POST['submit']) && $_POST['search_by'] == 'bookid') { ?>selected="true" <?php }; ?> value="bookid">Book ID</option>
                              </select>
                            </div>
                            <div class="col-md-4" style="width: 200px;">
                              <input type="text" class="form-control" name="name" id="search_text" autocomplete="off" autofocus="on" value="<?php if(isset($_POST['submit'])){ echo $s_id; }?>" placehoder="Search..." >
                            </div>
                            <div class="col-md-2" style="width: 200px;">
                              <input type="submit" name="submit" value="Search" style="width: 50%;" class="btn btn-success ">
                            </div>
                          </form>
                        </div>
                        <table class="table table-striped table-advance table-hover table-responsive">
	                  	  	  <h4><i class="fa fa-angle-right"></i> Return Book</h4>
	                  	  	  <hr>
                              <thead>
                              <tr>
                                  <th>User ID</th>
                                  <th>User Name</th>
                                  <th>Mobile No</th>
                                  <th>Book ID</th>
                                  <th>Book Name</th>
                                  <th>Issue Date</th>
                                  <th>Status</th>
                                  <th>Action</th>
                              </tr>
                              </thead>
                              <tbody>
                                <?php
                                  while($r=$e1->fetch_object()){
                                    if($r->returnStatus == 0){
                                ?>
                              <tr>
                                  <td><?php echo $r->userid; ?></td>
                                  
                                  	<?php 
                                  	if (preg_match('/^[0-9]{3}/',$r->userid)){
                                      $query = "SELECT name FROM student WHERE s_id = '$r->userid'";
                                      mysqli_query($connection,"set names utf8");
                                  		$result = mysqli_query($connection,$query);
                                  		if(mysqli_num_rows($result) > 0){
                                  			while($row = mysqli_fetch_assoc($result)) {
                                  				$name = $row['name'];
                                  			}
                                  		}
                                  	} else if(preg_match('/^S[0-9]{2}/',$r->userid)){
                                      $query = "SELECT name FROM faculty WHERE f_id = '$r->userid'";
                                      mysqli_query($connection,"set names utf8");
                                  		$result = mysqli_query($connection,$query);
                                  		if(mysqli_num_rows($result) > 0){
                                  			while($row = mysqli_fetch_assoc($result)) {
                                  				$name = $row['name'];
                                  			}
                                  		}
                                  	} else {
                                      echo "No records found!";
                                    }
                                  	echo "<td>" .$name. "</td>";
                                  	?>
                                  <td><?php echo getMobileNumber($r->userid); ?></td>
                                  <td><?php echo $r->id; ?></td>
                                  <td><?php echo $r->title; ?></td>
                                  <td>
                                    <?php
                                    $timestamp = $r->issueDate;
                                    $datetime = explode(" ",$timestamp);
                                    $date = explode("-", $datetime[0]);
                                    echo $date[2]."-".$date[1]."-".$date[0];
                                    ?>
                                  </td>
                                  <td>
                                    <?php 
                                    if(preg_match('/^[0-9]{3}/',$r->userid)){
                                      $issuetime = $r->issueDate;
                                      $time = strtotime($issuetime);
                                      $currenttimestring = time();
                                      $datediff = $currenttimestring - $time;
                                      $dayago = round($datediff / (60 * 60 * 24));
                                      $dayago = abs($dayago);
                                    ?>
                                        
                                        	<?php 
                                        	if($dayago <= 15){ 
                                        		$x = 15-$dayago;?>
                                        		<span class="label label-success label-mini">
                                        		<?php echo "{$x} Days to go"; ?>
                                        		</span> 
                                        	<?php } else {
                                        		$x = $dayago - 15; ?>
                                        		<span class="label label-danger label-mini">
                                        		<?php echo "Late by {$x} days"; ?>
                                        	</span>
                                      <?php  	}
                                         ?> 
                                    <?php } else { ?>
                                      <span class="label label-warning label-mini">NA</span>
                                    <?php } ?>
                                  </td>
                                  <td>
                                  	<?php if (preg_match('/^[0-9]{3}/',$r->userid)) { ?>
                                  		<a href="renewBook.php?id=<?php echo $r->id; ?>">Renew</a> | 
                                  		<a data-toggle="modal" href="#return<?php echo $r->id; ?>">Return</a>

    <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="return<?php echo $r->id; ?>" class="modal fade">
                  <div class="modal-dialog">
                      <div class="modal-content">
                          <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                              <h4 class="modal-title">Charge fine</h4>
                          </div>
                          <form action="returnBook.php?id=<?php echo $r->id; ?>" method="post">
                          <div class="modal-body">
                              <p>Give value (If no fine then write 0)</p>
                              <input type="text" name="fine" placeholder="Enter a value" autocomplete="off" class="form-control placeholder-no-fix">
                          </div>
                          <div class="modal-footer">
                            <center><input type="submit" name="submit_btn"  value="SUBMIT" class="btn btn-theme"></center>
                          </div>
                      </form>
                      </div>
                  </div>
              </div>
<?php } else { ?>

    <a data-toggle="modal" href="#return<?php echo $r->id; ?>">Return</a>
    
    <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="return<?php echo $r->id; ?>" class="modal fade">
                  <div class="modal-dialog">
                      <div class="modal-content">
                          <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                              <h4 class="modal-title">Charge fine</h4>
                          </div>
                          <form action="returnBook.php?id=<?php echo $r->id; ?>" method="post">
                          <div class="modal-body">
                              <p>Give value (If no fine then write 0)</p>
                              <input type="text" name="fine" placeholder="Enter a value" autocomplete="off" class="form-control placeholder-no-fix">
                          </div>
                          <div class="modal-footer">
                            <center><input type="submit" name="submit_btn"  value="SUBMIT" class="btn btn-theme"></center>
                          </div>
                      </form>
                      </div>
                  </div>
              </div>
<?php } ?>
                                  </td>
                              </tr>
                              <?php
                                  }}
                                ?> 

                              </tbody>
                          </table>
                        <!-- Modal -->
              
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
