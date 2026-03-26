<?php
try {
    $p = new PDO('mysql:host=127.0.0.1;charset=utf8', 'root', '');
    $p->exec('CREATE DATABASE IF NOT EXISTS edulerp_central');
    echo "DB edulerp_central created successfully\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
