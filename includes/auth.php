<?php

function appBaseUrl(): string
{
    return getenv('RENDER') === 'true' ? '' : '/DOANLTWEB';
}

function startAppSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (
        !empty($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off'
    ) || getenv('RENDER') === 'true';

    session_set_cookie_params(array(
        'lifetime' => 0,
        'path' => appBaseUrl() . '/',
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
        header('Location: ' . appBaseUrl() . '/login.php');
        exit;
    }
}