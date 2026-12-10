<?php
require_once __DIR__ . '/config/config.php';
require_once ROOT . '/include/function.php';
spl_autoload_register('loadClass');

function bookManageEscape($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function bookManageTextLength($value)
{
	return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

$book = new Book();
$categories = $book->getCategories();
$publishers = $book->getPublishers();
$message = '';
$messageType = 'success';
$form = array(
	'book_id' => '',
	'book_name' => '',
	'description' => '',
	'price' => '',
	'img' => '',
	'pub_id' => '',
	'cat_id' => ''
);

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
	$action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';

	if ($action === 'add') {
		foreach ($form as $key => $value) {
			$form[$key] = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
		}

		$errors = array();
		if ($form['book_id'] === '' || $form['book_name'] === '' || $form['description'] === '' || $form['price'] === '' || $form['img'] === '') {
			$errors[] = 'Hãy nhập đầy đủ mã sách, tên sách, mô tả, giá và tên hình ảnh.';
		}
		if (bookManageTextLength($form['book_id']) > 15) $errors[] = 'Mã sách tối đa 15 ký tự.';
		if (bookManageTextLength($form['book_name']) > 250) $errors[] = 'Tên sách tối đa 250 ký tự.';
		if (bookManageTextLength($form['img']) > 50) $errors[] = 'Tên hình ảnh tối đa 50 ký tự.';
		if ($form['price'] !== '' && !preg_match('/^\d+$/', $form['price'])) $errors[] = 'Giá sách phải là số nguyên không âm.';
		if (!in_array($form['pub_id'], array_column($publishers, 'pub_id'), true)) $errors[] = 'Hãy chọn nhà xuất bản hợp lệ.';
		if (!in_array($form['cat_id'], array_column($categories, 'cat_id'), true)) $errors[] = 'Hãy chọn loại sách hợp lệ.';

		if (count($errors) > 0) {
			$message = implode(' ', $errors);
			$messageType = 'error';
		} elseif ($book->insertBook($form) > 0) {
			$message = 'Đã thêm sách thành công.';
			$form = array_fill_keys(array_keys($form), '');
		} else {
			$message = 'Không thêm được sách.';
			$messageType = 'error';
		}
	} elseif ($action === 'delete') {
		$bookId = isset($_POST['book_id']) && is_string($_POST['book_id']) ? trim($_POST['book_id']) : '';
		if ($bookId !== '' && $book->deleteBook($bookId) > 0) {
			$message = 'Đã xóa sách.';
		} else {
			$message = 'Không tìm thấy sách cần xóa.';
			$messageType = 'error';
		}
	}
}

$books = $book->getAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Quản lý sách bằng class Book</title>
	<style>
		body { font-family: Arial, sans-serif; margin: 28px auto; max-width: 1100px; padding: 0 16px; color: #222; }
		form.add-book { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; max-width: 760px; }
		.field { display: flex; flex-direction: column; gap: 5px; }
		.field.full, .form-actions { grid-column: 1 / -1; }
		input, select, textarea, button { font: inherit; padding: 8px; }
		textarea { min-height: 90px; resize: vertical; }
		button { cursor: pointer; }
		.table-wrap { overflow-x: auto; margin-top: 16px; }
		table { border-collapse: collapse; width: 100%; }
		th, td { border: 1px solid #bbb; padding: 8px; text-align: left; vertical-align: top; }
		th { background: #f1f1f1; }
		.notice { padding: 10px; background: #eaf6ea; }
		.error { padding: 10px; color: #8c0000; background: #fdeaea; }
		.delete-form { margin: 0; }
		@media (max-width: 650px) { form.add-book { grid-template-columns: 1fr; } }
	</style>
</head>
<body>
	<h1>Quản lý sách bằng class Book</h1>
	<p><a href="index.php">Quay lại ví dụ Lab 8_4</a></p>
	<?php if ($message !== '') { ?>
		<p class="<?php echo $messageType === 'error' ? 'error' : 'notice'; ?>"><?php echo bookManageEscape($message); ?></p>
	<?php } ?>

	<h2>Thêm sách</h2>
	<form class="add-book" method="post">
		<input type="hidden" name="action" value="add">
		<div class="field">
			<label for="book_id">Mã sách</label>
			<input type="text" id="book_id" name="book_id" maxlength="15" value="<?php echo bookManageEscape($form['book_id']); ?>" required>
		</div>
		<div class="field">
			<label for="book_name">Tên sách</label>
			<input type="text" id="book_name" name="book_name" maxlength="250" value="<?php echo bookManageEscape($form['book_name']); ?>" required>
		</div>
		<div class="field full">
			<label for="description">Mô tả</label>
			<textarea id="description" name="description" required><?php echo bookManageEscape($form['description']); ?></textarea>
		</div>
		<div class="field">
			<label for="price">Giá (đồng)</label>
			<input type="number" id="price" name="price" min="0" step="1" value="<?php echo bookManageEscape($form['price']); ?>" required>
		</div>
		<div class="field">
			<label for="img">Tên file hình ảnh</label>
			<input type="text" id="img" name="img" maxlength="50" value="<?php echo bookManageEscape($form['img']); ?>" required>
		</div>
		<div class="field">
			<label for="pub_id">Nhà xuất bản</label>
			<select id="pub_id" name="pub_id" required>
				<option value="">-- Chọn nhà xuất bản --</option>
				<?php foreach ($publishers as $publisher) { ?>
					<option value="<?php echo bookManageEscape($publisher['pub_id']); ?>" <?php echo $form['pub_id'] === $publisher['pub_id'] ? 'selected' : ''; ?>><?php echo bookManageEscape($publisher['pub_name']); ?></option>
				<?php } ?>
			</select>
		</div>
		<div class="field">
			<label for="cat_id">Loại sách</label>
			<select id="cat_id" name="cat_id" required>
				<option value="">-- Chọn loại sách --</option>
				<?php foreach ($categories as $category) { ?>
					<option value="<?php echo bookManageEscape($category['cat_id']); ?>" <?php echo $form['cat_id'] === $category['cat_id'] ? 'selected' : ''; ?>><?php echo bookManageEscape($category['cat_name']); ?></option>
				<?php } ?>
			</select>
		</div>
		<div class="form-actions">
			<button type="submit" <?php echo count($categories) === 0 || count($publishers) === 0 ? 'disabled' : ''; ?>>Thêm sách</button>
		</div>
	</form>

	<h2>Danh sách sách</h2>
	<?php if (count($books) === 0) { ?>
		<p>Chưa có sách để hiển thị.</p>
	<?php } else { ?>
		<div class="table-wrap">
			<table>
				<thead>
					<tr><th>Mã sách</th><th>Tên sách</th><th>Mô tả</th><th>Giá</th><th>Hình ảnh</th><th>Nhà xuất bản</th><th>Loại sách</th><th>Thao tác</th></tr>
				</thead>
				<tbody>
					<?php foreach ($books as $row) { ?>
						<tr>
							<td><?php echo bookManageEscape($row['book_id']); ?></td>
							<td><?php echo bookManageEscape($row['book_name']); ?></td>
							<td><?php echo nl2br(bookManageEscape($row['description'])); ?></td>
							<td><?php echo number_format((float) $row['price'], 0, ',', '.'); ?> đ</td>
							<td><?php echo bookManageEscape($row['img']); ?></td>
							<td><?php echo bookManageEscape($row['pub_name']); ?></td>
							<td><?php echo bookManageEscape($row['cat_name']); ?></td>
							<td>
								<form class="delete-form" method="post" onsubmit="return confirm('Bạn có chắc muốn xóa sách này?');">
									<input type="hidden" name="action" value="delete">
									<input type="hidden" name="book_id" value="<?php echo bookManageEscape($row['book_id']); ?>">
									<button type="submit">Xóa</button>
								</form>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	<?php } ?>
</body>
</html>
