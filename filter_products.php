<?php
require 'config.php';

// Lấy category từ request
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Chuẩn bị câu query
$sql = "SELECT * FROM products";
$params = [];

// Thêm điều kiện lọc
if ($category === 'promotion') {
    $sql .= " WHERE discount_percent > 0";
} else if ($category === 'accessory') {
    $sql .= " WHERE category = 'accessory'";
} else if ($category === 'laptop') {
    $sql .= " WHERE category = 'laptop'";
} else if ($category === 'pc') {
    $sql .= " WHERE category = 'pc'";
} else if ($category === 'monitor') {
    $sql .= " WHERE category = 'monitor'";
} else if ($category !== '') {
    $sql .= " WHERE LOWER(name) LIKE :category";
    $params[':category'] = "%" . strtolower($category) . "%";
}

// Thực thi query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tạo HTML cho sản phẩm
$html = '';
foreach($products as $p) {
    $discount = (int)$p['discount_percent'];
    $price = (float)$p['price'];
    $final = $price * (1 - $discount/100);
    
    $html .= '
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
            '.($discount>0?'<div class="position-absolute badge bg-danger text-white m-2">-'.$discount.'%</div>':'').'
            <img src="'.$p['image'].'" class="card-img-top" style="height:160px;object-fit:contain" alt="...">
            <div class="card-body d-flex flex-column">
                <h6 class="card-title">'.htmlspecialchars($p['name']).'</h6>
                '.($discount>0?'<p class="text-muted mb-1"><small><s>'.number_format($price,0,',','.').'₫</s></small></p>':'').'
                <p class="card-text mt-auto"><strong>'.number_format($final,0,',','.').'₫</strong></p>
                <a href="product.php?id='.$p['id'].'" class="btn btn-primary">Xem chi tiết</a>
            </div>
        </div>
    </div>';
}

echo $html;