<?php
// Danh sách loại hàng, tìm kiếm và phân trang.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
startAppSession();

$pageTitle = 'Loại hàng';
$flash = takeFlash();
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$keyword = '%' . $q . '%';

$countStmt = $conn->prepare('SELECT COUNT(*) FROM categories WHERE category_name LIKE ?');
$countStmt->execute([$keyword]);
$total = (int)$countStmt->fetchColumn();
$perPage = 10;
$totalPages = max(1, (int)ceil($total / $perPage));
$requestedPage = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$page = min($totalPages, $requestedPage ?: 1);
$offset = ($page - 1) * $perPage;

$stmt = $conn->prepare('SELECT id, category_name FROM categories WHERE category_name LIKE :keyword ORDER BY id DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':keyword', $keyword, PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$categories = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0">Loại hàng</h2>
    <a class="btn btn-primary" href="create.php">Thêm loại hàng</a>
</div>
<?php if ($flash !== ''): ?>
    <div class="alert alert-success" role="status"><?= e($flash) ?></div>
<?php endif; ?>
<form method="get" class="d-flex gap-2 mb-3">
    <input class="form-control" type="search" name="q" aria-label="Tìm kiếm loại hàng"
           placeholder="Tìm theo tên loại hàng" value="<?= e($q) ?>">
    <button class="btn btn-primary" type="submit">Tìm</button>
    <a class="btn btn-outline-secondary" href="index.php">Xóa lọc</a>
</form>
<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>ID</th><th>Tên loại hàng</th><th>Thao tác</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= e($category['id']) ?></td>
                <td><?= e($category['category_name']) ?></td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= e($category['id']) ?>">Sửa</a>
                    <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?= e($category['id']) ?>">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$categories): ?>
            <tr><td colspan="3" class="text-center text-muted py-4">Không có dữ liệu phù hợp.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div></div>
<nav class="d-flex justify-content-between align-items-center mt-3" aria-label="Phân trang">
    <span><?= $total ?> bản ghi · Trang <?= $page ?>/<?= $totalPages ?></span>
    <div class="d-flex gap-2">
        <?php if ($page > 1): ?>
            <a class="btn btn-outline-primary" href="?<?= e(http_build_query(['q' => $q, 'page' => $page - 1])) ?>">Trước</a>
        <?php endif; ?>
        <?php if ($page < $totalPages): ?>
            <a class="btn btn-outline-primary" href="?<?= e(http_build_query(['q' => $q, 'page' => $page + 1])) ?>">Sau</a>
        <?php endif; ?>
    </div>
</nav>
<?php require __DIR__ . '/../includes/footer.php'; ?>
