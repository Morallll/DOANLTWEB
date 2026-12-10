<?php
if (!defined("ROOT")) {
	exit("You don't have permission to access this page!");
}

include_once ROOT . "/module/functions.php";

$modules = array(
	"home" => "home.php",
	"sach" => "sach.php",
	"loai" => "loai.php",
	"nhaxb" => "nhaxb.php",
	"order" => "order.php",
	"user" => "user.php"
);

$mod = isset($_GET["mod"]) && is_string($_GET["mod"]) ? $_GET["mod"] : "home";
if (!isset($modules[$mod])) {
	$mod = "home";
}

include ROOT . "/module/" . $modules[$mod];
