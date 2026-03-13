<?php
session_start();
require_once '../connect/connect_db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') $errors[] = 'Vui lòng nhập tên đăng nhập.';
    if ($password === '') $errors[] = 'Vui lòng nhập mật khẩu.';

    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT id, password_hash, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($id, $password_hash, $role);
        if ($stmt->fetch()) {
            if (password_verify($password, $password_hash)) {
                $_SESSION['user'] = ['id' => $id, 'username' => $username, 'role' => $role];
                header('Location: ../index.php');
                exit;
            } else {
                $errors[] = 'Tên đăng nhập hoặc mật khẩu không đúng.';
            }
        } else {
            $errors[] = 'Tên đăng nhập hoặc mật khẩu không đúng.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng nhập - Cếch Cếch</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="logo"><a href ="../index.php">Cếch Cếch</a></div>
            <nav class="main-nav">
                <a href="../index.php" class="active">Trang chủ</a>
                <a href="../about.php">Giới thiệu</a>
                <a href="../products_list.php">Sản phẩm</a>
                <a href="<?php echo (!empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin')) ? 'admin/feedback.php' : 'contact.php'; ?>">Liên hệ</a>
            </nav>
            <form class="header-search" action="index.php" method="get">
                <input type="text" name="q" placeholder="Tìm bánh..." >
            </form>
        <a href="cart.php" class="btn btn-solid">Giỏ hàng</a>
        <?php if (!empty($_SESSION['user'])): ?>
            <div class="header-user">
                Xin chào, <?php echo htmlspecialchars($_SESSION['user']['username']); ?> |
                <a href="account/logout.php">Đăng xuất</a>
            </div>
            <?php else: ?>
                <div class="header-auth">
                    <a href="account/login.php" class="btn">Đăng nhập</a>
                    <a href="register.php" class="btn btn-outline">Đăng ký</a>
            </div>
            <?php endif; ?>
        </div>
    </header>
    <div class="container">
    <h1>Đăng nhập</h1>
    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="login.php" class="auth-form">
        <label>Tên đăng nhập<br>
            <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
        </label>
        <label>Mật khẩu<br>
            <input type="password" name="password" required>
        </label>
        <div class="btn-row">
            <button type="submit" class="btn btn-dark">Đăng nhập</button>
            <a href="account/register.php" class="btn btn-dark">Tạo tài khoản</a>
        </div>
    </form>
</div>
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
