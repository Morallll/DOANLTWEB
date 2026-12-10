<?php
function BCC($n, $colorHead = "green", $color1 = "white", $color2 = "#E8E8E8")
{
	$n = intval($n);
	$colorHead = htmlspecialchars($colorHead, ENT_QUOTES, "UTF-8");
	$color1 = htmlspecialchars($color1, ENT_QUOTES, "UTF-8");
	$color2 = htmlspecialchars($color2, ENT_QUOTES, "UTF-8");

	$html = "<table border=\"1\" cellspacing=\"0\" cellpadding=\"5\">";
	$html .= "<tr bgcolor=\"$colorHead\"><th colspan=\"3\">Bảng cửu chương $n</th></tr>";

	for ($i = 1; $i <= 10; $i++) {
		$color = ($i % 2 === 1) ? $color1 : $color2;
		$html .= "<tr bgcolor=\"$color\">";
		$html .= "<td>$n</td><td>$i</td><td>" . ($n * $i) . "</td>";
		$html .= "</tr>";
	}

	$html .= "</table>";
	return $html;
}

function BanCo($size = 8)
{
	$size = max(1, intval($size));
	$html = '<div id="banco">';

	for ($i = 1; $i <= $size; $i++) {
		for ($j = 1; $j <= $size; $j++) {
			$classCss = (($i + $j) % 2 === 0) ? "cellWhite" : "cellBlack";
			$html .= "<div class=\"$classCss\">$i - $j</div>";
		}
		$html .= '<div class="clear"></div>';
	}

	$html .= '</div>';
	return $html;
}
