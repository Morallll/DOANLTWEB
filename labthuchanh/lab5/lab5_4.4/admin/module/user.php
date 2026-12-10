<h2>Thông tin người dùng</h2>
<p class="note">Danh sách người dùng minh họa.</p>
<?php
$rows = array(
	array("user01", "Nguyễn An", "Thành viên"),
	array("user02", "Trần Bình", "Thành viên")
);
adminTable(array("Tên đăng nhập", "Họ tên", "Vai trò"), $rows);
?>
