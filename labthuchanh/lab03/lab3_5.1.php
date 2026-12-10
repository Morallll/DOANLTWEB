<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 3_5.1</title>
</head>
<body>
<form method="post" action="">
	<label for="n">Nhập số lượng số nguyên tố cần xuất (n):</label>
	<input type="number" id="n" name="n" min="1" required
		value="<?php echo isset($_POST['n']) ? htmlspecialchars($_POST['n'], ENT_QUOTES, 'UTF-8') : ''; ?>" />
	<button type="submit">Xuất</button>
</form>

<?php
function kiemTraNguyenTo($so)
{
	if ($so < 2) {
		return false;
	}

	for ($i = 2; $i <= sqrt($so); $i++) {
		if ($so % $i === 0) {
			return false;
		}
	}

	return true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$n = filter_input(INPUT_POST, 'n', FILTER_VALIDATE_INT);

	if ($n === false || $n === null || $n < 1) {
		echo '<p>Vui lòng nhập n là số nguyên dương.</p>';
	} else {
		$dem = 0;
		$so = 2;
		$cacSoNguyenTo = array();

		while ($dem < $n) {
			if (kiemTraNguyenTo($so)) {
				$cacSoNguyenTo[] = $so;
				$dem++;
			}
			$so++;
		}

		echo '<p>' . $n . ' số nguyên tố đầu tiên:</p>';
		echo '<ol>';
		foreach ($cacSoNguyenTo as $soNguyenTo) {
			echo '<li>' . $soNguyenTo . '</li>';
		}
		echo '</ol>';
	}
}
?>
</body>
</html>
