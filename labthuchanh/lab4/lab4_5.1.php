<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 4_5.1</title>
<style>
	table { border-collapse: collapse; }
	th, td { border: 1px solid #333; padding: 6px 12px; }
	th { background: #eee; }
</style>
</head>
<body>
<?php
function showArray($arr)
{
	echo '<table>';
	echo '<tr><th>STT</th><th>Key</th><th>Value</th></tr>';

	$stt = 1;
	foreach ($arr as $key => $value) {
		$keyHienThi = htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8');
		$valueHienThi = htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
		echo "<tr><td>$stt</td><td>$keyHienThi</td><td>$valueHienThi</td></tr>";
		$stt++;
	}

	echo '</table>';
}

$arr = array('a' => 2, 'b' => 4, 'c' => 6);
showArray($arr);
?>
</body>
</html>
