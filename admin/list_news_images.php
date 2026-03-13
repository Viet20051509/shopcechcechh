<?php
require_once __DIR__ . '/admin_auth.php';
header('Content-Type: application/json; charset=utf-8');

$dir = __DIR__ . '/../assets/img/news/';
$files = [];
if (is_dir($dir)) {
    $all = scandir($dir);
    foreach ($all as $f) {
        if ($f === '.' || $f === '..') continue;
        // skip thumbnails (optional) and dotfiles
        if (strpos($f, 'thumb-') === 0) continue;
        $path = $dir . $f;
        if (is_file($path) && preg_match('/\.(jpe?g|png|gif|webp)$/i', $f)) {
            $files[] = [
                'name' => $f,
                'url' => 'assets/img/news/' . $f,
            ];
        }
    }
}

echo json_encode(['success' => true, 'images' => $files]);
exit;
