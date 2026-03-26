<?php
$p = new PDO('mysql:host=127.0.0.1;dbname=edulerp_central', 'root', '');
$s = $p->query('DESCRIBE users');
while ($r = $s->fetch(PDO::FETCH_ASSOC)) {
    echo $r['Field'] . " - " . $r['Type'] . "\n";
}
