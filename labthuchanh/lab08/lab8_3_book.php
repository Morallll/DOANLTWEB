<?php
function bookPageEscape($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function bookPagePostText($key)
{
	return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

function bookPageTextLength($value)
{
	return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

$pdo = null;
$categories = array();
$publishers = array();
$books = array();
$form = array(
	'book_id' => '',
	'book_name' => '',
	'description' => '',
	'price' => '',
	'img' => '',
	'pub_id' => '',
	'cat_id' => ''
);
$message = '';
$messageType = 'success';
$databaseError = '';

try {
	$pdo = new PDO(
		'mysql:host=localhost;dbname=bookstore;charset=utf8mb4',
		'root',
		'',
		array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
	);
	$categories = $pdo->query('SELECT cat_id, cat_name FROM category ORDER BY cat_name')->fetchAll(PDO::FETCH_ASSOC);
	$publishers = $pdo->query('SELECT pub_id, pub_name FROM publisher ORDER BY pub_name')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
	$databaseError = 'Không thể kết nối cơ sở dữ liệu bookstore hoặc tải danh mục và nhà xuất bản.';
}

if ($pdo instanceof PDO && isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
	$action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';

	if ($action === 'add') {
		foreach ($form as $key => $value) {
			$form[$key] = bookPagePostText($key);
		}
		$errors = array();
		if ($form['book_id'] === '' || $form['book_name'] === '' || $form['description'] === '' || $form['price'] === '' || $form['img'] === '') {
			$errors[] = 'Hãy nhập đầy đủ mã sách, tên sách, mô tả, giá và tên hình ảnh.';
		}
		if (bookPageTextLength($form['book_id']) > 15) $errors[] = 'Mã sách tối đa 15 ký tự.';
		if (bookPageTextLength($form['book_name']) > 250) $errors[] = 'Tên sách tối đa 250 ký tự.';
		if (bookPageTextLength($form['img']) > 50) $errors[] = 'Tên hình ảnh tối đa 50 ký tự.';
		if ($form['price'] !== '' && !ctype_digit($form['price'])) $errors[] = 'Giá sách phải là số nguyên không âm.';
		if (!in_array($form['pub_id'], array_column($publishers, 'pub_id'), true)) $errors[] = 'Hãy chọn nhà xuất bản hợp lệ.';
		if (!in_array($form['cat_id'], array_column($categories, 'cat_id'), true)) $errors[] = 'Hãy chọn loại sách hợp lệ.';

		if (count($errors) > 0) {
			$message = implode(' ', $errors);
			$messageType = 'error';
		} else {
			try {
				$sql = 'INSERT INTO book (book_id, book_name, description, price, img, pub_id, cat_id)
					VALUES (:book_id, :book_name, :description, :price, :img, :pub_id, :cat_id)';
				$stmt = $pdo->prepare($sql);
				$stmt->execute(array(
					':book_id' => $form['book_id'],
					':book_name' => $form['book_name'],
					':description' => $form['description'],
					':price' => (int) $form['price'],
					':img' => $form['img'],
					':pub_id' => $form['pub_id'],
					':cat_id' => $form['cat_id']
				));
				$message = 'Đã thêm sách thành công.';
				$form = array_fill_keys(array_keys($form), '');
			} catch (PDOException $exception) {
				$message = 'Không thêm được sách. Mã sách có thể đã tồn tại hoặc dữ liệu không hợp lệ.';
				$messageType = 'error';
			}
		}
	} elseif ($action === 'delete') {
		$bookId = bookPagePostText('book_id');
		if ($bookId === '') {
			$message = 'Không nhận được mã sách cần xóa.';
			$messageType = 'error';
		} else {
			try {
				$stmt = $pdo->prepare('DELETE FROM book WHERE book_id = :book_id');
				$stmt->execute(array(':book_id' => $bookId));
				$message = $stmt->rowCount() > 0 ? 'Đã xóa sách.' : 'Không tìm thấy sách cần xóa.';
				$messageType = $stmt->rowCount() > 0 ? 'success' : 'error';
			} catch (PDOException $exception) {
				$message = 'Không xóa được sách.';
				$messageType = 'error';
			}
		}
	}
}

if ($pdo instanceof PDO) {
	try {
		$sql = 'SELECT b.book_id, b.book_name, b.description, b.price, b.img,
				p.pub_name, c.cat_name
			FROM book AS b
			LEFT JOIN publisher AS p ON p.pub_id = b.pub_id
			LEFT JOIN category AS c ON c.cat_id = b.cat_id
			ORDER BY b.book_name';
		$books = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $exception) {
		$databaseError = 'Không thể tải danh sách sách.';
	}
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Quản lý sách</title>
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
	<h1>Quản lý sách</h1>
	<p>Thêm sách mới, xem danh sách sách hiện có hoặc xóa sách theo mã.</p>

	<?php if ($databaseError !== '') { ?>
		<p class="error"><?php echo bookPageEscape($databaseError); ?></p>
	<?php } ?>
	<?php if ($message !== '') { ?>
		<p class="<?php echo $messageType === 'error' ? 'error' : 'notice'; ?>"><?php echo bookPageEscape($message); ?></p>
	<?php } ?>

	<h2>Thêm sách</h2>
	<form class="add-book" method="post">
		<input type="hidden" name="action" value="add">
		<div class="field">
			<label for="book_id">Mã sách</label>
			<input type="text" id="book_id" name="book_id" maxlength="15" value="<?php echo bookPageEscape($form['book_id']); ?>" required>
		</div>
		<div class="field">
			<label for="book_name">Tên sách</label>
			<input type="text" id="book_name" name="book_name" maxlength="250" value="<?php echo bookPageEscape($form['book_name']); ?>" required>
		</div>
		<div class="field full">
			<label for="description">Mô tả</label>
			<textarea id="description" name="description" required><?php echo bookPageEscape($form['description']); ?></textarea>
		</div>
		<div class="field">
			<label for="price">Giá (đồng)</label>
			<input type="number" id="price" name="price" min="0" step="1" value="<?php echo bookPageEscape($form['price']); ?>" required>
		</div>
		<div class="field">
			<label for="img">Tên file hình ảnh</label>
			<input type="text" id="img" name="img" maxlength="50" value="<?php echo bookPageEscape($form['img']); ?>" required>
		</div>
		<div class="field">
			<label for="pub_id">Nhà xuất bản</label>
			<select id="pub_id" name="pub_id" required>
				<option value="">-- Chọn nhà xuất bản --</option>
				<?php foreach ($publishers as $publisher) { ?>
					<option value="<?php echo bookPageEscape($publisher['pub_id']); ?>" <?php echo $form['pub_id'] === $publisher['pub_id'] ? 'selected' : ''; ?>><?php echo bookPageEscape($publisher['pub_name']); ?></option>
				<?php } ?>
			</select>
		</div>
		<div class="field">
			<label for="cat_id">Loại sách</label>
			<select id="cat_id" name="cat_id" required>
				<option value="">-- Chọn loại sách --</option>
				<?php foreach ($categories as $category) { ?>
					<option value="<?php echo bookPageEscape($category['cat_id']); ?>" <?php echo $form['cat_id'] === $category['cat_id'] ? 'selected' : ''; ?>><?php echo bookPageEscape($category['cat_name']); ?></option>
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
					<tr>
						<th>Mã sách</th><th>Tên sách</th><th>Mô tả</th><th>Giá</th>
						<th>Hình ảnh</th><th>Nhà xuất bản</th><th>Loại sách</th><th>Thao tác</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($books as $book) { ?>
						<tr>
							<td><?php echo bookPageEscape($book['book_id']); ?></td>
							<td><?php echo bookPageEscape($book['book_name']); ?></td>
							<td><?php echo nl2br(bookPageEscape($book['description'])); ?></td>
							<td><?php echo number_format((float) $book['price'], 0, ',', '.'); ?> đ</td>
							<td><?php echo bookPageEscape($book['img']); ?></td>
							<td><?php echo bookPageEscape($book['pub_name']); ?></td>
							<td><?php echo bookPageEscape($book['cat_name']); ?></td>
							<td>
								<form class="delete-form" method="post" onsubmit="return confirm('Bạn có chắc muốn xóa sách này?');">
									<input type="hidden" name="action" value="delete">
									<input type="hidden" name="book_id" value="<?php echo bookPageEscape($book['book_id']); ?>">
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
