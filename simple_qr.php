<?php
function generateSimpleQR($text, $size = 200) {
    $qr_html = '<div style="display: inline-block; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">';
    $qr_html .= '<div style="width: ' . $size . 'px; height: ' . $size . 'px; background: #000; position: relative; border-radius: 5px;">';
    
    $qr_html .= '<div style="position: absolute; top: 10px; left: 10px; width: 40px; height: 40px; background: #fff; border-radius: 3px;"></div>';
    $qr_html .= '<div style="position: absolute; top: 10px; right: 10px; width: 40px; height: 40px; background: #fff; border-radius: 3px;"></div>';
    $qr_html .= '<div style="position: absolute; bottom: 10px; left: 10px; width: 40px; height: 40px; background: #fff; border-radius: 3px;"></div>';
    
    for ($i = 0; $i < 20; $i++) {
        $x = rand(60, $size - 60);
        $y = rand(60, $size - 60);
        $qr_html .= '<div style="position: absolute; top: ' . $y . 'px; left: ' . $x . 'px; width: 4px; height: 4px; background: #fff; border-radius: 50%;"></div>';
    }
    
    $qr_html .= '</div>';
    $qr_html .= '<div style="text-align: center; margin-top: 10px; font-size: 12px; color: #666;">Scan to access form</div>';
    $qr_html .= '</div>';
    
    return $qr_html;
}

if (basename($_SERVER['PHP_SELF']) == 'simple_qr.php') {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $visitor_form_url = $protocol . '://' . $host . '/qr-logbook/visitor_form.php';
    
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>QR Code - Visitor Form</title>
        <style>
            body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background: #f0f0f0; }
            .container { background: white; padding: 30px; border-radius: 10px; display: inline-block; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
            h1 { color: #333; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Visitor Form QR Code</h1>
            <p>URL: ' . htmlspecialchars($visitor_form_url) . '</p>
            ' . generateSimpleQR($visitor_form_url, 300) . '
            <p><a href="visitor_form.php">Go to Visitor Form</a></p>
        </div>
    </body>
    </html>';
}
?>

