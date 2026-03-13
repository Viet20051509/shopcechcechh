<?php
session_start();
include 'header.php';
require_once 'connect/connect_db.php';

// Handle contact form POST and save feedback
$feedback_error = '';
$feedback_success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['sdt'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $name = trim(($fname . ' ' . $lname));

    if ($name === '' || $message === '') {
        $feedback_error = 'Vui lòng điền tên và nội dung tin nhắn.';
    } else {
        $userId = isset($_SESSION['user']) ? (int)$_SESSION['user']['id'] : null;
        if ($userId === null) {
            $stmt = $conn->prepare('INSERT INTO feedback (user_id, name, email, phone, message) VALUES (NULL, ?, ?, ?, ?)');
            $bindTypes = 'ssss';
            $bindVars = [&$name, &$email, &$phone, &$message];
        } else {
            $stmt = $conn->prepare('INSERT INTO feedback (user_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?)');
            $bindTypes = 'issss';
            $bindVars = [&$userId, &$name, &$email, &$phone, &$message];
        }
        if ($stmt) {
            // bind parameters dynamically (ensure references for bind_param)
            $paramsRefs = [];
            $paramsRefs[] = &$bindTypes;
            foreach ($bindVars as $k => $v) {
                $paramsRefs[] = &$bindVars[$k];
            }
            call_user_func_array([$stmt, 'bind_param'], $paramsRefs);
            if ($stmt->execute()) {
                $feedback_success = 'Cảm ơn bạn — phản hồi đã được gửi.';
                // Optionally clear POST (avoid resubmit on refresh)
                header('Location: contact.php?sent=1');
                exit;
            } else {
                $feedback_error = 'Có lỗi khi gửi phản hồi, vui lòng thử lại.';
            }
            $stmt->close();
        } else {
            $feedback_error = 'Lỗi server (không thể chuẩn bị truy vấn).';
        }
    }
}
// If redirected after success, show message
if (isset($_GET['sent'])) {
    $feedback_success = 'Cảm ơn bạn — phản hồi đã được gửi.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Liên hệ Cếch Cếch</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-contact">


<main class="section container contact-main">
    <div class="about-layout card">
        <div class="about-left">
            <h1>Liên hệ Cếch Cếch</h1>
            <p>
                Tại Cếch Cếch, chúng tôi tin rằng mỗi chiếc bánh là một câu chuyện, một lời nhắn gửi yêu thương, và đôi khi, là cả một giấc mơ ngọt ngào được ấp ủ. Chúng tôi luôn mong mỏi được lắng nghe, thấu hiểu và cùng bạn kiến tạo nên những khoảnh khắc đáng nhớ nhất.
            </p>
<p>Dù bạn đang ấp ủ ý tưởng về một chiếc bánh đặc biệt dành riêng cho một dịp trọng đại, tìm kiếm sự tư vấn chuyên sâu để chọn lựa hương vị hoàn hảo, hay đơn giản chỉ là muốn khám phá thêm về thế giới bánh ngọt đầy mê hoặc của Cếch Cếch – đừng ngần ngại! Mọi câu hỏi, mọi mong muốn, dù lớn hay nhỏ, đều được chúng tôi đón nhận với sự trân trọng và nhiệt thành.

Hãy để lại những thông tin quý báu của bạn vào biểu mẫu bên dưới. Tựa như những nghệ nhân làm bánh không ngừng trau chuốt từng chi tiết, đội ngũ tận tâm của Cếch Cếch sẽ phản hồi bạn trong khoảng thời gian sớm nhất, mang đến sự hỗ trợ chu đáo và những lời giải đáp tường tận nhất.
        </p>
            <?php if ($feedback_error): ?>
                <div class="error-msg"><?php echo htmlspecialchars($feedback_error); ?></div>
            <?php endif; ?>
            <?php if ($feedback_success): ?>
                <div class="success-msg"><?php echo htmlspecialchars($feedback_success); ?></div>
            <?php endif; ?>

            <form class="contact-form" method="post" action="#">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fname">Tên</label>
                        <input type="text" id="fname" name="fname" placeholder="Tên của bạn">
                    </div>
                    <div class="form-group">
                        <label for="lname">Họ</label>
                        <input type="text" id="lname" name="lname" placeholder="Họ của bạn">
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Địa chỉ email</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com">
                </div>
                <div>
                    <label for="sdt">Số điện thoại</label>
                    <input type="number" id="sdt" name="sdt" placeholder="03214569874">
                </div>
                <div class="form-group">
                    <label for="message">Lời nhắn gửi đến Cếch Cếch</label>
                    <textarea id="message" name="message" rows="4" placeholder="Bạn muốn đặt bánh gì, cho dịp nào..."></textarea>
                </div>
                <button type="submit" class="btn btn-dark full-width">Gửi</button>
            </form>
        </div>
        <div class="about-right">
            <div class="about-avatar">
                <img src="assets/img/avatar-about.jpg" alt="Cếch Cếch">
            </div>
        </div>
    </div>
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
