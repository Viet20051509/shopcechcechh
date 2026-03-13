<?php
include '../header.php';
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/../connect/connect_db.php';

// Load feedback messages
// Handle delete action first (so listing below reflects current DB)
$feedbacks = [];
$action = $_GET['action'] ?? '';
if ($action === 'delete' && isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM feedback WHERE id = ?');
    if ($stmt) {
      $stmt->bind_param('i', $id);
      $stmt->execute();
      $stmt->close();
    }
  }
  header('Location: feedback.php');
  exit;
}

$res = $conn->query('SELECT id, user_id, name, email, phone, message, created_at FROM feedback ORDER BY created_at DESC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $feedbacks[] = $row;
    }
    $res->free();
}

?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Admin - Feedback</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .feedback-row { padding:10px 0; border-bottom:1px solid #eee; }
    .feedback-msg { white-space:pre-wrap; }
  </style>
</head>
<body>
  <div class="container admin-wrap">
    <h1>Feedback từ khách hàng</h1>
    <p><a class="btn btn-secondary" href="../index.php">Quay lại Trang chủ</a></p>

    <?php if (empty($feedbacks)): ?>
      <p>Chưa có phản hồi nào.</p>
    <?php else: ?>
      <?php foreach ($feedbacks as $f): ?>
        <div class="feedback-row">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <div><strong><?php echo htmlspecialchars($f['name']); ?></strong>
              <?php if (!empty($f['email'])): ?> · <a href="mailto:<?php echo htmlspecialchars($f['email']); ?>"><?php echo htmlspecialchars($f['email']); ?></a><?php endif; ?>
              <?php if (!empty($f['phone'])): ?> · <small><?php echo htmlspecialchars($f['phone']); ?></small><?php endif; ?>
            </div>
            <div><small><?php echo htmlspecialchars($f['created_at']); ?></small></div>
          </div>
          <div class="feedback-msg" style="margin-top:8px;"><?php echo htmlspecialchars($f['message']); ?></div>
          <div>
            <a class="btn btn-secondary" href="feedback.php?action=delete&id=<?php echo $f['id']; ?>" onclick="return confirm('Xoá phản hồi này?');">Xoá</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div><footer class="site-footer">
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
