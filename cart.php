<?php
require 'config.php';
require 'functions.php';
include 'header.php';
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$items = []; $total = 0;
if ($cart) {
  $ids = array_keys($cart);
  $in = implode(',', array_fill(0,count($ids),'?'));
  $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
  $stmt->execute($ids);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  foreach($rows as $r){
    $qty = $cart[$r['id']];
    $discount = (int)$r['discount_percent'];
    $price = (float)$r['price'] * (1 - $discount/100);
    $r['qty'] = $qty; $r['subtotal'] = $price*$qty; $total += $r['subtotal']; $items[] = $r;
  }
}
?>
<div class="card p-3">
  <h4>Giỏ hàng</h4>
  <?php if(empty($items)): ?><p>Giỏ hàng trống.</p><?php else: ?>
    <?php foreach($items as $it): ?>
      <div class="d-flex align-items-center gap-3 mb-2" id="cart-item-<?php echo $it['id']; ?>">
        <img src="<?php echo $it['image']; ?>" style="width:80px;height:60px;object-fit:contain">
        <div class="flex-grow-1">
          <div><?php echo htmlspecialchars($it['name']); ?></div>
          <div class="text-muted">
            <span class="item-price"><?php echo number_format($it['subtotal'],0,',','.'); ?>₫</span>
            <span class="text-secondary">(SL: <?php echo $it['qty']; ?>)</span>
          </div>
        </div>
        <button class="btn btn-sm btn-outline-danger remove-cart-item" data-id="<?php echo $it['id']; ?>">
          <i class="bi bi-x"></i> Xóa
        </button>
      </div>
    <?php endforeach; ?>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="h5">Tổng: <span id="cart-total"><?php echo number_format($total,0,',','.'); ?></span>₫</div>
      <div>
        <button class="btn btn-danger clear-cart me-2" <?php echo empty($items)?'disabled':''; ?>>
          <i class="bi bi-trash"></i> Xóa tất cả
        </button>
        <a href="index.php" class="btn btn-light">Tiếp tục mua</a>
        <a href="checkout.php" class="btn btn-primary <?php echo empty($items)?'disabled':''; ?>">Tiến hành đặt hàng</a>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>