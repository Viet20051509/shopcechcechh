<?php
session_start();
require_once '../connect/connect_db.php';

// Chỉ admin được truy cập
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    header("Location: ../index.php");
    exit;
}

/* -------------------------
   THỐNG KÊ TỔNG QUAN
-------------------------- */

// Tổng đơn hàng
$result = $conn->query("SELECT COUNT(*) AS c FROM orders");
$row = $result->fetch_assoc();
$totalOrders = $row['c'] ?? 0;

// Tổng khách đã đặt (đếm theo số điện thoại, mỗi số ĐT là 1 khách)
$result = $conn->query("SELECT COUNT(DISTINCT customer_phone) AS c FROM orders");
$row = $result->fetch_assoc();
$totalCustomers = $row['c'] ?? 0;


// Doanh thu hôm nay (chỉ tính đơn Completed, dùng CURDATE() của MySQL)
$result = $conn->query("
    SELECT SUM(total_money) AS rev
    FROM orders
    WHERE DATE(created_at) = CURDATE()
      AND status = 'Completed'
");
$row = $result->fetch_assoc();
$todayRevenue = $row['rev'] ?? 0;



// Doanh thu tháng (tổng tất cả đơn Completed – không lọc theo tháng nữa)
$stmt = $conn->prepare("
    SELECT SUM(total_money) 
    FROM orders 
    WHERE status = 'Completed'
");
$stmt->execute();
$stmt->bind_result($monthRevenue);
$stmt->fetch();
$stmt->close();
$monthRevenue = $monthRevenue ?: 0;



/* -------------------------
   5 ĐƠN HÀNG MỚI NHẤT
-------------------------- */
$sql = "
    SELECT o.*, u.username
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 5
";
$latestOrders = $conn->query($sql);

/* -------------------------
   TOP 5 KHÁCH CHI TIÊU NHIỀU NHẤT
-------------------------- */
$sql = "
    SELECT 
        u.id, 
        u.username, 
        u.created_at,
        COUNT(o.id) AS total_orders,
        SUM(o.total_money) AS total_spent
    FROM users u
    JOIN orders o ON o.user_id = u.id
    GROUP BY u.id
    ORDER BY total_spent DESC
    LIMIT 5
";
$topCustomers = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="admin-body">

<header class="admin-header">
    <div class="admin-header-inner">
        <h2>Dashboard Admin</h2>
        <nav class="admin-nav">
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="orders.php">Đơn hàng</a>
    <a href="control.php">Sản phẩm</a>
    <a href="feedback.php">Feedback</a>
    <a href="../index.php">Trang chủ</a>
</nav>

        </nav>
    </div>
</header>

<main class="container admin-main">

    <h1 class="admin-title">Tổng quan hệ thống</h1>

    <!-- Tổng quan -->
    <div class="admin-stats-grid">
        <div class="admin-stat-card">
            <h3>Tổng đơn hàng</h3>
            <p class="stat-number"><?= $totalOrders ?></p>
        </div>

        <div class="admin-stat-card">
            <h3>Khách đã đặt</h3>
            <p class="stat-number"><?= $totalCustomers ?></p>
        </div>

        <div class="admin-stat-card">
            <h3>Doanh thu hôm nay</h3>
            <p class="stat-number"><?= number_format($todayRevenue) ?> đ</p>
        </div>

        <div class="admin-stat-card">
            <h3>Doanh thu tháng <?= date("m/Y") ?></h3>
            <p class="stat-number"><?= number_format($monthRevenue) ?> đ</p>
        </div>
    </div>


    <!-- Đơn hàng mới -->
    <section class="admin-panel">
        <h2>Đơn hàng mới nhất</h2>

        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Khách</th>
                <th>SĐT</th>
                <th>Địa chỉ</th>
                <th>Tổng tiền</th>
                <th>TT Thanh toán</th>
                <th>Trạng thái</th>
                <th>Ngày tạo</th>
            </tr>
            </thead>

            <tbody>
            <?php while ($o = $latestOrders->fetch_assoc()): ?>
                <tr>
                    <td><?= $o['id'] ?></td>
                    <td><?= htmlspecialchars($o['customer_name'] ?: ($o['username'] ?? '')) ?></td>
                    <td><?= htmlspecialchars($o['customer_phone']) ?></td>
                    <td><?= htmlspecialchars($o['customer_address']) ?></td>
                    <td><?= number_format($o['total_money']) ?> đ</td>
                    <td><?= htmlspecialchars($o['payment_method']) ?></td>
                    <td><?= htmlspecialchars($o['status']) ?></td>
                    <td><?= $o['created_at'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </section>


    <!-- Top khách hàng -->
    <section class="admin-panel">
        <h2>Khách hàng tiêu biểu</h2>

        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Ngày tạo</th>
                <th>Số đơn</th>
                <th>Tổng chi</th>
            </tr>
            </thead>

            <tbody>
            <?php while ($c = $topCustomers->fetch_assoc()): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['username']) ?></td>
                    <td><?= $c['created_at'] ?></td>
                    <td><?= $c['total_orders'] ?></td>
                    <td><?= number_format($c['total_spent']) ?> đ</td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </section>

</main>

</body>
</html>
