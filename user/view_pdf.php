<?php
session_start();

/* 🚨 DO NOT include ANY header/navbar/database first */
if (!isset($_SESSION['user_id'])) {
    header('Location: /library_system/public/login.php');
    exit;
}

if (!isset($_GET['file']) || empty($_GET['file'])) {
    die("No file specified.");
}

$filename = basename($_GET['file']);
$filepath = __DIR__ . '/../uploads/' . $filename;

if (!file_exists($filepath)) {
    die("File not found.");
}

/* 🔴 CRITICAL: disable ALL output buffering + compression */
if (function_exists('apache_setenv')) {
    @apache_setenv('no-gzip', 1);
}
@ini_set('zlib.output_compression', 'Off');
@ini_set('output_buffering', 'Off');
@ini_set('implicit_flush', 1);

while (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filepath));
header('Cache-Control: private, no-store, no-cache, must-revalidate');

readfile($filepath);
exit;