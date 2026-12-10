<?php
$url = 'https://vnexpress.net/the-thao';
$context = stream_context_create(array(
	'http' => array(
		'timeout' => 15,
		'header' => "User-Agent: Mozilla/5.0\r\nAccept-Language: vi-VN,vi;q=0.9\r\n"
	)
));

// Đọc mã HTML của trang bằng file_get_contents().
$content = @file_get_contents($url, false, $context);
$arr = array();
$news = array();

if ($content !== false) {
	// Bắt div.title_news theo ví dụ cũ và h3.title-news trên cấu trúc VnExpress hiện tại.
	$pattern = '~<(div|h[1-6])\b[^>]*class\s*=\s*["\'][^"\']*\btitle[_-]news\b[^"\']*["\'][^>]*>(.*?)</\1\s*>~is';
	preg_match_all($pattern, $content, $arr, PREG_SET_ORDER);

	foreach ($arr as $item) {
		$innerHtml = $item[2];
		$href = '';
		$titleHtml = $innerHtml;

		if (preg_match('~<a\b[^>]*href\s*=\s*["\']([^"\']+)["\'][^>]*>(.*?)</a\s*>~is', $innerHtml, $linkMatch)) {
			$href = html_entity_decode($linkMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
			$titleHtml = $linkMatch[2];
			if (strpos($href, '//') === 0) {
				$href = 'https:' . $href;
			} elseif (strpos($href, '/') === 0) {
				$href = 'https://vnexpress.net' . $href;
			}
		}

		$title = html_entity_decode(strip_tags($titleHtml), ENT_QUOTES | ENT_HTML5, 'UTF-8');
		$title = trim(preg_replace('/\s+/u', ' ', $title));
		if ($title !== '') {
			$news[] = array('title' => $title, 'url' => $href);
		}
	}
}

function h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 6_4 - Đọc và phân tích HTML</title>
<style>
	body { font-family: Arial, sans-serif; }
	section { margin: 20px 0; }
	table { border-collapse: collapse; width: 100%; }
	th, td { border: 1px solid #777; padding: 8px; text-align: left; }
	th { background: #eee; }
	pre { white-space: pre-wrap; overflow-wrap: anywhere; }
</style>
</head>
<body>
<h1>Đọc dữ liệu HTML từ VnExpress Thể thao</h1>
<p>Nguồn: <a href="<?php echo h($url); ?>"><?php echo h($url); ?></a></p>

<?php if ($content === false) { ?>
	<p>Không đọc được trang. Hãy kiểm tra kết nối mạng và cấu hình PHP cho phép file_get_contents() đọc URL.</p>
<?php } else { ?>
	<section>
		<h2>c. Nội dung HTML nhận được</h2>
		<p>Kích thước nội dung: <?php echo strlen($content); ?> byte.</p>
		<details>
			<summary>Xem mã HTML đã đọc</summary>
			<pre><?php echo h($content); ?></pre>
		</details>
		<p>Cấu trúc trang gồm các thẻ HTML lồng nhau; tiêu đề tin được tìm trong phần tử có class <code>title_news</code> hoặc <code>title-news</code>.</p>
	</section>

	<section>
		<h2>d. Các phần tử khớp pattern</h2>
		<p>Số phần tử tìm thấy: <?php echo count($arr); ?></p>
		<details>
			<summary>print_r($arr)</summary>
			<pre><?php echo h(print_r($arr, true)); ?></pre>
		</details>
	</section>

	<section>
		<h2>e. Tiêu đề bài viết đã trích xuất</h2>
		<table>
			<thead><tr><th>STT</th><th>Tiêu đề</th><th>Liên kết</th></tr></thead>
			<tbody>
			<?php foreach ($news as $index => $item) { ?>
				<tr>
					<td><?php echo $index + 1; ?></td>
					<td><?php echo h($item['title']); ?></td>
					<td><?php if ($item['url'] !== '') { ?><a href="<?php echo h($item['url']); ?>"><?php echo h($item['url']); ?></a><?php } ?></td>
				</tr>
			<?php } ?>
			</tbody>
		</table>
		<?php if (count($news) === 0) { ?>
			<p>Không tìm thấy tiêu đề theo pattern hiện tại; cấu trúc HTML của nguồn có thể đã thay đổi.</p>
		<?php } ?>
	</section>
<?php } ?>
</body>
</html>
