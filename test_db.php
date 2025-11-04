<?php
require 'system/bootstrap.php';

$db = \Config\Database::connect();
$query = $db->query('DESCRIBE chat_history');
echo "Table structure:\n";
foreach($query->getResult() as $row) {
    echo $row->Field . ' - ' . $row->Type . "\n";
}

echo "\nSample data:\n";
$query = $db->query('SELECT * FROM chat_history LIMIT 5');
foreach($query->getResult() as $row) {
    echo "ID: {$row->id}, User: {$row->user_id}, Role: {$row->role}, Message: " . substr($row->message, 0, 50) . "...\n";
}
