<?php
session_start();
require_once '../connect/connect_db.php';
include '../header.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($username === '') $errors[] = 'Vui lòng nhập tên đăng nhập.';
    if ($password === '') $errors[] = 'Vui lòng nhập mật khẩu.';
    if ($password !== $password2) $errors[] = 'Mật khẩu xác nhận không khớp.';

    if (empty($errors)) {
        // Kiểm tra username đã tồn tại
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Tên đăng nhập đã tồn tại. Vui lòng chọn tên khác.';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';
        $ins = $conn->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
        $ins->bind_param('sss', $username, $hash, $role);
        
        if ($ins->execute()) {
            // ĐÃ SỬA: Chuyển hướng sang trang đăng nhập, không lưu Session ở đây
            header('Location: login.php?msg=success');
            exit;
        } else {
            $errors[] = 'Lỗi khi tạo tài khoản. Vui lòng thử lại sau.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng ký - Cếch Cếch</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container auth-container" style="margin-top: 50px; min-height: 60vh;">
        <h1>Đăng ký tài khoản</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="errors" style="color: red; margin-bottom: 20px;">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?php echo htmlspecialchars($e); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php" class="auth-form">
            <label>Tên đăng nhập<br>
                <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
            </label><br>
            <label>Mật khẩu<br>
                <input type="password" name="password" required>
            </label><br>
            <label>Xác nhận mật khẩu<br>
                <input type="password" name="password2" required>
            </label><br><br>
            <div class="btn-row">
                <button type="submit" class="btn btn-dark">Tạo tài khoản</button>
                <a href="login.php" class="btn btn-outline">Quay lại đăng nhập</a>
</div>
        </form>
    </div>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-col">
                <div class="logo">Cếch Cếch</div>
                <p>Cửa hàng bánh ngọt cho những chiếc bụng đói.</p>
            </div>
            <div class="footer-col">
                <h4>Hỗ trợ</h4>
                <a href="../contact.php">Liên hệ</a> </div>
        </div>
    </footer>
</body>
</html>