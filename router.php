<?php
// router.php

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$ext = pathinfo($path, PATHINFO_EXTENSION);

// Serve static files directly
if (in_array($ext, ['css', 'js', 'png', 'jpg', 'jpeg', 'svg', 'gif', 'woff', 'woff2', 'ttf'])) {
    return false; // Let PHP internal server serve the file
}

// Route API requests
if ($path === '/api/chat') {
    require 'api.php';
    exit;
}

// Default to index.php for everything else (SPA feel)
require 'index.php';
