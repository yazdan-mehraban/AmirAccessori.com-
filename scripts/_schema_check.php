<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
echo "OK\n";
foreach (['pods_products', 'sell', 'sabad'] as $t) {
    $r = mysqli_query($db, "SHOW COLUMNS FROM `{$t}`");
    $cols = [];
    while ($c = mysqli_fetch_assoc($r)) {
        $cols[] = $c['Field'];
    }
    echo $t . ': ' . implode(', ', $cols) . "\n";
}
