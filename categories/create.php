<?php
// Thêm loại hàng mới.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
startAppSession();

$pageTitle = 'Thêm loại hàng';
$errors = [];
$categoryName = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $categoryName = is_string($_POST['category_name'] ?? null) ? trim($_POST['category_name']) : '';
    $description = is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '';

    if ($categoryName === '') {
        $errors[] = 'Tên loại hàng không được để trống.';
    }
    if (textLength($categoryName) > 150) {
        $errors[] = 'Tên loại hàng tối đa 150 ký tự.';
    }
    if (textLength($description) > 5000) {
        $errors[] = 'Mô tả tối đa 5000 ký tự.';
    }

    if (!$errors) {
        try {
            $stmt = $conn->prepare('INSERT INTO categories (category_name, description) VALUES (?, ?)');
            $stmt->execute([$categoryName, $description]);
            setFlash('Đã thêm loại hàng thành công.');
            redirect('index.php');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Tên loại hàng đã tồn tại.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Không thể thêm loại hàng. Vui lòng thử lại.';
            }
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0">Thêm loại hàng</h2>
    <a class="btn btn-outline-secondary" href="index.php">Quay lại</a>
</div>
<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endforeach; ?>
<form method="post" class="card p-4 border-0 shadow-sm">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <div class="mb-3">
        <label class="form-label" for="category_name">Tên loại hàng *</label>
        <input class="form-control" type="text" id="category_name" name="category_name"
               maxlength="150" required value="<?= e($categoryName) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Mô tả</label>
        <textarea class="form-control" id="description" name="description" rows="3" maxlength="5000"><?= e($description) ?></textarea>
    </div>
    <div>
        <button class="btn btn-primary" type="submit">Lưu</button>
        <a class="btn btn-outline-secondary" href="index.php">Hủy</a>
    </div>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
