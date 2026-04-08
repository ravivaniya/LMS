<?php
  session_start();
  if (isset($_SESSION['username'])) {
      include('db_connection.php');
?>      
<?php
  $id = $_GET['id'];

  $query = "SELECT name FROM publisher WHERE id = '$id'";
  mysqli_query($connection,"set names utf8");
  $result = mysqli_query($connection,$query);
  if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
      $name = $row['name'];
    }
  }

  $query = "DELETE FROM book WHERE publisher = '$name'";
  mysqli_query($connection,"set names utf8");
  $result = mysqli_query($connection,$query);
  
  
  $q0="DELETE FROM publisher WHERE id ='$id'";
  if(mysqli_query($connection, $q0)) {
      echo "<script>alert('Delete successfully!')</script>";
      header('Location: publisherDetail.php');
    } else {
      echo "<script>alert('Oops! Try again')</script>";
    }
?>
<?php }else{
  header('Location: index.php');
}?>