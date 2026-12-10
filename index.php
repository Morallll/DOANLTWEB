
<?php
require_once 'config/database.php';

$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCategories = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalSuppliers = $conn->query("SELECT COUNT(*) FROM suppliers")->fetchColumn();

$pageTitle = "Dashboard";

require_once 'includes/header.php';
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row g-3">

    <div class="col-md-4">
        <div class="dashboard-card">
            <h6>Tổng sản phẩm</h6>
            <h2><?= $totalProducts ?></h2>
            <i class="bi bi-box text-primary fs-2"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <h6>Tổng danh mục</h6>
            <h2><?= $totalCategories ?></h2>
            <i class="bi bi-tags text-success fs-2"></i>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card">
            <h6>Tổng nhà cung cấp</h6>
            <h2><?= $totalSuppliers ?></h2>
            <i class="bi bi-truck text-warning fs-2"></i>
        </div>
    </div>


</div>

<?php require_once 'includes/footer.php'; ?>
