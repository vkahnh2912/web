<?php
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
    $r['qty'] = $qty; 
    $r['subtotal'] = $price*$qty; 
    $total += $r['subtotal']; 
    $items[] = $r;
  }
}
?>
<!-- Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cartModalLabel">Giỏ hàng</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php if(empty($items)): ?>
          <p class="text-center">Giỏ hàng trống.</p>
        <?php else: ?>
          <div class="cart-items" style="max-height: 60vh; overflow-y: auto;">
            <?php foreach($items as $it): ?>
              <div class="d-flex align-items-center gap-3 mb-3 border-bottom pb-3">
                <img src="<?php echo $it['image']; ?>" class="rounded" style="width:80px;height:60px;object-fit:contain">
                <div class="flex-grow-1">
                  <div class="fw-semibold"><?php echo htmlspecialchars($it['name']); ?></div>
                  <div class="text-muted small">Số lượng: <?php echo $it['qty']; ?></div>
                  <div class="text-primary"><?php echo number_format($it['subtotal'],0,',','.'); ?>₫</div>
                </div>
                <button class="btn btn-sm btn-outline-danger remove-item" data-id="<?php echo $it['id']; ?>">
                  <i class="bi bi-x"></i>
                </button>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="border-top pt-3 mt-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="fw-bold">Tổng cộng:</div>
              <div class="h5 mb-0 text-primary"><?php echo number_format($total,0,',','.'); ?>₫</div>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <div class="d-flex justify-content-between w-100">
            <div>
                <?php if (!empty($items)): ?>
                    <button type="button" class="btn btn-danger clear-cart" title="Xóa tất cả">
                        <i class="bi bi-trash"></i> Xóa tất cả
                    </button>
                <?php endif; ?>
            </div>
            <div>
                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Tiếp tục mua</button>
                <?php if(!empty($items)): ?>
                    <a href="checkout.php" class="btn btn-primary">Tiến hành đặt hàng</a>
                <?php endif; ?>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>