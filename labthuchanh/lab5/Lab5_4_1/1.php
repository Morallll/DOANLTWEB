<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 5_4_1 - Trang 1</title>
</head>
<body>
<?php
$arr = array();
$arr[] = array("id" => 1, "name" => "Product1");
$arr[] = array("id" => 2, "name" => "Product2");
$arr[] = array("id" => 3, "name" => "Product3");
$arr[] = array("id" => 4, "name" => "Product4");

foreach ($arr as $product) {
	$id = urlencode((string) $product["id"]);
	$name = htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8");
	echo '<a href="2.php?id=' . $id . '">' . $name . '</a><br />';
}
?>
</body>
</html>
