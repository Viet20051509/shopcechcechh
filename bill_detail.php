<?php
session_start();
require_once 'connect/connect_db.php';
require_once 'connect/products_db.php';

// Kiểm tra giỏ hàng có trống không
if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit;
}

$cartItems = $_SESSION['cart'];
$totalMoney = 0;
$itemsToSave = [];

// Tính tổng tiền và chuẩn bị dữ liệu lưu
foreach ($cartItems as $id => $qty) {
    $p = find_product_by_id($id, $products);
    if ($p) {
        $subtotal = $p['price'] * $qty;
        $totalMoney += $subtotal;
        $itemsToSave[] = [
            'id' => $p['id'],
            'name' => $p['name'],
            'price' => $p['price'],
            'qty' => $qty,
            'image' => $p['image'] ?? null
        ];
    }
}

$error = '';

// Xử lý khi người dùng POST form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $note = trim($_POST['note'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? 'COD');

    // Lấy user_id nếu đã đăng nhập
    $userId = isset($_SESSION['user']) ? $_SESSION['user']['id'] : null;

    // Kiểm tra dữ liệu
    if (empty($fullname) || empty($phone) || empty($address)) {
        $error = "Vui lòng điền đầy đủ tên, số điện thoại và địa chỉ.";
    } else {
        // Bắt đầu transaction
        $conn->begin_transaction();

        try {
            // 1. Lưu vào bảng orders
            $stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, customer_phone, customer_address, note, total_money, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                throw new Exception("Lỗi chuẩn bị câu lệnh INSERT: " . $conn->error);
            }
            
            $status = 'Pending';
            $stmt->bind_param("isssdsss", $userId, $fullname, $phone, $address, $note, $totalMoney, $payment_method, $status);

            if (!$stmt->execute()) {
                throw new Exception("Lỗi khi tạo đơn hàng: " . $stmt->error);
            }

            $orderId = $conn->insert_id; // Lấy ID đơn hàng vừa tạo
            $stmt->close();

            // 2. Lưu chi tiết đơn hàng
            $stmtDetail = $conn->prepare("INSERT INTO order_details (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
            
            if (!$stmtDetail) {
                throw new Exception("Lỗi chuẩn bị câu lệnh chi tiết: " . $conn->error);
            }

            foreach ($itemsToSave as $item) {
                $pid = (int)$item['id'];
                $pname = $item['name'];
                $pprice = (float)$item['price'];
                $pqty = (int)$item['qty'];

                $stmtDetail->bind_param("iisdi", $orderId, $pid, $pname, $pprice, $pqty);
                
                if (!$stmtDetail->execute()) {
                    throw new Exception("Lỗi khi lưu chi tiết sản phẩm: " . $stmtDetail->error);
                }
            }

            $stmtDetail->close();

            // Commit transaction
            $conn->commit();

            // 3. Xóa giỏ hàng và lưu order_id vào session
            $_SESSION['last_order_id'] = $orderId;
            unset($_SESSION['cart']);

            // Chuyển hướng trang cảm ơn
            header('Location: thank_you.php');
            exit;

        } catch (Exception $e) {
            // Rollback nếu có lỗi
            $conn->rollback();
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán - Cách Cách</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-cart">
    <header class="site-header">
        <div class="container header-inner">
            <div class="logo"><a href="index.php">Cách Cách</a></div>
            <nav class="main-nav">
                <a href="index.php">Trang chủ</a>
                <a href="cart.php">Quay lại giỏ hàng</a>
            </nav>
            <a href="cart.php" class="btn btn-solid">Giỏ hàng</a>
        </div>
    </header>

    <main class="checkout-page">
        <h1 class="section-title">Xác nhận đơn hàng</h1>

        <?php if ($error): ?>
            <div class="error-msg">
                <strong>Lỗi:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="checkout-container">
            <!-- Form thông tin giao hàng -->
            <div class="checkout-form">
                <h2>Thông tin giao hàng</h2>
                <form method="post" action="">
                    <div class="form-group">
                        <label for="fullname">Họ và tên <span style="color: red;">*</span></label>
                        <input 
                            type="text" 
                            id="fullname" 
                            name="fullname" 
                            required 
                            placeholder="Nguyễn Văn A"
                            value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">Số điện thoại <span style="color: red;">*</span></label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            required 
                            placeholder="0901234567"
                            value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="address">Địa chỉ giao hàng <span style="color: red;">*</span></label>
                        <textarea 
                            id="address" 
                            name="address" 
                            required 
                            placeholder="Số nhà, Đường, Phường/Xã, Quận/Huyện, Tỉnh/Thành phố"
                        ><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="note">Ghi chú (nếu có)</label>
                        <textarea 
                            id="note" 
                            name="note" 
                            placeholder="Ví dụ: Giao giờ hành chính, không để ngoài cửa, ..."
                        ><?php echo isset($_POST['note']) ? htmlspecialchars($_POST['note']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Phương thức thanh toán <span style="color: red;">*</span></label>
                        <div class="payment-methods">
                            <!-- COD -->
                            <label class="payment-option" onclick="togglePaymentDetails()">
                                <input 
                                    type="radio" 
                                    id="cod" 
                                    name="payment_method" 
                                    value="COD" 
                                    checked
                                >
                                <div class="payment-info">
                                    <div class="payment-title">Thanh toán khi nhận hàng (COD)</div>
                                    <div class="payment-details" id="cod-details">
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Không cần thanh toán trước</span>
                                        </div>
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Thanh toán tiền mặt với nhân viên giao hàng</span>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <!-- Bank Transfer -->
                            <label class="payment-option" onclick="togglePaymentDetails()">
                                <input 
                                    type="radio" 
                                    id="bank" 
                                    name="payment_method" 
                                    value="Bank Transfer"
                                >
                                <div class="payment-info">
                                    <div class="payment-title">Chuyển khoản ngân hàng</div>
                                    <div class="payment-details" id="bank-details">
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Tên tài khoản:</span>
                                            <span class="payment-details-value">CÁCH CÁCH BAKERY</span>
                                        </div>
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Số tài khoản:</span>
                                            <span class="payment-details-value">
                                                0123456789
                                                <button type="button" class="copy-btn" onclick="event.stopPropagation(); copyToClipboard('0123456789')">Sao chép</button>
                                            </span>
                                        </div>
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Ngân hàng:</span>
                                            <span class="payment-details-value">Vietcombank (VCB)</span>
                                        </div>
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Chi nhánh:</span>
                                            <span class="payment-details-value">Hà Nội</span>
                                        </div>
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Nội dung:</span>
                                            <span class="payment-details-value">Thanh toán đơn hàng</span>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <!-- Momo -->
                            <label class="payment-option" onclick="togglePaymentDetails()">
                                <input 
                                    type="radio" 
                                    id="momo" 
                                    name="payment_method" 
                                    value="Momo"
                                >
                                <div class="payment-info">
                                    <div class="payment-title">Ví Momo</div>
                                    <div class="payment-details" id="momo-details">
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Số điện thoại:</span>
                                            <span class="payment-details-value">
                                                0901234567
                                                <button type="button" class="copy-btn" onclick="event.stopPropagation(); copyToClipboard('0901234567')">Sao chép</button>
                                            </span>
                                        </div>
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Tên chủ tài khoản:</span>
                                            <span class="payment-details-value">CÁCH CÁCH BAKERY</span>
                                        </div>
                                        <div class="payment-details-row">
                                            <span class="payment-details-label">Hướng dẫn:</span>
                                            <span class="payment-details-value">
                                                Mở ứng dụng Momo → Chuyển tiền → Nhập số điện thoại → Nhập số tiền → Xác nhận
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="button-group">
                        <a href="cart.php" class="btn btn-outline-dark">Quay lại giỏ hàng</a>
                        <button type="submit" class="btn btn-dark">ĐẶT HÀNG</button>
                    </div>
                </form>
            </div>

            <!-- Tóm tắt đơn hàng -->
            <div class="checkout-summary">
                <h2>Chi tiết đơn hàng</h2>

                <?php foreach ($itemsToSave as $item): ?>
                    <div class="summary-item">
                        <div class="summary-left">
                            <?php if (!empty($item['image'])): ?>
                                <div class="summary-thumb">
                                    <img 
                                        src="<?php echo htmlspecialchars($item['image']); ?>" 
                                        alt="<?php echo htmlspecialchars($item['name']); ?>"
                                    >
                                </div>
                            <?php endif; ?>
                            <div class="summary-info">
                                <div class="summary-name">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </div>
                                <div class="summary-qty">
                                    x <?php echo (int)$item['qty']; ?>
                                </div>
                            </div>
                        </div>
                        <div class="summary-price">
                            <?php echo number_format($item['price'] * $item['qty'], 0, ',', '.'); ?> VND
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="summary-total">
                    <span>Tổng cộng:</span>
                    <span class="summary-total-value">
                        <?php echo number_format($totalMoney, 0, ',', '.'); ?> VND
                    </span>
                </div>

                <div style="margin-top: 16px; padding: 12px; background: #f9f9f9; border-radius: 6px; font-size: 13px; color: #666;">
                    <strong>Lưu ý:</strong> Vui lòng đặt trước tối thiểu 4-6 tiếng để chúng tôi chuẩn bị bánh ở trạng thái ngon nhất.
                </div>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-col">
                <div class="logo">Cách Cách</div>
                <p>Cửa hàng bánh ngọt cho những chiếc bánh đôi và trái tim thích đồ ngọt.</p>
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
            © <?php echo date('Y'); ?> Cách Cách.
        </div>
    </footer>

    <script>
        function togglePaymentDetails() {
            // Ẩn tất cả chi tiết thanh toán
            document.getElementById('cod-details').classList.remove('show');
            document.getElementById('bank-details').classList.remove('show');
            document.getElementById('momo-details').classList.remove('show');

            // Hiển thị chi tiết của phương thức được chọn
            const selected = document.querySelector('input[name="payment_method"]:checked').id;
            document.getElementById(selected + '-details').classList.add('show');
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Đã sao chép: ' + text);
            }).catch(() => {
                // Fallback cho các trình duyệt cũ
                const textarea = document.createElement('textarea');
                textarea.value = text;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                alert('Đã sao chép: ' + text);
            });
        }

        // Khởi tạo: hiển thị chi tiết COD khi tải trang
        document.addEventListener('DOMContentLoaded', function() {
            togglePaymentDetails();
        });
    </script>
</body>
</html>