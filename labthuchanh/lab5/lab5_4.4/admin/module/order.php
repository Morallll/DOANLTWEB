<h2>Quản lý đơn hàng</h2>
<p class="note">Danh sách đơn hàng minh họa.</p>
<?php
$rows = array(
	array("DH001", "Nguyễn An", "Chờ xử lý"),
	array("DH002", "Trần Bình", "Đã giao")
);
adminTable(array("Mã đơn hàng", "Khách hàng", "Trạng thái"), $rows);
?>
