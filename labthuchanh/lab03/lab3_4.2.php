<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lab 3_4.2</title>
</head>
<body>
<?php
$n = 0;
$tong = 0;

while ($tong <= 1000) {
    $n++;
    $tong += $n;
}

echo "n nhỏ nhất sao cho 1 + 2 + ... + n > 1000 là: $n<br>";
echo "Tổng tương ứng là: $tong";
?>
</body>
</html>
