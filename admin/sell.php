<?php
session_start();
require("db.php");
date_default_timezone_set("Asia/Tehran");
$date = date("Y-m-d h:i:s");
// making the new page for admin pannel before start marketing. 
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
  sell products: 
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
        <th>
          product title 
        </th>
        <th>
          product category 
        </th>
        <th>
          address detail 
        </th>
        <th>
            Quantity 
        </th>
        <th>
          date
        </th>

      </tr>
    </thead>
    <tbody>
      <?php 
        $sqlTableProduct = mysqli_query($db,"SELECT * FROM sell GROUP BY miz");
        while ($TableProduct = mysqli_fetch_assoc($sqlTableProduct)){
            $miz = $TableProduct['miz']; 
            $i = 0;
            $sql = mysqli_query($db," SELECT * FROM sell LEFT JOIN $miz ON sell.product_id = $miz.id LEFT JOIN users ON sell.user_id = users.id");
            while ($result = mysqli_fetch_assoc($sql)){
                $namefull = $result['name'];
                $mobile = $result['phonenumber'];
                $title = $result['title'];
                $miz = $result['miz'];
                $tedad = $result['tedad'];
                $post = $result['sell_date'];
                $i = $i + 1 ; 
                echo '
                <tr>
                    <td>
                    '.$i.'
                    </td>
                    <td>
                    '.$namefull.'
                    </td>
                    <td>
                    '.$mobile.'
                    </td>
                    <td>
                    '.$title.'
                    </td>
                    <td>
                    '.$miz.'
                    </td>
                    <td>
                    در دست ساخت 
                    </td>
                    <td>
                    '.$tedad.'
                    </td>
                    <td>
                    '.$post.'
                    </td>
                </tr>
                ';
            }
        }
      
      ?>
    </tbody>
</table>
</div>
</body>
</html>