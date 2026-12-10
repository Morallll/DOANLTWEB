<?php
function h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$genders = array('male' => 'Nam', 'female' => 'Nữ');
$hobbyOptions = array(
	'sports' => 'Thể thao',
	'music' => 'Âm nhạc',
	'travel' => 'Du lịch',
	'reading' => 'Đọc sách'
);
$provinces = array(
	'an-giang' => 'An Giang',
	'da-nang' => 'Đà Nẵng',
	'dong-nai' => 'Đồng Nai',
	'ha-noi' => 'Hà Nội',
	'ho-chi-minh' => 'TP. Hồ Chí Minh',
	'nghe-an' => 'Nghệ An',
	'quang-ninh' => 'Quảng Ninh'
);

$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
$gender = isset($_POST['gender']) && is_string($_POST['gender']) ? $_POST['gender'] : '';
$province = isset($_POST['province']) && is_string($_POST['province']) ? $_POST['province'] : '';
$hobbies = isset($_POST['hobbies']) && is_array($_POST['hobbies']) ? $_POST['hobbies'] : array();
$hobbies = array_values(array_intersect($hobbies, array_keys($hobbyOptions)));
$hobbyNames = array();
foreach ($hobbies as $hobby) {
	$hobbyNames[] = $hobbyOptions[$hobby];
}
$errors = array();
$registered = false;
$imageName = '';

if ($submitted) {
	$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
	$confirmPassword = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

	if ($username === '') {
		$errors[] = 'Vui lòng nhập tên đăng nhập.';
	}
	if ($password === '') {
		$errors[] = 'Vui lòng nhập mật khẩu.';
	}
	if ($confirmPassword === '') {
		$errors[] = 'Vui lòng nhập lại mật khẩu.';
	} elseif ($password !== $confirmPassword) {
		$errors[] = 'Mật khẩu nhập lại không khớp.';
	}
	if (!isset($genders[$gender])) {
		$errors[] = 'Vui lòng chọn giới tính.';
	}
	if (!isset($provinces[$province])) {
		$errors[] = 'Vui lòng chọn tỉnh/thành phố.';
	}

	if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
		if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
			$imageName = basename($_FILES['image']['name']);
		} else {
			$errors[] = 'Không thể nhận hình ảnh đã chọn.';
		}
	}

	$registered = count($errors) === 0;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Đăng ký thành viên</title>
<style>
	body { font-family: Arial, sans-serif; }
	fieldset { max-width: 560px; margin-bottom: 20px; }
	.form-row { margin: 10px 0; }
	.form-row > label:first-child { display: inline-block; width: 160px; }
	.required { color: #b00020; }
	.errors { color: #b00020; }
	table { border-collapse: collapse; }
	th, td { border: 1px solid #777; padding: 7px 12px; text-align: left; }
</style>
</head>
<body>
<h1>Đăng ký thông tin thành viên</h1>

<form method="post" action="" enctype="multipart/form-data">
	<fieldset>
		<legend>Thông tin đăng ký</legend>
		<div class="form-row">
			<label for="username">Tên đăng nhập <span class="required">(*)</span>:</label>
			<input type="text" id="username" name="username" required value="<?php echo h($username); ?>" />
		</div>
		<div class="form-row">
			<label for="password">Mật khẩu <span class="required">(*)</span>:</label>
			<input type="password" id="password" name="password" required />
		</div>
		<div class="form-row">
			<label for="confirm_password">Nhập lại mật khẩu <span class="required">(*)</span>:</label>
			<input type="password" id="confirm_password" name="confirm_password" required />
		</div>
		<div class="form-row">
			<span style="display:inline-block;width:160px">Giới tính <span class="required">(*)</span>:</span>
			<?php foreach ($genders as $value => $label) { ?>
				<label><input type="radio" name="gender" value="<?php echo h($value); ?>" required <?php echo $gender === $value ? 'checked="checked"' : ''; ?> /> <?php echo h($label); ?></label>
			<?php } ?>
		</div>
		<div class="form-row">
			<span style="display:inline-block;width:160px">Sở thích:</span>
			<?php foreach ($hobbyOptions as $value => $label) { ?>
				<label><input type="checkbox" name="hobbies[]" value="<?php echo h($value); ?>" <?php echo in_array($value, $hobbies, true) ? 'checked="checked"' : ''; ?> /> <?php echo h($label); ?></label><br />
			<?php } ?>
		</div>
		<div class="form-row">
			<label for="image">Hình ảnh (tùy chọn):</label>
			<input type="file" id="image" name="image" accept="image/*" />
		</div>
		<div class="form-row">
			<label for="province">Tỉnh/Thành phố <span class="required">(*)</span>:</label>
			<select id="province" name="province" required>
				<option value="">-- Chọn tỉnh/thành phố --</option>
				<?php foreach ($provinces as $value => $label) { ?>
					<option value="<?php echo h($value); ?>" <?php echo $province === $value ? 'selected="selected"' : ''; ?>><?php echo h($label); ?></option>
				<?php } ?>
			</select>
		</div>
		<button type="submit">Đăng ký</button>
		<button type="reset">Nhập lại</button>
	</fieldset>
</form>

<?php if ($submitted && !$registered) { ?>
	<div class="errors">
		<h2>Vui lòng kiểm tra lại thông tin</h2>
		<ul>
			<?php foreach ($errors as $error) { ?><li><?php echo h($error); ?></li><?php } ?>
		</ul>
	</div>
<?php } elseif ($registered) { ?>
	<h2>Thông tin thành viên đã đăng ký</h2>
	<table>
		<tr><th>Tên đăng nhập</th><td><?php echo h($username); ?></td></tr>
		<tr><th>Giới tính</th><td><?php echo h($genders[$gender]); ?></td></tr>
		<tr><th>Sở thích</th><td><?php echo count($hobbyNames) ? h(implode(', ', $hobbyNames)) : 'Chưa chọn'; ?></td></tr>
		<tr><th>Tỉnh/Thành phố</th><td><?php echo h($provinces[$province]); ?></td></tr>
		<tr><th>Hình ảnh</th><td><?php echo $imageName !== '' ? h($imageName) : 'Không có'; ?></td></tr>
	</table>
<?php } ?>
</body>
</html>
