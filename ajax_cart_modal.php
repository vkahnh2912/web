<?php
require 'config.php';

// Ensure we have a session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');
$response = ['success' => false];

if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'add':
            if (isset($_POST['id'])) {
                $id = (int)$_POST['id'];
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }
                if (!isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id] = 0;
                }
                $_SESSION['cart'][$id]++;
                
                $response['success'] = true;
                $response['cart_count'] = array_sum($_SESSION['cart']);
                
                ob_start();
                include 'cart_modal.php';
                $response['cart_html'] = ob_get_clean();
            }
            break;
            
        case 'remove':
            if (isset($_POST['id'])) {
                $id = (int)$_POST['id'];
                if (isset($_SESSION['cart'][$id])) {
                    unset($_SESSION['cart'][$id]);
                    
                    $response['success'] = true;
                    $response['cart_count'] = array_sum($_SESSION['cart']);
                    
                    ob_start();
                    include 'cart_modal.php';
                    $response['cart_html'] = ob_get_clean();
                }
            }
            break;

        case 'clear':
            $_SESSION['cart'] = [];
            $response['success'] = true;
            $response['cart_count'] = 0;
            
            ob_start();
            include 'cart_modal.php';
            $response['cart_html'] = ob_get_clean();
            break;
    }
}

echo json_encode($response);