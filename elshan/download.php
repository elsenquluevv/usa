<?php
if (!isset($_GET['file']) || empty($_GET['file'])) {
    die("Fayl tapılmadı.");
}

$file = basename($_GET['file']); 
$path = __DIR__ . "/uploads/" . $file;

if (!file_exists($path)) {
    die("Fayl mövcud deyil.");
}

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=" . $file);
header("Content-Length: " . filesize($path));

readfile($path);
exit;
?>
