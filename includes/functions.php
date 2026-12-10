<?php
// Các hàm tiện ích dùng chung. Logic CRUD nằm ở từng thư mục.
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function formatPrice($price): string
{
    return number_format((float)$price, 0, ',', '.') . ' VNĐ';
}

// Đếm ký tự Unicode, có cách dự phòng nếu PHP chưa bật mbstring.
function textLength(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    $length = preg_match_all('/./us', $value);
    return $length === false ? PHP_INT_MAX : $length;
}

// Gọi session_start() ở đầu mỗi trang trước khi dùng các hàm này.
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verifyCsrf(): void
{
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrfToken(), $_POST['csrf'])) {
        http_response_code(403);
        exit('Phiên xác nhận không hợp lệ. Vui lòng tải lại trang.');
    }
}

function setFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function takeFlash(): string
{
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}
