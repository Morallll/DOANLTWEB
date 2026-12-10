<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 4_5.2</title>
<style>
	table { border-collapse: collapse; }
	th, td { border: 1px solid #333; padding: 6px 12px; }
	th { background: #eee; }
</style>
</head>
<body>
<?php
function showProductArray($arr)
{
	echo '<table>';
	echo '<tr><th>STT</th><th>Mã Sản Phẩm</th><th>Tên Sản Phẩm</th></tr>';

	$stt = 1;
	foreach ($arr as $sanPham) {
		$id = isset($sanPham['id']) ? htmlspecialchars($sanPham['id'], ENT_QUOTES, 'UTF-8') : '';
		$name = isset($sanPham['name']) ? htmlspecialchars($sanPham['name'], ENT_QUOTES, 'UTF-8') : '';
		echo "<tr><td>$stt</td><td>$id</td><td>$name</td></tr>";
		$stt++;
	}

	echo '</table>';
}

$arr = array();
$arr[] = array('id' => 'sp1', 'name' => 'Sản phẩm 1');
$arr[] = array('id' => 'sp2', 'name' => 'Sản phẩm 2');
$arr[] = array('id' => 'sp3', 'name' => 'Sản phẩm 3');

showProductArray($arr);
?>
</body>
</html>
