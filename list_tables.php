<?php
$p = new PDO('mysql:host=127.0.0.1;dbname=edulerp_central', 'root', '');
$s = $p->query('SHOW TABLES');
while ($r = $s->fetch(PDO::FETCH_NUM)) {
    echo $r[0] . "\n";
}
