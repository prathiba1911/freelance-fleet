<?php
require 'freelancerconnection.php';
if(isset($_POST["submit"])){
  $description = $_POST["description"];
  if($_FILES["portfolio"]["error"] == 4){
    echo "<script> alert('Portfolio Does Not Exist'); </script>";
  }
  else{
    $fileName = $_FILES["portfolio"]["name"];
    $fileSize = $_FILES["portfolio"]["size"];
    $tmpName = $_FILES["portfolio"]["tmp_name"];

    $validImageExtension = ['jpg', 'jpeg', 'png'];
    $imageExtension = explode('.', $fileName);
    $imageExtension = strtolower(end($imageExtension));
    if ( !in_array($imageExtension, $validImageExtension) ){
      echo "<script> alert('Invalid Portfolio Extension'); </script>";
    }
    else if($fileSize > 1000000){
      echo "<script> alert('Portfolio Size Is Too Large'); </script>";
    }
    else{
      $newImageName = uniqid();
      $newImageName .= '.' . $imageExtension;

      move_uploaded_file($tmpName, 'img/' . $newImageName);
      $query = "INSERT INTO freelancer (description, portfolio) VALUES ('$description', '$newImageName')";
      mysqli_query($con, $query);
      echo "<script> alert('Successfully Added'); document.location.href = 'data.php'; </script>";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Upload Portfolio File</title>
  </head>
  <body>
    <form class="" action="" method="post" autocomplete="off" enctype="multipart/form-data">
      <label for="description">Description : </label>
      <input type="text" name="description" id="description" required value=""> <br>
      <label for="portfolio">Portfolio : </label>
      <input type="file" name="portfolio" id="portfolio" accept=".jpg, .jpeg, .png" value=""> <br> <br>
      <button type="submit" name="submit">Submit</button>
    </form>
    <br>
    <a href="data.php">Data</a>
  </body>
</html>
