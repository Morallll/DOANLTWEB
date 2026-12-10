<?php
// Chỉ xóa nhà cung cấp sau khi xác nhận bằng POST.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
startAppSession();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit('Không tìm thấy nhà cung cấp.');
}
$stmt = $conn->prepare('SELECT id, supplier_name FROM suppliers WHERE id = ?');
$stmt->execute([$id]);
$supplier = $stmt->fetch();
if (!$supplier) {
    http_response_code(404);
    exit('Không tìm thấy nhà cung cấp.');
}

$pageTitle = 'Xóa nhà cung cấp';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $stmt = $conn->prepare('SELECT COUNT(*) FROM products WHERE supplier_id = ?');
    $stmt->execute([$id]);
    if ((int)$stmt->fetchColumn() > 0) {
        $errors[] = 'Không thể xóa nhà cung cấp vì vẫn có hàng hóa liên kết.';
    } else {
        try {
            $stmt = $conn->prepare('DELETE FROM suppliers WHERE id = ?');
            $stmt->execute([$id]);
            setFlash('Đã xóa nhà cung cấp thành công.');
            redirect('index.php');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Không thể xóa nhà cung cấp, có thể dữ liệu đang được sử dụng.';
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0">Xóa nhà cung cấp</h2>
    <a class="btn btn-outline-secondary" href="index.php">Quay lại</a>
</div>
<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endforeach; ?>
<div class="card p-4 border-0 shadow-sm">
    <p>Bạn có chắc muốn xóa nhà cung cấp <strong><?= e($supplier['supplier_name']) ?></strong>?</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <button class="btn btn-danger" type="submit">Xác nhận xóa</button>
        <a class="btn btn-secondary" href="index.php">Hủy</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
