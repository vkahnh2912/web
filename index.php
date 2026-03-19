<?php
require 'config.php';
require 'functions.php';
include 'header.php';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$params = [];
$sql = "SELECT * FROM products";
if ($q !== '') { $sql .= " WHERE name LIKE :q OR description LIKE :q"; $params[':q'] = "%$q%"; }
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row mb-3">
  <div class="col-12">
    <div class="banner-container">
      <div id="mainCarousel" class="carousel slide mb-3" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
          <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
          <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="assets/images/laptops/laptop1.jpg" class="d-block w-100 banner-img" alt="">
            <div class="carousel-caption">
              <h5>Siêu sale Laptop</h5>
              <p>Giảm giá lên đến 50% cho laptop gaming</p>
              <button class="btn btn-light btn-lg">Khám phá ngay</button>
            </div>
          </div>
          <div class="carousel-item">
            <img src="assets/images/pc/pc1.jpg" class="d-block w-100 banner-img" alt="">
            <div class="carousel-caption">
              <h5>PC Gaming Cao Cấp</h5>
              <p>Trải nghiệm gaming đỉnh cao</p>
              <button class="btn btn-light btn-lg">Xem thêm</button>
            </div>
          </div>
          <div class="carousel-item">
            <img src="assets/images/monitors/monitor1.jpg" class="d-block w-100 banner-img" alt="">
            <div class="carousel-caption">
              <h5>Setup Gaming</h5>
              <p>Nâng cấp trải nghiệm của bạn</p>
              <button class="btn btn-light btn-lg">Mua ngay</button>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev carousel-arrow" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next carousel-arrow" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
  </div>
</div>

<div class="row mb-4">
  <div class="col-12">
    <div class="d-flex flex-wrap gap-2">
      <button class="btn btn-light category-filter active" data-category="">Tất cả</button>
      <button class="btn btn-light category-filter" data-category="laptop">Laptop</button>
      <button class="btn btn-light category-filter" data-category="pc">PC</button>
      <button class="btn btn-light category-filter" data-category="monitor">Màn hình</button>
      <button class="btn btn-light category-filter" data-category="accessory">Phụ kiện</button>
      <button class="btn btn-light category-filter" data-category="promotion">Khuyến mãi</button>
    </div>
  </div>
</div>

<div id="products-container" class="row">
<?php foreach($products as $p): 
  $discount = (int)$p['discount_percent'];
  $price = (float)$p['price'];
  $final = $price * (1 - $discount/100);
?>
  <div class="col-md-3 mb-4">
    <div class="card h-100 shadow-sm">
      <?php if($discount>0): ?><div class="position-absolute badge bg-danger text-white m-2">-<?php echo $discount; ?>%</div><?php endif; ?>
      <img src="<?php echo $p['image']; ?>" class="card-img-top" style="height:160px;object-fit:contain" alt="...">
      <div class="card-body d-flex flex-column">
        <h6 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h6>
        <?php if($discount>0): ?>
          <p class="text-muted mb-1"><small><s><?php echo number_format($price,0,',','.'); ?>₫</s></small></p>
        <?php endif; ?>
        <p class="fw-bold text-primary mb-2"><?php echo number_format($final,0,',','.'); ?>₫</p>
        <div class="mt-auto d-flex gap-2">
          <button class="btn btn-sm btn-primary add-to-cart" data-id="<?php echo $p['id']; ?>">Thêm vào giỏ</button>
          <button class="btn btn-sm btn-warning buy-now" data-id="<?php echo $p['id']; ?>">Mua ngay</button>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>

<?php include 'order_form.php'; include 'footer.php'; ?>