<?php
  session_start();
  if (isset($_SESSION['username'])) {
      include('header.html');
      include('adminside.html');
      include('db_connection.php');
      include('functions.php');
?>
<section id="main-content">
          <section class="wrapper">
              <div class="row mt">
                  <div class="col-md-12">
                      <div class="content-panel">
                        <?php
                          $q1="SELECT bookissue.id,bookissue.userid,book.title,bookissue.issueDate,bookissue.returnDate,bookissue.fine FROM bookissue JOIN book ON book.id=bookissue.bookid ORDER BY bookissue.id desc";
                          $connection->query("set names utf8");
                          $e1=$connection->query($q1);
                          ?>
                          <table class="table table-striped table-advance table-hover table-responsive">
                          	<h4><i class="fa fa-angle-right"></i> Fine Report</h4>
	                  	  	  <hr>
                              <thead>
                              <tr>
                                  <th>User ID</th>
                                  <th>User Name</th>
                                  <th>Book Name</th>
                                  <th>Issue Date</th>
                                  <th>Return Date</th>
                                  <th>Fine (in Rs.)</th>
                              </tr>
                              </thead>
                              <tbody>
                                <?php
                                  while($r=$e1->fetch_object()){
                                    if($r->fine > 0 && $r->returnDate != ""){
                                ?>
                              <tr>
                                  <td><?php echo $r->userid; ?></td>
                                  <td>
                                  	<?php 
                                  	if (preg_match('/^[0-9]{3}/',$r->userid)){
                                  		$query = "SELECT name FROM student WHERE s_id = '$r->userid'";
                                  		$result = mysqli_query($connection,$query);
                                  		if(mysqli_num_rows($result) > 0){
                                  			while($row = mysqli_fetch_assoc($result)) {
                                  				$name = $row['name'];
                                  			}
                                  		}
                                  	} else {
                                  		$query = "SELECT name FROM faculty WHERE f_id = '$r->userid'";
                                  		$result = mysqli_query($connection,$query);
                                  		if(mysqli_num_rows($result) > 0){
                                  			while($row = mysqli_fetch_assoc($result)) {
                                  				$name = $row['name'];
                                  			}
                                  		}
                                  	}
                                  	echo $name;
                                  	?>
                                  </td>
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
                                    $timestamp = $r->returnDate;
                                    $datetime = explode(" ",$timestamp);
                                    $date = explode("-", $datetime[0]);
                                    echo $date[2]."-".$date[1]."-".$date[0];
                                    ?>
                                  </td>
                                  <td><?php echo $r->fine; ?></td>
                                  </tr>
                              <?php
                                  }}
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
