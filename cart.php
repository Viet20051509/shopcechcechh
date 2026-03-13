<?php
session_start();
include 'header.php';
require_once 'connect/products_db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xử lý thêm vào giỏ
if (isset($_GET['action']) && $_GET['action'] === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $qty = isset($_POST['qty']) ? max(1, (int)$_POST['qty']) : 1;

    if (find_product_by_id($id, $products)) {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = 0;
        }
        $_SESSION['cart'][$id] += $qty;
    }

    header('Location: cart.php');
    exit;
}

// Xử lý cập nhật số lượng
if (isset($_GET['action']) && $_GET['action'] === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['qty'] as $id => $q) {
        $id = (int)$id;
        $q = (int)$q;
        if ($q <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $q;
        }
    }
    header('Location: cart.php');
    exit;
}

// Xử lý xoá 1 sản phẩm
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

// Xử lý xoá hết
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

// Tính tổng
$items = [];
$total = 0;
foreach ($_SESSION['cart'] as $id => $qty) {
    $p = find_product_by_id($id, $products);
    if (!$p) continue;
    $subtotal = $p['price'] * $qty;
    $total += $subtotal;
    $items[] = [
        'product'  => $p,
        'qty'      => $qty,
        'subtotal' => $subtotal,
    ];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - Cếch Cếch</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-cart">

<main class="section container cart-main">
    <h1 class="section-title">Giỏ hàng của bạn</h1>

    <?php if (empty($items)): ?>
        <p>Giỏ hàng đang trống.</p>
        <p><a class="btn btn-outline-dark" href="index.php">Tiếp tục mua sắm</a></p>
    <?php else: ?>
        <form action="cart.php?action=update" method="post" class="cart-form card">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Tạm tính</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): 
                        $p = $item['product'];
                        $qty = $item['qty'];
                    ?>
                    <tr>
                        <td class="cart-product">
                            <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                            <span><?php echo htmlspecialchars($p['name']); ?></span>
                        </td>
                        <td><?php echo vnd($p['price']); ?></td>
                        <td>
                            <input type="number" name="qty[<?php echo $p['id']; ?>]" value="<?php echo $qty; ?>" min="0">
                        </td>
                        <td><?php echo vnd($item['subtotal']); ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $p['id']; ?>" class="cart-remove">×</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-footer">
                <div class="cart-total">Tổng cộng: <strong><?php echo vnd($total); ?></strong></div>
                <div class="cart-actions">
                    <a href="cart.php?action=clear" class="btn btn-ghost">Xoá tất cả</a>
                    <a href="index.php" class="btn btn-outline-dark">Tiếp tục mua sắm</a>
                    <button type="submit" class="btn btn-dark">Cập nhật giỏ</button>
                </div>
            </div>
        </form>

        <div class="card cart-checkout">
            <h2>Thanh toán</h2>
            <p>Đây là demo, bạn có thể tích hợp thêm thanh toán Online sau (VNPay, Momo, ...).</p>
            <button onclick="location.href='bill_detail.php'" class="btn btn-dark full-width">Đặt hàng ngay</button>
        </div>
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
