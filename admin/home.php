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
<h3 class='titr'>
  admins: 
</h3>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          username
        </th>
        <th>
          mobile
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from admin");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $username=$row['username'];
      $mobile1=$row['mobile'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $username
      </td>
      <td>
      $mobile1
      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<h3 class='titr'>
  users: 
</h3>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          name
        </th>
        <th>
          email
        </th>
        <th>
          password
        </th>
        <th>
          mobile
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from users");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $username=$row['name'];
      $mobile1=$row['email'];
      $pass=$row['pass'];
      $mobile=$row['phonenumber'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $username
      </td>
      <td>
      $mobile1
      </td>
      <td>
      $pass
      </td>
      <td>
      $mobile
      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
</body>
</html>