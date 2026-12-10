<?php
// Xác nhận trước khi xóa, chỉ DELETE bằng POST + CSRF.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
startAppSession();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit('Không tìm thấy hàng hóa.');
}
$stmt = $conn->prepare('SELECT id, product_code, product_name FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    exit('Không tìm thấy hàng hóa.');
}

$pageTitle = 'Xóa hàng hóa';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    try {
        $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
        setFlash('Đã xóa hàng hóa thành công.');
        redirect('index.php');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors[] = 'Không thể xóa hàng hóa. Vui lòng thử lại.';
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0">Xóa hàng hóa</h2>
    <a class="btn btn-outline-secondary" href="index.php">Quay lại</a>
</div>
<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endforeach; ?>
<div class="card p-4 border-0 shadow-sm">
    <p>Bạn có chắc muốn xóa hàng hóa
        <strong><?= e($product['product_name']) ?></strong>
        (mã: <?= e($product['product_code']) ?>)?
    </p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <button class="btn btn-danger" type="submit">Xác nhận xóa</button>
        <a class="btn btn-secondary" href="index.php">Hủy</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
