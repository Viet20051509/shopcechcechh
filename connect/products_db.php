<?php
require_once __DIR__ . '/connect_db.php';

$products = [];
$res = $conn->query('SELECT id, name, price, type, short, image FROM products ORDER BY id ASC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $row['price'] = (int)$row['price'];
        $products[] = $row;
    }
    $res->free();
}

if (!function_exists('find_product_by_id')) {
    function find_product_by_id($id, $products) {
        foreach ($products as $p) {
            if ((int)$p['id'] === (int)$id) return $p;
        }
        return null;
    }
}

if (!function_exists('vnd')) {
    function vnd($n) {
        return number_format($n, 0, ',', '.') . ' VND';
    }
}


?>
