<?php
session_start();
include 'header.php';

require_once 'connect/products_db.php';

$id = $_GET['id'] ?? 0;
$product = find_product_by_id($id, $products);
if (!$product) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Không tìm thấy sản phẩm'; ?> - Cếch Cếch</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-detail">

<main class="section container detail-main">
    <?php if (!$product): ?>
        <h1>Không tìm thấy sản phẩm</h1>
        <p><a href="index.php">Quay lại trang chủ</a></p>
    <?php else: ?>
        <div class="detail-layout card">
            <div class="detail-image">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="detail-type">Loại: <?php echo htmlspecialchars($product['type']); ?></p>
                <p class="detail-price"><?php echo vnd($product['price']); ?></p>
                <p class="detail-desc">
                    <?php echo htmlspecialchars($product['short']); ?>
                </p>
                <p class="detail-note">
                    Ghi chú: Vui lòng đặt trước tối thiểu 4–6 tiếng để chúng tôi chuẩn bị bánh ở trạng thái ngon nhất.
                </p>
                <?php if (!empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin')): ?>
                    <div class="admin-controls" style="margin-bottom:12px;">
                        <a class="btn btn-outline" href="assets/admin/control.php?action=edit&id=<?php echo $product['id']; ?>">Sửa sản phẩm</a>
                        <a class="btn btn-outline" href="assets/admin/control.php?action=delete&id=<?php echo $product['id']; ?>" onclick="return confirm('Xoá sản phẩm này?');">Xoá sản phẩm</a>
                    </div>
                <?php endif; ?>
                <div class="btn-row vertical">
                    <form action="cart.php?action=add" method="post" class="full-width">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="qty" value="1">
                        <button type="submit" class="btn btn-outline-dark full-width">Thêm vào giỏ hàng</button>
                    </form>
                    <a href="index.php" class="btn btn-ghost full-width">Quay lại trang chủ</a>
                </div>
            </div>
        </div>

        <section class="section related">
            <h2 class="section-title">Sản phẩm liên quan</h2>
            <div class="related-grid">
                <?php
                $count = 0;
                foreach ($products as $p):
                    if ($p['id'] == $product['id']) continue;
                    if ($count >= 6) break;
                    $count++;
                ?>
                    <article class="related-card card">
                        <a href="product.php?id=<?php echo $p['id']; ?>">
                            <div class="related-img">
                                <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                            </div>
                            <div class="related-text">
                                <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                                <div class="price"><?php echo vnd($p['price']); ?></div>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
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
