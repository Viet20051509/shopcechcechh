<?php
session_start();
include 'header.php';

require_once __DIR__ . '/connect/news_db.php';
?>
<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <title>Tin tức - Cếch Cếch</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <main class="container section news-wrapper">
    <div>
      <h1 class="section-title">Tin tức</h1>
      <?php if (!empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin')): ?>
        <div>
          <a class="btn btn-dark" href="admin/news.php">Thêm tin tức</a>
        </div>
      <?php endif; ?>
    </div>
    <?php if (empty($news)): ?>
      <p>Chưa có tin tức nào.</p>
    <?php else: ?>
      <div class="news-list">
        <?php foreach ($news as $n): ?>
          <article class="card related-card">
            <?php if (!empty($n['image'])): ?>
              <div><img src="<?php echo htmlspecialchars($n['image']); ?>"
                  ></div><?php endif; ?>
            <div>
              <h3><a href="news_detail.php?id=<?php echo $n['id']; ?>"><?php echo htmlspecialchars($n['title']); ?></a></h3>
              <?php if (!empty($n['summary'])): ?>
                <div class="news-summary"><?php echo htmlspecialchars($n['summary']); ?></div><?php endif; ?>
              <div><?php echo htmlspecialchars($n['created_at']); ?>
              </div>
              <div>
                <a class="btn btn-secondary" href="news_detail.php?id=<?php echo $n['id']; ?>">Xem chi tiết</a>
                <?php if (!empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin')): ?>
                  <a class="btn" href="admin/news.php?action=edit&id=<?php echo $n['id']; ?>">Sửa</a>
                  <a class="btn btn-secondary" href="admin/news.php?action=delete&id=<?php echo $n['id']; ?>"
                    onclick="return confirm('Xoá tin này?');">Xoá</a>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

</body>

</html>