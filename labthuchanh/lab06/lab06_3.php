<?php
function postIndex($index, $value = "")
{
	return isset($_POST[$index]) && is_string($_POST[$index]) ? trim($_POST[$index]) : $value;
}

function h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function checkUserName($string)
{
	return preg_match('/^[a-zA-Z0-9._-]+$/', $string) === 1;
}

function checkEmail($string)
{
	return preg_match('/^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z]{2,}$/', $string) === 1;
}

function checkPassword($string)
{
	return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$/', $string) === 1;
}

function checkPhone($string)
{
	return preg_match('/^[0-9]+$/', $string) === 1;
}

function checkBirthDate($string)
{
	if (!preg_match('/^(\d{2})([\/-])(\d{2})\2(\d{4})$/', $string, $matches)) {
		return false;
	}

	$day = (int) $matches[1];
	$month = (int) $matches[3];
	$year = (int) $matches[4];
	return checkdate($month, $day, $year);
}

function formatNgaySinh($string)
{
	if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $string, $matches)) {
		return false;
	}

	$year = (int) $matches[1];
	$month = (int) $matches[2];
	$day = (int) $matches[3];
	return checkdate($month, $day, $year);
}

$submitted = isset($_POST['submit']);
$username = postIndex('username');
$password = postIndex('password');
$email = postIndex('email');
$date = postIndex('date');
$date2 = postIndex('date2');
$phone = postIndex('phone');
$errors = array();

if ($submitted) {
	if (!checkUserName($username)) {
		$errors[] = 'Username chỉ gồm chữ cái, số, dấu chấm, gạch dưới hoặc gạch ngang.';
	}
	if (!checkPassword($password)) {
		$errors[] = 'Mật khẩu cần ít nhất 8 ký tự, gồm chữ hoa, chữ thường và chữ số.';
	}
	if (!checkEmail($email)) {
		$errors[] = 'Email không đúng định dạng.';
	}
	if (!checkBirthDate($date)) {
		$errors[] = 'Ngày sinh phải đúng định dạng dd/mm/yyyy hoặc dd-mm-yyyy và là ngày hợp lệ.';
	}
	if (!formatNgaySinh($date2)) {
		$errors[] = 'Vui lòng chọn ngày sinh bằng ô lịch.';
	}
	if (!checkPhone($phone)) {
		$errors[] = 'Số điện thoại chỉ được chứa chữ số.';
	}
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8" />
	<title>Lab 6_3</title>
	<style>
		fieldset { width: 50%; margin: 60px auto; }
		.info { max-width: 600px; margin: 0 auto; padding: 12px; background: #e6fff7; }
		.errors { color: #a00000; }
		#frm1 input[type="text"], #frm1 input[type="password"], #frm1 input[type="date"] { width: 280px; }
	</style>
	<script>
		function displayPass() {
			var passwordField = document.getElementById('password');
			var checkbox = document.getElementById('showPassword');
			passwordField.type = checkbox.checked ? 'text' : 'password';
		}
	</script>
</head>
<body>
	<fieldset>
		<legend>Đăng ký thông tin</legend>
		<form action="lab06_3.php" method="post" id="frm1">
			<table align="center">
				<tr>
					<td><label for="username">Tên đăng nhập</label></td>
					<td><input type="text" id="username" name="username" value="<?php echo h($username); ?>" required /> *</td>
				</tr>
				<tr>
					<td><label for="password">Mật khẩu</label></td>
					<td><input type="password" id="password" name="password" required /> *<br />
						<label><input type="checkbox" id="showPassword" onclick="displayPass()" /> Hiện mật khẩu</label>
					</td>
				</tr>
				<tr>
					<td><label for="email">Email</label></td>
					<td><input type="text" id="email" name="email" value="<?php echo h($email); ?>" required /> *</td>
				</tr>
				<tr>
					<td><label for="date">Ngày sinh</label></td>
					<td><input type="text" id="date" name="date" placeholder="dd/mm/yyyy hoặc dd-mm-yyyy" value="<?php echo h($date); ?>" required /> *</td>
				</tr>
				<tr>
					<td><label for="date2">Ngày sinh (lịch)</label></td>
					<td><input type="date" id="date2" name="date2" value="<?php echo h($date2); ?>" required /> *</td>
				</tr>
				<tr>
					<td><label for="phone">Số điện thoại</label></td>
					<td><input type="text" id="phone" name="phone" inputmode="numeric" value="<?php echo h($phone); ?>" required /> *</td>
				</tr>
				<tr>
					<td colspan="2" align="center"><input type="submit" name="submit" value="Đăng ký" /></td>
				</tr>
			</table>
		</form>
	</fieldset>

	<?php if ($submitted) { ?>
		<div class="info">
			<?php if (count($errors) > 0) { ?>
				<strong class="errors">Thông tin chưa hợp lệ:</strong>
				<ul class="errors">
					<?php foreach ($errors as $error) { ?><li><?php echo h($error); ?></li><?php } ?>
				</ul>
			<?php } else { ?>
				<strong>Thông tin hợp lệ.</strong><br />
				Tên đăng nhập: <?php echo h($username); ?><br />
				Email: <?php echo h($email); ?><br />
				Ngày sinh: <?php echo h($date); ?><br />
				Ngày sinh (lịch): <?php echo h($date2); ?><br />
				Số điện thoại: <?php echo h($phone); ?>
			<?php } ?>
		</div>
	<?php } ?>
</body>
</html>
