<?php
function h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function postString($key, $default = '')
{
	return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : $default;
}

$submittedForm = postString('form');

$form1 = array(
	'x' => $submittedForm === 'form1' ? postString('x', '1') : '1',
	'y' => $submittedForm === 'form1' ? postString('y', '2') : '2',
	'z' => $submittedForm === 'form1' ? postString('z', '3') : '3'
);

$form2 = array('x1' => '1', 'x2' => '2', 'y' => '3');
if ($submittedForm === 'form2') {
	if (isset($_POST['x']) && is_array($_POST['x'])) {
		if (isset($_POST['x'][0]) && is_string($_POST['x'][0])) $form2['x1'] = $_POST['x'][0];
		if (isset($_POST['x'][1]) && is_string($_POST['x'][1])) $form2['x2'] = $_POST['x'][1];
	}
	$form2['y'] = postString('y', '');
}

$interestOptions = array('tt' => 'Thể Thao', 'dl' => 'Du Lịch', 'game' => 'Game');
$name = $submittedForm === 'form3' ? postString('ten') : '';
$gender = $submittedForm === 'form3' ? postString('gt') : '';
$interests = array();
if ($submittedForm === 'form3' && isset($_POST['st']) && is_array($_POST['st'])) {
	foreach ($_POST['st'] as $interest) {
		if (is_string($interest) && isset($interestOptions[$interest])) {
			$interests[] = $interest;
		}
	}
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Lab 5_2</title>
<style>
	fieldset { margin: 12px 0; max-width: 520px; }
	input[type="text"] { width: 180px; }
	pre { background: #f4f4f4; padding: 10px; }
</style>
</head>
<body>
<h2>Dữ liệu vừa gửi</h2>
<strong>REQUEST:</strong>
<pre><?php echo h(print_r($_REQUEST, true)); ?></pre>
<strong>POST:</strong>
<pre><?php echo h(print_r($_POST, true)); ?></pre>

<hr />
<a href="lab5_2.php?x=1&amp;y=2&amp;z=3">Link 1</a><br />
<a href="lab5_2.php?x%5B%5D=1&amp;x%5B%5D=2&amp;y=3">Link 2</a><br />
<a href="lab5_2.php?mod=product&amp;ac=detail&amp;id=1">Link 3</a><br />
<a href="lab5_2.php?mod=product&amp;ac=list&amp;name=a&amp;page=2">Link 4</a><br />
<hr />

<fieldset>
	<legend>Form 1</legend>
	<form action="" method="post">
		<input type="hidden" name="form" value="form1" />
		<label>Nhập x: <input type="text" name="x" value="<?php echo h($form1['x']); ?>" /></label><br />
		<label>Nhập y: <input type="text" name="y" value="<?php echo h($form1['y']); ?>" /></label><br />
		<label>Nhập z: <input type="text" name="z" value="<?php echo h($form1['z']); ?>" /></label><br />
		<button type="submit">Gửi Form 1</button>
	</form>
</fieldset>

<fieldset>
	<legend>Form 2</legend>
	<form action="" method="post">
		<input type="hidden" name="form" value="form2" />
		<label>Nhập x1: <input type="text" name="x[]" value="<?php echo h($form2['x1']); ?>" /></label><br />
		<label>Nhập x2: <input type="text" name="x[]" value="<?php echo h($form2['x2']); ?>" /></label><br />
		<label>Nhập y: <input type="text" name="y" value="<?php echo h($form2['y']); ?>" /></label><br />
		<button type="submit">Gửi Form 2</button>
	</form>
</fieldset>

<fieldset>
	<legend>Form 3</legend>
	<form action="" method="post">
		<input type="hidden" name="form" value="form3" />
		<label>Nhập tên: <input type="text" name="ten" value="<?php echo h($name); ?>" /></label><br />
		Giới tính:
		<label><input type="radio" name="gt" value="1" <?php echo $gender === '1' ? 'checked="checked"' : ''; ?> /> Nam</label>
		<label><input type="radio" name="gt" value="0" <?php echo $gender === '0' ? 'checked="checked"' : ''; ?> /> Nữ</label><br />
		Sở thích:
		<?php foreach ($interestOptions as $value => $label) { ?>
			<label><input type="checkbox" name="st[]" value="<?php echo h($value); ?>" <?php echo in_array($value, $interests, true) ? 'checked="checked"' : ''; ?> /> <?php echo h($label); ?></label>
		<?php } ?><br />
		<button type="submit">Gửi Form 3</button>
	</form>
</fieldset>
</body>
</html>
