<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $password = $_POST['password'] ?? '';
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $password) {
        $stmt = $pdo->prepare('SELECT id FROM customers WHERE email = ?'); $stmt->execute([$email]);
        if ($stmt->fetch()) { header('Location: index.php'); exit; }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO customers (name,email,phone,password) VALUES (?,?,?,?)');
        $stmt->execute([$name,$email,$phone,$hash]);
        $_SESSION['customer_id'] = $pdo->lastInsertId();
    }
}
header('Location: index.php'); exit;