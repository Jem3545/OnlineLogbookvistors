<?php
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$visitor_form_url = $protocol . '://' . $host . '/qr-logbook/visitor_form.php';

$qr_code_url = 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=' . urlencode($visitor_form_url) . '&choe=UTF-8';

header('Content-Type: image/png');

$qr_image = file_get_contents($qr_code_url);

echo $qr_image;
?>
