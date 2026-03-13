<?php
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/../connect/connect_db.php';
include '../header.php';
// Load products from DB
$products = [];
$res = $conn->query('SELECT id, name, price, type, short, image FROM products ORDER BY id ASC');
if ($res) {
	while ($row = $res->fetch_assoc()) {
		$row['id'] = (int)$row['id'];
		$row['price'] = (int)$row['price'];
		$products[] = $row;
	}
	$res->free();
}

$errors = [];
$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
	$name = trim($_POST['name'] ?? '');
	$price = (int)($_POST['price'] ?? 0);
	$type = trim($_POST['type'] ?? '');
	$short = trim($_POST['short'] ?? '');
	$image = trim($_POST['image'] ?? '');

	if ($name === '') $errors[] = 'Phải có tên sản phẩm';
	if ($price <= 0) $errors[] = 'Giá phải lớn hơn 0.';

	if (empty($errors)) {
		if ($action === 'add') {
			$stmt = $conn->prepare('INSERT INTO products (name, price, type, short, image) VALUES (?, ?, ?, ?, ?)');
			$stmt->bind_param('sisss', $name, $price, $type, $short, $image);
			$stmt->execute();
			$stmt->close();
		} else {
			$id = (int)($_POST['id'] ?? 0);
			$stmt = $conn->prepare('UPDATE products SET name = ?, price = ?, type = ?, short = ?, image = ? WHERE id = ?');
			$stmt->bind_param('sisssi', $name, $price, $type, $short, $image, $id);
			$stmt->execute();
			$stmt->close();
		}

		header('Location: control.php');
		exit;
	}
}

if ($action === 'delete' && isset($_GET['id'])) {
	$id = (int)$_GET['id'];
	$stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
	$stmt->bind_param('i', $id);
	$stmt->execute();
	$stmt->close();
	header('Location: control.php');
	exit;
}

$edit = null;
if ($action === 'edit' && isset($_GET['id'])) {
	$eid = (int)$_GET['id'];
	foreach ($products as $p) if ($p['id'] === $eid) { $edit = $p; break; }
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="utf-8">
	<title>Admin - Quản lý sản phẩm</title>
	<link rel="stylesheet" href="../assets/css/style.css">
	<style>
		.admin-wrap { padding: 18px; }
		.prod-row { display:flex; gap:12px; align-items:center; padding:8px 0; border-bottom:1px solid #eee; }
		.prod-row img{ width:60px; height:60px; object-fit:cover; border-radius:6px; }
	</style>
</head>
<body>
	<div class="container admin-wrap">
		<h1>Quản lý sản phẩm (Admin)</h1>
		<p>
			<a class="btn btn-secondary" href="../index.php">Quay về trang chủ</a>
		</p>

		<?php if (!empty($errors)): ?>
			<div class="errors"><ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
		<?php endif; ?>

		<section style="margin-top:12px;">
			<h2><?php echo $edit ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới'; ?></h2>
			<form method="post" action="control.php?action=<?php echo $edit ? 'edit' : 'add'; ?>">
				<?php if ($edit): ?><input type="hidden" name="id" value="<?php echo $edit['id']; ?>"><?php endif; ?>
				<label>Tên<br><input type="text" name="name" value="<?php echo htmlspecialchars($edit['name'] ?? ''); ?>"></label>
				<label>Giá (VND)<br><input type="number" name="price" value="<?php echo htmlspecialchars($edit['price'] ?? ''); ?>"></label>
				<label>Loại<br><input type="text" name="type" value="<?php echo htmlspecialchars($edit['type'] ?? ''); ?>"></label>
				<label>Mô tả ngắn<br><input type="text" name="short" value="<?php echo htmlspecialchars($edit['short'] ?? ''); ?>"></label>
				<label>Đường dẫn ảnh (relative)<br><input type="text" name="image" value="<?php echo htmlspecialchars($edit['image'] ?? ''); ?>"></label>
				<div class="btn-row"><button class="btn btn-dark" type="submit"><?php echo $edit ? 'Lưu thay đổi' : 'Thêm sản phẩm'; ?></button>
					<?php if ($edit): ?><a class="btn btn-secondary" href="control.php">Huỷ</a><?php endif; ?></div>
			</form>
		</section>

		<section style="margin-top:18px;">
			<h2>Danh sách sản phẩm</h2>
			<?php if (empty($products)): ?>
				<p>Chưa có sản phẩm nào.</p>
			<?php else: ?>
				<?php foreach ($products as $p): ?>
					<div class="prod-row">
						<div style="width:70px;"><img src="<?php echo htmlspecialchars($p['image']); ?>" alt=""></div>
						<div style="flex:1">
							<strong><?php echo htmlspecialchars($p['name']); ?></strong><br>
							<small><?php echo htmlspecialchars($p['type']); ?> · <?php echo number_format($p['price'],0,',','.'); ?> VND</small>
						</div>
						<div>
							<a class="btn" href="control.php?action=edit&id=<?php echo $p['id']; ?>">Sửa</a>
							<a class="btn btn-secondary" href="control.php?action=delete&id=<?php echo $p['id']; ?>" onclick="return confirm('Xoá sản phẩm này?');">Xoá</a>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</section>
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

