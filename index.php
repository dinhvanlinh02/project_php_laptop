<?php
// 1. KẾT NỐI DATABASE VÀ HEADER
require_once 'config/db.php';
include 'includes/header.php';

// 2. LOGIC PHP: LẤY DỮ LIỆU

// Query 1: Lấy 8 sản phẩm MỚI NHẤT
$sqlNew = "SELECT * FROM products ORDER BY id DESC LIMIT 8";
$stmtNew = $conn->prepare($sqlNew);
$stmtNew->execute();
$newProducts = $stmtNew->fetchAll();

// Query 2: Lấy 4 sản phẩm NGẪU NHIÊN (Giả lập mục Laptop Gaming/Bán chạy)
$sqlHot = "SELECT * FROM products ORDER BY RAND() LIMIT 4";
$stmtHot = $conn->prepare($sqlHot);
$stmtHot->execute();
$hotProducts = $stmtHot->fetchAll();
?>



<!-- BANNER SLIDER -->
<div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    </div>
    <div class="carousel-inner">
        <!-- Banner 1 -->
        <div class="carousel-item active">
            <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?q=80&w=2070&auto=format&fit=crop" class="d-block w-100" alt="Banner 1">
            <div class="carousel-caption d-none d-md-block text-start">
                <h2 class="display-4 fw-bold">Công Nghệ Tương Lai</h2>
                <p class="fs-4">Trải nghiệm sức mạnh đỉnh cao với dòng Laptop Gaming mới nhất.</p>
                <a href="#" class="btn btn-primary btn-lg rounded-pill px-5 shadow">Mua ngay</a>
            </div>
        </div>
        <!-- Banner 2 -->
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=2071&auto=format&fit=crop" class="d-block w-100" alt="Banner 2">
            <div class="carousel-caption d-none d-md-block text-start">
                <h2 class="display-4 fw-bold">Văn Phòng Sáng Tạo</h2>
                <p class="fs-4">Mỏng nhẹ, tinh tế, nâng tầm phong cách làm việc của bạn.</p>
                <a href="#" class="btn btn-light btn-lg rounded-pill px-5 shadow">Khám phá</a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- TIỆN ÍCH (ICONS) -->
<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-3 col-6">
            <div class="d-flex align-items-center p-3 border rounded-3 bg-white shadow-sm h-100">
                <i class="fa-solid fa-truck-fast fa-2x text-primary me-3"></i>
                <div>
                    <h6 class="fw-bold mb-0">Giao nhanh 2H</h6>
                    <small class="text-muted">Nội thành miễn phí</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="d-flex align-items-center p-3 border rounded-3 bg-white shadow-sm h-100">
                <i class="fa-solid fa-shield-halved fa-2x text-primary me-3"></i>
                <div>
                    <h6 class="fw-bold mb-0">Bảo hành VIP</h6>
                    <small class="text-muted">1 đổi 1 trong 30 ngày</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="d-flex align-items-center p-3 border rounded-3 bg-white shadow-sm h-100">
                <i class="fa-solid fa-credit-card fa-2x text-primary me-3"></i>
                <div>
                    <h6 class="fw-bold mb-0">Trả góp 0%</h6>
                    <small class="text-muted">Thủ tục đơn giản</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="d-flex align-items-center p-3 border rounded-3 bg-white shadow-sm h-100">
                <i class="fa-solid fa-headset fa-2x text-primary me-3"></i>
                <div>
                    <h6 class="fw-bold mb-0">Hỗ trợ 24/7</h6>
                    <small class="text-muted">Hotline: 1900.6688</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- KHỐI 1: SẢN PHẨM MỚI NHẤT -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h6 class="text-primary fw-bold text-uppercase ls-2 mb-1">New Arrivals</h6>
            <h2 class="fw-bold mb-0">Sản Phẩm Mới Về</h2>
        </div>
        <a href="#" class="btn btn-outline-dark rounded-pill px-4 btn-sm">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($newProducts as $item): ?>
            <div class="col">
                <div class="card h-100 product-card-modern">
                    <!-- Nhãn giảm giá -->
                    <?php if (isset($item['discount']) && $item['discount'] > 0): ?>
                        <div class="badge-discount">-<?= number_format($item['discount']) ?>đ</div>
                    <?php else: ?>
                        <div class="badge-discount bg-success">NEW</div>
                    <?php endif; ?>

                    <!-- Ảnh & Nút chức năng -->
                    <div class="card-img-wrap">
                        <img src="<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>">
                        <div class="action-overlay">
                            <a href="detail.php?id=<?= $item['id'] ?>" class="btn-action" title="Xem chi tiết"><i class="fa-regular fa-eye"></i></a>
                            <a href="cart.php?add=<?= $item['id'] ?>" class="btn-action" title="Thêm vào giỏ"><i class="fa-solid fa-cart-plus"></i></a>
                        </div>
                    </div>

                    <!-- Thông tin -->
                    <div class="card-info">
                        <h5 class="product-title">
                            <a href="detail.php?id=<?= $item['id'] ?>"><?= $item['title'] ?></a>
                        </h5>
                        <div class="price-box">
                            <?= number_format($item['price'], 0, ',', '.') ?> đ
                        </div>
                        <div class="mt-2 text-warning small">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- BANNER QUẢNG CÁO GIỮA TRANG -->
<div class="container mb-5">
    <div class="rounded-3 overflow-hidden shadow-sm">
        <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=2070&auto=format&fit=crop" class="w-100" style="height: 300px; object-fit: cover;">
    </div>
</div>

<!-- KHỐI 2: LAPTOP GAMING & ĐỒ HỌA (LẤY RANDOM) -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h6 class="text-danger fw-bold text-uppercase ls-2 mb-1">Best Sellers</h6>
            <h2 class="fw-bold mb-0">Gaming & Đồ Họa</h2>
        </div>
        <a href="#" class="btn btn-outline-danger rounded-pill px-4 btn-sm">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($hotProducts as $item): ?>
            <div class="col">
                <div class="card h-100 product-card-modern">
                    <!-- Ảnh & Nút chức năng -->
                    <div class="card-img-wrap">
                        <img src="<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>">
                        <div class="action-overlay">
                            <a href="detail.php?id=<?= $item['id'] ?>" class="btn-action" title="Xem chi tiết"><i class="fa-regular fa-eye"></i></a>
                            <a href="cart.php?add=<?= $item['id'] ?>" class="btn-action" title="Thêm vào giỏ"><i class="fa-solid fa-cart-plus"></i></a>
                        </div>
                    </div>

                    <!-- Thông tin -->
                    <div class="card-info">
                        <h5 class="product-title">
                            <a href="detail.php?id=<?= $item['id'] ?>"><?= $item['title'] ?></a>
                        </h5>
                        <div class="price-box text-danger">
                            <?= number_format($item['price'], 0, ',', '.') ?> đ
                        </div>
                        <div class="mt-2 text-warning small">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>