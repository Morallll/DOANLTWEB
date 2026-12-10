<?php
$searchValue = isset($_GET['book_name']) ? $_GET['book_name'] : '';
$keyword = is_string($searchValue) ? trim($searchValue) : '';
$submitted = isset($_GET['search']);
$books = array();
$error = '';

function escapeHtml($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if ($submitted && $keyword !== '') {
	try {
		$pdo = new PDO(
			'mysql:host=localhost;dbname=bookstore;charset=utf8mb4',
			'root',
			'',
			array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
		);

		$sql = 'SELECT book_id, book_name, price, img FROM book WHERE book_name LIKE :book_name ORDER BY book_name';
		$stmt = $pdo->prepare($sql);
		$stmt->bindValue(':book_name', '%' . $keyword . '%', PDO::PARAM_STR);
		$stmt->execute();
		$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
	} catch (PDOException $exception) {
		$error = 'Không thể kết nối hoặc truy vấn cơ sở dữ liệu bookstore.';
	}
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Tìm kiếm sách</title>
	<style>
		body { font-family: Arial, sans-serif; margin: 32px auto; max-width: 900px; padding: 0 16px; color: #222; }
		form { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin: 20px 0; }
		input[type="search"] { flex: 1; min-width: 220px; padding: 9px; }
		button { padding: 9px 16px; cursor: pointer; }
		table { border-collapse: collapse; width: 100%; }
		th, td { border: 1px solid #bbb; padding: 9px; text-align: left; }
		th { background: #f1f1f1; }
		.book-image { width: 90px; height: 120px; object-fit: contain; }
		.error { color: #a00000; }
	</style>
</head>
<body>
	<h1>Tìm kiếm sách theo tên</h1>
	<form method="get">
		<label for="book_name">Tên sách:</label>
		<input
			type="search"
			id="book_name"
			name="book_name"
			value="<?php echo escapeHtml($keyword); ?>"
			maxlength="250"
			required
		>
		<button type="submit" name="search" value="1">Tìm kiếm</button>
	</form>

	<?php if ($submitted && $keyword === '') { ?>
		<p>Vui lòng nhập tên sách cần tìm.</p>
	<?php } elseif ($error !== '') { ?>
		<p class="error"><?php echo escapeHtml($error); ?></p>
	<?php } elseif ($submitted) { ?>
		<?php if (count($books) === 0) { ?>
			<p>Không tìm thấy sách có tên chứa “<?php echo escapeHtml($keyword); ?>”.</p>
		<?php } else { ?>
			<p>Tìm thấy <?php echo count($books); ?> quyển sách:</p>
			<table>
				<thead>
					<tr><th>Mã sách</th><th>Hình ảnh</th><th>Tên sách</th><th>Giá</th></tr>
				</thead>
				<tbody>
					<?php foreach ($books as $book) { ?>
						<tr>
							<td><?php echo escapeHtml($book['book_id']); ?></td>
							<td>
								<?php
								$imageName = basename(str_replace('\\', '/', (string) $book['img']));
								$imageFile = __DIR__ . DIRECTORY_SEPARATOR . 'lab8_4' . DIRECTORY_SEPARATOR . 'image' . DIRECTORY_SEPARATOR . 'book' . DIRECTORY_SEPARATOR . $imageName;
								if ($imageName !== '' && is_file($imageFile)) {
									$imageUrl = 'lab8_4/image/book/' . rawurlencode($imageName);
								?>
									<img class="book-image" src="<?php echo escapeHtml($imageUrl); ?>" alt="Bìa sách <?php echo escapeHtml($book['book_name']); ?>" loading="lazy">
								<?php } else { ?>
									<span>Chưa có ảnh</span>
								<?php } ?>
							</td>
							<td><?php echo escapeHtml($book['book_name']); ?></td>
							<td><?php echo number_format((float) $book['price'], 0, ',', '.'); ?> đ</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		<?php } ?>
	<?php } ?>
</body>
</html>
