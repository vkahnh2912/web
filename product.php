<?php
require 'config.php';
require 'functions.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$stmt->execute([':id'=>$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) { header('Location: index.php'); exit; }
include 'header.php';
$discount = (int)$p['discount_percent'];
$price = (float)$p['price'];
$final = $price * (1 - $discount/100);
?>
<div class="row">
  <div class="col-md-6"><img src="<?php echo $p['image']; ?>" class="img-fluid" alt=""></div>
  <div class="col-md-6">
    <h2><?php echo htmlspecialchars($p['name']); ?></h2>
    <?php if($discount>0): ?><p class="text-muted"><s><?php echo number_format($price,0,',','.'); ?>₫</s></p><?php endif; ?>
    <p class="h4 text-primary"><?php echo number_format($final,0,',','.'); ?>₫</p>
    <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
    <div class="d-flex gap-2">
      <button class="btn btn-primary add-to-cart" data-id="<?php echo $p['id']; ?>">Thêm vào giỏ</button>
      <button class="btn btn-warning buy-now" data-id="<?php echo $p['id']; ?>">Mua ngay</button>
    </div>
  </div>
</div>
<?php include 'order_form.php'; include 'footer.php'; ?>