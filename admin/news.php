<?php
require_once __DIR__ . '/admin_auth.php';
require_once __DIR__ . '/../connect/connect_db.php';

$news = [];
$action = $_GET['action'] ?? '';

// Handle delete first
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id > 0) {
        $stmt = $conn->prepare('DELETE FROM news WHERE id = ?');
        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
        }
    }
    header('Location: news.php');
    exit;
}

// Handle create / update
// Errors / status for admin actions
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
    $title = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if ($title === '') $errors[] = 'Tiêu đề không được để trống.';

    if (empty($errors)) {
      if ($action === 'add') {
        $stmt = $conn->prepare('INSERT INTO news (title, summary, content, image) VALUES (?, ?, ?, ?)');
        if (!$stmt) {
          $errors[] = 'Không thể chuẩn bị truy vấn thêm: ' . $conn->error;
        } else {
          $stmt->bind_param('ssss', $title, $summary, $content, $image);
          if (!$stmt->execute()) {
            $errors[] = 'Lỗi khi thêm tin: ' . $stmt->error;
          } else {
            $success = 'Thêm tin thành công.';
          }
          $stmt->close();
        }
      } else {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare('UPDATE news SET title = ?, summary = ?, content = ?, image = ? WHERE id = ?');
        if (!$stmt) {
          $errors[] = 'Không thể chuẩn bị truy vấn sửa: ' . $conn->error;
        } else {
          $stmt->bind_param('ssssi', $title, $summary, $content, $image, $id);
          if (!$stmt->execute()) {
            $errors[] = 'Lỗi khi lưu tin: ' . $stmt->error;
          } else {
            $success = 'Lưu tin thành công.';
          }
          $stmt->close();
        }
      }

      // If there were no errors and success set, redirect to avoid double submit
      if (empty($errors) && $success !== '') {
        header('Location: news.php?ok=1');
        exit;
      }
    }
}

// load all news
$res = $conn->query('SELECT id, title, summary, image, created_at FROM news ORDER BY created_at DESC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $news[] = $row;
    }
    $res->free();
}

// load edit data
$edit = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $eid = (int)$_GET['id'];
    foreach ($news as $n) if ($n['id'] === $eid) { $edit = $n; break; }
}

?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Admin - Quản lý Tin tức</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .news-row { padding:10px 0; border-bottom:1px solid #eee; }
    .news-summary { color:#666; }
  </style>
</head>
<body>
  <div class="container admin-wrap">
    <h1>Quản lý Tin tức (Admin)</h1>
    <p>
      Xin chào, <?php echo htmlspecialchars($_SESSION['user']['username']); ?> —
      <a href="../logout.php">Đăng xuất</a>
      &nbsp;|&nbsp;
      <a class="btn btn-secondary" href="../index.php">Quay về trang chủ</a>
    </p>

    <?php if (!empty($errors)): ?>
      <div class="errors"><ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
    <?php endif; ?>
    <?php if (!empty($success) || isset($_GET['ok'])): ?>
      <div class="success-msg"><?php echo htmlspecialchars($success ?: 'Hành động thành công.'); ?></div>
    <?php endif; ?>

    <section style="margin-top:12px;">
      <h2><?php echo $edit ? 'Sửa tin tức' : 'Thêm tin tức mới'; ?></h2>
      <form method="post" action="news.php?action=<?php echo $edit ? 'edit' : 'add'; ?>">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?php echo $edit['id']; ?>"><?php endif; ?>
        <label>Tiêu đề<br><input type="text" name="title" value="<?php echo htmlspecialchars($edit['title'] ?? ''); ?>"></label>
        <label>Tóm tắt<br><textarea name="summary" rows="3"><?php echo htmlspecialchars($edit['summary'] ?? ''); ?></textarea></label>
        <label>Nội dung (HTML / plain)<br>
          <textarea id="content-area" name="content" rows="8"><?php echo htmlspecialchars($edit['content'] ?? ''); ?></textarea>
        </label>
        <div style="margin:8px 0; display:flex; gap:8px; align-items:center;">
          <button id="content-image-select" type="button" class="btn btn-secondary">Chọn ảnh từ thư viện</button>
        </div>
        <label>Đường dẫn ảnh (relative)<br><input type="text" name="image" value="<?php echo htmlspecialchars($edit['image'] ?? ''); ?>"></label>
        <div class="btn-row"><button class="btn btn-dark" type="submit"><?php echo $edit ? 'Lưu thay đổi' : 'Thêm tin'; ?></button>
          <?php if ($edit): ?><a class="btn btn-secondary" href="news.php">Huỷ</a><?php endif; ?></div>
      </form>
    </section>

    <section style="margin-top:18px;">
      <h2>Danh sách tin tức</h2>
      <?php if (empty($news)): ?>
        <p>Chưa có tin tức nào.</p>
      <?php else: ?>
        <?php foreach ($news as $n): ?>
          <div class="news-row">
            <div style="display:flex; justify-content:space-between; align-items:center;">
              <div style="flex:1;">
                <strong><?php echo htmlspecialchars($n['title']); ?></strong>
                <?php if (!empty($n['summary'])): ?><div class="news-summary"><?php echo htmlspecialchars($n['summary']); ?></div><?php endif; ?>
              </div>
              <div><small><?php echo htmlspecialchars($n['created_at']); ?></small></div>
            </div>
            <div style="margin-top:8px;">
              <a class="btn" href="news.php?action=edit&id=<?php echo $n['id']; ?>">Sửa</a>
              <a class="btn btn-secondary" href="news.php?action=delete&id=<?php echo $n['id']; ?>" onclick="return confirm('Xoá tin này?');">Xoá</a>
              <a class="btn btn-secondary" href="../news_detail.php?id=<?php echo $n['id']; ?>">Xem</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </div>
  <script>
    (function(){
      const area = document.getElementById('content-area');

      function insertAtCursor(el, text) {
        // textarea / input insertion
        const start = el.selectionStart || 0;
        const end = el.selectionEnd || 0;
        const before = el.value.substring(0, start);
        const after = el.value.substring(end);
        el.value = before + text + after;
        // put caret after inserted text
        const pos = before.length + text.length;
        el.selectionStart = el.selectionEnd = pos;
        el.focus();
      }

      // removed server upload button — use image library or client-side embed instead
      const selectBtn = document.getElementById('content-image-select');
      selectBtn.addEventListener('click', async function(){
        selectBtn.disabled = true;
        selectBtn.textContent = 'Đang tải thư viện...';
        try {
          const res = await fetch('list_news_images.php');
          const json = await res.json();
          if (!json.success) {
            alert('Không thể tải thư viện ảnh.');
            return;
          }
          // build a picker overlay
          const overlay = document.createElement('div');
          overlay.style.position = 'fixed'; overlay.style.inset = 0; overlay.style.background = 'rgba(0,0,0,0.6)'; overlay.style.display = 'flex'; overlay.style.alignItems = 'center'; overlay.style.justifyContent = 'center'; overlay.style.zIndex = 9999;
          const box = document.createElement('div'); box.style.width = '900px'; box.style.maxHeight = '80%'; box.style.overflow = 'auto'; box.style.background = '#fff'; box.style.borderRadius = '8px'; box.style.padding = '18px';
          const close = document.createElement('button'); close.textContent = 'Đóng'; close.className = 'btn btn-secondary'; close.style.float = 'right';
          close.addEventListener('click', () => overlay.remove());
          box.appendChild(close);
          const title = document.createElement('h3'); title.textContent = 'Chọn ảnh từ thư viện'; box.appendChild(title);
          const grid = document.createElement('div'); grid.style.display = 'grid'; grid.style.gridTemplateColumns = 'repeat(4, 1fr)'; grid.style.gap = '10px'; grid.style.marginTop = '12px';
          json.images.forEach(img => {
            const item = document.createElement('div'); item.style.cursor = 'pointer'; item.style.border = '1px solid #eee'; item.style.padding = '6px'; item.style.borderRadius = '6px';
            const image = document.createElement('img'); image.src = img.url; image.style.width = '100%'; image.style.height = '140px'; image.style.objectFit = 'cover'; image.alt = img.name;
            const caption = document.createElement('div'); caption.textContent = img.name; caption.style.fontSize = '12px'; caption.style.marginTop = '6px';
            item.appendChild(image); item.appendChild(caption);
            item.addEventListener('click', () => {
              insertAtCursor(area, '\n<img src="' + img.url + '" alt="' + img.name + '" class="news-content-img" />\n');
              overlay.remove();
            });
            grid.appendChild(item);
          });
          box.appendChild(grid);
          overlay.appendChild(box);
          document.body.appendChild(overlay);
        } catch (err) {
          alert('Lỗi khi tải thư viện: ' + (err.message || err));
        } finally {
          selectBtn.disabled = false;
          selectBtn.textContent = 'Chọn ảnh từ thư viện';
        }
      });

        // Embed selected image as base64 data URL (no server save)
        // base64 embed removed — only library picker is available now
    })();
  </script>
</body>
</html>
