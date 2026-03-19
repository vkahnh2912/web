<?php
require 'config.php'; require 'functions.php';
if (!is_logged_in()) { header('Location: index.php'); exit; }
$id = isset($_GET['id'])?(int)$_GET['id']:0;
$stmt = $pdo->prepare('SELECT o.*,c.name as customer_name FROM orders o JOIN customers c ON c.id=o.customer_id WHERE o.id=?'); $stmt->execute([$id]); $order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) { echo 'Không tìm thấy đơn.'; exit; }
$stmt = $pdo->prepare('SELECT oi.*,p.name as product_name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE order_id=?'); $stmt->execute([$id]); $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
include 'header.php';
?>
<div class="card p-3">
  <h4>Hóa đơn #<?php echo $order['id']; ?></h4>
  <p>Khách: <?php echo htmlspecialchars($order['customer_name']); ?> | Ngày: <?php echo $order['created_at']; ?></p>
  <table class="table">
    <thead><tr><th>Sản phẩm</th><th>SL</th><th>Giá</th><th>Thành tiền</th></tr></thead>
    <tbody><?php foreach($items as $it): ?><tr><td><?php echo htmlspecialchars($it['product_name']); ?></td><td><?php echo $it['quantity']; ?></td><td><?php echo number_format($it['price'],0,',','.'); ?>₫</td><td><?php echo number_format($it['price']*$it['quantity'],0,',','.'); ?>₫</td></tr><?php endforeach; ?></tbody>
  </table>
  <div class="d-flex justify-content-between align-items-center"><div class="h5">Tổng: <?php echo number_format($order['total'],0,',','.'); ?>₫</div><div><button class="btn btn-secondary" onclick="window.print()">In hóa đơn</button><a class="btn btn-primary" href="index.php">Về trang chủ</a></div></div>
</div>
<?php include 'footer.php'; ?>