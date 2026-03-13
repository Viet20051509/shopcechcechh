<?php
session_start();
require_once '../connect/connect_db.php';

// Chỉ admin
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Xử lý cập nhật trạng thái
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = (int)$_POST['order_id'];
    $status  = trim($_POST['status']);

    // Chỉ cho phép 3 trạng thái
    $allowed = ['Pending', 'Completed', 'Cancelled'];
    if (in_array($status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $orderId);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: orders.php");
    exit;
}

// Lấy danh sách đơn hàng
$sql = "
    SELECT o.*, u.username
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
";
$orders = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đơn hàng - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">

<header class="admin-header">
    <div class="admin-header-inner">
        <h2>Dashboard Admin</h2>
        <nav class="admin-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="orders.php" class="active">Đơn hàng</a>
            <a href="control.php">Sản phẩm</a>
            <a href="feedback.php">Feedback</a>
            <a href="../index.php">Trang chủ</a>
        </nav>
    </div>
</header>

<main class="container admin-main">
    <h1 class="admin-title">Quản lý đơn hàng</h1>

    <table class="admin-table">
        <thead>
        <tr>
            <th>Mã ĐH</th>
            <th>ID</th>
            <th>Khách</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Tổng tiền</th>
            <th>Thanh toán</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($o = $orders->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($o['order_code'] ?? 'N/A') ?></strong></td>
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['customer_name'] ?: ($o['username'] ?? '')) ?></td>
                <td><?= htmlspecialchars($o['customer_phone']) ?></td>
                <td><?= htmlspecialchars($o['customer_address']) ?></td>
                <td><?= number_format($o['total_money']) ?> đ</td>
                <td><?= htmlspecialchars($o['payment_method']) ?></td>
                <td><?= htmlspecialchars($o['status']) ?></td>
                <td><?= $o['created_at'] ?></td>
                <td>
                    <form method="post" style="display:flex; gap:6px; align-items:center;">
                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                        <select name="status">
                            <option value="Pending"   <?= $o['status'] === 'Pending'   ? 'selected' : '' ?>>Pending</option>
                            <option value="Completed" <?= $o['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="Cancelled" <?= $o['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-dark" style="line-height:1.2;">Lưu</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</main>

</body>
</html>