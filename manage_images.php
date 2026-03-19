<?php
require 'config.php';
require 'functions.php';

// Kiểm tra quyền admin
if (!is_logged_in() || !isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: index.php');
    exit;
}

// Xử lý upload ảnh
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $targetDir = "assets/images/";
    $category = $_POST['category'];
    $targetDir .= $category . "/";
    
    // Tạo thư mục nếu chưa tồn tại
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    
    // Kiểm tra định dạng file
    $allowTypes = array('jpg','png','jpeg','gif');
    if (in_array($fileType, $allowTypes)) {
        // Upload file
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            $message = "Đã upload ảnh thành công.";
            
            // Cập nhật đường dẫn ảnh trong database nếu có product_id
            if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
                $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = ?");
                $stmt->execute([$targetFilePath, $_POST['product_id']]);
                $message .= " Đã cập nhật sản phẩm.";
            }
        } else {
            $message = "Có lỗi khi upload ảnh.";
        }
    } else {
        $message = "Chỉ cho phép upload file JPG, JPEG, PNG & GIF.";
    }
}

// Lấy danh sách sản phẩm
$stmt = $pdo->query("SELECT id, name, category, image FROM products ORDER BY category, name");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý ảnh sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2>Quản lý ảnh sản phẩm</h2>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Upload ảnh mới</h5>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="category" class="form-label">Danh mục</label>
                        <select class="form-select" name="category" id="category" required>
                            <option value="laptops">Laptop</option>
                            <option value="pc">PC</option>
                            <option value="monitors">Màn hình</option>
                            <option value="accessories">Phụ kiện</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="product" class="form-label">Sản phẩm (tùy chọn)</label>
                        <select class="form-select" name="product_id" id="product">
                            <option value="">Chọn sản phẩm cần cập nhật ảnh</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Chọn ảnh</label>
                        <input type="file" class="form-control" name="image" id="image" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>

        <h3>Danh sách sản phẩm</h3>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Ảnh hiện tại</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td>
                            <?php if ($product['image']): ?>
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="" style="max-height: 50px">
                            <?php else: ?>
                                <span class="text-muted">Chưa có ảnh</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>