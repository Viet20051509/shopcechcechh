<?php
session_start();
include 'header.php';
require_once 'connect/products_db.php';

$query = trim($_GET['q'] ?? '');
$searchResults = [];
if ($query !== '') {
    foreach ($products as $p) {
        $name = $p['name'] ?? '';
        $short = $p['short'] ?? '';
        if ((is_string($name) && stripos($name, $query) !== false) || (is_string($short) && stripos($short, $query) !== false)) {
            $searchResults[] = $p;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cếch Cếch - Cửa hàng bánh ngọt</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<section class="hero">
    <div class="hero-bg" style="background-image:url('assets/img/hero.jpg');"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content container">
        <p class="hero-subtitle">CỬA HÀNG BÁNH NGỌT NHẬN ĐẶT BÁNH ONLINE SỐ 1 CHÙA LÁNG</p>
        <h1 class="hero-maintitle">Cếch Cếch</h1>
        <a href="products_list.php" class="btn btn-outline">Xem thêm</a>
    </div>
</section>

<main>
    <?php if ($query !== ''): ?>
        <section class="section container search-section">
            <h2 class="section-title">Kết quả tìm kiếm cho "<?php echo htmlspecialchars($query); ?>"</h2>
            <?php if (empty($searchResults)): ?>
                <p>Không tìm thấy bánh nào phù hợp. Thử từ khoá khác nhé.</p>
            <?php else: ?>
                <div class="related-grid">
                    <?php foreach ($searchResults as $p): ?>
                        <article class="related-card card">
                            <a href="product.php?id=<?php echo $p['id']; ?>">
                                <div class="related-img">
                                    <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                                </div>
                                <div class="related-text">
                                    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                                    <div class="price"><?php echo vnd($p['price']); ?></div>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <section class="section container">
        <div class="carousel" aria-label="Carousel ảnh">
            <button class="carousel-btn prev" aria-label="Previous slide">‹</button>
            <div class="carousel-track-wrap">
                <ul class="carousel-track">
                    <li class="carousel-slide" data-index="0">
                        <img src="https://breadtalkvietnam.com/wp-content/uploads/2023/11/BUFFET-LAU-BANG-CHUYEN-WEB-DESKTOP-1920x720.jpg" alt="Slide 1">
                        <div class="slide-caption">Buffet lẩu băng chuyền</div>
                    </li>
                    <li class="carousel-slide" data-index="1">
                        <img src="https://breadtalkvietnam.com/wp-content/uploads/2023/12/Web-PC-1920x720.png" alt="Slide 2" >
                        <div class="slide-caption">Sweet Cake Time</div>
                    </li>
                    <li class="carousel-slide" data-index="2"> 
                        <img src="https://breadtalkvietnam.com/wp-content/uploads/2025/11/web-05-1920x720.png" alt="Slide 3" >
                        <div class="slide-caption">Coming Soon</div>
                    </li>
                </ul>
                <div class="carousel-dots" aria-hidden="true"></div>
            </div>
            <button class="carousel-btn next" aria-label="Next slide">›</button>
        </div>
    </section>

    <?php $prodList = array_values($products);
    if (!empty($prodList)): ?>
        <h2 class="section-title">Sản phẩm mới</h2>
        <div class="section-separate">
            <img src="assets/img/seperate.png" alt="separate">
        </div>
        <h3 class="section-description">Đây là những sản phẩm mới được ra lò của nhà Cếch Cếch.</h3>
        <section class="section container new-products">
            <div class="new-product-left card product-card">
                <?php $p1 = $prodList[0]; ?>
                <div class="new-product-text">
                    <h2><a href="product.php?id=<?php echo $p1['id']; ?>"><?php echo htmlspecialchars($p1['name'] ?? ''); ?></a></h2>
                    <p><a href="product.php?id=<?php echo $p1['id']; ?>"><?php echo htmlspecialchars($p1['short'] ?? ''); ?></a></p>
                    <div class="btn-row">
                        <a href="product.php?id=<?php echo $p1['id']; ?>" class="btn btn-outline-dark">Mua</a>
                        <form action="cart.php?action=add" method="post">
                            <input type="hidden" name="id" value="<?php echo $p1['id']; ?>">
                            <input type="hidden" name="qty" value="1">
                            <button type="submit" class="btn btn-dark">Thêm vào giỏ hàng</button>
                        </form>
                    </div>
                </div>
                <div class="new-product-image">
                    <a href="product.php?id=<?php echo $p1['id']; ?>"><img src="<?php echo htmlspecialchars($p1['image'] ?? 'assets/img/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($p1['name'] ?? ''); ?>"></a>
                </div>
            </div>

            <?php if (isset($prodList[1])): $p2 = $prodList[1]; ?>
            <div class="new-product-right card product-card">
                <div class="new-product-image small">
                    <a href="product.php?id=<?php echo $p2['id']; ?>"><img src="<?php echo htmlspecialchars($p2['image'] ?? 'assets/img/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($p2['name'] ?? ''); ?>"></a>
                </div>
                <div class="new-product-text small">
                    <h3><a href="product.php?id=<?php echo $p2['id']; ?>"><?php echo htmlspecialchars($p2['name'] ?? ''); ?></a></h3>
                    <p><a href="product.php?id=<?php echo $p2['id']; ?>"><?php echo htmlspecialchars($p2['short'] ?? ''); ?></a></p>
                    <div class="btn-row">
                        <a href="product.php?id=<?php echo $p2['id']; ?>" class="btn btn-outline-dark">Mua</a>
                        <form action="cart.php?action=add" method="post">
                            <input type="hidden" name="id" value="<?php echo $p2['id']; ?>">
                            <input type="hidden" name="qty" value="1">
                            <button type="submit" class="btn btn-dark">Thêm vào giỏ hàng</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
    
    <section class="banner">
        <div class="banner-fun-inner">
            <a href="products_list.php"><img src="assets/img/banner.jpg" alt="Thế giới bánh"></a>
        </div>
    </section>
    
    <section id="featured" class="section container">
        <h2 class="section-title">Sản phẩm bán chạy</h2>
        <div class="section-separate" >
            <img src="assets/img/seperate.png" alt="separate">
        </div>
        <h3 class="section-description">Những sản phẩm được ưa chuộng nhất nhiều khách hàng lựa chọn bạn có thể tìm thấy ở đây.</h3>

        <div class="featured-grid">
            <?php if (isset($prodList[2])): $p3 = $prodList[2]; ?>
            <article class="featured-large card">
                <div class="featured-image">
                    <a href="product.php?id=<?php echo $p3['id']; ?>"><img src="<?php echo htmlspecialchars($p3['image'] ?? 'assets/img/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($p3['name'] ?? ''); ?>"></a>
                </div>
                <div class="featured-text">
                    <h3><a href="product.php?id=<?php echo $p3['id']; ?>"><?php echo htmlspecialchars($p3['name'] ?? ''); ?></a></h3>
                    <p><a href="product.php?id=<?php echo $p3['id']; ?>"><?php echo htmlspecialchars($p3['short'] ?? ''); ?></a></p>
                    <div class="price"><?php echo vnd($p3['price'] ?? 0); ?></div>
                    <a href="product.php?id=<?php echo $p3['id']; ?>" class="btn btn-outline-dark">Xem chi tiết</a>
                </div>
            </article>

            <div class="featured-small-column">
                <?php if (isset($prodList[3])): $p4 = $prodList[3]; ?>
                <article class="featured-small card">
                    <div class="featured-small-img">
                        <a href="product.php?id=<?php echo $p4['id']; ?>"><img src="<?php echo htmlspecialchars($p4['image'] ?? 'assets/img/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($p4['name'] ?? ''); ?>"></a>
                    </div>
                    <div class="featured-small-text">
                        <h3><a href="product.php?id=<?php echo $p4['id']; ?>"><?php echo htmlspecialchars($p4['name'] ?? ''); ?></a></h3>
                        <p><a href="product.php?id=<?php echo $p4['id']; ?>"><?php echo htmlspecialchars($p4['short'] ?? ''); ?></a></p>
                        <div class="price"><?php echo vnd($p4['price'] ?? 0); ?></div>
                    </div>
                </article>
                <?php endif; ?>

                <?php if (isset($prodList[4])): $p5 = $prodList[4]; ?>
                <article class="featured-small card">
                    <div class="featured-small-img">
                        <a href="product.php?id=<?php echo $p5['id']; ?>"><img src="<?php echo htmlspecialchars($p5['image'] ?? 'assets/img/placeholder.png'); ?>" alt="<?php echo htmlspecialchars($p5['name'] ?? ''); ?>"></a>
                    </div>
                    <div class="featured-small-text">
                        <h3><a href="product.php?id=<?php echo $p5['id']; ?>"><?php echo htmlspecialchars($p5['name'] ?? ''); ?></a></h3>
                        <p><a href="product.php?id=<?php echo $p5['id']; ?>"><?php echo htmlspecialchars($p5['short'] ?? ''); ?></a></p>
                        <div class="price"><?php echo vnd($p5['price'] ?? 0); ?></div>
                    </div>
                </article>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>


    <section class="section container why-us">
        <h2 class="section-title">Tại Sao Chọn Chúng Tôi</h2>
        <div class="section-separate" >
            <img src="assets/img/seperate.png" alt="separate">
        </div>
        <div class="why-grid">
      <article class="why-item">
        <img src="assets/img/decor1.png" class="why-decor" alt="">
        <div class="why-text">
          <h3>Nguyên Liệu Tươi Cao Cấp: Tinh Hoa Từ Thiên Nhiên</h3>
          <p>Chúng tôi tin rằng hương vị tuyệt hảo bắt nguồn từ chất lượng nguyên liệu không thỏa hiệp.</p>
          <p>Bơ, Sữa & Socola: Chúng tôi chỉ ưu tiên sử dụng các sản phẩm bơ, sữa, và socola cao cấp được chọn lọc kỹ lưỡng, với nguồn gốc rõ ràng, minh bạch. Đó là những nguyên liệu mang lại độ béo thơm tự nhiên, thuần khiết và cấu trúc mềm mượt khó quên cho cốt bánh.
</p>
          <p>Trái Cây Tươi Ngon: Mỗi loại trái cây dùng để trang trí hay làm nhân đều được thu hoạch và vận chuyển trong điều kiện tốt nhất, đảm bảo độ tươi mọng và hương vị tự nhiên trọn vẹn.
</p>
          <p>
Cam kết Vàng: Chúng tôi kiên quyết nói không với các loại nguyên liệu kém chất lượng, phụ gia độc hại hay hương liệu tổng hợp rẻ tiền. Sự an tâm của khách hàng là ưu tiên hàng đầu, để bạn có thể thưởng thức từng lát bánh một cách trọn vẹn và an toàn nhất.
    </p>
</div>
      </article>

      <article class="why-item">
        <img src="assets/img/decor2.png" class="why-decor" alt="">
        <div class="why-text">
          <h3>Kinh nghiệm & sáng tạo</h3>
          <p>Mỗi chiếc bánh là một tác phẩm nghệ thuật được tạo nên bởi niềm đam mê và kỹ thuật điêu luyện.</p>
<p>
Đội Ngũ Thợ Bánh: Tập hợp những nghệ nhân làm bánh có nhiều năm kinh nghiệm, sở hữu bí quyết gia truyền và kỹ năng tinh tế trong việc cân bằng hương vị. Họ không chỉ làm bánh mà còn thổi hồn vào từng chi tiết.
</p>
<p>
Dẫn Đầu Xu Hướng: Chúng tôi luôn tìm tòi, học hỏi và cập nhật những xu hướng trang trí bánh kem mới nhất từ khắp nơi trên thế giới. Từ phong cách hiện đại tối giản, trang nhã kiểu Hàn Quốc đến những thiết kế cầu kỳ, lộng lẫy, đội ngũ luôn sẵn sàng biến ý tưởng của bạn thành hiện thực một cách hoàn mỹ nhất.
</p>
<p>
Dấu Ấn Cá Nhân: Chúng tôi khuyến khích sự sáng tạo không giới hạn, sẵn lòng tư vấn và thiết kế những mẫu bánh độc đáo, mang đậm dấu ấn cá nhân cho sự kiện đặc biệt của riêng bạn.</p>
        </div>
      </article>

      <article class="why-item">
        <img src="assets/img/decor3.png" class="why-decor" alt="">
        <div class="why-text">
          <h3>An toàn & yên tâm tuyệt đối</h3>
          <p>Sự an toàn và sức khỏe của bạn là trách nhiệm lớn nhất của chúng tôi.
</p>
<p>
Quy Trình Chế Biến Chuẩn Mực: Toàn bộ quy trình chế biến, từ khâu sơ chế nguyên liệu đến hoàn thiện sản phẩm, đều diễn ra trong không gian bếp được kiểm soát nghiêm ngặt và đạt chuẩn vệ sinh an toàn thực phẩm cao nhất.
</p>
<p>
Sự Yên Tâm Tuyệt Đối: Mỗi chiếc bánh giao đến tay khách hàng là kết quả của sự tỉ mỉ, sạch sẽ và trách nhiệm, đảm bảo bạn và gia đình có thể thưởng thức bánh một cách hoàn toàn yên tâm về chất lượng và độ vệ sinh.</p>
        </div>
      </article>

      <article class="why-item">
        <img src="assets/img/decor4.png" class="why-decor" alt="">
        <div class="why-text">
          <h3>Giao hàng nhanh & đúng giờ</h3>
          <p>Giao Trong Ngày Nội Thành: Đảm bảo dịch vụ giao hàng linh hoạt, nhận giao trong ngày khắp các quận nội thành, giúp bạn lên kế hoạch dễ dàng và chủ động hơn.
</p><p>
Tốc Độ Đảm Bảo: Hệ thống vận chuyển được tối ưu hóa để đảm bảo chiếc bánh được giao đến tận tay bạn nhanh chóng và đúng giờ như đã hẹn, giữ trọn vẹn hình dáng và chất lượng tươi mới.
</p><p>
Hỗ Trợ Đơn Gấp: Đối với những trường hợp khẩn cấp, chúng tôi sẵn lòng hỗ trợ giao gấp trong thời gian ngắn nhất có thể, giải quyết kịp thời nhu cầu đột xuất của bạn.</p>
        </div>
      </article>
    </div>
    </section>

</main>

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
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.product-card');

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                obs.unobserve(entry.target); 
            }
        });
    }, { threshold: 0.2 });

    cards.forEach(card => observer.observe(card));
});
</script>

<script src="assets/js/carousel.js"></script>
</body>
</html>
