<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 5_3 - Trang 1</title>
<style>
	fieldset { width: 50%; min-width: 320px; margin: 60px auto; }
	table { margin: 0 auto; }
	td { padding: 6px; }
</style>
</head>
<body>
<fieldset>
	<legend>Nhập thông tin</legend>
	<form action="2.php" method="post" enctype="multipart/form-data">
		<table>
			<tr>
				<td><label for="ten">Nhập tên:</label></td>
				<td><input type="text" id="ten" name="ten" required /></td>
			</tr>
			<tr>
				<td>Giới tính:</td>
				<td>
					<label><input type="radio" name="gt" value="1" checked="checked" /> Nam</label>
					<label><input type="radio" name="gt" value="0" /> Nữ</label>
				</td>
			</tr>
			<tr>
				<td><label for="hinh">Hình ảnh:</label></td>
				<td><input type="file" id="hinh" name="hinh[]" accept="image/png,image/jpeg,image/bmp" multiple="multiple" required="required" /></td>
			</tr>
			<tr>
				<td colspan="2" align="center"><input type="submit" value="Gửi" name="submit" /></td>
			</tr>
		</table>
	</form>
</fieldset>
</body>
</html>
