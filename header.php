<?php
$isAdmin = !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin');
?>

<header class="site-header">
    <div class="container header-inner">
        <div class="logo"><a href="/LTW/SHOPCAKE/index.php">Cếch Cếch</a></div>
        <nav class="main-nav">
            <a href="/LTW/SHOPCAKE/index.php">Trang chủ</a>
            <a href="/LTW/SHOPCAKE/about.php">Giới thiệu</a>
            <a href="/LTW/SHOPCAKE/products_list.php">Sản phẩm</a>
            <a href="/LTW/SHOPCAKE/news.php">Tin tức</a>
            <?php if ($isAdmin): ?>
                <a href="/LTW/SHOPCAKE/admin/dashboard.php">Dashboard</a>
            <?php endif; ?>
            <a href="<?php echo $isAdmin ? '/LTW/SHOPCAKE/admin/feedback.php' : '/LTW/SHOPCAKE/contact.php'; ?>">Liên hệ</a>
        </nav>
        <a href="#" class="search-toggle fa-solid fa-magnifying-glass"></a>
        <form class="header-search" action="index.php" method="get">
            <input type="text" name="q" placeholder="Tìm bánh...">
        </form>
        <a href="/LTW/SHOPCAKE/cart.php" class="btn btn-solid">Giỏ hàng</a>
        <?php if (!empty($_SESSION['user'])): ?>
            <div class="header-user">
                Xin chào, <?php echo htmlspecialchars($_SESSION['user']['username']); ?> |
                <a href="/LTW/SHOPCAKE/account/logout.php">Đăng xuất</a>
            </div>
        <?php else: ?>
            <div class="header-auth">
                <a href="/LTW/SHOPCAKE/account/login.php" class="btn">Đăng nhập</a>
                <a href="/LTW/SHOPCAKE/account/register.php" class="btn btn-outline">Đăng ký</a>
            </div>
        <?php endif; ?>
    </div>
</header>