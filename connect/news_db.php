<?php
require_once __DIR__ . '/connect_db.php';

$news = [];
$res = $conn->query('SELECT id, title, summary, content, image, created_at FROM news ORDER BY created_at DESC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $news[] = $row;
    }
    $res->free();
}

if (!function_exists('find_news_by_id')) {
    function find_news_by_id($id, $news) {
        foreach ($news as $n) {
            if ((int)$n['id'] === (int)$id) return $n;
        }
        return null;
    }
}

?>