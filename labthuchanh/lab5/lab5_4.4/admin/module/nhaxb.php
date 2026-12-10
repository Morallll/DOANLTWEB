<h2>Nhà xuất bản</h2>
<p class="note">Danh sách nhà xuất bản minh họa.</p>
<?php
$rows = array(
	array("gd", "Giáo Dục"),
	array("hcm", "TP. Hồ Chí Minh"),
	array("tn", "Thanh Niên"),
	array("dhqg", "Đại Học Quốc Gia"),
	array("vhxh", "Văn Hóa xã hội")
);
adminTable(array("Mã nhà xuất bản", "Tên nhà xuất bản"), $rows);
?>
