<?php
session_start();
require_once 'connect/connect_db.php';

// Lấy đơn hàng mới nhất của user (hoặc khách không đăng nhập)
$order = null;
$orderDetails = [];

// Nếu user đã đăng nhập, lấy đơn hàng theo user_id
if (!empty($_SESSION['user'])) {
    $userId = (int)$_SESSION['user']['id'];
    $stmt = $conn->prepare("
        SELECT * FROM orders 
        WHERE user_id = ? 
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    $stmt->close();
} else {
    // Nếu chưa đăng nhập, lấy đơn hàng mới nhất từ session cart (nếu có)
    // Bạn cần lưu order_id vào session trong bill_detail.php
    if (!empty($_SESSION['last_order_id'])) {
        $orderId = (int)$_SESSION['last_order_id'];
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        $stmt->close();
    }
}

// Lấy chi tiết đơn hàng
if ($order) {
    $orderId = (int)$order['id'];
    $stmt = $conn->prepare("
        SELECT product_id, product_name, price, quantity 
        FROM order_details 
        WHERE order_id = ?
    ");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $orderDetails[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công - Cách Cách</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .thank-you-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 16px;
        }
        
        .thank-you-box {
            text-align: center;
            background: #fff;
            border-radius: 12px;
            padding: 50px 30px;
            box-shadow: 0 0 0 1px #e5e5e5;
            margin-bottom: 30px;
        }
        
        .check-icon {
            font-size: 4rem;
            color: #27ae60;
            margin-bottom: 20px;
        }
        
        .thank-you-box h1 {
            font-size: 28px;
            margin-bottom: 12px;
            color: #111;
        }
        
        .thank-you-box p {
            font-size: 15px;
            color: #666;
            margin-bottom: 8px;
        }
        
        .btn-group {
            margin-top: 30px;
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        /* Order Info Card */
        .order-info-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 0 0 1px #e5e5e5;
            margin-bottom: 24px;
        }
        
        .order-info-card h2 {
            font-size: 18px;
            margin-bottom: 20px;
            border-bottom: 2px solid #f5f5f5;
            padding-bottom: 12px;
        }
        
        .order-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 14px;
        }
        
        .order-row:last-child {
            border-bottom: none;
        }
        
        .order-label {
            font-weight: 500;
            color: #666;
        }
        
        .order-value {
            color: #111;
            font-weight: 500;
        }
        
        /* Order Items */
        .order-items {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 0 0 1px #e5e5e5;
        }
        
        .order-items h2 {
            font-size: 18px;
            margin-bottom: 16px;
            border-bottom: 2px solid #f5f5f5;
            padding-bottom: 12px;
        }
        
        .item-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 14px;
            align-items: center;
        }
        
        .item-row:last-child {
            border-bottom: none;
        }
        
        .item-header {
            font-weight: 600;
            background: #f9f9f9;
            padding: 12px;
            border-radius: 6px;
        }
        
        .item-total {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 12px;
            padding: 16px 0;
            border-top: 2px solid #f5f5f5;
            font-weight: 600;
            font-size: 15px;
        }
        
        .item-total-label {
            text-align: right;
            grid-column: 1 / 4;
        }
        
        .item-total-value {
            text-align: right;
            color: #27ae60;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="logo"><a href="index.php">Cách Cách</a></div>
            <nav class="main-nav">
                <a href="index.php">Trang chủ</a>
                <a href="products_list.php">Sản phẩm</a>
                <a href="about.php">Giới thiệu</a>
            </nav>
            <a href="cart.php" class="btn btn-solid">Giỏ hàng</a>
        </div>
    </header>

    <main class="thank-you-container">
        <div class="thank-you-box">
            <div class="check-icon">✔</div>
            <h1>Cảm ơn bạn đã đặt hàng!</h1>
            <p>Đơn hàng của bạn đã được hệ thống ghi nhận thành công.</p>
            <p>Chúng tôi sẽ liên hệ sớm nhất để xác nhận và giao bánh cho bạn.</p>
        </div>

        <?php if ($order): ?>
            <!-- Thông tin đơn hàng -->
            <div class="order-info-card">
                <h2>Thông tin đơn hàng</h2>
                
                <div class="order-row">
                    <span class="order-label">Mã đơn hàng:</span>
                    <span class="order-value"><?= htmlspecialchars($order['order_code'] ?? 'N/A') ?></span>
                </div>
                
                <div class="order-row">
                    <span class="order-label">Khách hàng:</span>
                    <span class="order-value"><?= htmlspecialchars($order['customer_name']) ?></span>
                </div>
                
                <div class="order-row">
                    <span class="order-label">Số điện thoại:</span>
                    <span class="order-value"><?= htmlspecialchars($order['customer_phone']) ?></span>
                </div>
                
                <div class="order-row">
                    <span class="order-label">Địa chỉ giao hàng:</span>
                    <span class="order-value"><?= htmlspecialchars($order['customer_address']) ?></span>
                </div>
                
                <div class="order-row">
                    <span class="order-label">Ghi chú:</span>
                    <span class="order-value"><?= htmlspecialchars($order['note'] ?: '(Không có)') ?></span>
                </div>
                
                <div class="order-row">
                    <span class="order-label">Phương thức thanh toán:</span>
                    <span class="order-value"><?= htmlspecialchars($order['payment_method'] ?? 'COD') ?></span>
                </div>
                
                <div class="order-row">
                    <span class="order-label">Trạng thái:</span>
                    <span class="order-value"><?= htmlspecialchars($order['status']) ?></span>
                </div>
                
                <div class="order-row">
                    <span class="order-label">Ngày đặt:</span>
                    <span class="order-value"><?= htmlspecialchars($order['created_at']) ?></span>
                </div>
            </div>

            <!-- Chi tiết sản phẩm -->
            <?php if (!empty($orderDetails)): ?>
            <div class="order-items">
                <h2>Chi tiết sản phẩm</h2>
                
                <div class="item-row item-header">
                    <span>Tên sản phẩm</span>
                    <span>Số lượng</span>
                    <span>Đơn giá</span>
                    <span>Thành tiền</span>
                </div>
                
                <?php 
                    $totalPrice = 0;
                    foreach ($orderDetails as $item): 
                        $itemTotal = $item['price'] * $item['quantity'];
                        $totalPrice += $itemTotal;
                ?>
                <div class="item-row">
                    <span><?= htmlspecialchars($item['product_name']) ?></span>
                    <span><?= (int)$item['quantity'] ?></span>
                    <span><?= number_format($item['price'], 0, ',', '.') ?> VND</span>
                    <span><?= number_format($itemTotal, 0, ',', '.') ?> VND</span>
                </div>
                <?php endforeach; ?>
                
                <div class="item-total">
                    <span class="item-total-label">Tổng cộng:</span>
                    <span class="item-total-value"><?= number_format($totalPrice, 0, ',', '.') ?> VND</span>
                </div>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="order-info-card">
                <p style="color: #999;">Không tìm thấy thông tin đơn hàng. Vui lòng kiểm tra email hoặc liên hệ với chúng tôi.</p>
            </div>
        <?php endif; ?>

        <div class="btn-group">
            <a href="index.php" class="btn btn-dark">Về trang chủ</a>
            <a href="products_list.php" class="btn btn-outline-dark">Tiếp tục mua sắm</a>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-bottom">© <?php echo date('Y'); ?> Cách Cách.</div>
    </footer>
</body>
</html>