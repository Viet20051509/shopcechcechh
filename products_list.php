<?php
session_start();
include 'header.php';

require_once 'connect/products_db.php';

// Load distinct product types for filtering
$selected_type = trim((string)($_GET['type'] ?? ''));
$types = [];
if (isset($conn)) {
    $res_types = $conn->query("SELECT DISTINCT type FROM products ORDER BY type ASC");
    if ($res_types) {
        while ($r = $res_types->fetch_assoc()) {
            $types[] = $r['type'];
        }
        $res_types->free();
    }
}

// If a type is selected, filter the $products array loaded by products_db.php
if ($selected_type !== '') {
    $products = array_filter($products, function($p) use ($selected_type) {
        return isset($p['type']) && (string)$p['type'] === $selected_type;
    });
}

// products_list.php should show the full list of products from DB
// $products is provided by products_db.php
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm - Cếch Cếch</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-detail">


<main class="section container">
    <section class="section related">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <h2 class="section-title">Danh sách sản phẩm</h2>
            <?php if (!empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin')): ?>
                <div>
                    <a class="btn btn-dark" href="admin/control.php">Thêm sản phẩm</a>
                </div>
            <?php endif; ?>
        </div>

        <div style="margin-bottom:12px; display:flex; align-items:center; gap:12px; justify-content:space-between;">
            <div>
                <nav class="type-nav" style="display:flex; gap:8px; align-items:center;">
                    <a href="products_list.php" class="<?php echo ($selected_type === '') ? 'btn btn-dark' : 'btn'; ?>">Tất cả</a>
                    <?php foreach ($types as $t): ?>
                        <a href="products_list.php?type=<?php echo urlencode($t); ?>" class="<?php echo ($t === $selected_type) ? 'btn btn-dark' : 'btn'; ?>"><?php echo htmlspecialchars($t); ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>
            <?php if ($selected_type !== ''): ?>
                <div>
                    <a class="btn btn-secondary" href="products_list.php">Xóa bộ lọc</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="related-grid">
            <?php foreach ($products as $p): ?>
                <article class="related-card card">
                    <a href="product.php?id=<?php echo $p['id']; ?>">
                        <div class="related-img">
                            <img src="<?php echo htmlspecialchars($p['image'] ?? 'assets/img/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($p['name'] ?? ''); ?>">
                        </div>
                        <div class="related-text">
                            <h3><?php echo htmlspecialchars($p['name'] ?? ''); ?></h3>
                            <div class="price"><?php echo vnd($p['price'] ?? 0); ?></div>
                        </div>
                    </a>
                    <?php if (!empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin')): ?>
                        <div style="margin-top:8px; display:flex; gap:8px;">
                            <a class="btn" href="admin/control.php?action=edit&id=<?php echo $p['id']; ?>">Sửa</a>
                            <a class="btn btn-secondary" href="admin/control.php?action=delete&id=<?php echo $p['id']; ?>" onclick="return confirm('Xoá sản phẩm này?');">Xoá</a>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-col">
            <div class="logo">Cếch Cếch</div>
            <p>Cửa hàng bánh ngọt cho những chiếc bụng đói và trái tim thích đồ ngọt.</p>
        </div>
        <div class="footer-col">
            <h4>Chính sách</h4>
            <a href="#">Chính sách đặt bánh</a>
            <a href="#">Thanh toán & vận chuyển</a>
            <a href="#">Đổi trả & hoàn tiền</a>
        </div>
        <div class="footer-col">
            <h4>Hỗ trợ</h4>
            <a href="#">Câu hỏi thường gặp</a>
            <a href="contact.php">Liên hệ</a>
        </div>
        <div class="footer-col">
            <h4>Kết nối</h4>
            <p>Facebook · Instagram · TikTok</p>
        </div>
    </div>
    <div class="footer-bottom">
        © <?php echo date('Y'); ?> Cếch Cếch.
    </div>
</footer>
</body>
</html>
