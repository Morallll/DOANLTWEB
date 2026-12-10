<?php
// Chỉnh sửa hàng hóa bằng ID, giữ dữ liệu đã nhập khi kiểm tra lỗi.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
startAppSession();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit('Không tìm thấy hàng hóa.');
}
$stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    exit('Không tìm thấy hàng hóa.');
}

$pageTitle = 'Sửa hàng hóa';
$errors = [];
$productCode = (string)$product['product_code'];
$productName = (string)$product['product_name'];
$categoryId = (string)($product['category_id'] ?? '');
$supplierId = (string)($product['supplier_id'] ?? '');
$quantity = (string)$product['quantity'];
$price = (string)$product['price'];
$description = (string)($product['description'] ?? '');

$categories = $conn->query('SELECT id, category_name FROM categories ORDER BY category_name')->fetchAll();
$suppliers = $conn->query('SELECT id, supplier_name FROM suppliers ORDER BY supplier_name')->fetchAll();
$validCategoryIds = array_map('strval', array_column($categories, 'id'));
$validSupplierIds = array_map('strval', array_column($suppliers, 'id'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $productCode = is_string($_POST['product_code'] ?? null) ? trim($_POST['product_code']) : '';
    $productName = is_string($_POST['product_name'] ?? null) ? trim($_POST['product_name']) : '';
    $categoryId = is_string($_POST['category_id'] ?? null) ? trim($_POST['category_id']) : '';
    $supplierId = is_string($_POST['supplier_id'] ?? null) ? trim($_POST['supplier_id']) : '';
    $quantity = is_string($_POST['quantity'] ?? null) ? trim($_POST['quantity']) : '';
    $price = is_string($_POST['price'] ?? null) ? trim($_POST['price']) : '';
    $description = is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '';

    if ($productCode === '') {
        $errors[] = 'Mã hàng không được để trống.';
    }
    if (textLength($productCode) > 50) {
        $errors[] = 'Mã hàng tối đa 50 ký tự.';
    }
    if ($productName === '') {
        $errors[] = 'Tên hàng hóa không được để trống.';
    }
    if (textLength($productName) > 200) {
        $errors[] = 'Tên hàng hóa tối đa 200 ký tự.';
    }
    if ($categoryId !== '' && !in_array($categoryId, $validCategoryIds, true)) {
        $errors[] = 'Loại hàng không hợp lệ.';
    }
    if ($supplierId !== '' && !in_array($supplierId, $validSupplierIds, true)) {
        $errors[] = 'Nhà cung cấp không hợp lệ.';
    }
    if (filter_var($quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]) === false) {
        $errors[] = 'Số lượng phải là số nguyên từ 0 đến 2147483647.';
    }
    if (!preg_match('/^\d{1,13}(\.\d{1,2})?$/D', $price)) {
        $errors[] = 'Đơn giá phải không âm, tối đa 13 chữ số nguyên và 2 chữ số thập phân.';
    }
    if (textLength($description) > 5000) {
        $errors[] = 'Mô tả tối đa 5000 ký tự.';
    }

    if (!$errors) {
        try {
            $stmt = $conn->prepare(
                'UPDATE products SET
                     product_code = ?, product_name = ?, category_id = ?, supplier_id = ?,
                     quantity = ?, price = ?, description = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                $productCode, $productName,
                $categoryId === '' ? null : $categoryId,
                $supplierId === '' ? null : $supplierId,
                (int)$quantity, $price, $description, $id
            ]);
            setFlash('Đã cập nhật hàng hóa thành công.');
            redirect('index.php');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Mã hàng đã tồn tại. Vui lòng nhập mã khác.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Không thể cập nhật hàng hóa. Vui lòng thử lại.';
            }
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0">Sửa hàng hóa #<?= e($id) ?></h2>
    <a class="btn btn-outline-secondary" href="index.php">Quay lại</a>
</div>
<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endforeach; ?>
<form method="post" class="card p-4 border-0 shadow-sm">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <div class="mb-3">
        <label class="form-label" for="product_code">Mã hàng *</label>
        <input class="form-control" type="text" id="product_code" name="product_code" maxlength="50" required value="<?= e($productCode) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="product_name">Tên hàng hóa *</label>
        <input class="form-control" type="text" id="product_name" name="product_name" maxlength="200" required value="<?= e($productName) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="category_id">Loại hàng</label>
        <select class="form-select" id="category_id" name="category_id">
            <option value="">— Chưa chọn —</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category['id']) ?>" <?= (string)$categoryId === (string)$category['id'] ? 'selected' : '' ?>><?= e($category['category_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="supplier_id">Nhà cung cấp</label>
        <select class="form-select" id="supplier_id" name="supplier_id">
            <option value="">— Chưa chọn —</option>
            <?php foreach ($suppliers as $supplier): ?>
                <option value="<?= e($supplier['id']) ?>" <?= (string)$supplierId === (string)$supplier['id'] ? 'selected' : '' ?>><?= e($supplier['supplier_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="quantity">Số lượng *</label>
        <input class="form-control" type="number" id="quantity" name="quantity" min="0" max="2147483647" step="1" required value="<?= e($quantity) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="price">Đơn giá (VNĐ) *</label>
        <input class="form-control" type="number" id="price" name="price" min="0" max="9999999999999.99" step="0.01" required value="<?= e($price) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Mô tả</label>
        <textarea class="form-control" id="description" name="description" rows="3" maxlength="5000"><?= e($description) ?></textarea>
    </div>
    <div>
        <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
        <a class="btn btn-outline-secondary" href="index.php">Hủy</a>
    </div>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
