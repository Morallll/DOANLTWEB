<?php
function adminTable($headers, $rows)
{
	echo '<table><thead><tr>';
	foreach ($headers as $header) {
		echo '<th>' . htmlspecialchars((string) $header, ENT_QUOTES, 'UTF-8') . '</th>';
	}
	echo '</tr></thead><tbody>';

	foreach ($rows as $row) {
		echo '<tr>';
		foreach ($row as $cell) {
			echo '<td>' . htmlspecialchars((string) $cell, ENT_QUOTES, 'UTF-8') . '</td>';
		}
		echo '</tr>';
	}

	echo '</tbody></table>';
}
