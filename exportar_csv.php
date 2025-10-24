<?php

use panda\Database;

require_once('config.php');
require_once('libraries/Database.php');

// export all data to CSV file

$database = new Database(MYSQL_CONFIG);

$results = $database->execute_query('SELECT * FROM contatos');
$rows = $results->results;

$filename = 'contatos_' . date('Ymd-His') . '.csv';

$file = fopen($filename, 'w');

$headers = [];

foreach ($rows[0] as $k => $v) {
    $headers[] = $k;
}

fputcsv($file, $headers);

$tmp = [];
foreach ($rows as $k => $v) {
    $row_array = (array) $v;
    fputcsv($file, $row_array);
}

fclose($file);


header('Content-Description: File Transfer');
header('Content-Type: octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filename));
readfile($filename);
