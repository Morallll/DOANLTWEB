<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 3_4.4</title>
<style>
	#banco { border: solid; padding: 15px; background: #E8E8E8; width: max-content; }
	#banco .cellBlack { width: 50px; height: 50px; background: black; color: white; float: left; }
	#banco .cellWhite { width: 50px; height: 50px; background: white; float: left; }
	#banco .clear { clear: both; }
	table { margin-bottom: 20px; }
</style>
</head>
<body>
<?php
include_once __DIR__ . "/function.php";

echo BCC(6, "red", "#FFF2CC", "#D9EAD3");
echo BCC(7);
echo BanCo();
?>
</body>
</html>
