<?php
$url = 'https://stu.edu.vn/';
$html = false;
$fetchError = '';
$links = array();
$emails = array();
$phones = array();

$context = stream_context_create(array(
	'http' => array(
		'timeout' => 15,
		'header' => "User-Agent: Mozilla/5.0\r\nAccept-Language: vi-VN,vi;q=0.9\r\n"
	)
));

if (!filter_var(ini_get('allow_url_fopen'), FILTER_VALIDATE_BOOLEAN)) {
	$fetchError = 'Cần bật allow_url_fopen trong cấu hình PHP.';
} else {
	$html = @file_get_contents($url, false, $context);
	if ($html === false) {
		$fetchError = 'Không tải được trang web.';
	}
}

if ($html !== false && class_exists('DOMDocument')) {
	$doc = new DOMDocument('1.0', 'UTF-8');
	$previousLibxmlState = libxml_use_internal_errors(true);
	$loaded = $doc->loadHTML('<?xml encoding="UTF-8">' . $html);
	libxml_clear_errors();
	libxml_use_internal_errors($previousLibxmlState);

	if ($loaded) {
		foreach ($doc->getElementsByTagName('a') as $link) {
			if ($link instanceof DOMElement) {
				$href = trim($link->getAttribute('href'));
				if ($href !== '') {
					$links[] = array(
						'href' => $href,
						'text' => trim(preg_replace('/\s+/u', ' ', $link->textContent))
					);
				}
			}
		}

		$plainText = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
		preg_match_all('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $plainText, $emailMatches);
		$emails = array_values(array_unique($emailMatches[0]));

		// Tìm số bắt đầu bằng 0 hoặc mã quốc gia 84, cho phép dấu cách, ngoặc, dấu chấm và gạch ngang.
		preg_match_all('/(?<!\d)(?:\+?84|0)(?:[\s().-]*\d){8,11}(?!\d)/u', $plainText, $phoneMatches);
		$phones = array_values(array_unique(array_map('trim', $phoneMatches[0])));
	} else {
		$fetchError = 'Không phân tích được HTML của trang web.';
	}
} elseif ($html !== false) {
	$fetchError = 'PHP DOM extension chưa được bật.';
}

$imageName = isset($_POST['image_name']) && is_string($_POST['image_name']) ? trim($_POST['image_name']) : '';
$imageNameSubmitted = isset($_POST['check_image']);
$imageNameValid = $imageName !== '' && preg_match('/^[a-zA-Z0-9][a-zA-Z0-9_-]*\.(?:jpg|jpeg|png|gif|bmp|webp)$/i', $imageName) === 1;

function h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 6_5.1 - Lọc dữ liệu trang web</title>
<style>
	body { font-family: Arial, sans-serif; }
	section { margin: 24px 0; }
	table { width: 100%; border-collapse: collapse; }
	th, td { border: 1px solid #888; padding: 7px; text-align: left; overflow-wrap: anywhere; }
	th { background: #eee; }
	.status-ok { color: #176b2c; }
	.status-error { color: #a00000; }
</style>
</head>
<body>
<h1>Đọc và lọc dữ liệu trang web</h1>
<p>Trang nguồn: <a href="<?php echo h($url); ?>"><?php echo h($url); ?></a></p>

<?php if ($html === false) { ?>
	<p class="status-error"><?php echo h($fetchError); ?></p>
<?php } else { ?>
	<p class="status-ok">Đọc trang thành công.</p>

	<section>
		<h2>a. Danh sách liên kết</h2>
		<table>
			<thead><tr><th>STT</th><th>Nội dung liên kết</th><th>Địa chỉ (href)</th></tr></thead>
			<tbody>
			<?php foreach ($links as $index => $link) { ?>
				<tr>
					<td><?php echo $index + 1; ?></td>
					<td><?php echo h($link['text']); ?></td>
					<td><?php echo h($link['href']); ?></td>
				</tr>
			<?php } ?>
			</tbody>
		</table>
		<p>Tổng số liên kết: <?php echo count($links); ?></p>
	</section>

	<section>
		<h2>b. Địa chỉ email</h2>
		<?php if (count($emails) > 0) { ?>
			<ul><?php foreach ($emails as $email) { ?><li><?php echo h($email); ?></li><?php } ?></ul>
		<?php } else { ?><p>Không tìm thấy địa chỉ email.</p><?php } ?>

		<h2>Số điện thoại</h2>
		<?php if (count($phones) > 0) { ?>
			<ul><?php foreach ($phones as $phone) { ?><li><?php echo h($phone); ?></li><?php } ?></ul>
		<?php } else { ?><p>Không tìm thấy số điện thoại.</p><?php } ?>
	</section>
<?php } ?>

<section>
	<h2>c. Kiểm tra tên hình ảnh</h2>
	<form method="post" action="">
		<label for="image_name">Tên tệp ảnh:</label>
		<input type="text" id="image_name" name="image_name" value="<?php echo h($imageName); ?>" placeholder="anh_sinh_vien.jpg" />
		<button type="submit" name="check_image" value="1">Kiểm tra</button>
	</form>
	<p>Quy tắc: bắt đầu bằng chữ hoặc số, chỉ dùng chữ, số, dấu gạch dưới/gạch ngang và phần mở rộng jpg, jpeg, png, gif, bmp hoặc webp.</p>
	<?php if ($imageNameSubmitted) { ?>
		<p class="<?php echo $imageNameValid ? 'status-ok' : 'status-error'; ?>">
			<?php echo $imageNameValid ? 'Tên hình ảnh hợp lệ.' : 'Tên hình ảnh không đúng quy định.'; ?>
		</p>
	<?php } ?>
</section>
</body>
</html>
