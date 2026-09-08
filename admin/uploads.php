<?php
session_start();
require("db.php");
date_default_timezone_set("Asia/Tehran");
$date = date("Y-m-d h:i:s");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="yazdan.css">
    <title>ADMIN PAGE</title>
    <script src='bootstrap.min.js'></script>
</head>
<body class="body">
       <nav class="navbar navbar-expand-lg navbar-light bg-light" >
  <div class="container-fluid">
    <a class="navbar-brand" href="#">WELCOME TO ADMIN PAGE</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="sell.php">sell products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="products.php">products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="uploads.php">uploads</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#"><?php echo $date ?></a>
        </li>
        
    </div>
  </div>
</nav>

<div style="display: block;  overflow: hidden;">
<div class="row">
<div class="col-3">
</div>
<div class="col-6">
<?php
    if(!isset($_POST['submit'])){
        echo '
        <img src="12.jpg" width=100% height:70%; class="uploudimg" style="border-radius:10px;  margin-top:20px;">
        ';
    }else{
        $target_dir = "../images/products/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        echo '
        <img src="'.$target_file.'" width=100% height:70%; class="uploudimg" style="border-radius:10px;  margin-top:20px;">

        ';
    }
?>
<br>
<br>
<form action="uploads.php" method="post" enctype="multipart/form-data" class="btn btn-light">
    Select image:
  <input type="file" name="fileToUpload" id="fileToUpload" class="btn btn-light">
  <input type="submit" class="btn btn-success" value="Upload Image" name="submit" >
</form>
</div>
<div class="col-3">
</div>
</div>
</div>
</div>
</div>
</div>
<?php
if(isset($_POST["submit"])) {
$target_dir = "../images/products/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
    echo "
        <div class='btn btn-success' style='margin:auto; margin-left:50%;'>
        File upload completed successfully.
        </div>
    ";
} else {
    echo "
        <div class='btn btn-danger' style='margin:auto;  margin-left:50%;'>
        File upload failed.
        </div>
    ";
}
}
?>
</body>
</html>
