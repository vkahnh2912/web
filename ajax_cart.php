<?php
require 'config.php';

function get_cart_modal_html($pdo) {
    ob_start();
    include 'cart_modal.php';
    return ob_get_clean();
}

header('Content-Type: application/json');
$action = $_POST['action'] ?? '';
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($action === 'add' && $id>0) {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
    $_SESSION['cart'][$id]++;
    echo json_encode(['success'=>true, 'cart_count'=>array_sum($_SESSION['cart'])]);
    exit;
} elseif ($action === 'remove' && $id>0) {
    if (isset($_SESSION['cart'][$id])) {
        // Remove item from cart
        unset($_SESSION['cart'][$id]);
        
        // Calculate new total
        $total = 0;
        if (!empty($_SESSION['cart'])) {
            $ids = array_keys($_SESSION['cart']);
            $in = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("SELECT id, price, discount_percent FROM products WHERE id IN ($in)");
            $stmt->execute($ids);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($products as $p) {
                $qty = $_SESSION['cart'][$p['id']];
                $discount = (int)$p['discount_percent'];
                $price = (float)$p['price'] * (1 - $discount/100);
                $total += $price * $qty;
            }
        }
        
        echo json_encode([
            'success' => true,
            'cart_count' => array_sum($_SESSION['cart']),
            'cart_html' => get_cart_modal_html($pdo),
            'total' => number_format($total, 0, ',', '.'),
            'is_empty' => empty($_SESSION['cart'])
        ]);
        exit;
    }
} elseif ($action === 'clear') {
    $_SESSION['cart'] = [];
    echo json_encode(['success'=>true, 'cart_count'=>0]);
    exit;
}

echo json_encode(['success'=>false]);
?>