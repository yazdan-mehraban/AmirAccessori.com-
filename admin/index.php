<?php
$cookie_name = "user";
$cookie_value = "1";
session_start();
$user_db='';
$pass_db='';
$ok=false;
if (isset($_COOKIE['mobile']) && strlen($_COOKIE['mobile'])==11 ){
    echo '
    <meta http-equiv="refresh" content="0; url=home.php">
    ';
    die('');
    }else{
        $_COOKIE['namefull']='';
        $_COOKIE['mobile']='';
    }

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
    <nav class="navbar navbar-expand-lg navbar-light bg-light" style="background-color: rgb(248 249 250 / 24%) !important;">
  <div class="container-fluid" >
    <a class="navbar-brand" href="#">WELCOME TO ADMIN PAGE</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    </div>
    </div>
    </nav>

    <div>
        <img src="1.png" class="aks">
    </div>
    <div class="main">
        <div class="div1">
            <label class="label1">ورودی کاربران</label>
        </div>
        <!--    <form action="config.php" method="post"> -->
        <div class="div_in1">
            <input type="text" name="user" id="user" class="input1" placeholder="نام کاربری">
        </div>
        <div class="div_in1">
            <input type="password" name="pass" id="pass" class="input1" placeholder="رمز عبور">
        </div>
       
        <div class="div_dokme">
            <button class="dokme" type="submit" onclick="send()" id="btn_send">
                ورود
            </button>
        </div>
        <!--</form> -->
        
    </div>
    
    <br>

    <div id="error1" class="alert alert-danger text-center" style="display: none;">
        نام کاربری یا رمز عبور شما اشتباه است.
        </div>  

    <div id="ok1" class="alert alert-success text-center" style="display: none;">
        شما با موفقیت وارد اپلیکیشن شدید 
        </div> 

    <?php
        if ($ok){
            echo '
            <div class="alert alert-success text-center">
            شما با موفقیت وارد اپلیکیشن شدید :)
            </div>  


            <meta http-equiv="refresh" content="2; url=home.php">

            ';
    }
    ?>
    <script>
        function send() {
            document.getElementById("error1").style.display="none";
            document.getElementById("btn_send").disabled=true;
            document.getElementById("btn_send").textContent="در حال پردازش...";


            user=document.getElementById('user').value;
            pass=document.getElementById('pass').value;

            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                console.log(this.responseText);
                let ok = this.responseText;
                document.getElementById("btn_send").disabled=false;
                document.getElementById("btn_send").textContent="ورود به اپلیکیشن";


                if (ok=='1'){
                    document.getElementById("error1").style.display="none";
                    document.getElementById("ok1").style.display="block";
                    window.location.assign("home.php");
                }

                if (ok=='0'){
                    document.getElementById("error1").style.display="block";
                    document.getElementById("ok1").style.display="none";
                }

            }
        };


            xmlhttp.open("GET", "ajax.php?user=" + user + "&pass=" + pass, true);
            xmlhttp.send();
 
        }
    </script>
</body>
</html>
