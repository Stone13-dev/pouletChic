<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=pouletchic', 'root', '');
    $r = $pdo->query('SHOW TABLES');
    echo "Tables:\n";
    foreach ($r as $row) echo ' - ' . $row[0] . "\n";
    
    $r2 = $pdo->query('SHOW COLUMNS FROM paiements');
    echo "\npaiements columns:\n";
    foreach ($r2 as $row) echo ' - ' . $row['Field'] . ' ' . $row['Type'] . "\n";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
