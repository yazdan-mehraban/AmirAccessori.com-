<?php
session_start();
require("db.php");
date_default_timezone_set("Asia/Tehran");
$date = date("Y-m-d h:i:s");
// for pods table :)---------------------------------------------------------------------
// DELET 
if (isset($_GET['del']) && isset($_GET['table'])){
  $del_id=$_GET['del'];
  $table = $_GET['table'] ?? 'pods_products';
  $sql=mysqli_query($db,"update $table set del='1' where id='$del_id'");
}
// ADD products
if (isset($_GET['title_2']) && isset($_GET['table_2'])){
  $title=$_GET['title_2'];
    $brand = $_GET['brand_2'];
    $model = $_GET['model_2'];
    $Slot1 = $_GET['Slot1_2'];
    $Slot2 = $_GET['Slot2_2'];
    $list = $_GET['LIST_2'];
    $price=$_GET['Price_2'];
    $takhfif=$_GET['%_2']; 
    $imag1=$_GET['IMAGE1_2'];
    $imag2=$_GET['IMAGE2_2'];
    $table = $_GET['table_2'] ?? 'pods_products';
    $sql=mysqli_query($db," insert into $table (`title` , `brand`, `model` , `wat` , `makhzan`, `list` , `price` , `%` , `image` , `image2`) values ('$title','$brand','$model','$Slot1','$Slot2','$list','$price','$takhfif','$imag1','$imag2') ");
}
if (isset($_GET['title']) && isset($_GET['table'])){
  
    $title=$_GET['title'];
    $brand = $_GET['brand'];
    $model = $_GET['model'];
    $Slot1 = $_GET['Slot1'];
    $Slot2 = $_GET['Slot2'];
    $price=$_GET['Price'];
    $takhfif=$_GET['%']; 
    $imag1=$_GET['IMAGE1'];
    $imag2=$_GET['IMAGE2'];
    $table = $_GET['table'] ?? 'pods_products';
    $sql=mysqli_query($db," insert into $table (`title` , `brand`, `model` , `wat` , `makhzan` , `price` , `%` , `image` , `image2`) values ('$title','$brand','$model','$Slot1','$Slot2','$price','$takhfif','$imag1','$imag2') ");
  }
// Edit products
if(isset($_POST['update'])){

  $table = $_POST['table'];
  $brand = $_POST['brand'];
  $model = $_POST['model'];
  $Slot1 = $_POST['Slot1'];
  $Slot2 = $_POST['Slot2'];
  $id = $_POST['id'];
  $title = $_POST['title'];
  $price = $_POST['price'];
  $percent = $_POST['percent'];
  $image1 = $_POST['image1'];
  $image2 = $_POST['image2'];

  mysqli_query($db,"UPDATE $table SET
      title='$title',
      brand='$brand',
      model='$model',
      wat='$Slot1',
      makhzan='$Slot2',
      price='$price',
      `%`='$percent',
      image='$image1',
      image2='$image2'
      WHERE id='$id'
    ");
}
if(isset($_POST['update2'])){

  $table = $_POST['table2'];
  $brand = $_POST['brand2'];
  $model = $_POST['model2'];
  $Slot1 = $_POST['Slot12'];
  $Slot2 = $_POST['Slot22'];
  $list = $_POST['list2'];
  $id = $_POST['id2'];
  $title = $_POST['title2'];
  $price = $_POST['price2'];
  $percent = $_POST['percent2'];
  $image1 = $_POST['image12'];
  $image2 = $_POST['image22'];

  mysqli_query($db,"UPDATE $table SET
      title='$title',
      brand='$brand',
      model='$model',
      wat='$Slot1',
      makhzan='$Slot2',
      list='$list',
      price='$price',
      `%`='$percent',
      image='$image1',
      image2='$image2'
      WHERE id='$id'
    ");
}
//-----------------------------------------------------------------------------------------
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
    <link rel="stylesheet" href="yazdan.css">
</head>
<body class="body">
  <!-- Modal -->
<div class="modal fade" id="modal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel"> ADD Product </h1>
        <button type="button" class="btn-close" style="margin: 0;" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="products.php" method="get">
        <input type="hidden" name="table" id="tableInput">
      <div class="modal-body">
        <label for="title" class="form-label"> Title </label>
        <input id="title" name="title" class="form-control">
        <br>
        <label for="brand" class="form-label"> Brand </label>
        <input id="brand" name="brand" class="form-control">
        <br>
        <label for="model" class="form-label"> Modal </label>
        <input id="model" name="model" class="form-control">
        <br>
        <label for="Slot1" class="form-label"> Slot 1 </label>
        <input id="Slot1" name="Slot1" class="form-control">
        <br>
        <label for="Slot2" class="form-label">  Slot 2 </label>
        <input id="Slot2" name="Slot2" class="form-control">
        <br>
        <label for="Price" class="form-label"> Price </label>
        <input id="Price" name="Price" class="form-control">
        <br>
        <label for="%" class="form-label"> % </label>
        <input id="%" name="%"  class="form-control">
        <br>
        <label for="IMAGE1" class="form-label"> IMAGE 1 </label>
        <input id="IMAGE1" name="IMAGE1"  class="form-control">
        <br>
        <label for="IMAGE2" class="form-label"> IMAGE 2 </label>
        <input id="IMAGE2" name="IMAGE2"  class="form-control">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
        <button type="submit" class="btn btn-success"> ADD </button>
      </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="modalWithList" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel"> ADD Product </h1>
        <button type="button" class="btn-close" style="margin: 0;" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="products.php" method="get">
        <input type="hidden" name="table_2" id="tableInput2">
      <div class="modal-body">
        <label for="title" class="form-label"> Title </label>
        <input id="title" name="title_2" class="form-control">
        <br>
        <label for="brand" class="form-label"> Brand </label>
        <input id="brand" name="brand_2" class="form-control">
        <br>
        <label for="model" class="form-label"> Modal </label>
        <input id="model" name="model_2" class="form-control">
        <br>
        <label for="Slot1" class="form-label"> Slot 1 </label>
        <input id="Slot1" name="Slot1_2" class="form-control">
        <br>
        <label for="Slot2" class="form-label">  Slot 2 </label>
        <input id="Slot2" name="Slot2_2" class="form-control">
        <br>
        <label for="LIST" class="form-label"> Options list (comma-separated) </label>
        <input id="LIST" name="LIST_2" class="form-control" placeholder="e.g. black,white,green OR 20,30,50 OR 0.6,0.8">
        <br>
        <label for="Price" class="form-label"> Price </label>
        <input id="Price" name="Price_2" class="form-control">
        <br>
        <label for="%" class="form-label"> % </label>
        <input id="%" name="%_2"  class="form-control">
        <br>
        <label for="IMAGE1" class="form-label"> IMAGE 1 </label>
        <input id="IMAGE1" name="IMAGE1_2"  class="form-control">
        <br>
        <label for="IMAGE2" class="form-label"> IMAGE 2 </label>
        <input id="IMAGE2" name="IMAGE2_2"  class="form-control">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
        <button type="submit" class="btn btn-success"> ADD </button>
      </div>
      </form>
    </div>
  </div>
</div>
<!--MODAL2-->
<div class="modal fade" id="editModal2" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Product</h5>
      </div>

      <form action="products.php" method="post">

        <div class="modal-body">

          <input type="hidden" name="id2" id="edit2_id">
          <input type="hidden" name="table2" id="edit2_table">

          <label for="edit2_title" >Title</label>
          <input type="text" name="title2" id="edit2_title" class="form-control">

          <label for="edit2_brand" >Brand </label>
          <input type="text" name="brand2" id="edit2_brand" class="form-control">

          <label for="edit2_model" > Modal </label>
          <input type="text" name="model2" id="edit2_model" class="form-control">

          <label for="edit2_Slot1" >Slot  1</label>
          <input type="text" name="Slot12" id="edit2_Slot1" class="form-control">

          <label for="edit2_Slot2" >Slot 2</label>
          <input type="text" name="Slot22" id="edit2_Slot2" class="form-control">

          <label for="edit2_list" >Options list (comma-separated)</label>
          <input type="text" name="list2" id="edit2_list" class="form-control" placeholder="e.g. green,red,blue OR 20,30,50 OR 0.6,0.8,1.2">

          <label for="edit2_price">Price</label>
          <input type="text" name="price2" id="edit2_price" class="form-control">

          <label for="edit2_percent" >%</label>
          <input type="text" name="percent2" id="edit2_percent" class="form-control">

          <label for="edit2_image1">Image 1</label>
          <input type="text" name="image12" id="edit2_image1" class="form-control">

          <label for="edit2_image2">Image 2</label>
          <input type="text" name="image22" id="edit2_image2" class="form-control">

        </div>

        <div class="modal-footer">
          <button type="submit" name="update2" class="btn btn-primary">Update</button>
        </div>

      </form>

    </div>
  </div>
</div>
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Product</h5>
      </div>

      <form action="products.php" method="post">

        <div class="modal-body">

          <input type="hidden" name="id" id="edit_id">
          <input type="hidden" name="table" id="edit_table">

          <label for="edit_title" >Title</label>
          <input type="text" name="title" id="edit_title" class="form-control">

          <label for="edit_brand" >Brand </label>
          <input type="text" name="brand" id="edit_brand" class="form-control">

          <label for="edit_model" > Modal </label>
          <input type="text" name="model" id="edit_model" class="form-control">

          <label for="edit_Slot1" >Slot  1</label>
          <input type="text" name="Slot1" id="edit_Slot1" class="form-control">

          <label for="edit_Slot2" >Slot 2</label>
          <input type="text" name="Slot2" id="edit_Slot2" class="form-control">

          <label for="edit_price">Price</label>
          <input type="text" name="price" id="edit_price" class="form-control">

          <label for="edit_percent" >%</label>
          <input type="text" name="percent" id="edit_percent" class="form-control">

          <label for="edit_image1">Image 1</label>
          <input type="text" name="image1" id="edit_image1" class="form-control">

          <label for="edit_image2">Image 2</label>
          <input type="text" name="image2" id="edit_image2" class="form-control">

        </div>

        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-primary">Update</button>
        </div>

      </form>

    </div>
  </div>
</div>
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
<h3 style="display:inline-block" >Podsystem poructs:</h3>
<button class=" btn btn-success add " style="font-size:13px; display:inline-block; "   data-bs-toggle="modal" data-bs-target="#modalWithList" data-table="pods_products" onclick="setTable2(this)" > 
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
  </svg>
</button>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          product name
        </th>
        <th>
          Brand  
        </th>
        <th>
          Modal
        </th>
        <th>
          Slot 1 
        </th>
        <th>
          Slot 2
        </th>
        <th>
          Color list 
        </th>
        <th>
          price
        </th>
        <th>
          %
        </th>
        <th>
          image1
        </th>
        <th>
          image2
        </th>
        <th>
          Manage
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from pods_products where del='0'");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $pname=$row['title'];
      $brand = $row['brand'];
      $model = $row['model'];
      $slot1 = $row['wat'];
      $slot2 = $row['makhzan'];
      $price=$row['price'];
      $takhfif=$row['%'];
      $colorList = $row['list'];
      $image1=$row['image'];
      $image2=$row['image2'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $pname
      </td>
      <td>
      $brand
      </td>
      <th>
      $model
      </th>
      <td>
      $slot1
      </td>
      <td>
      $slot2
      </td>
      <td>
      $colorList
      </td>
      <td>
      $price
      </td>
      <td>
      $takhfif
      </td>
      <td>
      $image1
      </td>
      <td>
      $image2
      </td>
      <td>
      <a href=\"products.php?del=$YID&table=pods_products\">
        <button class=\" btn btn-danger \" style=\"font-size:13px;  \" > 
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash3-fill\" viewBox=\"0 0 16 16\">
            <path d=\"M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06Zm6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528ZM8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5Z\"/> 
          </svg> 
        </button>
      </a>
        <button class=\"btn btn-primary\"data-bs-toggle=\"modal\"data-bs-target=\"#editModal2\"data-id=\"$YID\"data-title=\"$pname\"data-brand=\"$brand\"data-model=\"$model\"data-Slot1=\"$slot1\"data-Slot2=\"$slot2\"data-list=\"$colorList \"data-price=\"$price\"data-percent=\"$takhfif\"data-image1=\" $image1\"data-image2=\" $image2\"data-table=\" pods_products \"onclick=\"setEditData2(this)\">
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil-square\" viewBox=\"0 0 16 16\">
            <path d=\"M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z\"/>
          <path fill-rule=\"evenodd\" d=\"M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z\"/>
          </svg>
        </button>
      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<h3 style="display:inline-block;">VAPE poructs:</h3>
<button class=" btn btn-success " style="font-size:13px; display:inline-block;  "   data-bs-toggle="modal" data-bs-target="#modal1" data-table="vape_products" onclick="setTable(this)" > 
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
      <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
  </svg>
</button>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          product name
        </th>
        <th>
          Brand  
        </th>
        <th>
          Modal
        </th>
        <th>
          Slot 1 
        </th>
        <th>
          Slot 2
        </th>
        <th>
          price
        </th>
        <th>
          %
        </th>
        <th>
          image1
        </th>
        <th>
          image2
        </th>
        <th>
          Manage
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from vape_products where del='0'");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $pname=$row['title'];
      $brand = $row['brand'];
      $model = $row['model'];
      $slot1 = $row['wat'];
      $slot2 = $row['makhzan'];
      $price=$row['price'];
      $takhfif=$row['%'];
      $image1=$row['image'];
      $image2=$row['image2'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $pname
      </td>
      <td>
      $brand
      </td>
      <th>
      $model
      </th>
      <td>
      $slot1
      </td>
      <td>
      $slot2
      </td>
      <td>
      $price
      </td>
      <td>
      $takhfif
      </td>
      <td>
      $image1
      </td>
      <td>
      $image2
      </td>
      <td>
      <a href=\"products.php?del=$YID&table=vape_products\">
        <button class=\" btn btn-danger \" style=\"font-size:13px;  \" > 
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash3-fill\" viewBox=\"0 0 16 16\">
            <path d=\"M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06Zm6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528ZM8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5Z\"/> 
          </svg> 
        </button>
      </a>
      
        <button class=\"btn btn-primary\"data-bs-toggle=\"modal\"data-bs-target=\"#editModal\"data-id=\"$YID\"data-title=\"$pname\"data-brand=\"$brand\"data-model=\"$model\"data-Slot1=\"$slot1\"data-Slot2=\"$slot2\"data-price=\"$price\"data-percent=\"$takhfif\"data-image1=\" $image1\"data-image2=\" $image2\"data-table=\" vape_products \"onclick=\"setEditData(this)\">
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil-square\" viewBox=\"0 0 16 16\">
            <path d=\"M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z\"/>
          <path fill-rule=\"evenodd\" d=\"M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z\"/>
          </svg>
        </button>

      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<h3 style="display:inline-block;">IQOS poructs:</h3>
<button class=" btn btn-success " style="font-size:13px; display:inline-block;  "   data-bs-toggle="modal" data-bs-target="#modalWithList" data-table="iqos_products" onclick="setTable2(this)" > 
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
      <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
  </svg>
</button>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          product name
        </th>
        <th>
          Brand  
        </th>
        <th>
          Modal
        </th>
        <th>
          Slot 1 
        </th>
        <th>
          Slot 2
        </th>
        <th>
          Color List 
        </th>
        <th>
          price
        </th>
        <th>
          %
        </th>
        <th>
          image1
        </th>
        <th>
          image2
        </th>
        <th>
          Manage
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from iqos_products where del='0'");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $pname=$row['title'];
      $brand = $row['brand'];
      $model = $row['model'];
      $slot1 = $row['wat'];
      $slot2 = $row['makhzan'];
      $colorList = $row['list'];
      $price=$row['price'];
      $takhfif=$row['%'];
      $image1=$row['image'];
      $image2=$row['image2'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $pname
      </td>
      <td>
      $brand
      </td>
      <th>
      $model
      </th>
      <td>
      $slot1
      </td>
      <td>
      $slot2
      </td>
      <td>
      $colorList
      </td>
      <td>
      $price
      </td>
      <td>
      $takhfif
      </td>
      <td>
      $image1
      </td>
      <td>
      $image2
      </td>
      <td>
      <a href=\"products.php?del=$YID&table=iqos_products\">
        <button class=\" btn btn-danger \" style=\"font-size:13px;  \" > 
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash3-fill\" viewBox=\"0 0 16 16\">
            <path d=\"M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06Zm6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528ZM8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5Z\"/> 
          </svg> 
        </button>
      </a>
      
        <button class=\"btn btn-primary\"data-bs-toggle=\"modal\"data-bs-target=\"#editModal2\"data-id=\"$YID\"data-title=\"$pname\"data-brand=\"$brand\"data-model=\"$model\"data-Slot1=\"$slot1\"data-Slot2=\"$slot2\"data-list=\"$colorList\"data-price=\"$price\"data-percent=\"$takhfif\"data-image1=\" $image1\"data-image2=\" $image2\"data-table=\" iqos_products \"onclick=\"setEditData2(this)\">
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil-square\" viewBox=\"0 0 16 16\">
            <path d=\"M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z\"/>
          <path fill-rule=\"evenodd\" d=\"M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z\"/>
          </svg>
        </button>

      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<h3 style="display:inline-block;" >NIC SALT:</h3>
<button class=" btn btn-success " style="font-size:13px; display:inline-block; "   data-bs-toggle="modal" data-bs-target="#modalWithList" data-table="salt_products" onclick="setTable2(this)"> 
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
  </svg>
</button>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          product name
        </th>
        <th>
          Brand  
        </th>
        <th>
          Modal
        </th>
        <th>
          Slot 1 
        </th>
        <th>
          Slot 2
        </th>
        <th>
          NIC List 
        </th>
        <th>
          price
        </th>
        <th>
          %
        </th>
        <th>
          image1
        </th>
        <th>
          image2
        </th>
        <th>
          Manage
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from salt_products where del='0'");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $pname=$row['title'];
      $brand = $row['brand'];
      $model = $row['model'];
      $slot1 = $row['wat'];
      $slot2 = $row['makhzan'];
      $NicList = $row['list'];
      $price=$row['price'];
      $takhfif=$row['%'];
      $image1=$row['image'];
      $image2=$row['image2'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $pname
      </td>
      <td>
      $brand
      </td>
      <th>
      $model
      </th>
      <td>
      $slot1
      </td>
      <td>
      $slot2
      </td>
      <td>
      $NicList
      </td>
      <td>
      $price
      </td>
      <td>
      $takhfif
      </td>
      <td>
      $image1
      </td>
      <td>
      $image2
      </td>
      <td>
      <a href=\"products.php?del=$YID&table=salt_products\">
        <button class=\" btn btn-danger \" style=\"font-size:13px;  \" > 
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash3-fill\" viewBox=\"0 0 16 16\">
            <path d=\"M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06Zm6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528ZM8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5Z\"/> 
          </svg> 
        </button>
      </a>
      <button class=\"btn btn-primary\"data-bs-toggle=\"modal\"data-bs-target=\"#editModal2\"data-id=\"$YID\"data-title=\"$pname\"data-brand=\"$brand\"data-model=\"$model\"data-Slot1=\"$slot1\"data-Slot2=\"$slot2\"data-list=\"$NicList\"data-price=\"$price\"data-percent=\"$takhfif\"data-image1=\" $image1\"data-image2=\" $image2\"data-table=\" salt_products \"onclick=\"setEditData2(this)\">
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil-square\" viewBox=\"0 0 16 16\">
            <path d=\"M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z\"/>
          <path fill-rule=\"evenodd\" d=\"M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z\"/>
          </svg>
        </button>

      
      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<h3 style="display:inline-block;">JUICE poructs:</h3>
<button class=" btn btn-success " style="font-size:13px; display:inline-block; "   data-bs-toggle="modal" data-bs-target="#modalWithList" data-table="juice_products" onclick="setTable(this)" > 
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
  </svg>
</button>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          product name
        </th>
        <th>
          Brand  
        </th>
        <th>
          Modal
        </th>
        <th>
          Slot 1 
        </th>
        <th>
          Slot 2
        </th>
        <th>
          price
        </th>
        <th>
          %
        </th>
        <th>
          image1
        </th>
        <th>
          image2
        </th>
        <th>
          Manage
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from juice_products where del='0'");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $pname=$row['title'];
      $brand = $row['brand'];
      $model = $row['model'];
      $slot1 = $row['wat'];
      $slot2 = $row['makhzan'];
      $price=$row['price'];
      $takhfif=$row['%'];
      $image1=$row['image'];
      $image2=$row['image2'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $pname
      </td>
      <td>
      $brand
      </td>
      <th>
      $model
      </th>
      <td>
      $slot1
      </td>
      <td>
      $slot2
      </td>
      <td>
      $price
      </td>
      <td>
      $takhfif
      </td>
      <td>
      $image1
      </td>
      <td>
      $image2
      </td>
      <td>
      <a href=\"products.php?del=$YID&table=juice_products\">
        <button class=\" btn btn-danger \" style=\"font-size:13px;  \" > 
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash3-fill\" viewBox=\"0 0 16 16\">
            <path d=\"M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06Zm6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528ZM8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5Z\"/> 
          </svg> 
        </button>
      </a>
        <button class=\"btn btn-primary\"data-bs-toggle=\"modal\"data-bs-target=\"#editModal\"data-id=\"$YID\"data-title=\"$pname\"data-brand=\"$brand\"data-model=\"$model\"data-Slot1=\"$slot1\"data-Slot2=\"$slot2\"data-price=\"$price\"data-percent=\"$takhfif\"data-image1=\" $image1\"data-image2=\" $image2\"data-table=\" pods_products \"onclick=\"setEditData(this)\">
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil-square\" viewBox=\"0 0 16 16\">
            <path d=\"M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z\"/>
          <path fill-rule=\"evenodd\" d=\"M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z\"/>
          </svg>
        </button>

      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<h3 style="display:inline-block;" >Coil and Cartridge:</h3>
<button class=" btn btn-success " style="font-size:13px; display:inline-block; "   data-bs-toggle="modal" data-bs-target="#modalWithList" data-table="coil_products" onclick="setTable2(this)"> 
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
  </svg>
</button>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          product name
        </th>
        <th>
          Brand  
        </th>
        <th>
          Modal
        </th>
        <th>
          Slot 1 
        </th>
        <th>
          Slot 2
        </th>
        <th>
          Ohm List 
        </th>
        <th>
          price
        </th>
        <th>
          %
        </th>
        <th>
          image1
        </th>
        <th>
          image2
        </th>
        <th>
          Manage
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from coil_products where del='0'");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $pname=$row['title'];
      $brand = $row['brand'];
      $model = $row['model'];
      $slot1 = $row['wat'];
      $slot2 = $row['makhzan'];
      $OhmList = $row['list'];
      $price=$row['price'];
      $takhfif=$row['%'];
      $image1=$row['image'];
      $image2=$row['image2'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $pname
      </td>
      <td>
      $brand
      </td>
      <th>
      $model
      </th>
      <td>
      $slot1
      </td>
      <td>
      $slot2
      </td>
      <td>
      $OhmList
      </td>
      <td>
      $price
      </td>
      <td>
      $takhfif
      </td>
      <td>
      $image1
      </td>
      <td>
      $image2
      </td>
      <td>
      <a href=\"products.php?del=$YID&table=coil_products\">
        <button class=\" btn btn-danger \" style=\"font-size:13px;  \" > 
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash3-fill\" viewBox=\"0 0 16 16\">
            <path d=\"M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06Zm6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528ZM8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5Z\"/> 
          </svg> 
        </button>
      </a>
      <button class=\"btn btn-primary\"data-bs-toggle=\"modal\"data-bs-target=\"#editModal2\"data-id=\"$YID\"data-title=\"$pname\"data-brand=\"$brand\"data-model=\"$model\"data-Slot1=\"$slot1\"data-Slot2=\"$slot2\"data-list=\"$OhmList\"data-price=\"$price\"data-percent=\"$takhfif\"data-image1=\" $image1\"data-image2=\" $image2\"data-table=\" coil_products \"onclick=\"setEditData2(this)\">
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil-square\" viewBox=\"0 0 16 16\">
            <path d=\"M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z\"/>
          <path fill-rule=\"evenodd\" d=\"M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z\"/>
          </svg>
        </button>

      
      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<h3 style="display:inline-block;">podmod poructs:</h3>
<button class=" btn btn-success " style="font-size:13px; display:inline-block; "   data-bs-toggle="modal" data-bs-target="#modal1" data-table="podmod_products" onclick="setTable(this)" > 
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
  </svg>
</button>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          product name
        </th>
        <th>
          Brand  
        </th>
        <th>
          Modal
        </th>
        <th>
          Slot 1 
        </th>
        <th>
          Slot 2
        </th>
        <th>
          price
        </th>
        <th>
          %
        </th>
        <th>
          image1
        </th>
        <th>
          image2
        </th>
        <th>
          Manage
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from podmod_products where del='0'");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $pname=$row['title'];
      $brand = $row['brand'];
      $model = $row['model'];
      $slot1 = $row['wat'];
      $slot2 = $row['makhzan'];
      $price=$row['price'];
      $takhfif=$row['%'];
      $image1=$row['image'];
      $image2=$row['image2'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $pname
      </td>
      <td>
      $brand
      </td>
      <th>
      $model
      </th>
      <td>
      $slot1
      </td>
      <td>
      $slot2
      </td>
      <td>
      $price
      </td>
      <td>
      $takhfif
      </td>
      <td>
      $image1
      </td>
      <td>
      $image2
      </td>
      <td>
      <a href=\"products.php?del=$YID&table=podmod_products\">
        <button class=\" btn btn-danger \" style=\"font-size:13px;  \" > 
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash3-fill\" viewBox=\"0 0 16 16\">
            <path d=\"M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06Zm6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528ZM8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5Z\"/> 
          </svg> 
        </button>
      </a>
      <button class=\"btn btn-primary\"data-bs-toggle=\"modal\"data-bs-target=\"#editModal\"data-id=\"$YID\"data-title=\"$pname\"data-brand=\"$brand\"data-model=\"$model\"data-Slot1=\"$slot1\"data-Slot2=\"$slot2\"data-price=\"$price\"data-percent=\"$takhfif\"data-image1=\" $image1\"data-image2=\" $image2\"data-table=\" podmod_products \"onclick=\"setEditData(this)\">
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil-square\" viewBox=\"0 0 16 16\">
            <path d=\"M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z\"/>
          <path fill-rule=\"evenodd\" d=\"M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z\"/>
          </svg>
        </button>

      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<h3 style="display:inline-block;">پاد یکبار مصرف:</h3>
<button class=" btn btn-success " style="font-size:13px; display:inline-block; "   data-bs-toggle="modal" data-bs-target="#modal1" data-table="podekbar_products" onclick="setTable(this)" > 
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
  </svg>
</button>
<div class='div_table'>
<table class="table table-dark table-striped-columns">
    <thead>
      <tr>
        <th>
          #
        </th>
        <th>
          product name
        </th>
        <th>
          Brand  
        </th>
        <th>
          Modal
        </th>
        <th>
          Slot 1 
        </th>
        <th>
          Slot 2
        </th>
        <th>
          price
        </th>
        <th>
          %
        </th>
        <th>
          image1
        </th>
        <th>
          image2
        </th>
        <th>
          Manage
        </th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql=mysqli_query($db,"select * from podekbar_products where del='0'");
      $i=0;
      while($row=mysqli_fetch_assoc($sql)){
      $pname=$row['title'];
      $brand = $row['brand'];
      $model = $row['model'];
      $slot1 = $row['wat'];
      $slot2 = $row['makhzan'];
      $price=$row['price'];
      $takhfif=$row['%'];
      $image1=$row['image'];
      $image2=$row['image2'];
      $YID = $row['id'];
      $i=$i+1;
      echo "
      <tr>
      <td>
      $i
      </td>
      <td>
      $pname
      </td>
      <td>
      $brand
      </td>
      <th>
      $model
      </th>
      <td>
      $slot1
      </td>
      <td>
      $slot2
      </td>
      <td>
      $price
      </td>
      <td>
      $takhfif
      </td>
      <td>
      $image1
      </td>
      <td>
      $image2
      </td>
      <td>
      <a href=\"products.php?del=$YID&table=podekbar_products\">
        <button class=\" btn btn-danger \" style=\"font-size:13px;  \" > 
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-trash3-fill\" viewBox=\"0 0 16 16\">
            <path d=\"M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5Zm-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5ZM4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06Zm6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528ZM8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5Z\"/> 
          </svg> 
        </button>
      </a>
        <button class=\"btn btn-primary\"data-bs-toggle=\"modal\"data-bs-target=\"#editModal\"data-id=\"$YID\"data-title=\"$pname\"data-brand=\"$brand\"data-model=\"$model\"data-slot1=\"$slot1\"data-slot2=\"$slot2\"data-price=\"$price\"data-percent=\"$takhfif\"data-image1=\" $image1\"data-image2=\" $image2\"data-table=\" podekbar_products \"onclick=\"setEditData(this)\">
          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-pencil-square\" viewBox=\"0 0 16 16\">
            <path d=\"M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z\"/>
          <path fill-rule=\"evenodd\" d=\"M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z\"/>
          </svg>
        </button>

      
      </td>
      </tr> 
      "; 
      }
      ?>
    </tbody>
</table>
</div>
<script>
function setTable(button){
    var tableName = button.getAttribute("data-table");
    document.getElementById("tableInput").value = tableName;
}
function setTable2(button){
    var tableName = button.getAttribute("data-table");
    document.getElementById("tableInput2").value = tableName;
}
function test(){
  var tab = document.getElementById("tableInput2").value;
  console.log(tab);
}
test()
function setEditData(button){

    document.getElementById("edit_id").value = button.dataset.id;
    document.getElementById("edit_title").value = button.dataset.title;
    document.getElementById("edit_brand").value = button.dataset.brand;
    document.getElementById("edit_model").value = button.dataset.model;
    document.getElementById("edit_Slot1").value = button.dataset.slot1;
    document.getElementById("edit_Slot2").value = button.dataset.slot2;
    document.getElementById("edit_price").value = button.dataset.price;
    document.getElementById("edit_percent").value = button.dataset.percent;
    document.getElementById("edit_image1").value = button.dataset.image1;
    document.getElementById("edit_image2").value = button.dataset.image2;
    document.getElementById("edit_table").value = button.dataset.table;

}
function setEditData2(button){
  console.log("un zendast");
    document.getElementById("edit2_id").value = button.dataset.id;
    document.getElementById("edit2_title").value = button.dataset.title;
    document.getElementById("edit2_brand").value = button.dataset.brand;
    document.getElementById("edit2_model").value = button.dataset.model;
    document.getElementById("edit2_Slot1").value = button.dataset.slot1;
    document.getElementById("edit2_Slot2").value = button.dataset.slot2;
    document.getElementById("edit2_list").value = button.dataset.list;
    document.getElementById("edit2_price").value = button.dataset.price;
    document.getElementById("edit2_percent").value = button.dataset.percent;
    document.getElementById("edit2_image1").value = button.dataset.image1;
    document.getElementById("edit2_image2").value = button.dataset.image2;
    document.getElementById("edit2_table").value = button.dataset.table;

}
</script>
</body>
</html>
