
<?php
if (!isset($pageTitle)) {
    $pageTitle = "Quản lý hàng hóa";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="<?= appBaseUrl() ?>/assets/css/style.css">
</head>
<body>

<div class="main-layout">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="content">
        <div class="topbar">
            <h5><?= htmlspecialchars($pageTitle) ?></h5>

            <div class="user-info">
                <i class="bi bi-person-circle"></i>
                <span><?= htmlspecialchars($_SESSION['auth_user'] ?? 'Quản trị viên', ENT_QUOTES, 'UTF-8') ?></span>
                <a class="btn btn-outline-secondary btn-sm" href="<?= appBaseUrl() ?>/logout.php">Đăng xuất</a>
            </div>
        </div>

        <div class="page-content">
