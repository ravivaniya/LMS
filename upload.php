<?php
include('/vendor/php-excel-reader/excel_reader2.php');
include('/vendor/SpreadsheetReader.php');
include('db_connection.php');
?>
<?php
if (isset($_POST['import'])){ 
  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];

  if(in_array($_FILES['file']['type'],$allowedFileType)){
    $targetPath = 'uploads/'.$_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);
    $Reader = new SpreadsheetReader($targetPath);
    $sheetCount = count($Reader->sheets());
    for($i=0;$i<$sheetCount;$i++){
      $Reader->ChangeSheet($i);
      foreach ($Reader as $Row){
        $bookid = "";
        if(isset($Row[0])) {
          $bookid = mysqli_real_escape_string($connection,$Row[0]);
        }
        $title = "";
        if(isset($Row[1])) {
          $title = mysqli_real_escape_string($connection,$Row[1]);
        }
        $author = "";
        if(isset($Row[2])) {
          $author = mysqli_real_escape_string($connection,$Row[2]);
        }
        $publisher = "";
        if(isset($Row[3])) {
          $publisher = mysqli_real_escape_string($connection,$Row[3]);
        }
        $edition = "";
        if(isset($Row[4])) {
          $edition = mysqli_real_escape_string($connection,$Row[4]);
        }
        $booktype = "";
        if(isset($Row[5])) {
          $booktype = mysqli_real_escape_string($connection,$Row[5]);
        }
        $category = "";
        if(isset($Row[6])) {
          $category = mysqli_real_escape_string($connection,$Row[6]);
        }
        $page = "";
        if(isset($Row[7])) {
          $page = mysqli_real_escape_string($connection,$Row[7]);
        }
        $price = "";
        if(isset($Row[8])) {
          $price = mysqli_real_escape_string($connection,$Row[8]);
        }
        $source = "";
        if(isset($Row[9])) {
          $source = mysqli_real_escape_string($connection,$Row[9]);
        }

        if (!empty($bookid) || !empty($title) || !empty($author) || !empty($publisher) || !empty($edition) || !empty($booktype) || !empty($category) || !empty($page) || !empty($price) || !empty($source)) {
          
          $query = "INSERT INTO book(id,title,author,publisher,edition,booktype,category,page,price,source) VALUES ('$bookid','$title','$author','$publisher','$edition','$booktype','$category','$page','$price','$source')";
          mysqli_query($connection,"set names utf8");
          $result = mysqli_query($connection, $query);

          $query2 = "INSERT INTO author (name) SELECT * FROM (SELECT '$author') AS tmp WHERE NOT EXISTS (SELECT name FROM author WHERE name = '$author') LIMIT 1;";
          mysqli_query($connection,"set names utf8");
          $result2 = mysqli_query($connection, $query2);

          $query3 = "INSERT INTO publisher (name) SELECT * FROM (SELECT '$publisher') AS tmp WHERE NOT EXISTS (SELECT name FROM publisher WHERE name = '$publisher') LIMIT 1;";
          mysqli_query($connection,"set names utf8");
          $result3 = mysqli_query($connection, $query3);

          $query4 = "INSERT INTO booktype (name) SELECT * FROM (SELECT '$booktype') AS tmp WHERE NOT EXISTS (SELECT name FROM booktype WHERE name = '$booktype') LIMIT 1;";
          mysqli_query($connection,"set names utf8");
          $result4 = mysqli_query($connection, $query4);

          $query5 = "INSERT INTO category (name) SELECT * FROM (SELECT '$category') AS tmp WHERE NOT EXISTS (SELECT name FROM category WHERE name = '$category') LIMIT 1;";
          mysqli_query($connection,"set names utf8");
          $result5 = mysqli_query($connection, $query5);
        }
      }
    }
    echo "<script>alert('All books are added');</script>";
    header('Location: addBook.php');
  } else { 
    $message = "Invalid File Type. Upload Excel File.";
    echo "<script>alert('{$message}');</script>";
    header('Location: addBook.php');
  }
}
?>