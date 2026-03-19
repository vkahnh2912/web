<?php
require 'config.php'; require 'functions.php';
if (!is_logged_in()) { header('Location: index.php'); exit; }
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) { header('Location: cart.php'); exit; }
$ids = array_keys($cart); $in = implode(',', array_fill(0,count($ids),'?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)"); $stmt->execute($ids); $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = 0; foreach($rows as $r){ $qty = $cart[$r['id']]; $discount=(int)$r['discount_percent']; $price = (float)$r['price']*(1-$discount/100); $total += $price*$qty; }
try {
  $pdo->beginTransaction();
  $stmt = $pdo->prepare('INSERT INTO orders (customer_id,total) VALUES (?,?)'); $stmt->execute([$_SESSION['customer_id'],$total]); $order_id = $pdo->lastInsertId();
  $stmt_item = $pdo->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)');
  foreach($rows as $r){ $qty=$cart[$r['id']]; $discount=(int)$r['discount_percent']; $price=(float)$r['price']*(1-$discount/100); $stmt_item->execute([$order_id,$r['id'],$qty,$price]); }
  $pdo->commit(); unset($_SESSION['cart']); header('Location: invoice.php?id='.$order_id); exit;
} catch(Exception $e){ $pdo->rollBack(); die('Lỗi: '.$e->getMessage()); }