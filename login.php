<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

startAppSession();

$demoUsername = 'DH52301049';
$demoPasswordHash = '$2y$10$4/7NTyHH4hWujBrRXnnpZOSakC1NXQ0tzKycEGOcE7E2KU0StuGjm';
$error = '';

if (($_SESSION['auth_user'] ?? null) === $demoUsername) {
	header('Location: ' . appBaseUrl() . '/index.php');
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	verifyCsrf();
	$username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
	$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

	if (hash_equals($demoUsername, $username) && password_verify($password, $demoPasswordHash)) {
		session_regenerate_id(true);
		$_SESSION['auth_user'] = $demoUsername;
		$_SESSION['csrf'] = bin2hex(random_bytes(32));
		header('Location: ' . appBaseUrl() . '/index.php');
		exit;
	}

	$error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Đăng nhập - Quản lý kho</title>
	<style>
		* { box-sizing: border-box; }
		body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 20px; background: #f1f5f9; color: #1f2937; font-family: Arial, sans-serif; }
		.card { width: min(100%, 420px); padding: 30px; border-radius: 14px; background: #fff; box-shadow: 0 12px 35px rgba(15, 23, 42, .12); }
		h1 { margin: 0 0 8px; font-size: 26px; }
		.subtitle { margin: 0 0 22px; color: #64748b; }
		label { display: block; margin: 14px 0 6px; font-weight: 600; }
		input { width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font: inherit; }
		button { width: 100%; margin-top: 20px; padding: 11px; border: 0; border-radius: 7px; background: #2563eb; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
		button:hover { background: #1d4ed8; }
		.demo { margin-top: 20px; padding: 13px; border: 1px solid #bfdbfe; border-radius: 7px; background: #eff6ff; line-height: 1.8; }
		.error { margin-top: 16px; color: #b91c1c; }
	</style>
</head>
<body>
	<main class="card">
		<h1>Đăng nhập</h1>
		<p class="subtitle">Quản lý kho hàng</p>
		<?php if ($error !== '') { ?>
			<p class="error" role="alert"><?php echo e($error); ?></p>
		<?php } ?>
		<form method="post" action="<?= appBaseUrl() ?>/login.php">
			<input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
			<label for="username">Tài khoản</label>
			<input type="text" id="username" name="username" autocomplete="username" required autofocus>
			<label for="password">Mật khẩu</label>
			<input type="password" id="password" name="password" autocomplete="current-password" required>
			<button type="submit">Đăng nhập</button>
		</form>
		<div class="demo">
			<strong>Tài khoản:</strong> DH52301049<br>
			<strong>Mật khẩu:</strong> 10diem
		</div>
	</main>
</body>
</html>
