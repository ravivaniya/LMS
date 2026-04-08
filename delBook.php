<?php
  session_start();
  if (isset($_SESSION['username'])) {
    include('db_connection.php');
?>      
<?php
  $id = $_GET['id'];

  $query = "SELECT * FROM bookissue WHERE bookid = $id";
  mysqli_query($connection,"set names utf8");
  $result = mysqli_query($connection,$query);
  if (mysqli_num_rows($result) == 1) {
    echo "<script>alert('Hey! this book is issued to someone')</script>";
    header('Location: bookDetail.php');
  } else {
    $q0="DELETE FROM book WHERE id ='$id'";
    if(mysqli_query($connection, $q0)) {
      echo "<script>alert('Delete successfully!')</script>";
      header('Location: bookDetail.php');
    } else {
      echo "<script>alert('Oops! Try again')</script>";
    }
  }
?>
<?php }else{
  header('Location: index.php');
}?>
