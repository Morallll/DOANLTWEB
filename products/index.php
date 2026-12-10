<?php
// Danh sách hàng hóa: tìm kiếm theo mã/tên và phân trang 10 hàng/trang.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
startAppSession();

$pageTitle = 'Hàng hóa';
$flash = takeFlash();
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$keyword = '%' . $q . '%';

$countStmt = $conn->prepare('SELECT COUNT(*) FROM products WHERE product_name LIKE ? OR product_code LIKE ?');
$countStmt->execute([$keyword, $keyword]);
$total = (int)$countStmt->fetchColumn();
$perPage = 10;
$totalPages = max(1, (int)ceil($total / $perPage));
$requestedPage = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$page = min($totalPages, $requestedPage ?: 1);
$offset = ($page - 1) * $perPage;

// JOIN lấy tên loại hàng/NCC thay vì hiển thị category_id và supplier_id.
$sql = 'SELECT p.id, p.product_code, p.product_name, p.quantity, p.price,
               c.category_name, s.supplier_name
        FROM products AS p
        LEFT JOIN categories AS c ON c.id = p.category_id
        LEFT JOIN suppliers AS s ON s.id = p.supplier_id
        WHERE p.product_name LIKE :name_keyword OR p.product_code LIKE :code_keyword
        ORDER BY p.id DESC LIMIT :limit OFFSET :offset';
$stmt = $conn->prepare($sql);
$stmt->bindValue(':name_keyword', $keyword, PDO::PARAM_STR);
$stmt->bindValue(':code_keyword', $keyword, PDO::PARAM_STR);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0">Hàng hóa</h2>
    <a class="btn btn-primary" href="create.php">Thêm hàng hóa</a>
</div>
<?php if ($flash !== ''): ?>
    <div class="alert alert-success" role="status"><?= e($flash) ?></div>
<?php endif; ?>
<form method="get" class="d-flex gap-2 mb-3">
    <input class="form-control" type="search" name="q" aria-label="Tìm kiếm hàng hóa"
           placeholder="Tìm theo tên hoặc mã hàng" value="<?= e($q) ?>">
    <button class="btn btn-primary" type="submit">Tìm</button>
    <a class="btn btn-outline-secondary" href="index.php">Xóa lọc</a>
</form>
<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr>
            <th>ID</th><th>Mã hàng</th><th>Tên hàng hóa</th><th>Loại hàng</th>
            <th>Nhà cung cấp</th><th>Số lượng</th><th>Đơn giá</th><th>Thao tác</th>
        </tr></thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= e($product['id']) ?></td>
                <td><?= e($product['product_code']) ?></td>
                <td><?= e($product['product_name']) ?></td>
                <td><?= e($product['category_name'] ?? '—') ?></td>
                <td><?= e($product['supplier_name'] ?? '—') ?></td>
                <td><?= e($product['quantity']) ?></td>
                <td><?= e(number_format((float)$product['price'], 2, ',', '.')) ?> VNĐ</td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= e($product['id']) ?>">Sửa</a>
                    <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?= e($product['id']) ?>">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$products): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Không có dữ liệu phù hợp.</td></tr>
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
