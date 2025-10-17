<?php
include 'db_config.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="visitor_log.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Name', 'Contact', 'Email', 'Purpose', 'Visit Time']);

$result = $conn->query("SELECT * FROM visitors");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>