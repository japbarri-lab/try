<?php
// Simple QR via Google Chart API (lightweight)
$text = urlencode($_GET['text'] ?? '');
if (!$text) {
    http_response_code(400);
    exit('Missing text');
}
$size = 200;
header('Content-Type: image/png');
readfile("https://chart.googleapis.com/chart?cht=qr&chs={$size}x{$size}&chl={$text}");
