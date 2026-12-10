<?php
// Sửa thông tin nhà cung cấp.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
startAppSession();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
    exit('Không tìm thấy nhà cung cấp.');
}
$stmt = $conn->prepare('SELECT id, supplier_name, phone, email, address FROM suppliers WHERE id = ?');
$stmt->execute([$id]);
$supplier = $stmt->fetch();
if (!$supplier) {
    http_response_code(404);
    exit('Không tìm thấy nhà cung cấp.');
}

$pageTitle = 'Sửa nhà cung cấp';
$errors = [];
$supplierName = (string)$supplier['supplier_name'];
$phone = (string)($supplier['phone'] ?? '');
$email = (string)($supplier['email'] ?? '');
$address = (string)($supplier['address'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $supplierName = is_string($_POST['supplier_name'] ?? null) ? trim($_POST['supplier_name']) : '';
    $phone = is_string($_POST['phone'] ?? null) ? trim($_POST['phone']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $address = is_string($_POST['address'] ?? null) ? trim($_POST['address']) : '';

    if ($supplierName === '') {
        $errors[] = 'Tên nhà cung cấp không được để trống.';
    }
    if (textLength($supplierName) > 150) {
        $errors[] = 'Tên nhà cung cấp tối đa 150 ký tự.';
    }
    if (textLength($phone) > 20) {
        $errors[] = 'Điện thoại tối đa 20 ký tự.';
    }
    if (textLength($email) > 150) {
        $errors[] = 'Email tối đa 150 ký tự.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }
    if (textLength($address) > 255) {
        $errors[] = 'Địa chỉ tối đa 255 ký tự.';
    }

    if (!$errors) {
        try {
            $stmt = $conn->prepare('UPDATE suppliers SET supplier_name = ?, phone = ?, email = ?, address = ? WHERE id = ?');
            $stmt->execute([$supplierName, $phone, $email, $address, $id]);
            setFlash('Đã cập nhật nhà cung cấp thành công.');
            redirect('index.php');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Thông tin nhà cung cấp bị trùng với dữ liệu đã có.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Không thể cập nhật nhà cung cấp. Vui lòng thử lại.';
            }
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0">Sửa nhà cung cấp #<?= e($id) ?></h2>
    <a class="btn btn-outline-secondary" href="index.php">Quay lại</a>
</div>
<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endforeach; ?>
<form method="post" class="card p-4 border-0 shadow-sm">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <div class="mb-3">
        <label class="form-label" for="supplier_name">Tên nhà cung cấp *</label>
        <input class="form-control" type="text" name="supplier_name" id="supplier_name"
               maxlength="150" required value="<?= e($supplierName) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="phone">Điện thoại</label>
        <input class="form-control" type="text" name="phone" id="phone" maxlength="20" value="<?= e($phone) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" type="email" name="email" id="email" maxlength="150" value="<?= e($email) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="address">Địa chỉ</label>
        <input class="form-control" type="text" name="address" id="address" maxlength="255" value="<?= e($address) ?>">
    </div>
    <div>
        <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
        <a class="btn btn-outline-secondary" href="index.php">Hủy</a>
    </div>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
