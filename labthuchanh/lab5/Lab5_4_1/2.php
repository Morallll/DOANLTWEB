<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 5_4_1 - Trang 2</title>
</head>
<body>
<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
	echo "Không nhận được id hợp lệ.";
} else {
	echo "Id nhận được: " . htmlspecialchars((string) $id, ENT_QUOTES, "UTF-8");
}
?>
</body>
</html>
