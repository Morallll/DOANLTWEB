<?php
// Chỉ xóa loại hàng khi người dùng xác nhận qua POST.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
startAppSession();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit('Không tìm thấy loại hàng.');
}
$stmt = $conn->prepare('SELECT id, category_name FROM categories WHERE id = ?');
$stmt->execute([$id]);
$category = $stmt->fetch();
if (!$category) {
    http_response_code(404);
    exit('Không tìm thấy loại hàng.');
}

$pageTitle = 'Xóa loại hàng';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $stmt = $conn->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
    $stmt->execute([$id]);
    if ((int)$stmt->fetchColumn() > 0) {
        $errors[] = 'Không thể xóa loại hàng vì vẫn có hàng hóa thuộc loại này.';
    } else {
        try {
            $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
            $stmt->execute([$id]);
            setFlash('Đã xóa loại hàng thành công.');
            redirect('index.php');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Không thể xóa loại hàng, có thể dữ liệu đang được sử dụng.';
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0">Xóa loại hàng</h2>
    <a class="btn btn-outline-secondary" href="index.php">Quay lại</a>
</div>
<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endforeach; ?>
<div class="card p-4 border-0 shadow-sm">
    <p>Bạn có chắc muốn xóa loại hàng <strong><?= e($category['category_name']) ?></strong>?</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <button class="btn btn-danger" type="submit">Xác nhận xóa</button>
        <a class="btn btn-secondary" href="index.php">Hủy</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
