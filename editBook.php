<?php
session_start();
if (isset($_SESSION['username'])) {
  include('header.html');
  include('db_connection.php');
  include('functions.php');
  
  $id = $_GET['id'];

  $query = "SELECT * FROM book WHERE id = '$id'";
  mysqli_query($connection,"set names utf8");
  $result = mysqli_query($connection,$query);
		
	if (mysqli_num_rows($result) > 0){
		while($row = mysqli_fetch_assoc($result)) {
      $title = $row['title'];
      $author = $row['author'];
      $publisher = $row['publisher'];
      $edition = $row['edition'];
      $booktype = $row['booktype'];
      $category = $row['category'];
      $page = $row['page'];
      $price = $row['price'];
      $source = $row['source'];
    }
  }
  if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $edition = $_POST['edition'];
    $booktype = $_POST['booktype'];
    $category = $_POST['category'];
    $page = $_POST['page'];
    $price = $_POST['price'];
    $source = $_POST['source'];

		$query = "UPDATE book SET title = '$title',author = '$author', publisher = '$publisher', edition = '$edition',booktype = '$booktype',category = '$category',page = '$page',price = '$price',source = '$source' WHERE id = $id";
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
          <h1 class="mb"><center> Edit Book</center></h1>
          <form class="form-horizontal style-form" method="post" action="editBook.php?id=<?php echo $id;?>">
            <div class="form-group">
              <label class="col-sm-2 col-sm-2 control-label">Book ID</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" name="bookid" autocomplete="off" id="bookid" required="required" value="<?php echo $id; ?>" disabled="on"><br>
              </div><br>
              <label class="col-sm-2 col-sm-2 control-label">Title</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" autocomplete="off" name="title" required="required" value="<?php echo $title; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Author</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" autocomplete="off" name="author" required="required" value="<?php echo $author; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Publisher</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" autocomplete="off" name="publisher" required="required" value="<?php echo $publisher; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Edition</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" name="edition" class="form-control" autocomplete="off" required="required" value="<?php echo $edition; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Book Type</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" autocomplete="off" name="booktype" required="required" value="<?php echo $booktype; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Category</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" autocomplete="off" name="category" required="required" value="<?php echo $category; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Pages</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" name="page" autocomplete="off" required="required" value="<?php echo $page; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Price</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" name="price" autocomplete="off" required="required" value="<?php echo $price; ?>">
              </div>
              <label class="col-sm-2 col-sm-2 control-label">Source</label>
              <div class="col-sm-10" style="margin-bottom: 10px;">
                <input type="text" class="form-control" name="source" autocomplete="off" required="required" value="<?php echo $source; ?>">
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
}else{
  header('Location: index.php');
}
?>
</body>
</html>