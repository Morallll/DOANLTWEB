<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$pageTitle = 'Lab thực hành';
require_once __DIR__ . '/../includes/header.php';

$labs = array(
	'Lab 3' => array(
		'lab03/lab3_1.php' => 'lab3_1.php',
		'lab03/lab3_2.php' => 'lab3_2.php',
		'lab03/lab3_3.php' => 'lab3_3.php',
		'lab03/lab3_4.php' => 'lab3_4.php',
		'lab03/lab3_4.1.php' => 'lab3_4.1.php',
		'lab03/lab3_4.2.php' => 'lab3_4.2.php',
		'lab03/lab3_4.3.php' => 'lab3_4.3.php',
		'lab03/lab3_4.4.php' => 'lab3_4.4.php',
		'lab03/lab3_5.php' => 'lab3_5.php',
		'lab03/lab3_5.1.php' => 'lab3_5.1.php'
	),
	'Lab 4' => array(
		'lab4/lab4_1.php' => 'lab4_1.php',
		'lab4/lab4_2.php' => 'lab4_2.php',
		'lab4/lab4_3.php' => 'lab4_3.php',
		'lab4/lap4_4.php' => 'lap4_4.php',
		'lab4/lab4_5.1.php' => 'lab4_5.1.php',
		'lab4/lab4_5.2.php' => 'lab4_5.2.php'
	),
	'Lab 5' => array(
		'lab5/lab5_1.php' => 'lab5_1.php',
		'lab5/lab5_2.php' => 'lab5_2.php',
		'lab5/lab5_3/1.php' => 'lab5_3/1.php',
		'lab5/lab5_3/2.php' => 'lab5_3/2.php',
		'lab5/Lab5_4_1/1.php' => 'Lab5_4_1/1.php',
		'lab5/Lab5_4_1/2.php' => 'Lab5_4_1/2.php',
		'lab5/lab5_4_2/index.php' => 'lab5_4_2/index.php',
		'lab5/lab5_4_3.php' => 'lab5_4_3.php',
		'lab5/lab5_4.4/index.php' => 'lab5_4.4/index.php',
		'lab5/lab5_4.4/admin/index.php' => 'lab5_4.4/admin/index.php'
	),
	'Lab 6' => array(
		'lab06/lab06_1.php' => 'lab06_1.php',
		'lab06/lab06_2.php' => 'lab06_2.php',
		'lab06/lab06_3.php' => 'lab06_3.php',
		'lab06/lab06_4.php' => 'lab06_4.php',
		'lab06/lab06_5.1.php' => 'lab06_5.1.php',
	),
	'Lab 8' => array(
		'lab08/lab8_2_search_book.php' => 'Tìm kiếm sách theo tên',
		'lab08/lab8_3_book.php' => 'Quản lý sách: thêm, hiển thị, xóa',
		'lab08/lab8_4/index.php' => 'Lab 8_4 - Class Book',
		'lab08/lab8_4/book_manage.php' => 'Quản lý sách bằng class Book'
	)
);
?>

<h2 class="mb-4">Danh sách bài thực hành</h2>
<div class="row g-3">
	<?php foreach ($labs as $labName => $files) { ?>
		<div class="col-12 col-lg-6">
			<div class="card shadow-sm h-100">
				<div class="card-header fw-semibold"><?php echo htmlspecialchars($labName, ENT_QUOTES, 'UTF-8'); ?></div>
				<div class="card-body">
					<ul class="mb-0">
						<?php foreach ($files as $file => $label) { ?>
							<li>
								<a href="<?= appBaseUrl() ?>/labthuchanh/<?php echo htmlspecialchars($file, ENT_QUOTES, 'UTF-8'); ?>">
									<?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
								</a>
							</li>
						<?php } ?>
					</ul>
				</div>
			</div>
		</div>
	<?php } ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
