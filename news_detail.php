<?php
session_start();
include 'header.php';

require_once __DIR__ . '/connect/news_db.php';

$id = (int)($_GET['id'] ?? 0);
$article = find_news_by_id($id, $news);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title><?php echo $article ? htmlspecialchars($article['title']) . ' - Tin tức' : 'Tin tức - Cếch Cếch'; ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<main class="container section news-detail-page">
  <?php if (!$article): ?>
    <h1>Không tìm thấy bài viết</h1>
    <p><a href="news.php">Quay về trang Tin tức</a></p>
  <?php else: ?>
    <article class="card news-detail">
      <?php if (!empty($article['image'])): ?>
        <div style="max-height:420px; overflow:hidden; margin-bottom:12px;">
          <img src="<?php echo htmlspecialchars($article['image']); ?>"
               style="width:100%; height:auto; display:block;"
               alt="">
        </div>
      <?php endif; ?>

      <h1 class="news-detail-title">
        <?php echo htmlspecialchars($article['title']); ?>
      </h1>

      <div class="news-detail-meta">
        <?php echo htmlspecialchars($article['created_at']); ?>
      </div>

      <div class="news-detail-body">
        <?php
        // Render safe content allowing limited HTML and images
        if (!function_exists('render_safe_content')) {
          function render_safe_content($content) {
            if (!$content) return '';

            // Allow a small set of tags
            $allowed_tags = '<p><br><strong><em><ul><ol><li><a><img><h1><h2><h3>';
            $s = strip_tags($content, $allowed_tags);

            // sanitize <img> tags
            $s = preg_replace_callback('#<img[^>]*>#i', function($m) {
              $tag = $m[0];
              $src = null; $alt = '';
              if (preg_match('/src\s*=\s*(["\'])(.*?)\1/i', $tag, $mm)) $src = $mm[2];
              if (preg_match('/alt\s*=\s*(["\'])(.*?)\1/i', $tag, $mm2)) $alt = $mm2[2];
              if (!$src) return '';
              $src = trim($src);
              // chặn javascript: / vbscript:
              if (preg_match('#^(?:javascript:|vbscript:)#i', $src)) return '';
              // cho phép: data:image..., assets/img..., /assets..., http(s)
              if (!preg_match('#^(?:data:image\/(?:png|jpe?g|gif|webp);base64,|assets/img/|/assets/|https?://)#i', $src)) {
                return '';
              }
              $escSrc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
              $escAlt = htmlspecialchars($alt, ENT_QUOTES, 'UTF-8');
              return '<img src="'.$escSrc.'" alt="'.$escAlt.'" class="news-content-img" />';
            }, $s);

            // sanitize <a> tags
            $s = preg_replace_callback('#<a[^>]*>(.*?)</a>#is', function($m) {
              $full  = $m[0];
              $inner = $m[1];
              $href  = '';
              if (preg_match('/href\s*=\s*(["\'])(.*?)\1/i', $full, $mm)) $href = trim($mm[2]);
              if ($href === '') return htmlspecialchars(strip_tags($inner), ENT_QUOTES, 'UTF-8');
              if (preg_match('#^(?:javascript:|vbscript:|data:)#i', $href)) {
                return htmlspecialchars(strip_tags($inner), ENT_QUOTES, 'UTF-8');
              }
              $hrefEsc = htmlspecialchars($href, ENT_QUOTES, 'UTF-8');
              $text    = htmlspecialchars(strip_tags($inner), ENT_QUOTES, 'UTF-8');
              return '<a href="'.$hrefEsc.'" target="_blank" rel="noopener noreferrer">'.$text.'</a>';
            }, $s);

            return $s;
          }
        }

        echo render_safe_content($article['content'] ?? '');
        ?>
      </div>

      <p class="news-detail-actions">
        <a class="btn" href="news.php">Quay về Tin tức</a>
        <?php if (!empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin')): ?>
          <a class="btn" href="admin/news.php?action=edit&id=<?php echo $article['id']; ?>">Sửa</a>
          <a class="btn btn-secondary"
             href="admin/news.php?action=delete&id=<?php echo $article['id']; ?>"
             onclick="return confirm('Xoá tin này?');">Xoá</a>
        <?php endif; ?>
      </p>
    </article>
  <?php endif; ?>
</main>


</body>
</html>
