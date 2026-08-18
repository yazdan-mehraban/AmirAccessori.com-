<?php 
require('test.php');
if(isset($_GET['product_id'])){
    $user_id = $_GET['user_id'];
    $product_id = $_GET['product_id'];
    $tedad = $_GET['tedad'];
    $tedad++;
    $type = $_GET['type'];
    switch($type){
        case 'POD SYSTEM';
            $table = 'pods_products';
            break;
        case 'POD MOD';
            $table = 'podmod_products';
            break;
        case 'VAPE';
            $table = 'vape_products';
            break;
        case 'IQOS';
            $table = 'iqos_products';
            break;
        case 'juice';
            $table = 'juice_products';
            break;
        case 'COIL';
            $table = 'coil_products';
            break;
        case 'podyekbar';
            $table = 'podekbar_products';
            break;
        case 'NIC SALT';
            $table = 'salt_products';
            break;
}
    $sql0 = mysqli_query($db," SELECT * FROM sabad WHERE user_id='$user_id' AND product_id='$product_id' ");
    $test = mysqli_fetch_assoc($sql0);
    if($test){
        echo '
        <meta http-equiv="refresh" content="0; url=product-details.php?id='.$product_id.'&type='.$type.'" >
    ';
    }else{
    $sql = mysqli_query($db," INSERT INTO sabad (user_id,product_id,tedad,miz) VALUES ('$user_id','$product_id','$tedad','$table') ");
    echo '
        <meta http-equiv="refresh" content="0; url=product-details.php?id='.$product_id.'&type='.$type.'" >
    ';
    }
}else{
    echo 'chizi nayumade';
}
if(isset($_GET['tedad'])){
    $tedad=$_GET['tedad'];
    echo $tedad;
}
?>
