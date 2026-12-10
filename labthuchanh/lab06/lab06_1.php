<?php
function postIndex($index, $value = "")
{
	if (!isset($_POST[$index]) || !is_string($_POST[$index])) return $value;
	return $_POST[$index];
}

function h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$username = trim(postIndex("username"));
$password1 = postIndex("password1");
$password2 = postIndex("password2");
$name = trim(postIndex("name"));
$thongTinInput = postIndex("thong_tin");
$submit = postIndex("submit");
$err = "";

if ($submit !== "") {
	if (strlen($username) < 6) $err .= "Username ít nhất phải 6 ký tự!<br />";
	if ($password1 !== $password2) $err .= "Mật khẩu và mật khẩu nhập lại không khớp.<br />";
	if (strlen($password1) < 8) $err .= "Mật khẩu phải ít nhất 8 ký tự.<br />";
	preg_match_all('/[\p{L}\p{N}]+/u', $name, $nameWords);
	if (count($nameWords[0]) < 2) $err .= "Họ tên phải chứa ít nhất 2 từ.<br />";

	$thongTinKhongHTML = strip_tags($thongTinInput);
	$thongTinCoXuongDong = nl2br($thongTinKhongHTML);
	$thongTinCoSlash = addslashes($thongTinCoXuongDong);
	$thongTinKhongSlash = stripslashes($thongTinCoSlash);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8" />
	<title>Lab 6_1</title>
	<style>
		fieldset { width: 50%; margin: 60px auto; }
		.info { max-width: 700px; color: #006; background: #6FC; margin: 0 auto; padding: 12px; }
		textarea { width: 98%; min-height: 120px; }
	</style>
</head>
<body>
	<fieldset>
		<legend>Thông tin đăng ký</legend>
		<form action="lab06_1.php" method="post">
			<table align="center">
				<tr>
					<td><label for="username">Tên đăng nhập:</label></td>
					<td><input type="text" id="username" name="username" value="<?php echo h($username); ?>" /></td>
				</tr>
				<tr>
					<td><label for="password1">Mật khẩu:</label></td>
					<td><input type="password" id="password1" name="password1" /></td>
				</tr>
				<tr>
					<td><label for="password2">Nhập lại mật khẩu:</label></td>
					<td><input type="password" id="password2" name="password2" /></td>
				</tr>
				<tr>
					<td><label for="name">Họ tên:</label></td>
					<td><input type="text" id="name" name="name" value="<?php echo h($name); ?>" /></td>
				</tr>
				<tr>
					<td colspan="2"><label for="thong_tin">Thông tin:</label><br />
						<textarea id="thong_tin" name="thong_tin"><?php echo h($thongTinInput); ?></textarea>
					</td>
				</tr>
				<tr>
					<td colspan="2" align="center"><input type="submit" value="Gửi" name="submit" /></td>
				</tr>
			</table>
		</form>
	</fieldset>

	<?php if ($submit !== "") { ?>
		<div class="info">
			<?php if ($err !== "") { ?>
				<strong>Có lỗi:</strong><br /><?php echo $err; ?>
			<?php } else { ?>
				<?php
				$passwordMd5 = md5($password1);
				$passwordSha1 = sha1($passwordMd5);
				$passwordSha256 = hash('sha256', $password1);
				$passwordSha3_256 = hash('sha3-256', $password1);
				?>
				<strong>Username:</strong> <?php echo h($username); ?><br />
				<strong>Mật khẩu MD5:</strong> <?php echo $passwordMd5; ?><br />
				<strong>Mật khẩu SHA1(MD5):</strong> <?php echo $passwordSha1; ?><br />
				<hr />
				<strong>Mật khẩu SHA-256:</strong> <?php echo $passwordSha256; ?><br />
				<strong>Mật khẩu SHA3-256:</strong> <?php echo $passwordSha3_256; ?><br />
				<hr />
				<strong>Họ tên:</strong> <?php echo h(ucwords($name)); ?><br />
				<strong>Thông tin sau addslashes():</strong><br />
				<?php echo str_replace('&lt;br /&gt;', '<br />', h($thongTinCoSlash)); ?><br />
				<strong>Thông tin đã xử lý:</strong><br />
				<?php echo str_replace('&lt;br /&gt;', '<br />', h($thongTinKhongSlash)); ?>
			<?php } ?>
		</div>
	<?php } ?>
</body>
</html>
