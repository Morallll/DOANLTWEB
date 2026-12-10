<?php
function h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
	header('Location: 1.php');
	exit;
}

$ten = isset($_POST['ten']) && is_string($_POST['ten']) ? trim($_POST['ten']) : '';
$gt = isset($_POST['gt']) && is_string($_POST['gt']) ? $_POST['gt'] : '';
$errors = array();
$uploadedImages = array();
$allowedMimeTypes = array(
	'image/png' => 'png',
	'image/jpeg' => 'jpg',
	'image/bmp' => 'bmp'
);

if ($ten === '') {
	$errors[] = 'Phải nhập tên.';
}
if ($gt !== '0' && $gt !== '1') {
	$errors[] = 'Phải chọn giới tính.';
}

if (count($errors) === 0) {
	if (!isset($_FILES['hinh']) || !isset($_FILES['hinh']['name']) || !is_array($_FILES['hinh']['name'])) {
		$errors[] = 'Vui lòng chọn ít nhất một hình ảnh.';
	} else {
		$files = $_FILES['hinh'];
		foreach ($files['name'] as $index => $originalName) {
			$fileError = isset($files['error'][$index]) ? $files['error'][$index] : UPLOAD_ERR_NO_FILE;
			if ($fileError === UPLOAD_ERR_NO_FILE) {
				continue;
			}
			if ($fileError !== UPLOAD_ERR_OK) {
				$errors[] = 'Không tải được tệp ' . basename($originalName) . '.';
				continue;
			}

			$tempPath = $files['tmp_name'][$index];
			$imageInfo = @getimagesize($tempPath);
			$mimeType = $imageInfo && isset($imageInfo['mime']) ? $imageInfo['mime'] : '';
			if (!isset($allowedMimeTypes[$mimeType])) {
				$errors[] = basename($originalName) . ' không phải ảnh PNG, JPEG hoặc BMP hợp lệ.';
				continue;
			}

			$storedName = uniqid('image_', true) . '.' . $allowedMimeTypes[$mimeType];
			$destination = __DIR__ . '/image/' . $storedName;
			if (!move_uploaded_file($tempPath, $destination)) {
				$errors[] = 'Không thể lưu hình ảnh ' . basename($originalName) . '.';
				continue;
			}
			$uploadedImages[] = $storedName;
		}

		if (count($uploadedImages) === 0 && count($errors) === 0) {
			$errors[] = 'Vui lòng chọn ít nhất một hình ảnh.';
		}
	}
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 5_3 - Kết quả</title>
</head>
<body>
<?php if (count($errors) > 0) { ?>
	<h2>Có lỗi khi đăng ký</h2>
	<ul>
		<?php foreach ($errors as $error) { ?><li><?php echo h($error); ?></li><?php } ?>
	</ul>
<?php } ?>

<?php if ($ten !== '' && ($gt === '0' || $gt === '1')) { ?>
	<h2><?php echo $gt === '1' ? 'Chào Anh: ' : 'Chào Chị: '; ?><?php echo h($ten); ?></h2>
<?php } ?>

<?php if (count($uploadedImages) > 0) { ?>
	<h3>Các hình ảnh đã tải lên</h3>
	<?php foreach ($uploadedImages as $image) { ?>
		<div style="margin-bottom: 16px">
			<img src="image/<?php echo h($image); ?>" alt="Hình ảnh đã tải lên" style="max-width:300px; max-height:300px" />
		</div>
	<?php } ?>
<?php } ?>

<p><a href="1.php">Tiếp tục</a></p>
</body>
</html>
