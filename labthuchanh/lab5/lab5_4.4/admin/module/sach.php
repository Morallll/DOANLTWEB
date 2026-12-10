<h2>Danh mục sách</h2>
<p class="note">Danh sách sách minh họa.</p>
<?php
$rows = array(
	array("S01", "PHP căn bản", "Tin học", "Giáo Dục"),
	array("S02", "Toán cao cấp", "Toán học", "Đại Học Quốc Gia"),
	array("S03", "Từ điển Anh - Việt", "Từ điển", "Thanh Niên")
);
adminTable(array("Mã sách", "Tên sách", "Loại sách", "Nhà xuất bản"), $rows);
?>
