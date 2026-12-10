<?php
require_once __DIR__ . '/includes/auth.php';
startAppSession();

$_SESSION = array();
if (ini_get('session.use_cookies')) {
	$cookie = session_get_cookie_params();
	setcookie(session_name(), '', array(
		'expires' => time() - 42000,
		'path' => $cookie['path'],
		'domain' => $cookie['domain'],
		'secure' => $cookie['secure'],
		'httponly' => $cookie['httponly'],
		'samesite' => isset($cookie['samesite']) ? $cookie['samesite'] : 'Lax'
	));
}
session_destroy();

header('Location: ' . appBaseUrl() . '/login.php');
exit;
