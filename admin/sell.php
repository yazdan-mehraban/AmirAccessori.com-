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
            User Choice 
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
            $sql = mysqli_query($db," SELECT * FROM sell LEFT JOIN $miz ON sell.product_id = $miz.id LEFT JOIN users ON sell.user_id = users.id LEFT JOIN `address` ON sell.address_id = address.address_id");
            while ($result = mysqli_fetch_assoc($sql)){
                $namefull = $result['name'];
                $mobile = $result['phonenumber'];
                $title = $result['title'];
                $miz = $result['miz'];
                $tedad = $result['tedad'];
                $post = $result['sell_date'];
                $address = $result['houseaddress'];
                $shahr = $result['shahr'];
                $choice = $result['choice'];
                $ostan = $result['ostan'];
                $postalcode = $result['postalcode'];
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
                      <button style="font-size:13px; display:inline-block;"type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal'.$i.'" >
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="20" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                          <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>
                        </svg>  
                      </button>
                    </td>
                    <td>
                    '.$tedad.'
                    </td>
                    <td>
                    '.$choice.'
                    </td>
                    <td>
                    '.$post.'
                    </td>
                </tr>
                ';
                // modal address detail 
                echo '
                <div class="modal fade" id="modal'.$i.'" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Address Detail</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <h2 class="fs-5">آدرس مشتری</h2>
                        <p>'.$address.'</p>
                        <hr>
                        <h2 class="fs-5">کد پستی</h2>
                        <p>'.$postalcode.'</p>
                        <hr>
                        <h2 class="fs-5">شهر</h2>
                        <p>'.$shahr.'</p>
                        <hr>
                        <h2 class="fs-5">استان</h2>
                        <p>'.$ostan.'</p>
                        <hr>  
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </div>
                ';
            }
        }
      
      ?>
      
    </tbody>
</table>
</div>
</body>
</html>