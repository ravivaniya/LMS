<?php
session_start();
if (isset($_SESSION['username'])) {
  include('db_connection.php');
?>      
<?php
$s_id = $_GET['id'];

$query = "SELECT * FROM bookissue WHERE userid = $s_id AND returnStatus = 0";
mysqli_query($connection,"set names utf8");
$result = mysqli_query($connection,$query);
if (mysqli_num_rows($result) == 1) {
  echo "<script>alert('Hey! this student is having book')</script>";
  header('Location: deleteStudent.php');
} else {
  $query="DELETE FROM student WHERE s_id='$s_id'";
  if(mysqli_query($connection, $query)) {
  	echo "<script>alert('Delete successfully!');</script>";
  	header('Location: deleteStudent.php');
  } else {
  	echo "<script>alert('Oops! Try again');</script>";
  }
}
?>
<?php }else{
  header('Location: index.php');
}?>
