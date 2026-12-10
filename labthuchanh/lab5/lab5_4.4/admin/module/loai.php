<h2>Loại sách</h2>
<p class="note">Danh sách loại sách minh họa.</p>
<?php
$rows = array(
	array("th", "Tin Học"),
	array("to", "Toán Học"),
	array("td", "Từ Điển")
);
adminTable(array("Mã loại", "Tên loại"), $rows);
?>
