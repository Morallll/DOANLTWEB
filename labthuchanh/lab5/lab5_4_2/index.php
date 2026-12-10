<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Tìm kiếm sản phẩm</title>
<style>
	fieldset { max-width: 480px; }
	.form-row { margin: 10px 0; }
	.form-row label:first-child { display: inline-block; min-width: 145px; }
</style>
</head>
<body>
<h1>Tìm kiếm sản phẩm</h1>

<?php
$submitted = isset($_GET['submitted']);
$name = isset($_GET['name']) && is_string($_GET['name']) ? trim($_GET['name']) : '';
$method = isset($_GET['method']) && in_array($_GET['method'], array('approx', 'exact'), true)
	? $_GET['method'] : 'approx';
$category = isset($_GET['category']) && in_array($_GET['category'], array('tatca', '1', '2', '3'), true)
	? $_GET['category'] : 'tatca';
$safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
?>

<form method="get" action="">
	<fieldset>
		<legend>Thông tin cần tìm</legend>
		<div class="form-row">
			<label for="name">Tên sản phẩm:</label>
			<input type="text" id="name" name="name" value="<?php echo $safeName; ?>" />
		</div>
		<div class="form-row">
			<span>Cách tìm:</span>
			<label><input type="radio" name="method" value="approx" <?php echo $method === 'approx' ? 'checked="checked"' : ''; ?> /> Gần đúng</label>
			<label><input type="radio" name="method" value="exact" <?php echo $method === 'exact' ? 'checked="checked"' : ''; ?> /> Chính xác</label>
		</div>
		<div class="form-row">
			<label for="category">Loại sản phẩm:</label>
			<select id="category" name="category">
				<option value="tatca" <?php echo $category === 'tatca' ? 'selected="selected"' : ''; ?>>Tất cả</option>
				<option value="1" <?php echo $category === '1' ? 'selected="selected"' : ''; ?>>Loại 1</option>
				<option value="2" <?php echo $category === '2' ? 'selected="selected"' : ''; ?>>Loại 2</option>
				<option value="3" <?php echo $category === '3' ? 'selected="selected"' : ''; ?>>Loại 3</option>
			</select>
		</div>
		<button type="submit" name="submitted" value="1">Tìm kiếm</button>
	</fieldset>
</form>

<?php if ($submitted) { ?>
	<h2>Thông tin vừa nhập</h2>
	<p>Tên sản phẩm: <?php echo $safeName; ?></p>
	<p>Cách tìm: <?php echo $method === 'approx' ? 'Gần đúng' : 'Chính xác'; ?></p>
	<?php if ($category !== 'tatca') { ?>
		<p>Loại sản phẩm: Loại <?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></p>
	<?php } ?>
<?php } ?>
</body>
</html>
