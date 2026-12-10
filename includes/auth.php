<?php
function startAppSession(): void
{
	if (session_status() === PHP_SESSION_ACTIVE) {
		return;
	}

	$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
	session_set_cookie_params(array(
		'lifetime' => 0,
		'path' => '/DOANLTWEB/',
		'secure' => $isHttps,
		'httponly' => true,
		'samesite' => 'Lax'
	));
	session_start();
}

function requireLogin(): void
{
	startAppSession();
	if (($_SESSION['auth_user'] ?? null) !== 'DH52301049') {
		header('Location: /DOANLTWEB/login.php');
		exit;
	}
}
