<?php

setcookie('namefull', '', time() + (86400 * 30), "/");
setcookie('phonenumber', '', time() + (86400 * 30), "/");
setcookie('gmail', '', time() + (86400 * 30), "/");
setcookie('date', '', time() + (86400 * 30), "/");
echo '
    
<meta http-equiv="refresh" content="0; url=index.php">

';
?>