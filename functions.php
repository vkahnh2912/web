<?php
if (!function_exists('is_logged_in')) {
    function is_logged_in() {
        return isset($_SESSION['customer_id']) && $_SESSION['customer_id'] > 0;
    }
}

if (!function_exists('current_user')) {
    function current_user($pdo) {
        if (!is_logged_in()) return null;
        $stmt = $pdo->prepare('SELECT id,name,email,phone FROM customers WHERE id = ?');
        $stmt->execute([$_SESSION['customer_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>