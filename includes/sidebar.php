
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$currentModule = basename(dirname($_SERVER['PHP_SELF']));
$isLabPage = strpos($_SERVER['PHP_SELF'], '/labthuchanh/') !== false;
?>

<div class="sidebar">
    <div class="brand">
        <i class="bi bi-box-seam"></i>
        <span>QUẢN LÝ KHO</span>
    </div>

    <div class="menu-title">MENU CHÍNH</div>

    <a href="<?= appBaseUrl() ?>/index.php"
       class="<?= $currentModule === 'DOANLTWEB' && $currentPage === 'index.php' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="<?= appBaseUrl() ?>/products/index.php"
       class="<?= $currentModule === 'products' ? 'active' : '' ?>">
        <i class="bi bi-box"></i>
        Hàng hóa
    </a>

    <a href="<?= appBaseUrl() ?>/categories/index.php" class="<?= $currentModule === 'categories' ? 'active' : '' ?>">
        <i class="bi bi-grid"></i>
        Loại hàng
    </a>

    <a href="<?= appBaseUrl() ?>/suppliers/index.php" class="<?= $currentModule === 'suppliers' ? 'active' : '' ?>">
        <i class="bi bi-truck"></i>
        Nhà cung cấp
    </a>

    <a href="<?= appBaseUrl() ?>/labthuchanh/index.php" class="<?= $isLabPage ? 'active' : '' ?>">
        <i class="bi bi-journal-code"></i>
        Lab thực hành
    </a>
</div>
