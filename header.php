<?php
require 'config.php';
require 'functions.php';
$user = is_logged_in() ? current_user($pdo) : null;
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ShopMáy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#007cc3;">
  <div class="container">
    <a class="navbar-brand" href="/"><strong>Shop<span style="color:#ffd700">Máy</span></strong></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMain">
      <form class="d-flex mx-auto" role="search" action="index.php" method="get" style="max-width:640px;">
        <input class="form-control me-2" type="search" placeholder="Tìm sản phẩm..." aria-label="Search" name="q" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>">
        <button class="btn btn-warning" type="submit">Tìm</button>
      </form>
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item me-2"><span class="badge bg-warning text-dark">Hotline: 1800-1234</span></li>
        <li class="nav-item me-2"><a class="btn btn-outline-light" href="cart.php">Giỏ hàng (<span id="cart-count"><?php echo isset($_SESSION['cart'])?array_sum($_SESSION['cart']):0; ?></span>)</a></li>
        <?php if($user): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Xin chào, <?php echo htmlspecialchars($user['name']); ?></a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="logout.php">Đăng xuất</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><button class="btn btn-light me-2" data-bs-toggle="modal" data-bs-target="#authModal" id="loginBtn">Đăng nhập / Đăng ký</button></li>
        <?php endif; ?>
        <li class="nav-item"><button class="btn btn-sm btn-secondary" id="themeToggle">Theme</button></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Auth Modal (login/register tabs) -->
<div class="modal fade" id="authModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tài khoản</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul class="nav nav-tabs" id="authTab" role="tablist">
          <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#loginTab">Đăng nhập</button></li>
          <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#registerTab">Đăng ký</button></li>
        </ul>
        <div class="tab-content mt-3">
          <div class="tab-pane fade show active" id="loginTab">
            <form method="post" action="login.php">
              <div class="mb-3"><input class="form-control" type="email" name="email" placeholder="Email" required></div>
              <div class="mb-3"><input class="form-control" type="password" name="password" placeholder="Mật khẩu" required></div>
              <div class="text-end"><button class="btn btn-primary">Đăng nhập</button></div>
            </form>
          </div>
          <div class="tab-pane fade" id="registerTab">
            <form method="post" action="register.php">
              <div class="mb-2"><input class="form-control" name="name" placeholder="Họ tên" required></div>
              <div class="mb-2"><input class="form-control" type="email" name="email" placeholder="Email" required></div>
              <div class="mb-2"><input class="form-control" name="phone" placeholder="Số điện thoại"></div>
              <div class="mb-2"><input class="form-control" type="password" name="password" placeholder="Mật khẩu" required></div>
              <div class="text-end"><button class="btn btn-warning">Đăng ký</button></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container mt-4"> <!-- page content starts -->